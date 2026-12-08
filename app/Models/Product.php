<?php

namespace App\Models;

use App\Feed\FeedRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

/**
 * Database copy of one ITMAST.json product, refreshed after every feed build (App\Feed\FeedDatabaseSync).
 * Read-only for the app: the next build overwrites any change. `data` = the row exactly as in the file.
 * Except `proposed_name`, typed by an admin (Feed → Products → Edit): the sync keeps it.
 */
class Product extends Model
{
    /** The key the proposed product name has in product rows (Shop, API, field lists). */
    public const PROPOSED_KEY = 'PROPOSED_NAME';

    protected $guarded = [];

    /** @var array<string, string>|null per request */
    private static ?array $proposedNames = null;

    protected static function booted(): void
    {
        static::saved(fn () => self::$proposedNames = null);
    }

    /**
     * Item code => proposed product name, for the products that have one.
     *
     * @return array<string, string>
     */
    public static function proposedNames(): array
    {
        if (self::$proposedNames === null) {
            try {
                self::$proposedNames = static::query()->whereNotNull('proposed_name')->where('proposed_name', '!=', '')
                    ->pluck('proposed_name', 'code')->mapWithKeys(fn ($n, $c) => [(string) $c => (string) $n])->all();
            } catch (\Throwable) {
                self::$proposedNames = []; // no products table / column yet
            }
        }

        return self::$proposedNames;
    }

    public static function flushProposedNames(): void
    {
        self::$proposedNames = null;
    }

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'synced_at' => 'datetime',
        ];
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class, 'product_code', 'code');
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'brand_code', 'code');
    }

    /** Column alias for a store's stock ("store_001"; other characters become "_"). */
    public static function storeColumn(string $code): string
    {
        return 'store_'.preg_replace('/[^A-Za-z0-9_]/', '_', $code);
    }

    /**
     * Store codes that have stock rows, natural order (one stock column each).
     *
     * @return list<string>
     */
    public static function storeCodes(): array
    {
        $codes = Stock::query()->distinct()->pluck('location')->map(fn ($c) => (string) $c)->all();
        natsort($codes);

        return array_values($codes);
    }

    /**
     * Adds the stock at each store as a column ("store_001"), for display and sorting.
     *
     * @param  list<string>  $stores
     */
    public function scopeWithStoreStock(Builder $query, array $stores): Builder
    {
        $query->select('products.*');
        foreach ($stores as $code) {
            $query->selectSub(
                Stock::query()->selectRaw('SUM(quantity)')->whereColumn('stocks.product_code', 'products.code')->where('stocks.location', $code),
                self::storeColumn($code),
            );
        }

        return $query;
    }

    /**
     * The product file's keys, in file order: from the current feed when available, plus any key
     * found in the first rows of the table.
     *
     * @return list<string>
     */
    public static function dataKeys(): array
    {
        $feed = app(FeedRepository::class);
        $keys = $feed->available() ? $feed->productKeys() : [];
        foreach (DB::table('products')->limit(20)->pluck('data') as $json) {
            foreach (array_keys(json_decode((string) $json, true) ?: []) as $k) {
                if (! in_array($k, $keys, true)) {
                    $keys[] = $k;
                }
            }
        }

        return $keys;
    }
}
