<?php

namespace App\Feed;

use App\Models\ProductPriceLog;
use App\Support\Actor;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Copies the current feed snapshot into the `products` and `stocks` tables, so the database always
 * holds what the API serves. Runs after every successful build / rollback (FeedBuilder) and from
 * `php artisan feed:sync-db`.
 *
 * Products are upserted by code (ids stay the same between builds) and codes that left the feed are
 * deleted; stock rows are replaced and linked to their store (locations, new codes added). Everything runs in one transaction: readers see the old copy or
 * the new one, never half of each.
 */
class FeedDatabaseSync
{
    private const CHUNK = 250; // rows per INSERT (JSON rows are ~2 KB; stays far below max_allowed_packet)

    private const JSON = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_PRESERVE_ZERO_FRACTION;

    public function __construct(private readonly FeedRepository $repo) {}

    /** False until the tables exist (code deployed before the migration ran): the sync is skipped. */
    public function ready(): bool
    {
        return Schema::hasTable('products') && Schema::hasTable('stocks') && Schema::hasTable('locations');
    }

    /** Database column for a file field (all other fields live only in `data`). */
    private const COLUMNS = [
        'ITDESC' => ['description', 'str', 255],
        'ITBRND' => ['brand_code', 'str', 20],
        'ITGRP' => ['item_group', 'str', 50],
        'ITCATE' => ['category', 'str', 50],
        'ITORIGIN' => ['origin', 'str', 100],
        'ITSIZE' => ['size', 'str', 20],
        'ITSCAT' => ['year', 'str', 20],
        'ITUNIT' => ['unit', 'str', 20],
        'WPRICE' => ['wprice', 'num', null],
        'SPRICE' => ['sprice', 'num', null],
        'SPRICE1' => ['sprice1', 'num', null],
        'CPRICE' => ['cprice', 'num', null],
        'CPRICE1' => ['cprice1', 'num', null],
        'FITTPRICE' => ['fitting_price', 'num', null],
        'VATPER' => ['vat_percent', 'num', null],
    ];

    /**
     * Full copy ($full = true: manual build, rollback, feed:sync-db): every product row and field,
     * products that left the feed are deleted.
     *
     * Field update ($full = false: automatic build): for products already in the table only the
     * fields in config('feed.auto_db_fields') change (in `data` and their columns, plus the stock
     * total); rows without a change are not written. New products are added in full; products
     * that left the feed are kept until the next full copy.
     *
     * Stock rows are replaced in both modes.
     *
     * @return array{full: bool, fields: list<string>, products: int, added: int, updated: int, stocks: int, removed: int, logged: int, snapshot_id: string|null, ms: int}
     */
    public function sync(bool $full = true): array
    {
        $started = hrtime(true);
        $this->repo->ensureAvailable();
        $snapshot = $this->repo->id();
        $now = now()->toDateTimeString();
        $totalIdx = $this->repo->columns()['_total'] ?? null;
        $fields = $full ? [] : array_values(array_unique((array) config('feed.auto_db_fields', [])));
        // created_by / updated_by: the admin who pressed Rebuild, or -1 = automatic (once the columns exist)
        $by = Schema::hasColumn('products', 'created_by') ? ['created_by' => Actor::id(), 'updated_by' => Actor::id()] : [];

        // fields changed by an admin (Products → Edit): laid over the file row, so they stay
        $edits = Schema::hasColumn('products', 'overrides')
            ? DB::table('products')->whereNotNull('overrides')->pluck('overrides', 'code')->map(fn ($j) => json_decode((string) $j, true) ?: [])->all() : [];

        // code => [raw row as in the file with the admin's edits, stock total]
        $feed = [];
        foreach ($this->repo->products() as $code => $row) {
            $code = mb_substr((string) $code, 0, 50);
            $feed[$code] = [array_replace($this->repo->rawProduct($row), $edits[$code] ?? []), self::num($totalIdx === null ? null : ($row[$totalIdx] ?? null)) ?? 0];
        }

        $insert = []; // full rows (upsert by code)
        $update = []; // field-update rows (upsert by code, only the listed columns)
        $updateColumns = ['data', 'stock_total', 'synced_at', 'updated_at'];
        if ($by) {
            $updateColumns[] = 'updated_by';
        }
        if ($full) {
            foreach ($feed as $code => [$raw, $total]) {
                $insert[] = self::productRow($code, $raw, $total, $snapshot, $now) + $by;
            }
        } else {
            foreach ($fields as $f) {
                if (isset(self::COLUMNS[$f])) {
                    $updateColumns[] = self::COLUMNS[$f][0];
                }
            }
            $existing = DB::table('products')->get(['code', 'data', 'stock_total'])->keyBy('code')->all();
            foreach ($feed as $code => [$raw, $total]) {
                if (! isset($existing[$code])) {
                    $insert[] = self::productRow($code, $raw, $total, $snapshot, $now) + $by; // new product: in full

                    continue;
                }
                $old = json_decode((string) $existing[$code]->data, true) ?: [];
                $new = $old;
                foreach ($fields as $f) {
                    if (array_key_exists($f, $raw)) {
                        $new[$f] = $raw[$f];
                    }
                }
                // only rows whose listed fields or stock total changed are written
                if ($new === $old && (float) $existing[$code]->stock_total == (float) $total) {
                    continue;
                }
                $row = self::productRow($code, $new, $total, $snapshot, $now) + $by;
                $update[] = array_intersect_key($row, array_flip(['code', ...$updateColumns]));
            }
        }

        $stockRows = [];
        foreach ($this->repo->stock() as $s) {
            $raw = is_array($s[FeedRepository::S_RAW] ?? null) ? $s[FeedRepository::S_RAW]
                : ['ITCODE' => $s[FeedRepository::S_CODE], 'STKLOC' => $s[FeedRepository::S_WAREHOUSE], 'STOCK' => $s[FeedRepository::S_QTY]];
            $stockRows[] = [
                'product_code' => mb_substr((string) $s[FeedRepository::S_CODE], 0, 50),
                'location' => mb_substr((string) $s[FeedRepository::S_WAREHOUSE], 0, 20),
                'batch_no' => self::str($raw['BATCHNO'] ?? null, 50),
                'quantity' => self::num($s[FeedRepository::S_QTY]),
                'orphan' => (bool) ($s[FeedRepository::S_ORPHAN] ?? false),
                'data' => json_encode($raw, self::JSON),
                'snapshot_id' => $snapshot,
                'synced_at' => $now,
            ] + $by;
        }

        $fullColumns = array_values(array_diff(array_keys($insert[0] ?? []), ['code', 'created_at', 'created_by']));
        $removed = 0;
        $logged = 0;
        // stock and prices as they are before this build, for the price log
        $logs = Schema::hasTable('product_price_log');
        $before = $logs ? $this->priceState() : [];

        DB::transaction(function () use ($full, $insert, $update, $fullColumns, $updateColumns, &$stockRows, $snapshot, $by, &$removed, $logs, $before, &$logged) {
            foreach (array_chunk($insert, self::CHUNK) as $chunk) {
                DB::table('products')->upsert($chunk, ['code'], $fullColumns);
            }
            foreach (array_chunk($update, self::CHUNK) as $chunk) {
                DB::table('products')->upsert($chunk, ['code'], $updateColumns);
            }
            if ($full) {
                // codes no longer in the feed
                $removed = DB::table('products')->where(fn ($q) => $q->whereNull('snapshot_id')->orWhere('snapshot_id', '!=', $snapshot))->delete();
            }

            // stores: add codes seen for the first time (name filled in by an admin), then link each row
            $now = now();
            $codes = array_values(array_unique(array_column($stockRows, 'location')));
            DB::table('locations')->insertOrIgnore(array_map(fn ($c) => ['code' => $c, 'created_at' => $now, 'updated_at' => $now] + $by, $codes));
            $locationIds = DB::table('locations')->pluck('id', 'code')->all();
            foreach ($stockRows as &$r) {
                $r['location_id'] = $locationIds[$r['location']] ?? null;
            }
            unset($r);

            DB::table('stocks')->delete();
            foreach (array_chunk($stockRows, self::CHUNK) as $chunk) {
                DB::table('stocks')->insert($chunk);
            }

            if ($logs) {
                $logged = $this->logPriceChanges($before);
            }
        });

        return [
            'full' => $full,
            'fields' => $fields,
            'products' => count($feed),
            'added' => $full ? 0 : count($insert),
            'updated' => $full ? count($insert) : count($update),
            'stocks' => count($stockRows),
            'removed' => $removed,
            'logged' => $logged,
            'snapshot_id' => $snapshot,
            'ms' => (int) ((hrtime(true) - $started) / 1e6),
        ];
    }

    /**
     * Stock and prices of every product as stored now: code => [id, stock, wprice, sprice, sprice1, cprice, cprice1].
     *
     * @return array<string, array<string, mixed>>
     */
    private function priceState(): array
    {
        $state = [];
        foreach (DB::table('products')->get(['id', 'code', ...array_values(ProductPriceLog::FIELDS)]) as $p) {
            $row = ['product_id' => $p->id, 'code' => $p->code];
            foreach (ProductPriceLog::FIELDS as $field => $column) {
                $row[$field] = $p->{$column} === null ? null : round((float) $p->{$column}, 3);
            }
            $state[$p->code] = $row;
        }

        return $state;
    }

    /**
     * Price log: one row (the new values) for every product whose stock or a price is not what it
     * was before this build, and for every product that is new. Products that left are not logged.
     *
     * @param  array<string, array<string, mixed>>  $before
     */
    private function logPriceChanges(array $before): int
    {
        $now = now()->toDateTimeString();
        $rows = [];
        foreach ($this->priceState() as $code => $after) {
            $old = $before[$code] ?? null;
            if ($old !== null && array_diff_key($old, ['product_id' => 0]) == array_diff_key($after, ['product_id' => 0])) {
                continue; // nothing changed
            }
            $after['stock'] ??= 0;
            $rows[] = $after + ['created_at' => $now];
        }
        foreach (array_chunk($rows, self::CHUNK) as $chunk) {
            DB::table('product_price_log')->insert($chunk);
        }

        return count($rows);
    }

    /** One line for the build message / console. */
    public function summary(array $r): string
    {
        if ($r['full']) {
            return sprintf('Database copy (all fields): %d products, %d stock rows%s.', $r['products'], $r['stocks'],
                $r['removed'] ? sprintf(', %d old products removed', $r['removed']) : '');
        }

        return sprintf('Database update (%s): %d products changed, %d new, %d stock rows.',
            implode(', ', $r['fields']), $r['updated'], $r['added'], $r['stocks']);
    }

    /**
     * The products columns (description, brand_code, sprice …) for a row.
     *
     * @return array<string, mixed>
     */
    public static function columnValues(array $raw): array
    {
        $row = [];
        foreach (self::COLUMNS as $key => [$column, $type, $max]) {
            $row[$column] = $type === 'str' ? self::str($raw[$key] ?? null, $max) : self::num($raw[$key] ?? null);
        }

        return $row;
    }

    /** A full products row from a file row. */
    private static function productRow(string $code, array $raw, int|float $total, ?string $snapshot, string $now): array
    {
        $row = ['code' => $code] + self::columnValues($raw);

        return $row + [
            'stock_total' => $total,
            'data' => json_encode($raw, self::JSON),
            'snapshot_id' => $snapshot,
            'synced_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ];
    }

    /** Text value, or null for empty; cut to the column length. */
    private static function str(mixed $v, int $max): ?string
    {
        if ($v === null || is_array($v) || is_bool($v)) {
            return null;
        }
        $v = trim((string) $v);

        return $v === '' ? null : mb_substr($v, 0, $max);
    }

    /** Numeric value, or null when the field is empty / not a number. */
    private static function num(mixed $v): int|float|null
    {
        if (is_int($v) || is_float($v)) {
            return $v;
        }

        return is_string($v) && is_numeric(trim($v)) ? trim($v) + 0 : null;
    }
}
