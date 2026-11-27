<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Shopping cart in its own table: one row per item per customer (company). "Place order" copies the
 * rows into orders / order_items and empties the cart. Carts that were kept as orders with status
 * "cart" are moved here.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('companies')->cascadeOnDelete();   // the customer (company)
            $table->foreignId('company_user_id')->nullable()->constrained('company_users')->nullOnDelete(); // who added it
            $table->string('sku', 100);                                   // item code (ITCODE)
            $table->string('product_name', 255)->nullable();               // name when added
            $table->text('product_description')->nullable();
            $table->decimal('quantity', 12, 2)->default(1);
            $table->decimal('unit_price', 12, 2)->default(0);             // CPRICE1 when added (refreshed at checkout)
            $table->decimal('tax_percent', 5, 2)->default(0);             // VATPER
            $table->timestamps();
            $table->unique(['customer_id', 'sku']);
        });

        // move carts kept in orders (order_status = cart) into the new table
        foreach (DB::table('orders')->where('order_status', 'cart')->get() as $order) {
            foreach (DB::table('order_items')->where('order_id', $order->id)->get() as $item) {
                if (! DB::table('companies')->where('id', $order->customer_id)->exists()) {
                    continue;
                }
                DB::table('carts')->updateOrInsert(
                    ['customer_id' => $order->customer_id, 'sku' => $item->sku],
                    ['product_name' => $item->product_name, 'product_description' => $item->product_description, 'quantity' => $item->quantity,
                        'unit_price' => $item->unit_price, 'tax_percent' => $item->tax_percent, 'created_at' => $item->created_at, 'updated_at' => now()],
                );
            }
            DB::table('orders')->where('id', $order->id)->delete(); // its order_items cascade
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
