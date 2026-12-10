<?php

namespace App\Feed;

use App\Models\Product;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * The item feed read from the database (products / stocks tables) instead of the FTP-file snapshot:
 * the customer Shop, cart and checkout use it (App\Feed\ShopFeed).
 *
 * Building the Shop's lookup structures from 7,500 JSON rows takes about half a second, so they are
 * built once per version of the tables (row counts + last change) and kept as snapshot files in the
 * same fast format as the feed (DatabaseSnapshotStore); every request after that reads those files.
 * The copy step after each feed build warms it up, so customers do not wait for it.
 */
class DatabaseFeed extends FeedRepository
{
    private bool $checked = false;

    public function __construct(private readonly DatabaseSnapshotStore $dbStore)
    {
        parent::__construct($dbStore);
    }

    /** The tables exist and hold products. */
    public static function ready(): bool
    {
        try {
            return Schema::hasTable('products') && Schema::hasTable('stocks') && DB::table('products')->exists();
        } catch (Throwable) {
            return false;
        }
    }

    public function pointer(): ?array
    {
        if (! $this->checked) {
            $this->checked = true;
            $this->warm();
        }

        return parent::pointer();
    }

    public function refresh(): void
    {
        $this->checked = false;
        parent::refresh();
    }

    /** Version of the tables: changes whenever the copy writes products or stock rows. */
    public function version(): ?string
    {
        if (! self::ready()) {
            return null;
        }
        $p = DB::table('products')->selectRaw('COUNT(*) AS n, MAX(updated_at) AS u, MAX(id) AS m')->first();
        $s = DB::table('stocks')->selectRaw('COUNT(*) AS n, MAX(synced_at) AS u, MAX(id) AS m')->first();
        // proposed names (Feed → Products → Edit): an edit in the same second as a copy does not move MAX(updated_at)
        $names = Schema::hasColumn('products', 'proposed_name')
            ? DB::table('products')->whereNotNull('proposed_name')->orderBy('id')->pluck('proposed_name', 'id')->all() : [];
        // and the fields an admin changed (same reason)
        $edits = Schema::hasColumn('products', 'overrides')
            ? DB::table('products')->whereNotNull('overrides')->orderBy('id')->pluck('overrides', 'id')->all() : [];

        return substr(sha1(json_encode([$p, $s, $names, $edits])), 0, 16);
    }

    /** Builds the files for the current version of the tables when they are missing. */
    public function warm(): void
    {
        $version = $this->version();
        if ($version === null || $this->current() === $version) {
            return;
        }
        $lock = cache()->lock('feed:db-snapshot', 120);
        if (! $lock->block(60)) {
            return; // another request is building it; the previous files are used meanwhile
        }
        try {
            if ($this->current() !== $version) {
                $this->build($version);
            }
        } finally {
            $lock->release();
            parent::refresh();
        }
    }

    private function current(): ?string
    {
        return $this->dbStore->currentPointer()['hash'] ?? null;
    }

    private function build(string $version): void
    {
        self::ensureMemory('512M');
        $products = [];
        $proposed = Schema::hasColumn('products', 'proposed_name');
        foreach (DB::table('products')->orderBy('id')->get($proposed ? ['data', 'proposed_name'] : ['data']) as $p) {
            $row = json_decode((string) $p->data, true) ?: null;
            if (is_array($row) && $proposed) {
                $row[Product::PROPOSED_KEY] = $p->proposed_name; // typed by an admin (Feed → Products → Edit)
            }
            $products[] = $row;
        }
        $stock = [];
        foreach (DB::table('stocks')->orderBy('id')->pluck('data') as $json) {
            $stock[] = json_decode((string) $json, true) ?: null;
        }
        $syncedAt = DB::table('stocks')->max('synced_at') ?? DB::table('products')->max('synced_at');

        $built = app(FeedBuilder::class)->transform($products, $stock);
        unset($products, $stock);
        [$cols, $rows] = FeedBuilder::pack($built['products']);

        $id = now()->format('Ymd_His').'_db_'.substr($version, 0, 8);
        $this->dbStore->writeArray($id, 'products', ['c' => $cols, 'r' => $rows]);
        $this->dbStore->writeArray($id, 'stock', array_map(
            fn ($s) => [$s['ITCODE'], $s['STKLOC'], $s['STOCK'], $s['_orphan'], $s['_raw']],
            $built['stock'],
        ));
        $this->dbStore->writeJson($id, 'facets', $built['facets']);
        $this->dbStore->writeJson($id, 'meta', $built['counts'] + [
            'id' => $id,
            'hash' => $version,
            'source' => 'database',
            'built_at' => $syncedAt ? Carbon::parse($syncedAt)->toIso8601String() : now()->toIso8601String(),
        ]);
        $this->dbStore->switchTo($id, $version);
        $this->dbStore->prune(2);
    }
}
