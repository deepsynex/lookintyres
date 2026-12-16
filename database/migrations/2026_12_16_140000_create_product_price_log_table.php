<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
| product_price_log: the history of each product's stock and prices. A row is added by the feed
| build (App\Feed\FeedDatabaseSync) whenever a product's stock or one of its prices changes, and when
| a product first appears; the row holds the values after the change. The table starts with one row
| per product (today's values), so the first change has something to be compared with.
*/
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_price_log', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id')->nullable()->index(); // products.id (kept when the product leaves the feed)
            $table->string('code', 50)->index();                           // ITCODE
            $table->decimal('stock', 14, 3)->default(0);                   // stock total (all stores)
            $table->decimal('wprice', 14, 3)->nullable();                  // WPRICE
            $table->decimal('sprice', 14, 3)->nullable();                  // SPRICE
            $table->decimal('sprice1', 14, 3)->nullable();                 // SPRICE1
            $table->decimal('cprice', 14, 3)->nullable();                  // CPRICE
            $table->decimal('cprice1', 14, 3)->nullable();                 // CPRICE1
            $table->timestamp('created_at')->nullable()->index();
        });

        if (Schema::hasTable('products')) {
            DB::statement('INSERT INTO product_price_log (product_id, code, stock, wprice, sprice, sprice1, cprice, cprice1, created_at)
                SELECT id, code, stock_total, wprice, sprice, sprice1, cprice, cprice1, ? FROM products', [now()->toDateTimeString()]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_price_log');
    }
};
