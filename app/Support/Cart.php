<?php

namespace App\Support;

use App\Feed\FeedRepository;
use App\Models\Company;
use App\Models\Order;
use App\Models\OrderItem;
use App\Portal\Pages\ProductBrowser;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * A company's shopping cart = its one order with order_status "cart" (orders / order_items).
 * Prices come from the product file (CPRICE1), VAT from VATPER; quantities are limited to the stock
 * at the company's locations. Placing the order turns the cart into a "pending" order with an
 * order number (ORD-2026-00001).
 */
final class Cart
{
    public function __construct(private readonly FeedRepository $feed) {}

    public function for(Company $company): ?Order
    {
        return Order::query()->where('customer_id', $company->id)->where('order_status', 'cart')->first();
    }

    public function count(Company $company): int
    {
        return (int) $this->for($company)?->items()->count();
    }

    /** Stock of an item at the company's locations. */
    public function available(Company $company, string $code): int
    {
        $allowed = $company->locationList();
        $total = 0;
        foreach ($this->feed->stock() as $r) {
            if ((string) $r[FeedRepository::S_CODE] === $code && ($allowed === null || in_array($r[FeedRepository::S_WAREHOUSE], $allowed, true))) {
                $total += (int) ($r[FeedRepository::S_QTY] ?? 0);
            }
        }

        return max(0, $total);
    }

    /** The item exactly as in the product file, or null when it is no longer in the feed. */
    public function item(string $code): ?array
    {
        $row = $this->feed->product($code);

        return $row ? $this->feed->rawProduct($row) : null;
    }

    public function price(?array $item): ?float
    {
        $p = $item[ProductBrowser::PRICE_KEY] ?? null;

        return is_numeric($p) && (float) $p > 0 ? (float) $p : null;
    }

    /** Adds $qty of an item (merges with an existing line); returns the quantity in the cart. */
    public function add(Company $company, string $code, int $qty): int
    {
        $item = $this->item($code);
        $price = $this->price($item);
        $stock = $this->available($company, $code);
        if (! $item || $price === null || $stock <= 0) {
            throw new RuntimeException('This item cannot be ordered right now.');
        }

        return DB::transaction(function () use ($company, $item, $code, $qty, $price, $stock) {
            $order = Order::query()->firstOrCreate(
                ['customer_id' => $company->id, 'order_status' => 'cart'],
                ['order_number' => 'CART-'.$company->id.'-'.now()->format('YmdHisv'), 'currency' => config('api.currency', 'AED')],
            );
            $line = $order->items()->firstOrNew(['sku' => $code]);
            $line->fill([
                'product_name' => $item['ITDESC'] ?? $code,
                'product_description' => $item['ITDESC'] ?? null,
                'quantity' => min($stock, (int) ($line->quantity ?? 0) + max(1, $qty)),
                'unit_price' => $price,
                'tax_percent' => (float) ($item['VATPER'] ?? 0),
                'item_status' => 'active',
            ]);
            self::priceLine($line);
            $line->save();
            $this->recalculate($order);

            return (int) $line->quantity;
        });
    }

    public function setQuantity(OrderItem $line, int $qty): void
    {
        $line->quantity = max(1, $qty);
        self::priceLine($line);
        $line->save();
        $this->recalculate($line->order);
    }

    public function remove(OrderItem $line): void
    {
        $order = $line->order;
        $line->delete();
        $this->recalculate($order);
    }

    public function clear(Company $company): void
    {
        $this->for($company)?->delete(); // items cascade
    }

    public function recalculate(Order $order): void
    {
        $items = $order->items()->get();
        $order->update([
            'subtotal' => $items->sum('line_subtotal'),
            'discount_amount' => $items->sum('discount_amount'),
            'tax_amount' => $items->sum('tax_amount'),
            'grand_total' => $items->sum('line_total') + (float) $order->shipping_amount,
        ]);
    }

    /**
     * Turns the cart into an order: refreshes prices from the current feed, checks the stock,
     * gives it an order number and status "pending".
     *
     * @param  array{shipping_city?: ?string, shipping_address?: ?string, shipping_complete_address?: ?string, payment_method?: ?string, customer_notes?: ?string}  $data
     */
    public function placeOrder(Company $company, array $data): Order
    {
        $order = $this->for($company);
        if (! $order || ! $order->items()->exists()) {
            throw new RuntimeException('Your cart is empty.');
        }

        return DB::transaction(function () use ($company, $order, $data) {
            foreach ($order->items()->get() as $line) {
                $item = $this->item($line->sku);
                $price = $this->price($item);
                $stock = $this->available($company, $line->sku);
                if ($price === null || $stock < (int) $line->quantity) {
                    throw new RuntimeException("#{$line->sku}: only {$stock} available now. Please change the quantity.");
                }
                $line->unit_price = $price;
                $line->tax_percent = (float) ($item['VATPER'] ?? $line->tax_percent);
                self::priceLine($line);
                $line->save();
            }
            $this->recalculate($order);

            $year = now()->year;
            $last = Order::query()->where('order_number', 'like', "ORD-$year-%")->lockForUpdate()->max('order_number');
            $next = $last ? ((int) substr($last, -5)) + 1 : 1;

            $order->update([
                'order_number' => sprintf('ORD-%d-%05d', $year, $next),
                'order_status' => 'pending',
                'payment_status' => 'unpaid',
                'order_date' => now(),
                'payment_method' => $data['payment_method'] ?? null,
                'shipping_city' => $data['shipping_city'] ?? null,
                'shipping_address' => $data['shipping_address'] ?? null,
                'shipping_complete_address' => $data['shipping_complete_address'] ?? null,
                'customer_notes' => $data['customer_notes'] ?? null,
            ]);

            return $order->refresh();
        });
    }

    /** line subtotal = qty x price; VAT on the line; line total = subtotal - discount + VAT */
    private static function priceLine(OrderItem $line): void
    {
        $line->line_subtotal = round((float) $line->quantity * (float) $line->unit_price, 2);
        $line->discount_amount = round($line->line_subtotal * (float) $line->discount_percent / 100, 2);
        $net = $line->line_subtotal - $line->discount_amount;
        $line->tax_amount = round($net * (float) $line->tax_percent / 100, 2);
        $line->line_total = round($net + $line->tax_amount, 2);
    }
}
