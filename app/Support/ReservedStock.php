<?php

namespace App\Support;

use App\Models\Location;
use App\Models\Order;
use App\Models\StockReservation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Stock held by open orders. An order line keeps its quantity out of the stock shown and orderable
 * in the portal while the order is pending / confirmed / processing; when the order is completed or
 * cancelled (or the line is cancelled / fulfilled) the quantity is free again. Example: 40 in stock,
 * an order for 30 is pending → the Shop shows 10.
 *
 * Each held quantity is a row in stock_reservations (order, line, item, store, quantity, held /
 * released), written when the order is placed and switched to "released" / back to "held" when the
 * order or line status changes. Open lines without rows (none after the backfill) are taken from the
 * stores in natural order.
 */
final class ReservedStock
{
    /** Order statuses that hold stock. */
    public const OPEN = ['pending', 'confirmed', 'processing'];

    /** release_reason of stock released automatically from a pending order (RESERVE_RELEASE_MINUTES). */
    public const EXPIRED = 'expired';

    /** Key for a reserved quantity that is not tied to a store. */
    private const ANY = '*';

    /** @var array<string, array<string, int>>|null sku => [store|"*" => qty] (per request) */
    private static ?array $map = null;

    private static ?bool $hasTable = null;

    public static function flush(): void
    {
        self::$map = null;
        self::$hasTable = null;
    }

    /** Is the stock_reservations table there (migration run)? */
    public static function recordsStores(): bool
    {
        return self::$hasTable ??= Schema::hasTable('stock_reservations');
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
        $map = [];
        $lines = self::openLines();
        if (self::recordsStores()) {
            $rows = DB::table('stock_reservations')->where('status', StockReservation::HELD)
                ->groupBy('product_code', 'location')
                ->selectRaw('product_code, location, SUM(quantity) as qty')->get();
            foreach ($rows as $r) {
                $map[(string) $r->product_code][(string) $r->location] = (int) round((float) $r->qty);
            }
            $lines->whereNotExists(fn ($q) => $q->from('stock_reservations')->whereColumn('stock_reservations.order_item_id', 'order_items.id'));
        }
        foreach ($lines->get(['order_items.sku', 'order_items.quantity']) as $r) {
            $map[(string) $r->sku][self::ANY] = ($map[(string) $r->sku][self::ANY] ?? 0) + (int) round((float) $r->quantity);
        }

        return self::$map = $map;
    }

    /** Active lines of open orders (query). */
    private static function openLines()
    {
        return DB::table('order_items')->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereIn('orders.order_status', self::OPEN)
            ->where('order_items.item_status', 'active')
            ->whereNotNull('order_items.sku');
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
     * Quantity held by open orders per store, e.g. ["001" => 10]. Give the stock at EVERY store
     * (as for apply()); a store never holds more than its stock.
     *
     * @param  array<string, int>  $perStore
     * @return array<string, int>
     */
    public static function heldAt(string $code, array $perStore): array
    {
        if ((self::map()[$code] ?? []) === []) {
            return [];
        }
        $left = self::apply($code, $perStore);
        $out = [];
        foreach ($perStore as $store => $qty) {
            $held = max(0, (int) $qty) - ($left[$store] ?? 0);
            if ($held > 0) {
                $out[(string) $store] = $held;
            }
        }

        return $out;
    }

    /**
     * heldAt() for many items: [sku => [store => qty]] in, [sku => [store => held]] out.
     *
     * @param  array<string, array<string, int>>  $byItem
     * @return array<string, array<string, int>>
     */
    public static function heldAll(array $byItem): array
    {
        if (self::map() === []) {
            return [];
        }
        $out = [];
        foreach ($byItem as $code => $stores) {
            if (($held = self::heldAt((string) $code, $stores)) !== []) {
                $out[(string) $code] = $held;
            }
        }

        return $out;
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

    /**
     * Writes the reservation rows of a new order line: one per store.
     *
     * @param  array<string, int>  $stores  e.g. ["001" => 9, "002" => 1]
     */
    public static function reserve(int $orderId, int $itemId, string $code, array $stores): void
    {
        if (! self::recordsStores() || $stores === []) {
            return;
        }
        $ids = Location::query()->whereIn('code', array_map('strval', array_keys($stores)))->pluck('id', 'code');
        foreach ($stores as $store => $qty) {
            StockReservation::query()->create([
                'order_id' => $orderId, 'order_item_id' => $itemId, 'product_code' => $code,
                'location' => (string) $store, 'location_id' => $ids[(string) $store] ?? null,
                'quantity' => $qty, 'status' => StockReservation::HELD,
            ]);
        }
        self::$map = null;
    }

    /**
     * After an order or line status change: rows of open orders' active lines "held", the rest
     * "released" (with when and why).
     */
    public static function sync(Order $order): void
    {
        self::$map = null;
        if (! self::recordsStores()) {
            return;
        }
        $open = in_array($order->order_status, self::OPEN, true);
        foreach ($order->items()->get(['id', 'item_status']) as $item) {
            $hold = $open && $item->item_status === 'active';
            $why = ! $open ? $order->order_status : 'line '.$item->item_status;
            DB::table('stock_reservations')->where('order_item_id', $item->id)
                ->where('status', $hold ? StockReservation::RELEASED : StockReservation::HELD)
                // still pending after the automatic release: stays released (confirming holds it again)
                ->when($hold && $order->order_status === 'pending', fn ($q) => $q->where(fn ($w) => $w->whereNull('release_reason')->orWhere('release_reason', '!=', self::EXPIRED)))
                ->update([
                    'status' => $hold ? StockReservation::HELD : StockReservation::RELEASED,
                    'released_at' => $hold ? null : now(),
                    'release_reason' => $hold ? null : $why,
                    'updated_by' => Actor::id(),
                    'updated_at' => now(),
                ]);
        }
    }

    /**
     * Releases the stock held by PENDING orders for more than $minutes (since it was held). The order
     * stays pending; the admin sees the release in its comments history. Confirmed / processing orders
     * are never touched. Returns the number of orders.
     */
    public static function releaseExpired(int $minutes): int
    {
        if ($minutes <= 0 || ! self::recordsStores()) {
            return 0;
        }
        $cutoff = now()->subMinutes($minutes);
        $orderIds = DB::table('stock_reservations')->join('orders', 'orders.id', '=', 'stock_reservations.order_id')
            ->where('stock_reservations.status', StockReservation::HELD)
            ->where('orders.order_status', 'pending')
            ->where('stock_reservations.updated_at', '<=', $cutoff)
            ->distinct()->pluck('stock_reservations.order_id');
        foreach ($orderIds as $id) {
            $released = DB::table('stock_reservations')->where('order_id', $id)->where('status', StockReservation::HELD)
                ->where('updated_at', '<=', $cutoff)
                ->update(['status' => StockReservation::RELEASED, 'released_at' => now(), 'release_reason' => self::EXPIRED, 'updated_by' => -1, 'updated_at' => now()]);
            if ($released > 0 && ($order = Order::query()->find($id))) {
                activity('orders')->performedOn($order)->event('reservation_released')
                    ->withProperties(['status' => $order->order_status, 'visible_to_customer' => false])
                    ->log("Reserved stock released automatically: the order was still pending after {$minutes} minutes. Confirming the order holds the stock again.");
            }
        }
        self::$map = null;

        return $orderIds->count();
    }

    /**
     * Rows for order lines that have none (run by the migration): the stores recorded on the line
     * (order_items.stock_allocation, while that column exists), else, for open lines only, the stores
     * with stock in natural order (stocks table), after what is already held there.
     */
    public static function backfill(): int
    {
        self::flush();
        if (! self::recordsStores() || ! Schema::hasTable('order_items')) {
            return 0;
        }
        $hasJson = Schema::hasColumn('order_items', 'stock_allocation');
        $cols = ['order_items.id', 'order_items.order_id', 'order_items.sku', 'order_items.quantity', 'order_items.item_status', 'orders.order_status'];
        if ($hasJson) {
            $cols[] = 'order_items.stock_allocation';
        }
        $lines = DB::table('order_items')->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereNotNull('order_items.sku')
            ->whereNotExists(fn ($q) => $q->from('stock_reservations')->whereColumn('stock_reservations.order_item_id', 'order_items.id'))
            ->orderBy('order_items.id')->get($cols);
        $ids = Schema::hasTable('locations') ? DB::table('locations')->pluck('id', 'code') : collect();
        $made = 0;
        foreach ($lines as $l) {
            $open = in_array($l->order_status, self::OPEN, true) && $l->item_status === 'active';
            $stores = $hasJson ? (json_decode((string) $l->stock_allocation, true) ?: []) : [];
            if ($stores === [] && $open) {
                $stores = self::fromStock((string) $l->sku, (int) round((float) $l->quantity));
            }
            foreach ($stores as $store => $qty) {
                DB::table('stock_reservations')->insert([
                    'order_id' => $l->order_id, 'order_item_id' => $l->id, 'product_code' => (string) $l->sku,
                    'location' => (string) $store, 'location_id' => $ids[(string) $store] ?? null, 'quantity' => (int) $qty,
                    'status' => $open ? StockReservation::HELD : StockReservation::RELEASED,
                    'released_at' => $open ? null : now(), 'release_reason' => $open ? null : ($l->order_status === 'cancelled' || $l->order_status === 'completed' ? $l->order_status : 'line '.$l->item_status),
                    'created_by' => -1, 'updated_by' => -1, 'created_at' => now(), 'updated_at' => now(),
                ]);
                $made++;
            }
        }
        self::flush();

        return $made;
    }

    /**
     * Stores for an old open line: stock left at each store (stocks table, minus what is held),
     * natural order; a quantity above the stock stays at the first store.
     *
     * @return array<string, int>
     */
    private static function fromStock(string $code, int $qty): array
    {
        if ($qty <= 0 || ! Schema::hasTable('stocks')) {
            return [];
        }
        $left = DB::table('stocks')->where('product_code', $code)->groupBy('location')
            ->selectRaw('location, SUM(quantity) as qty')->pluck('qty', 'location')->map(fn ($q) => (int) round((float) $q))->all();
        foreach (DB::table('stock_reservations')->where('product_code', $code)->where('status', StockReservation::HELD)
            ->groupBy('location')->selectRaw('location, SUM(quantity) as qty')->pluck('qty', 'location') as $store => $held) {
            if (isset($left[$store])) {
                $left[$store] -= (int) round((float) $held);
            }
        }
        $out = self::allocate(array_map(fn ($q) => ['qty' => max(0, $q)], $left), $qty);
        $rest = $qty - array_sum($out);
        if ($rest > 0 && $left !== []) {
            $first = array_keys($left);
            natsort($first);
            $first = (string) reset($first);
            $out[$first] = ($out[$first] ?? 0) + $rest;
        }

        return $out;
    }
}
