<?php

namespace App\Support;

use App\Models\CompanyUser;

/**
 * Stock as a portal user sees it. Each store counts for at most the user's "max qty" for that
 * store (default 100); a store over its limit shows as "100+". The item's total is the sum of the
 * capped stores, and is also the most the user can order (Order Qty list, cart).
 */
final class VisibleStock
{
    /**
     * @param  array<string, int>  $perStore  real stock per store, e.g. ["001" => 254, "002" => 6]
     * @return array{stores: array<string, array{qty: int, more: bool}>, total: int, more: bool}
     */
    public static function forStores(array $perStore, ?CompanyUser $user): array
    {
        $stores = [];
        $total = 0;
        $more = false;
        foreach ($perStore as $store => $stock) {
            $stock = max(0, (int) $stock);
            $cap = $user ? $user->storeMax((string) $store) : CompanyUser::DEFAULT_STORE_MAX;
            $shown = min($stock, $cap);
            $stores[(string) $store] = ['qty' => $shown, 'more' => $stock > $cap];
            $total += $shown;
            $more = $more || $stock > $cap;
        }

        return ['stores' => $stores, 'total' => $total, 'more' => $more];
    }

    /** "6", or "100+" when the real stock is higher than what is shown. */
    public static function label(int $qty, bool $more): string
    {
        return $qty.($more ? '+' : '');
    }
}
