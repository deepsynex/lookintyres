<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * order_items.stock_allocation: the stores an order line's quantity was taken from, e.g.
 * {"001": 25, "002": 5}. While the order is open the quantity is held there (App\Support\ReservedStock).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('order_items') && ! Schema::hasColumn('order_items', 'stock_allocation')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->text('stock_allocation')->nullable()->after('warehouse_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('order_items', 'stock_allocation')) {
            Schema::table('order_items', fn (Blueprint $table) => $table->dropColumn('stock_allocation'));
        }
    }
};
