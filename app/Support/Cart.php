<?php

namespace App\Support;

use App\Feed\FeedRepository;
use App\Models\Brand;
use App\Models\CartItem;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Models\Order;
use App\Models\Product;
use App\Portal\Pages\ProductBrowser;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * A company's shopping cart = its rows in the "carts" table (one per item). Prices come from the
 * product file (the user's price, default SPRICE1), VAT from VATPER; quantities are limited to the stock at the
 * user's locations, less what open orders and other customers' carts hold (ReservedStock); a line in the
 * cart holds its quantity from other customers at the stores recorded on it (carts.stores). Placing the order copies the rows into orders / order_items (ORD-2026-00001, status
 * pending) and empties the cart.
 */
final class Cart
{
    public function __construct(private readonly FeedRepository $feed) {}

    /** @return Collection<int, CartItem> */
    public function items(Company $company): Collection
    {
        return CartItem::query()->where('customer_id', $company->id)->orderBy('id')->get();
    }

    public function count(Company $company): int
    {
        return CartItem::query()->where('customer_id', $company->id)->count();
    }

    /** @return array{subtotal: float, tax: float, total: float} */
    public function totals(Company $company): array
    {
        $items = $this->items($company);

        return [
            'subtotal' => round($items->sum(fn (CartItem $i) => $i->subtotal()), 2),
            'tax' => round($items->sum(fn (CartItem $i) => $i->taxAmount()), 2),
            'total' => round($items->sum(fn (CartItem $i) => $i->total()), 2),
        ];
    }

    /** "VAT(5%)" when every line has the same rate, else "VAT". */
    public function vatLabel(Company $company): string
    {
        $rates = $this->items($company)->map(fn (CartItem $i) => rtrim(rtrim(number_format((float) $i->tax_percent, 2), '0'), '.'))->unique();

        return $rates->count() === 1 ? 'VAT('.$rates->first().'%)' : 'VAT';
    }

    /**
     * Stock of an item per store at the user's locations (every location without a user), less the
     * quantity held by open orders.
     *
     * @return array<string, int>
     */
    public function perStore(Company $company, string $code, ?CompanyUser $user = null): array
    {
        $allowed = $user?->locationList();
        $out = [];
        if (Brand::isDisabled($this->brandOf($code))) {
            return $out; // brand switched off in the admin: cannot be ordered
        }
        foreach ($this->feed->stock() as $r) {
            if ((string) $r[FeedRepository::S_CODE] === $code) {
                $store = (string) $r[FeedRepository::S_WAREHOUSE];
                $out[$store] = ($out[$store] ?? 0) + (int) ($r[FeedRepository::S_QTY] ?? 0);
            }
        }
        $out = ReservedStock::apply($code, $out, $company->id); // minus open orders and other customers' carts

        return $allowed === null ? $out : array_intersect_key($out, array_flip($allowed));
    }

    private function brandOf(string $code): ?string
    {
        $row = $this->feed->product($code);

        return $row === null ? null : ($this->feed->rawProduct($row)['ITBRND'] ?? null);
    }

    /** Real stock of an item at the user's locations (checked again when the order is placed). */
    public function available(Company $company, string $code, ?CompanyUser $user = null): int
    {
        return max(0, array_sum($this->perStore($company, $code, $user)));
    }

    /** Most of an item the user may order: their stores, each capped by their max qty (default 100), minus open orders. */
    public function orderable(Company $company, string $code, ?CompanyUser $user = null): int
    {
        return $this->visible($company, $code, $user)['total'];
    }

    /**
     * The item's stock as the user sees it (VisibleStock): per store at their locations, capped by
     * their max qty, less the quantity held there by open orders.
     *
     * @return array{stores: array<string, array{qty: int, more: bool}>, total: int, more: bool}
     */
    public function visible(Company $company, string $code, ?CompanyUser $user = null): array
    {
        $raw = [];
        if (! Brand::isDisabled($this->brandOf($code))) {
            foreach ($this->feed->stock() as $r) {
                if ((string) $r[FeedRepository::S_CODE] === $code) {
                    $store = (string) $r[FeedRepository::S_WAREHOUSE];
                    $raw[$store] = ($raw[$store] ?? 0) + (int) ($r[FeedRepository::S_QTY] ?? 0);
                }
            }
        }
        $held = ReservedStock::heldAt($code, $raw, $company->id); // against every store, like the Shop; not this company's own cart
        $allowed = $user?->locationList();
        if ($allowed !== null) {
            $raw = array_intersect_key($raw, array_flip($allowed));
        }
        ksort($raw, SORT_NATURAL);

        return VisibleStock::forStores($raw, $user, $held);
    }

    /** Order / cart line name: the proposed product name (Feed → Products → Edit), else the description. */
    public static function lineName(?array $item): ?string
    {
        $name = trim((string) ($item[Product::PROPOSED_KEY] ?? '')) ?: trim((string) ($item['ITDESC'] ?? ''));

        return $name !== '' ? $name : null;
    }

    /** The item exactly as in the product file, or null when it is no longer in the feed. */
    public function item(string $code): ?array
    {
        $row = $this->feed->product($code);

        return $row ? $this->feed->rawProduct($row) : null;
    }

    /** The user's price (Company → Portal users: SPRICE / SPRICE1 / CPRICE / CPRICE1; default SPRICE1). */
    public function price(?array $item, ?CompanyUser $user = null): ?float
    {
        return ProductBrowser::unitPrice($item, $user);
    }

    /**
     * Adds $qty of an item (merges with an existing line); returns the quantity now in the cart.
     * More than is left for sale (what the user may order, less what is already in the cart) is
     * refused with "Not enough items for sale", not cut down.
     */
    public function add(Company $company, string $code, int $qty, ?CompanyUser $user = null): int
    {
        $item = $this->item($code);
        $price = $this->price($item, $user);
        $visible = $this->visible($company, $code, $user);
        $stock = $visible['total'];
        if (! $item || $price === null) {
            throw new RuntimeException('This item cannot be ordered right now.');
        }

        $line = CartItem::query()->firstOrNew(['customer_id' => $company->id, 'sku' => $code]);
        $inCart = (int) ($line->quantity ?? 0);
        $left = max(0, $stock - $inCart);
        if (max(1, $qty) > $left) {
            throw new RuntimeException(self::notEnough($left, $inCart));
        }
        $want = $inCart + max(1, $qty);
        $line->fill([
            'company_user_id' => $user?->getKey() ?? $line->company_user_id,
            'product_name' => self::lineName($item) ?? $code,
            'product_description' => $item['ITDESC'] ?? null,
            'quantity' => $want,
            'unit_price' => $price,
            'tax_percent' => (float) ($item['VATPER'] ?? 0),
        ] + $this->holdAt($visible, $want));
        $line->updated_at = now(); // held again for CART_HOLD_MINUTES
        $line->save();

        return (int) $line->quantity;
    }

    /** "Not enough items for sale. Only 1 left (39 already in your cart)." */
    public static function notEnough(int $left, int $inCart = 0): string
    {
        $msg = 'Not enough items for sale.';
        $msg .= $left > 0 ? ' Only '.$left.' left' : ($inCart > 0 ? ' None left' : '');
        if ($inCart > 0) {
            $msg .= ' ('.$inCart.' already in your cart)';
        }

        return $msg.($left > 0 || $inCart > 0 ? '.' : '');
    }

    /** Changes a line's quantity; it is held again (from now, at the user's stores). */
    public function setQuantity(CartItem $line, int $qty, ?CompanyUser $user = null): void
    {
        $qty = max(1, $qty);
        $company = $line->customer;
        $line->fill(['quantity' => $qty] + ($company ? $this->holdAt($this->visible($company, (string) $line->sku, $user), $qty) : []));
        $line->updated_at = now();
        $line->save();
    }

    /**
     * carts.stores for a line of $qty: the user's stores in natural order, each up to what they may
     * order there (like an order's stock_reservations). Nothing before the migration adds the column.
     *
     * @param  array{stores: array<string, array{qty: int}>}  $visible
     * @return array{stores?: array<string, int>}
     */
    private function holdAt(array $visible, int $qty): array
    {
        return CartItem::holdsStores() ? ['stores' => ReservedStock::allocate($visible['stores'], $qty)] : [];
    }

    public function remove(CartItem $line): void
    {
        $line->delete();
    }

    public function clear(Company $company): void
    {
        CartItem::query()->where('customer_id', $company->id)->delete();
        ReservedStock::forgetCarts(); // the cart no longer holds stock
    }

    /**
     * Turns the cart into an order: current prices from the feed, stock re-checked, order number,
     * status "pending"; the cart is emptied.
     *
     * @param  array{shipping_city?: ?string, shipping_address?: ?string, shipping_complete_address?: ?string, payment_method?: ?string, customer_notes?: ?string, delivery_first_name?: ?string, delivery_last_name?: ?string, delivery_company?: ?string, delivery_mobile?: ?string, delivery_email?: ?string}  $data
     */
    public function placeOrder(Company $company, array $data, ?CompanyUser $user = null): Order
    {
        $lines = $this->items($company);
        if ($lines->isEmpty()) {
            throw new RuntimeException('Your cart is empty.');
        }

        return DB::transaction(function () use ($company, $lines, $data, $user) {
            $rows = [];
            $allocs = [];
            foreach ($lines as $line) {
                $item = $this->item($line->sku);
                $source = ProductBrowser::priceSource($item, $user);
                $price = $source['price'] ?? null;
                $visible = $this->visible($company, $line->sku, $user); // what the user sees in the Shop
                $stock = $visible['total'];
                if ($price === null || $stock < (int) $line->quantity) {
                    throw new RuntimeException("#{$line->sku}: only {$stock} available now. Please change the quantity.");
                }
                $qty = (float) $line->quantity;
                $tax = (float) ($item['VATPER'] ?? $line->tax_percent);
                $subtotal = round($qty * $price, 2);
                $taxAmount = round($subtotal * $tax / 100, 2);
                $rows[] = [
                    'sku' => $line->sku, 'product_name' => self::lineName($item) ?? $line->product_name, 'product_description' => $item['ITDESC'] ?? $line->product_description,
                    'quantity' => $qty, 'unit_price' => $price, 'price_field' => $source['field'] ?? null, 'discount_percent' => 0, 'discount_amount' => 0,
                    'tax_percent' => $tax, 'tax_amount' => $taxAmount, 'line_subtotal' => $subtotal, 'line_total' => round($subtotal + $taxAmount, 2),
                    'item_status' => 'active',
                ];
                // the stores the quantity is held at until the order is completed or cancelled (stock_reservations)
                $allocs[] = ReservedStock::allocate($visible['stores'], (int) $qty);
            }

            $year = now()->year;
            $last = Order::query()->where('order_number', 'like', "ORD-$year-%")->lockForUpdate()->max('order_number');
            $next = $last ? ((int) substr($last, -5)) + 1 : 1;

            $order = Order::query()->create([
                'order_number' => sprintf('ORD-%d-%05d', $year, $next),
                'customer_id' => $company->id,
                'company_user_id' => $user?->getKey(),
                'order_date' => now(),
                'order_status' => 'pending',
                'payment_status' => 'unpaid',
                'payment_method' => $data['payment_method'] ?? null,
                'currency' => config('api.currency', 'AED'),
                'subtotal' => array_sum(array_column($rows, 'line_subtotal')),
                'discount_amount' => 0,
                'tax_amount' => array_sum(array_column($rows, 'tax_amount')),
                'shipping_amount' => 0,
                'grand_total' => array_sum(array_column($rows, 'line_total')),
                'shipping_city' => $data['shipping_city'] ?? null,
                'shipping_address' => $data['shipping_address'] ?? null,
                'shipping_complete_address' => $data['shipping_complete_address'] ?? null,
                'customer_notes' => $data['customer_notes'] ?? null,
                // checkout "Delivery Details": who receives the order
                'delivery_first_name' => $data['delivery_first_name'] ?? null,
                'delivery_last_name' => $data['delivery_last_name'] ?? null,
                'delivery_company' => $data['delivery_company'] ?? null,
                'delivery_mobile' => $data['delivery_mobile'] ?? null,
                'delivery_email' => $data['delivery_email'] ?? null,
            ]);
            foreach ($order->items()->createMany($rows)->values() as $i => $item) {
                ReservedStock::reserve($order->id, $item->id, (string) $item->sku, $allocs[$i] ?? []);
            }
            $this->clear($company);

            return $order->refresh();
        });
    }
}
