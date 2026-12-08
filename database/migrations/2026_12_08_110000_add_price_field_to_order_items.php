<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Which product price an order line was charged at (SPRICE, SPRICE1, CPRICE or CPRICE1): the
 * customer's chosen price, or SPRICE1 when that one was 0 / empty. Empty on older orders.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->string('price_field', 20)->nullable()->after('unit_price')
                ->comment('product price used: SPRICE | SPRICE1 | CPRICE | CPRICE1');
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('price_field');
        });
    }
};
