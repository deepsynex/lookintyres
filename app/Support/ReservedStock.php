<?php

namespace App\Support;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Stock held by open orders. An order line keeps its quantity out of the stock shown and orderable
 * in the portal while the order is pending / confirmed / processing; when the order is completed or
 * cancelled (or the line is cancelled / fulfilled) the quantity is free again. Example: 40 in stock,
 * an order for 30 is pending → the Shop shows 10.
 *
 * Orders placed from the portal record which stores the quantity was taken from
 * (order_items.stock_allocation, e.g. {"001": 25, "002": 5}); older lines without it are taken from
 * the stores in natural order.
 */
final class ReservedStock
{
    /** Order statuses that hold stock. */
    public const OPEN = ['pending', 'confirmed', 'processing'];

    /** Key for a reserved quantity that is not tied to a store. */
    private const ANY = '*';

    /** @var array<string, array<string, int>>|null sku => [store|"*" => qty] (per request) */
    private static ?array $map = null;

    private static ?bool $hasAllocation = null;

    public static function flush(): void
    {
        self::$map = null;
        self::$hasAllocation = null;
    }

    /** Can lines record the stores their quantity came from (migration run)? */
    public static function recordsStores(): bool
    {
        return self::$hasAllocation ??= Schema::hasTable('order_items') && Schema::hasColumn('order_items', 'stock_allocation');
    }

    /**
     * Quantity held per item, by store ("*" = not tied to a store).
     *
     * @return array<string, array<string, int>>
     */
    public static function map(): array
    {
        if (self::$map !== null) {
            return self::$map;
        }
        if (! Schema::hasTable('order_items') || ! Schema::hasTable('orders')) {
            return self::$map = [];
        }
        $cols = ['order_items.sku', 'order_items.quantity'];
        if (self::recordsStores()) {
            $cols[] = 'order_items.stock_allocation';
        }
        $rows = DB::table('order_items')->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereIn('orders.order_status', self::OPEN)
            ->where('order_items.item_status', 'active')
            ->whereNotNull('order_items.sku')
            ->get($cols);

        $map = [];
        foreach ($rows as $r) {
            $sku = (string) $r->sku;
            $qty = (int) round((float) $r->quantity);
            $alloc = isset($r->stock_allocation) ? (json_decode((string) $r->stock_allocation, true) ?: []) : [];
            $taken = 0;
            foreach ($alloc as $store => $n) {
                $n = (int) $n;
                if ($n > 0) {
                    $map[$sku][(string) $store] = ($map[$sku][(string) $store] ?? 0) + $n;
                    $taken += $n;
                }
            }
            if ($qty > $taken) {
                $map[$sku][self::ANY] = ($map[$sku][self::ANY] ?? 0) + ($qty - $taken);
            }
        }

        return self::$map = $map;
    }

    /** Total quantity of an item held by open orders. */
    public static function total(string $code): int
    {
        return array_sum(self::map()[$code] ?? []);
    }

    /**
     * Stock left per store once open orders are taken off. Give the stock at EVERY store (not only
     * the user's), so a quantity not tied to a store is taken from the same stores for everyone.
     *
     * @param  array<string, int>  $perStore  e.g. ["001" => 40, "002" => 6]
     * @return array<string, int>
     */
    public static function apply(string $code, array $perStore): array
    {
        $held = self::map()[$code] ?? [];
        if ($held === []) {
            return $perStore;
        }
        foreach ($held as $store => $n) {
            if ($store !== self::ANY && isset($perStore[$store])) {
                $perStore[$store] -= $n;
            }
        }
        $any = $held[self::ANY] ?? 0;
        if ($any > 0) {
            $order = array_keys($perStore);
            natsort($order);
            foreach ($order as $store) {
                $take = min($any, max(0, $perStore[$store]));
                $perStore[$store] -= $take;
                $any -= $take;
                if ($any <= 0) {
                    break;
                }
            }
        }

        return array_map(fn ($q) => max(0, $q), $perStore);
    }

    /**
     * Applies open orders to the stock of many items: [sku => [store => qty]].
     *
     * @param  array<string, array<string, int>>  $byItem
     * @return array<string, array<string, int>>
     */
    public static function applyAll(array $byItem): array
    {
        if (self::map() === []) {
            return $byItem;
        }
        foreach ($byItem as $code => $stores) {
            $byItem[$code] = self::apply((string) $code, $stores);
        }

        return $byItem;
    }

    /**
     * Which stores an order for $qty is taken from: the user's stores in natural order, each up to
     * what the user may order there (e.g. 30 from ["001" => 25, "002" => 10] → ["001" => 25, "002" => 5]).
     *
     * @param  array<string, array{qty: int}>  $stores  VisibleStock::forStores(...)['stores']
     * @return array<string, int>
     */
    public static function allocate(array $stores, int $qty): array
    {
        uksort($stores, 'strnatcmp');
        $out = [];
        foreach ($stores as $store => $s) {
            if ($qty <= 0) {
                break;
            }
            $take = min($qty, max(0, (int) $s['qty']));
            if ($take > 0) {
                $out[(string) $store] = $take;
                $qty -= $take;
            }
        }

        return $out;
    }

    /** Keeps the per-request cache right after an order or a line changes. */
    public static function watch(string $modelClass): void
    {
        $modelClass::saved(fn () => self::flush());
        $modelClass::deleted(fn () => self::flush());
    }
}
