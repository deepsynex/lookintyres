<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Checkout "Delivery Details": who receives the order. City, location, complete address and notes
 * already have columns (shipping_city, shipping_address, shipping_complete_address, customer_notes).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('delivery_first_name', 60)->nullable()->after('shipping_complete_address');
            $table->string('delivery_last_name', 60)->nullable()->after('delivery_first_name');
            $table->string('delivery_company', 150)->nullable()->after('delivery_last_name');
            $table->string('delivery_mobile', 30)->nullable()->after('delivery_company');
            $table->string('delivery_email', 120)->nullable()->after('delivery_mobile');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['delivery_first_name', 'delivery_last_name', 'delivery_company', 'delivery_mobile', 'delivery_email']);
        });
    }
};
