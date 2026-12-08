<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Which product price a portal user sees and orders at: SPRICE, SPRICE1, CPRICE or CPRICE1
 * (chosen by the admin, Company → Portal users). Default SPRICE1.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('company_users', function (Blueprint $table) {
            $table->string('price_field', 20)->default('SPRICE1')->after('store_max_qty')
                ->comment('product price shown in the portal: SPRICE | SPRICE1 | CPRICE | CPRICE1');
        });
    }

    public function down(): void
    {
        Schema::table('company_users', function (Blueprint $table) {
            $table->dropColumn('price_field');
        });
    }
};
