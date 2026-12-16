<?php

namespace App\Http\Controllers\Api\App;

use App\Exceptions\ApiException;
use App\Filament\Support\PhoneField;
use App\Mail\OrderPlacedMail;
use App\Models\CartItem;
use App\Models\Location;
use App\Portal\Auth\EditMyProfile;
use App\Support\Cart;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use RuntimeException;

/**
 * Mobile app: the company's cart (shared by its users, the same cart as on the web) and the
 * checkout that turns it into an order. Stock rules are App\Support\Cart's: a quantity above what
 * is left for sale is refused, not cut down.
 */
class CartController extends AppController
{
    public function show(): JsonResponse
    {
        return $this->ok($this->cart());
    }

    public function add(Request $request): JsonResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:100'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100000'],
        ]);
        try {
            app(Cart::class)->add($this->company(), $data['code'], (int) $data['quantity'], $this->user());
        } catch (RuntimeException $e) {
            throw new ApiException('CART_NOT_UPDATED', $e->getMessage(), 422);
        }

        return $this->ok($this->cart(), status: 201);
    }

    /** New quantity for a line: 1 to the most the user may order (the line's "max_quantity"). */
    public function update(Request $request, int $line): JsonResponse
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:100000']]);
        $item = $this->line($line);
        $max = collect($this->cart()['items'])->firstWhere('id', $item->id)['max_quantity'] ?? 1;
        if ((int) $data['quantity'] > $max) {
            throw new ApiException('CART_NOT_UPDATED', ($item->product_name ?: '#'.$item->sku).': choose 1 to '.$max.'.', 422, ['max_quantity' => $max]);
        }
        if ((int) $data['quantity'] !== (int) $item->quantity) {
            app(Cart::class)->setQuantity($item, (int) $data['quantity'], $this->user());
        }

        return $this->ok($this->cart());
    }

    public function remove(int $line): JsonResponse
    {
        app(Cart::class)->remove($this->line($line));

        return $this->ok($this->cart());
    }

    public function clear(): JsonResponse
    {
        app(Cart::class)->clear($this->company());

        return $this->ok($this->cart());
    }

    /** What the checkout screen starts with: the delivery details filled in, the cities, the cart. */
    public function checkout(): JsonResponse
    {
        $user = $this->user();
        $company = $this->company();
        [$first, $last] = [$user->first_name, $user->last_name];
        if (! $first && $user->name) {
            [$first, $last] = array_pad(explode(' ', trim($user->name), 2), 2, null);
        }

        return $this->ok([
            'delivery' => [
                'delivery_first_name' => $first,
                'delivery_last_name' => $last,
                'delivery_company' => $company->company_name,
                'delivery_mobile' => $user->whatsapp ?: ($user->phone ?: $company->contact_person_phone),
                'delivery_email' => $user->email,
                'shipping_city' => array_key_exists((string) $company->emirate, EditMyProfile::EMIRATES) ? $company->emirate : null,
                'shipping_address' => null,
                'shipping_complete_address' => null,
                'customer_notes' => null,
            ],
            'cities' => array_values(EditMyProfile::EMIRATES),
            'cart' => $this->cart(),
        ]);
    }

    /** Places the order: stock and prices are checked again, the cart is emptied, the emails go out. */
    public function placeOrder(Request $request): JsonResponse
    {
        $data = $request->validate([
            'delivery_first_name' => ['required', 'string', 'max:60'],
            'delivery_last_name' => ['required', 'string', 'max:60'],
            'delivery_mobile' => ['required', 'string', 'max:20', 'regex:'.PhoneField::REGEX],
            'delivery_company' => ['nullable', 'string', 'max:150'],
            'delivery_email' => ['required', 'string', 'email', 'max:120'],
            'shipping_city' => ['required', Rule::in(array_keys(EditMyProfile::EMIRATES))],
            'shipping_address' => ['required', 'string', 'max:255'],
            'shipping_complete_address' => ['nullable', 'string', 'max:500'],
            'customer_notes' => ['nullable', 'string', 'max:2000'],
        ], ['regex' => 'Enter a valid phone number: digits only, with an optional + at the start (e.g. +971 50 123 4567).']);

        $user = $this->user();
        $company = $this->company();
        try {
            $order = app(Cart::class)->placeOrder($company, $data, $user);
        } catch (RuntimeException $e) {
            throw new ApiException('ORDER_NOT_PLACED', $e->getMessage(), 422);
        }

        OrderPlacedMail::dispatchFor($order); // "order placed" email to the customer, admins on BCC
        activity('Portal')->causedBy($user)->performedOn($company)->event('order_placed')
            ->withProperties(['order_number' => $order->order_number, 'total' => $order->grand_total, 'via' => 'mobile_app'])
            ->log('Placed order '.$order->order_number);

        return $this->ok(OrderController::present($order->load('items', 'placedBy'), full: true) + [
            'message' => 'Order '.$order->order_number.' placed. Total '.self::money($order->grand_total).'. We will contact you to confirm the order.',
        ], status: 201);
    }

    private function line(int $id): CartItem
    {
        $line = CartItem::query()->where('customer_id', $this->company()->id)->find($id);
        if (! $line) {
            throw new ApiException('NOT_FOUND', 'This cart line does not exist.', 404);
        }

        return $line;
    }

    /** @return array<string, mixed> the cart with its lines and totals */
    private function cart(): array
    {
        $company = $this->company();
        $cart = app(Cart::class);
        $items = $cart->items($company);
        $stock = $this->catalog()->cartStock($items->pluck('sku')->map(fn ($s) => (string) $s)->all());

        $lines = $items->map(function (CartItem $i) use ($stock) {
            $v = $stock[(string) $i->sku] ?? ['stores' => [], 'total' => 0];
            $stores = [];
            foreach ($v['stores'] as $store => $s) {
                if ($s['qty'] > 0) {
                    $stores[] = ['code' => (string) $store, 'name' => Location::nameFor((string) $store), 'quantity' => (int) $s['qty']];
                }
            }

            return [
                'id' => (int) $i->id,
                'code' => (string) $i->sku,
                'name' => (string) ($i->product_name ?: '#'.$i->sku),
                'description' => $i->product_description,
                'quantity' => (int) $i->quantity,
                'max_quantity' => max(1, (int) $v['total'], (int) $i->quantity),
                'available' => (int) $v['total'] >= (int) $i->quantity, // false: the stock went down, lower the quantity
                'unit_price' => (float) $i->unit_price,
                'unit_price_label' => self::money($i->unit_price),
                'tax_percent' => (float) $i->tax_percent,
                'line_subtotal' => $i->subtotal(),
                'line_tax' => $i->taxAmount(),
                'line_total' => $i->total(),
                'line_subtotal_label' => self::money($i->subtotal()),
                'stores' => $stores,
            ];
        })->values()->all();

        $totals = $cart->totals($company);

        return [
            'items' => $lines,
            'count' => count($lines),
            'subtotal' => $totals['subtotal'],
            'tax' => $totals['tax'],
            'total' => $totals['total'],
            'subtotal_label' => self::money($totals['subtotal']),
            'tax_label' => self::money($totals['tax']),
            'total_label' => self::money($totals['total']),
            'vat_label' => $cart->vatLabel($company),
            'currency' => config('api.currency', 'AED'),
            'hold_minutes' => (int) config('api.cart_hold_minutes', 60),
        ];
    }
}
