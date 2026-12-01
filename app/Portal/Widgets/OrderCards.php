<?php

namespace App\Portal\Widgets;

use App\Models\Order;
use App\Models\OrderItem;
use App\Portal\Portal;
use Filament\Widgets\Widget;

/**
 * Top of the customer dashboard: Order value, Order qty, Sales order, Sales enquiry (phones + email)
 * and You saved. Totals are over all the company's orders, except carts and cancelled orders.
 */
class OrderCards extends Widget
{
    protected string $view = 'portal.widgets.order-cards';

    protected int|string|array $columnSpan = 'full';

    protected static ?bool $isLazyLoaded = false; // first thing on the page: render with it, no placeholder

    /** @return array{value: float, qty: float, orders: int, saved: float} */
    public static function totals(int $companyId): array
    {
        $orders = Order::query()->where('customer_id', $companyId)->whereNotIn('order_status', ['cart', 'cancelled']);

        return [
            'value' => (float) (clone $orders)->sum('grand_total'),
            'orders' => (clone $orders)->count(),
            'saved' => (float) (clone $orders)->sum('discount_amount'),
            'qty' => (float) OrderItem::query()->whereIn('order_id', (clone $orders)->select('id'))
                ->where('item_status', '!=', 'cancelled')->sum('quantity'),
        ];
    }

    protected function getViewData(): array
    {
        $t = self::totals((int) Portal::companyId());
        $currency = config('api.currency', 'AED');
        $money = fn (float $v) => $currency.' '.number_format($v, fmod($v, 1.0) == 0.0 ? 0 : 2);

        return [
            'cards' => [
                ['Order Value', $money($t['value'])],
                ['Order Qty', number_format($t['qty'])],
                ['Sales Order', number_format($t['orders'])],
            ],
            'saved' => $money($t['saved']),
            'enquiry' => config('site.sales_enquiry'),
        ];
    }
}
