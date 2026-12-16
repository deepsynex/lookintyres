<?php

namespace App\Models;

use App\Feed\FeedDatabaseSync;
use App\Feed\FeedRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

/**
 * Database copy of one ITMAST.json product, refreshed after every feed build (App\Feed\FeedDatabaseSync).
 * `data` = the row as in the file, with the admin's edits laid over it. Typed by an admin in Feed →
 * Products → Edit and kept by the sync: `proposed_name`, and `overrides` (any field but the item code,
 * the description and the stock: {"SPRICE1": 420, …}).
 */
class Product extends Model
{
    /** The key the proposed product name has in product rows (Shop, API, field lists). */
    public const PROPOSED_KEY = 'PROPOSED_NAME';

    /** API key for the brand's full name (Settings → Brands), next to the brand code ITBRND; null when the code has no name. */
    public const BRAND_KEY = 'BRAND_NAME';

    protected $guarded = [];

    /** File fields an admin cannot change: item code, description, stock (the stock file decides it). */
    public const NOT_EDITABLE = ['ITCODE', 'ITDESC', 'STOCK'];

    /** @var array<string, string>|null per request */
    private static ?array $proposedNames = null;

    /** @var array<string, array<string, mixed>>|null per request */
    private static ?array $overrides = null;

    protected static function booted(): void
    {
        static::saved(fn () => [self::$proposedNames, self::$overrides] = [null, null]);
    }

    /**
     * Item code => the fields an admin changed (Products → Edit), for the products that have any.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function overrides(): array
    {
        if (self::$overrides === null) {
            try {
                self::$overrides = static::query()->whereNotNull('overrides')->pluck('overrides', 'code')
                    ->map(fn ($json) => json_decode((string) $json, true) ?: [])->filter()
                    ->mapWithKeys(fn ($o, $c) => [(string) $c => $o])->all();
            } catch (\Throwable) {
                self::$overrides = []; // no products table / column yet
            }
        }

        return self::$overrides;
    }

    /** The file fields an admin may change, in file order. */
    public static function editableKeys(): array
    {
        return array_values(array_filter(self::dataKeys(), fn ($k) => ! in_array($k, self::NOT_EDITABLE, true) && ! str_starts_with((string) $k, '_')));
    }

    /** The row as in the current feed file (no edits), or null when the item is not in it. */
    public function fileRow(): ?array
    {
        $feed = app(FeedRepository::class);
        $row = $feed->available() ? $feed->product((string) $this->code) : null;

        return $row ? $feed->rawProduct($row) : null;
    }

    /**
     * Saves the admin's values (Edit): fields that differ from the file become overrides; the rest
     * go back to the file value. `data` and the price / brand … columns are updated at once.
     *
     * @param  array<string, mixed>  $values  key => typed value ("" = empty)
     */
    public function saveEdits(array $values): void
    {
        $data = json_decode((string) $this->getRawOriginal('data'), true) ?: [];
        $fileRow = $this->fileRow();
        $file = $fileRow ?? $data; // not in the current file: compared with the stored row, earlier edits kept
        $editable = array_flip(self::editableKeys());
        $over = $fileRow === null ? $this->overrideList() : [];
        foreach ($values as $key => $value) {
            if (! isset($editable[$key])) {
                continue; // item code, description, stock, unknown keys
            }
            $value = self::typed($value, $file[$key] ?? null);
            if (! self::same($value, $file[$key] ?? null)) {
                $over[$key] = $value;
            }
        }
        $row = array_replace($file, $over);
        $json = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION; // as the feed copy writes it
        $this->forceFill(FeedDatabaseSync::columnValues($row));
        // JSON text written as is (the "array" cast would encode it a second time)
        $this->setRawAttributes(array_merge($this->getAttributes(), [
            'data' => json_encode($row, $json),
            'overrides' => $over === [] ? null : json_encode($over, $json),
        ]));
        $this->save();
    }

    /** @return array<string, mixed> the fields changed by an admin */
    public function overrideList(): array
    {
        return json_decode((string) $this->getRawOriginal('overrides'), true) ?: [];
    }

    /** A form value typed like the file value: numbers stay numbers, "" = null. */
    private static function typed(mixed $value, mixed $like): mixed
    {
        if ($value === null || (is_string($value) && trim($value) === '')) {
            return null;
        }
        $value = is_string($value) ? trim($value) : $value;
        if ((is_int($like) || is_float($like) || $like === null) && is_numeric($value) && ! (is_string($value) && preg_match('/^0\d/', $value))) {
            $n = $value + 0; // "420" → 420, "0.5" → 0.5 (codes like "001" stay text)

            return ! is_float($like) && is_float($n) && floor($n) == $n ? (int) $n : $n; // 420.0 from a number box → 420, like the file
        }

        return $value;
    }

    private static function same(mixed $a, mixed $b): bool
    {
        if (($a === null || $a === '') && ($b === null || $b === '')) {
            return true;
        }
        if (is_numeric($a) && is_numeric($b)) {
            return (float) $a == (float) $b;
        }

        return (string) $a === (string) $b;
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
