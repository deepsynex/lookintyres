<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Which portal user placed the order (admin Orders page: "Account information").
 * Not in the original xlsx field list; nullable, so older orders simply show "—".
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('company_user_id')->nullable()->index()->after('customer_id')
                ->comment('company_users.id of the portal user who placed the order');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('company_user_id');
        });
    }
};
