<?php

namespace App\Feed;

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

    /**
     * @return array{products: int, stocks: int, removed: int, snapshot_id: string|null, ms: int}
     */
    public function sync(): array
    {
        $started = hrtime(true);
        $this->repo->ensureAvailable();
        $snapshot = $this->repo->id();
        $now = now()->toDateTimeString();
        $cols = $this->repo->columns();
        $totalIdx = $cols['_total'] ?? null;

        $productRows = [];
        foreach ($this->repo->products() as $code => $row) {
            $raw = $this->repo->rawProduct($row);
            $productRows[] = [
                'code' => mb_substr((string) $code, 0, 50),
                'description' => self::str($raw['ITDESC'] ?? null, 255),
                'brand_code' => self::str($raw['ITBRND'] ?? null, 20),
                'item_group' => self::str($raw['ITGRP'] ?? null, 50),
                'category' => self::str($raw['ITCATE'] ?? null, 50),
                'origin' => self::str($raw['ITORIGIN'] ?? null, 100),
                'size' => self::str($raw['ITSIZE'] ?? null, 20),
                'year' => self::str($raw['ITSCAT'] ?? null, 20),
                'unit' => self::str($raw['ITUNIT'] ?? null, 20),
                'wprice' => self::num($raw['WPRICE'] ?? null),
                'sprice' => self::num($raw['SPRICE'] ?? null),
                'sprice1' => self::num($raw['SPRICE1'] ?? null),
                'cprice' => self::num($raw['CPRICE'] ?? null),
                'cprice1' => self::num($raw['CPRICE1'] ?? null),
                'fitting_price' => self::num($raw['FITTPRICE'] ?? null),
                'vat_percent' => self::num($raw['VATPER'] ?? null),
                'stock_total' => self::num($totalIdx === null ? null : ($row[$totalIdx] ?? null)) ?? 0,
                'data' => json_encode($raw, self::JSON),
                'snapshot_id' => $snapshot,
                'synced_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ];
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
            ];
        }

        $update = array_values(array_diff(array_keys($productRows[0] ?? ['code' => 1]), ['code', 'created_at']));
        $removed = 0;

        DB::transaction(function () use ($productRows, &$stockRows, $update, $snapshot, &$removed) {
            foreach (array_chunk($productRows, self::CHUNK) as $chunk) {
                DB::table('products')->upsert($chunk, ['code'], $update);
            }
            // codes no longer in the feed
            $removed = DB::table('products')->where(fn ($q) => $q->whereNull('snapshot_id')->orWhere('snapshot_id', '!=', $snapshot))->delete();

            // stores: add codes seen for the first time (name filled in by an admin), then link each row
            $now = now();
            $codes = array_values(array_unique(array_column($stockRows, 'location')));
            DB::table('locations')->insertOrIgnore(array_map(fn ($c) => ['code' => $c, 'created_at' => $now, 'updated_at' => $now], $codes));
            $locationIds = DB::table('locations')->pluck('id', 'code')->all();
            foreach ($stockRows as &$r) {
                $r['location_id'] = $locationIds[$r['location']] ?? null;
            }
            unset($r);

            DB::table('stocks')->delete();
            foreach (array_chunk($stockRows, self::CHUNK) as $chunk) {
                DB::table('stocks')->insert($chunk);
            }
        });

        return [
            'products' => count($productRows),
            'stocks' => count($stockRows),
            'removed' => $removed,
            'snapshot_id' => $snapshot,
            'ms' => (int) ((hrtime(true) - $started) / 1e6),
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
