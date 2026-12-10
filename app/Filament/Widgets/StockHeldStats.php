<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\StockReservations\StockReservationResource;
use App\Models\StockReservation;
use App\Support\AdminAccess;
use App\Support\ReservedStock;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/** Dashboard: stock held by open orders and by carts. Only with "Customers → Stock reservations" ticked. */
class StockHeldStats extends StatsOverviewWidget
{
    public static function canView(): bool
    {
        return AdminAccess::can('stock_reservations');
    }

    protected static ?bool $isLazyLoaded = false;

    protected static ?int $sort = -4;

    protected ?string $pollingInterval = '60s';

    protected ?string $heading = 'Stock on hold';

    protected function getStats(): array
    {
        $url = StockReservationResource::getUrl('index');
        $held = StockReservation::query()->where('status', StockReservation::HELD);
        $cart = ReservedStock::cartTotals();

        return [
            Stat::make('Held by orders', number_format((int) (clone $held)->sum('quantity')))
                ->description(number_format((clone $held)->distinct()->count('order_id')).' open orders · '.number_format((clone $held)->distinct()->count('product_code')).' items')
                ->icon('heroicon-o-lock-closed')->url($url),
            Stat::make('Held in carts', number_format($cart['quantity']))
                ->description(number_format($cart['lines']).' cart lines · '.number_format($cart['companies']).' companies'
                    .(($m = (int) config('api.cart_hold_minutes', 60)) > 0 ? " · for {$m} min" : ''))
                ->icon('heroicon-o-shopping-cart'),
            Stat::make('Released today', number_format(StockReservation::query()->where('status', StockReservation::RELEASED)->where('released_at', '>=', now()->startOfDay())->count()))
                ->description('Completed, cancelled or expired')->color('gray')->url($url),
        ];
    }
}
