<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * carts.stores: the stores a cart line's quantity is held at, e.g. {"001": 4, "002": 1}
 * (App\Support\ReservedStock). Written when the line is added or its quantity changes; lines
 * without it hold their quantity from the stores in natural order.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('carts', 'stores')) {
            Schema::table('carts', function (Blueprint $table) {
                $table->json('stores')->nullable()->after('quantity');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('carts', 'stores')) {
            Schema::table('carts', function (Blueprint $table) {
                $table->dropColumn('stores');
            });
        }
    }
};
