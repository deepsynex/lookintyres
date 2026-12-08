<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Field access per company, set apart for the API and the customer portal (Company → Field access):
 * api_fields = product file keys the API returns (["ITCODE","ITDESC",...]); shop_columns = Shop
 * columns its portal users see (["ITCODE","unit_price",...]). Empty = everything (as before).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->json('api_fields')->nullable()->after('api_enabled')
                ->comment('product file keys the API returns; empty = all');
            $table->json('shop_columns')->nullable()->after('api_fields')
                ->comment('Shop columns the portal users see; empty = all');
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn(['api_fields', 'shop_columns']);
        });
    }
};
