<?php

namespace App\Support;

use App\Models\CompanyUser;

/**
 * Stock as a portal user sees it. Each store counts for at most the user's "max qty" for that
 * store (default 100), less the quantity held there by open orders, shown as a plain number (no
 * "+"). Example: 3,000 in stock, max qty 40, 10 held → 30. The item's total is the sum of the
 * stores, and is also the most the user can order (Order Qty list, cart).
 */
final class VisibleStock
{
    /**
     * @param  array<string, int>  $perStore  real stock per store, e.g. ["001" => 254, "002" => 6]
     * @param  array<string, int>  $held  held by open orders per store (ReservedStock::heldAt), e.g. ["001" => 10]
     * @return array{stores: array<string, array{qty: int, more: bool}>, total: int, more: bool}
     */
    public static function forStores(array $perStore, ?CompanyUser $user, array $held = []): array
    {
        $stores = [];
        $total = 0;
        $more = false;
        foreach ($perStore as $store => $stock) {
            $stock = max(0, (int) $stock);
            $cap = $user ? $user->storeMax((string) $store) : CompanyUser::DEFAULT_STORE_MAX;
            $hold = max(0, (int) ($held[(string) $store] ?? 0));
            $shown = max(0, min($stock, $cap) - $hold); // the hold comes off the max qty, not off the real stock
            $stores[(string) $store] = ['qty' => $shown, 'more' => $stock - $hold > $shown];
            $total += $shown;
            $more = $more || $stock - $hold > $shown;
        }

        return ['stores' => $stores, 'total' => $total, 'more' => $more];
    }

    /** The number shown to the customer, e.g. "40" (no "+", even when the real stock is higher). */
    public static function label(int $qty): string
    {
        return (string) $qty;
    }
}
