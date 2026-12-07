<?php

/* orders + order_items, as in Lookin-Orders_and_Order_Items_Table_Fields.xlsx. */

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Schema;

it('creates the orders and order_items tables with every field from the sheet', function () {
    expect(Schema::getColumnListing('orders'))->toEqualCanonicalizing([
        'id', 'order_number', 'customer_id', 'company_user_id' /* who placed it, added later */, 'order_date', 'order_status', 'payment_status', 'payment_method', 'currency',
        'subtotal', 'discount_amount', 'tax_amount', 'shipping_amount', 'grand_total', 'shipping_address', 'shipping_city',
        'shipping_complete_address', 'customer_notes', 'internal_notes', 'created_at', 'updated_at',
        // checkout "Delivery Details", added later
        'delivery_first_name', 'delivery_last_name', 'delivery_company', 'delivery_mobile', 'delivery_email',
        'created_by', 'updated_by', // admin id / -1 automatic / null customer, added later
    ])->and(Schema::getColumnListing('order_items'))->toEqualCanonicalizing([
        'id', 'order_id', 'product_id', 'sku', 'product_name', 'product_description', 'quantity', 'unit_price',
        'discount_percent', 'discount_amount', 'tax_percent', 'tax_amount', 'line_subtotal', 'line_total',
        'warehouse_id', 'item_status', 'created_at', 'updated_at', 'created_by', 'updated_by',
        'stock_allocation', // stores an open order holds its quantity at (ReservedStock), added later
    ]);
});

it('saves an order with items and deletes the items with the order', function () {
    $order = Order::query()->create(['order_number' => 'ORD-2026-00001', 'customer_id' => 1, 'order_date' => now(), 'grand_total' => 798]);
    $order->items()->create(['sku' => '4908', 'product_name' => 'BR 245/60R18', 'quantity' => 2, 'unit_price' => 380, 'tax_percent' => 5, 'line_subtotal' => 760, 'line_total' => 798]);

    $fresh = Order::query()->with('items')->first();
    expect($fresh->order_status)->toBe('cart')->and($fresh->payment_status)->toBe('unpaid')->and($fresh->currency)->toBe('AED')
        ->and($fresh->items)->toHaveCount(1)->and($fresh->items[0]->line_total)->toBe('798.00');

    $order->delete();
    expect(OrderItem::query()->count())->toBe(0);
});
