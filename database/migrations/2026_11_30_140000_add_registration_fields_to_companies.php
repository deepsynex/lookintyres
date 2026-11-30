<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Self-registration from the website's Login / Register page: the seller type the customer picked,
 * and when they registered (set = registered themselves; inactive until an admin approves it).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->string('seller_type', 20)->nullable()->after('emirate')->comment('private | business (website registration)');
            $table->timestamp('registered_at')->nullable()->after('seller_type')->comment('self-registered on the website (pending until approved)');
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn(['seller_type', 'registered_at']);
        });
    }
};
