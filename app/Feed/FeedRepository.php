<?php

namespace App\Feed;

use App\Exceptions\ApiException;

/**
 * Read side of the feed: every request reads the current snapshot (PLAN §3).
 *
 * Rows are stored PACKED (lists of values + one shared column map) instead of
 * 40k keyed arrays: about 4x less memory per request, which matters on shared hosting.
 * Files are loaded lazily and memoised for the lifetime of the request/process.
 */
class FeedRepository
{
    /** Stock row columns. */
    public const S_CODE = 0;

    public const S_WAREHOUSE = 1;

    public const S_QTY = 2;

    public const S_ORPHAN = 3;

    /** Index of the original stock row (exactly as in the file). */
    public const S_RAW = 4;

    private ?array $pointer = null;

    private ?array $meta = null;

    private ?array $products = null;

    private ?array $columns = null;

    private ?array $stock = null;

    private ?array $facets = null;

    public function __construct(private readonly SnapshotStore $store) {}

    public function available(): bool
    {
        return $this->pointer() !== null;
    }

    /** @throws ApiException 503 when no snapshot was ever built */
    public function ensureAvailable(): void
    {
        if (! $this->available()) {
            throw new ApiException('FEED_UNAVAILABLE', 'The item feed is not available yet. Please try again shortly.', 503);
        }
    }

    public function pointer(): ?array
    {
        return $this->pointer ??= $this->store->currentPointer();
    }

    public function id(): ?string
    {
        return $this->pointer()['id'] ?? null;
    }

    public function hash(): ?string
    {
        return $this->pointer()['hash'] ?? null;
    }

    public function meta(): array
    {
        if ($this->meta === null) {
            $this->meta = $this->available() ? $this->store->readJson($this->id(), 'meta') : [];
        }

        return $this->meta;
    }

    /** @return array<string, list<mixed>> packed product rows keyed by ITCODE */
    public function products(): array
    {
        $this->loadProducts();

        return $this->products;
    }

    /** @return array<string, int> json_key => column index */
    public function columns(): array
    {
        $this->loadProducts();

        return $this->columns;
    }

    /** Packed row for one item (for Transformer), or null. */
    public function product(string $code): ?array
    {
        return $this->products()[$code] ?? null;
    }

    /** Associative row (json_key => value) for admin detail views. */
    public function productAssoc(string $code): ?array
    {
        $row = $this->product($code);

        return $row === null ? null : self::assoc($row, $this->columns());
    }

    public static function assoc(array $row, array $columns): array
    {
        $out = [];
        foreach ($columns as $key => $i) {
            $out[$key] = $row[$i] ?? null;
        }

        return $out;
    }

    /** @return list<array{0: string, 1: string, 2: int|float|null, 3: bool}> [ITCODE, STKLOC, STOCK, orphan] */
    /**
     * A product exactly as in the JSON file. Snapshots built before raw rows were kept fall back
     * to the stored columns (without the internal "_" ones).
     *
     * @param  list<mixed>  $row  packed snapshot row
     */
    public function rawProduct(array $row): array
    {
        $cols = $this->columns();
        if (isset($cols['_raw']) && is_array($row[$cols['_raw']] ?? null)) {
            return $row[$cols['_raw']];
        }

        return array_filter(self::assoc($row, $cols), fn ($k) => ! str_starts_with((string) $k, '_'), ARRAY_FILTER_USE_KEY);
    }

    /** @param  list<mixed>  $r  packed stock row */
    /** A raw JSON value as text: true/false, arrays as JSON, everything else as it is. */
    public static function jsonCell(mixed $state): mixed
    {
        return match (true) {
            is_bool($state) => $state ? 'true' : 'false',
            is_array($state) => json_encode($state, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            default => $state,
        };
    }

    /**
     * A raw product row for a company limited to stock locations: STOCK becomes the stock at those
     * locations (from the stock file) instead of the product file's all-location total.
     *
     * @param  list<string>|null  $locations  null = all locations (row unchanged)
     */
    public function rawProductAt(array $row, ?array $locations, array $caps = []): array
    {
        $raw = $this->rawProduct($row);
        if (($locations === null && $caps === []) || ! array_key_exists('STOCK', $raw)) {
            return $raw;
        }
        $raw['STOCK'] = self::visibleTotal($row, $this->columns(), $locations, $caps, $raw['STOCK']);

        return $raw;
    }

    /** Sum of the stock file rows of a packed product row at these locations. */
    public static function stockAt(array $row, array $cols, ?array $locations, array $caps = []): int|float
    {
        $total = 0;
        foreach ((array) ($row[$cols['_stocks'] ?? -1] ?? []) as $s) {
            if ($locations === null || in_array($s['warehouse'], $locations, true)) {
                $total += self::capped($s['quantity'] ?? 0, (string) $s['warehouse'], $caps);
            }
        }

        return $total;
    }

    /**
     * An item's stock as an API company sees it. With stock locations: the sum of those stores, each
     * up to its max qty. Without: the file's own total, less what each store holds above its max
     * qty (so it stays exactly the file's value when no store is above its max).
     */
    public static function visibleTotal(array $row, array $cols, ?array $locations, array $caps, mixed $fileTotal): mixed
    {
        if ($locations !== null) {
            return self::stockAt($row, $cols, $locations, $caps);
        }
        if ($caps === [] || ! is_numeric($fileTotal)) {
            return $fileTotal;
        }
        foreach ((array) ($row[$cols['_stocks'] ?? -1] ?? []) as $s) {
            $q = $s['quantity'] ?? 0;
            $fileTotal -= $q - self::capped($q, (string) $s['warehouse'], $caps);
        }

        return $fileTotal;
    }

    /**
     * A store's quantity as an API company sees it: never above the max qty typed for that store
     * (Company → Edit → Shop), or above the "*" entry (100) when none is typed. Negative quantities stay as they are.
     *
     * @param  array<string, int>  $caps  store => max qty, "*" => the max for every other store (Company::storeCaps)
     */
    public static function capped(int|float|null $qty, string $store, array $caps): int|float|null
    {
        $cap = $caps[$store] ?? $caps['*'] ?? null;

        return $qty !== null && $cap !== null && $qty > $cap ? $cap : $qty;
    }

    /** @var list<string>|null */
    private ?array $productKeys = null;

    /** @var list<string>|null */
    private ?array $stockKeys = null;

    /**
     * Every key of the product file, from ALL rows, in order of first appearance (a key that only
     * appears in a later row is included too).
     *
     * @return list<string>
     */
    public function productKeys(): array
    {
        if ($this->productKeys === null) {
            $keys = [];
            foreach ($this->products() as $row) {
                foreach ($this->rawProduct($row) as $k => $_) {
                    $keys[(string) $k] = true;
                }
            }
            $this->productKeys = array_keys($keys);
        }

        return $this->productKeys;
    }

    /**
     * Every key of the stock file, from ALL rows, in order of first appearance.
     *
     * @return list<string>
     */
    public function stockKeys(): array
    {
        if ($this->stockKeys === null) {
            $keys = [];
            foreach ($this->stock() as $r) {
                foreach (self::rawStock($r) as $k => $_) {
                    $keys[(string) $k] = true;
                }
            }
            $this->stockKeys = array_keys($keys);
        }

        return $this->stockKeys;
    }

    public static function rawStock(array $r): array
    {
        return is_array($r[self::S_RAW] ?? null)
            ? $r[self::S_RAW]
            : ['ITCODE' => $r[self::S_CODE], 'STKLOC' => $r[self::S_WAREHOUSE], 'STOCK' => $r[self::S_QTY]];
    }

    /**
     * Item codes that have a row in the stock file at one of these locations.
     *
     * @param  list<string>  $locations
     * @return array<string, true>
     */
    public function codesAt(array $locations): array
    {
        $codes = [];
        foreach ($this->stock() as $r) {
            if (in_array($r[self::S_WAREHOUSE], $locations, true)) {
                $codes[(string) $r[self::S_CODE]] = true;
            }
        }

        return $codes;
    }

    public function stock(): array
    {
        $this->ensureAvailable();

        self::ensureMemory();

        return $this->stock ??= $this->store->readArray($this->id(), 'stock');
    }

    public function facets(): array
    {
        $this->ensureAvailable();

        return $this->facets ??= $this->store->readJson($this->id(), 'facets');
    }

    public function updatedAt(): ?string
    {
        return $this->meta()['built_at'] ?? null;
    }

    public function snapshotDir(): string
    {
        return $this->store->dir($this->id());
    }

    /** Forget memoised data (long-running processes, after a build/rollback). */
    public function refresh(): void
    {
        $this->pointer = $this->meta = $this->products = $this->columns = $this->stock = $this->facets = null;
        $this->productKeys = $this->stockKeys = null;
    }

    /**
     * The snapshot needs ~85 MB (option B). Shared hosts often default to 128 MB but allow
     * raising it per script; PLAN §14 requires memory_limit >= 256 MB.
     */
    public static function ensureMemory(string $min = '256M'): void
    {
        $toBytes = function (string $v): int {
            $v = trim($v);
            $n = (int) $v;

            return match (strtolower(substr($v, -1))) {
                'g' => $n * 1073741824, 'm' => $n * 1048576, 'k' => $n * 1024, default => $n,
            };
        };
        $current = (string) ini_get('memory_limit');
        if ($current !== '-1' && $toBytes($current) < $toBytes($min)) {
            @ini_set('memory_limit', $min);
        }
    }

    private function loadProducts(): void
    {
        if ($this->products !== null) {
            return;
        }
        $this->ensureAvailable();
        self::ensureMemory();
        $data = $this->store->readArray($this->id(), 'products');
        $this->columns = $data['c'];
        $this->products = $data['r'];
    }
}
