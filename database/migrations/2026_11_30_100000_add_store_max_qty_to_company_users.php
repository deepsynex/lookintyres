<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Per-store "max qty" for a portal user: {"001": 100, "004": 20}. In the portal the user sees and
 * can order at most this many of an item from that store (more shows as "100+"). A store without
 * a value uses the default (100). Only the numbers are stored, never stock data.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('company_users', function (Blueprint $table) {
            $table->json('store_max_qty')->nullable()->after('allowed_locations')
                ->comment('max qty shown per store (STKLOC => number); missing = default 100');
        });
    }

    public function down(): void
    {
        Schema::table('company_users', function (Blueprint $table) {
            $table->dropColumn('store_max_qty');
        });
    }
};
