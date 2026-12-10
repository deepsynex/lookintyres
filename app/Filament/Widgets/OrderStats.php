<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use App\Support\AdminAccess;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/** Dashboard: orders waiting, in progress, completed and their value this month. Only with "Customers → Orders" ticked. */
class OrderStats extends StatsOverviewWidget
{
    public static function canView(): bool
    {
        return AdminAccess::can('orders');
    }

    protected static ?bool $isLazyLoaded = false;

    protected static ?int $sort = -5;

    protected ?string $pollingInterval = '60s';

    protected ?string $heading = 'Orders';

    protected function getStats(): array
    {
        $url = OrderResource::getUrl('index');
        $count = fn (array $statuses) => Order::query()->whereIn('order_status', $statuses)->count();
        $month = Order::query()->where('order_date', '>=', now()->startOfMonth())->whereNotIn('order_status', ['cart', 'cancelled']);
        $pending = $count(['pending']);
        $currency = config('api.currency', 'AED');

        return [
            Stat::make('Pending', number_format($pending))->description('Waiting to be confirmed')
                ->color($pending ? 'warning' : 'gray')->icon('heroicon-o-clock')->url($url),
            Stat::make('In progress', number_format($count(['confirmed', 'processing'])))->description('Confirmed or processing')
                ->icon('heroicon-o-arrow-path')->url($url),
            Stat::make('Completed this month', number_format((clone $month)->where('order_status', 'completed')->count()))
                ->color('success')->icon('heroicon-o-check-circle')->url($url),
            Stat::make('Order value this month', $currency.' '.number_format((float) (clone $month)->sum('grand_total'), 2))
                ->description(number_format((clone $month)->count()).' orders (not cancelled)')->url($url),
        ];
    }
}
