<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * orders + order_items, exactly as in "Lookin-Orders_and_Order_Items_Table_Fields.xlsx".
 *
 * Foreign keys: order_items.order_id -> orders.id is enforced. customer_id (customers.id),
 * product_id (products.id) and warehouse_id (warehouses.id) point to tables that do not exist in
 * this project yet (customers = companies / company_users, products = the JSON feed, warehouses =
 * STKLOC codes), so they are indexed BIGINT columns without a database constraint for now.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();                                             // BIGINT PK, auto-increment
            $table->string('order_number', 50)->unique();             // e.g. ORD-2026-00001
            $table->unsignedBigInteger('customer_id')->index();       // FK -> customers.id
            $table->dateTime('order_date')->nullable();               // order creation date and time
            $table->string('order_status', 30)->default('cart')->index();     // cart, pending, confirmed, processing, completed, cancelled
            $table->string('payment_status', 30)->default('unpaid')->index(); // unpaid, pending, paid, refunded
            $table->string('payment_method', 50)->nullable();         // card, cash, bank_transfer, ...
            $table->string('currency', 10)->default('AED');
            $table->decimal('subtotal', 12, 2)->default(0);           // before discount and tax
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('tax_amount', 12, 2)->default(0);         // VAT
            $table->decimal('shipping_amount', 12, 2)->default(0);
            $table->decimal('grand_total', 12, 2)->default(0);        // final payable amount
            $table->text('shipping_address')->nullable();
            $table->string('shipping_city', 50)->nullable();          // saved with the order (historical address)
            $table->text('shipping_complete_address')->nullable();
            $table->text('customer_notes')->nullable();
            $table->text('internal_notes')->nullable();
            $table->dateTime('created_at')->nullable();
            $table->dateTime('updated_at')->nullable();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();                                             // BIGINT PK, auto-increment
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete(); // FK -> orders.id
            $table->unsignedBigInteger('product_id')->nullable()->index();   // FK -> products.id
            $table->string('sku', 100)->nullable()->index();          // product SKU snapshot
            $table->string('product_name', 255)->nullable();          // name at order time
            $table->text('product_description')->nullable();
            $table->decimal('quantity', 12, 2)->default(0);
            $table->decimal('unit_price', 12, 2)->default(0);         // selling price at order time
            $table->decimal('discount_percent', 5, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('tax_percent', 5, 2)->default(0);         // e.g. 5.00
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('line_subtotal', 12, 2)->default(0);      // quantity x unit price, before discount and tax
            $table->decimal('line_total', 12, 2)->default(0);         // after discount and tax
            $table->unsignedBigInteger('warehouse_id')->nullable()->index(); // FK -> warehouses.id
            $table->string('item_status', 30)->default('active')->index();   // active, cancelled, fulfilled
            $table->dateTime('created_at')->nullable();
            $table->dateTime('updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
