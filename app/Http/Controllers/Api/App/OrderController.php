<?php

namespace App\Http\Controllers\Api\App;

use App\Exceptions\ApiException;
use App\Mail\OrderCancelledMail;
use App\Models\CompanyUser;
use App\Models\Location;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\StockReservation;
use App\Portal\Resources\Orders\OrderResource;
use App\Support\ReservedStock;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Mobile app: the company's sales orders (every user of the company sees them, like the web
 * portal): list, one order with its lines, stores and updates, and "Cancel order" while pending.
 */
class OrderController extends AppController
{
    public function index(Request $request): JsonResponse
    {
        $in = $request->validate([
            'invoice' => ['nullable', 'string', 'max:50'],
            'city' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(array_values(array_diff(Order::STATUSES, ['cart'])))],
            'sort' => ['nullable', 'in:order_number,-order_number,order_date,-order_date,total,-total,status,-status'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);
        $companyId = (int) $this->company()->id;
        $sort = (string) ($in['sort'] ?? '');
        $column = ['order_number' => 'order_number', 'order_date' => 'order_date', 'total' => 'grand_total', 'status' => 'order_status'][ltrim($sort, '-')] ?? 'id';

        $orders = Order::query()->where('customer_id', $companyId)->where('order_status', '!=', 'cart')
            ->when(trim((string) ($in['invoice'] ?? '')), fn ($q, string $v) => $q->where('order_number', 'like', '%'.addcslashes($v, '%_\\').'%'))
            ->when($in['city'] ?? null, fn ($q, string $v) => $q->where('shipping_city', $v))
            ->when($in['status'] ?? null, fn ($q, string $v) => $q->where('order_status', $v))
            ->orderBy($column, $sort === '' || str_starts_with($sort, '-') ? 'desc' : 'asc')->orderByDesc('id')
            ->paginate((int) ($in['per_page'] ?? 20), ['*'], 'page', (int) ($in['page'] ?? 1));

        return $this->ok(
            collect($orders->items())->map(fn (Order $o) => self::present($o))->all(),
            self::pageMeta($orders->currentPage(), $orders->perPage(), $orders->total()) + [
                'cities' => Order::query()->where('customer_id', $companyId)->whereNotNull('shipping_city')->where('shipping_city', '!=', '')
                    ->distinct()->orderBy('shipping_city')->pluck('shipping_city')->all(),
                'statuses' => array_values(array_diff(Order::STATUSES, ['cart'])),
            ],
        );
    }

    public function show(int $order): JsonResponse
    {
        return $this->ok(self::present($this->find($order)->load('items', 'placedBy'), full: true));
    }

    /** Only while the order is pending; the reason goes into the order's updates and to the admins by email. */
    public function cancel(Request $request, int $order): JsonResponse
    {
        $data = $request->validate([
            'reason' => ['required', Rule::in(OrderResource::CANCEL_REASONS)],
            'details' => [Rule::requiredIf($request->input('reason') === 'Other'), 'nullable', 'string', 'max:500'],
        ]);
        $record = $this->find($order);
        if ($record->order_status !== 'pending') {
            throw new ApiException('ORDER_NOT_CANCELLABLE', 'This order can no longer be cancelled: it is already '.Str::headline($record->order_status).'. Please contact us.', 409);
        }
        $user = $this->user();
        $reason = trim((string) $data['reason']).(filled($data['details'] ?? null) ? ': '.trim((string) $data['details']) : '');
        $record->update(['order_status' => 'cancelled']); // frees the stock the order held
        activity('orders')->performedOn($record)->causedBy($user)->event('cancelled')
            ->withProperties(['status' => 'cancelled', 'reason' => $reason, 'visible_to_customer' => true, 'by_customer' => true, 'via' => 'mobile_app'])
            ->log('Cancelled by the customer. Reason: '.$reason);
        OrderCancelledMail::dispatchFor($record, $reason, $user);

        return $this->ok(self::present($record->refresh()->load('items', 'placedBy'), full: true));
    }

    private function find(int $id): Order
    {
        $order = Order::query()->where('customer_id', $this->company()->id)->where('order_status', '!=', 'cart')->find($id);
        if (! $order) {
            throw new ApiException('NOT_FOUND', 'This order does not exist.', 404);
        }

        return $order;
    }

    /**
     * An order for the app; $full adds the delivery details, lines (with the stores they come from),
     * totals and the updates the customer may see.
     *
     * @return array<string, mixed>
     */
    public static function present(Order $o, bool $full = false): array
    {
        $out = [
            'id' => (int) $o->id,
            'order_number' => $o->order_number,
            'order_date' => $o->order_date?->toIso8601String(),
            'status' => $o->order_status,
            'status_label' => Str::headline((string) $o->order_status),
            'payment_status' => $o->payment_status,
            'payment_status_label' => Str::headline((string) $o->payment_status),
            'city' => $o->shipping_city,
            'total' => (float) $o->grand_total,
            'total_label' => self::money($o->grand_total),
            'currency' => $o->currency ?: config('api.currency', 'AED'),
            'can_cancel' => $o->order_status === 'pending',
        ];
        if (! $full) {
            return $out;
        }

        return $out + [
            'placed_by' => $o->placedBy ? ['name' => $o->placedBy->name, 'email' => $o->placedBy->email] : null,
            'customer_notes' => $o->customer_notes,
            'delivery' => [
                'first_name' => $o->delivery_first_name,
                'last_name' => $o->delivery_last_name,
                'company' => $o->delivery_company,
                'mobile' => $o->delivery_mobile,
                'email' => $o->delivery_email,
                'city' => $o->shipping_city,
                'address' => $o->shipping_address,
                'complete_address' => $o->shipping_complete_address,
            ],
            'items' => $o->items->map(fn (OrderItem $i) => [
                'id' => (int) $i->id,
                'code' => (string) $i->sku,
                'name' => $i->product_name,
                'description' => $i->product_description,
                'quantity' => (float) $i->quantity + 0,
                'unit_price' => (float) $i->unit_price,
                'discount_amount' => (float) $i->discount_amount,
                'tax_percent' => (float) $i->tax_percent,
                'tax_amount' => (float) $i->tax_amount,
                'line_subtotal' => (float) $i->line_subtotal,
                'line_total' => (float) $i->line_total,
                'status' => $i->item_status,
                'stores' => self::stores($i),
            ])->values()->all(),
            'totals' => [
                'subtotal' => (float) $o->subtotal,
                'discount' => (float) $o->discount_amount,
                'tax' => (float) $o->tax_amount,
                'shipping' => (float) $o->shipping_amount,
                'grand_total' => (float) $o->grand_total,
                'paid' => $o->totalPaid(),
                'due' => $o->totalDue(),
            ],
            'updates' => self::updates($o),
        ];
    }

    /** @return list<array{code: string, name: ?string, quantity: float|int}> the stores a line's quantity comes from */
    private static function stores(OrderItem $item): array
    {
        if (! ReservedStock::recordsStores()) {
            return [];
        }
        $alloc = [];
        foreach (StockReservation::query()->where('order_item_id', $item->id)->orderBy('location')->get(['location', 'quantity']) as $r) {
            $alloc[(string) $r->location] = ($alloc[(string) $r->location] ?? 0) + (float) $r->quantity + 0;
        }
        $out = [];
        foreach ($alloc as $store => $qty) {
            $out[] = ['code' => (string) $store, 'name' => Location::nameFor((string) $store), 'quantity' => $qty];
        }

        return $out;
    }

    /** Status changes and comments marked "Visible to customer", newest first, then "order placed". */
    private static function updates(Order $o): array
    {
        $out = [];
        foreach ($o->history()->with('causer')->get() as $a) {
            $p = $a->properties;
            if (! ($p['visible_to_customer'] ?? false)) {
                continue;
            }
            $out[] = [
                'date' => $a->created_at?->toIso8601String(),
                'status' => $p['status'] ?? null,
                'by' => $a->causer instanceof CompanyUser ? $a->causer->name.' (customer)' : 'Look In Tyres',
                'text' => (string) $a->description,
            ];
        }
        $who = $o->placedBy ? $o->placedBy->name.' ('.$o->placedBy->email.')' : 'the customer';
        $out[] = ['date' => $o->order_date?->toIso8601String(), 'status' => 'pending', 'by' => $who, 'text' => 'Order placed by '.$who];

        return $out;
    }
}
