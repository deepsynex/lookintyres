<?php

use App\Support\ReservedStock;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * order_items.stock_allocation is replaced by the stock_reservations table: its stores are copied
 * there first (ReservedStock::backfill), then the column is dropped.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('order_items', 'stock_allocation')) {
            ReservedStock::backfill();
            Schema::table('order_items', fn (Blueprint $table) => $table->dropColumn('stock_allocation'));
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('order_items', 'stock_allocation')) {
            Schema::table('order_items', fn (Blueprint $table) => $table->text('stock_allocation')->nullable()->after('warehouse_id'));
        }
    }
};
