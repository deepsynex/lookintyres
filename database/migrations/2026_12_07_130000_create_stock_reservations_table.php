<?php

use App\Support\ReservedStock;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * stock_reservations: one row per store an order line's quantity is held at. "held" while the order
 * is pending / confirmed / processing and the line is active; "released" once the order is completed
 * or cancelled (or the line is). Rows are made for the orders already open (App\Support\ReservedStock).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('stock_reservations')) {
            Schema::create('stock_reservations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
                $table->foreignId('order_item_id')->constrained('order_items')->cascadeOnDelete();
                $table->string('product_code', 100)->index();          // ITCODE = order_items.sku = stocks.product_code
                $table->string('location', 20)->index();                // store code (STKLOC), e.g. 001
                $table->foreignId('location_id')->nullable()->constrained('locations')->nullOnDelete();
                $table->decimal('quantity', 12, 2)->default(0);
                $table->string('status', 20)->default('held')->index(); // held, released
                $table->dateTime('released_at')->nullable();
                $table->string('release_reason', 30)->nullable();       // completed, cancelled, line cancelled, line fulfilled
                $table->bigInteger('created_by')->nullable();           // admin id / -1 automatic / null customer
                $table->bigInteger('updated_by')->nullable();
                $table->timestamps();
                $table->index(['product_code', 'status']);
            });
        }
        ReservedStock::backfill();
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_reservations');
    }
};
