<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * "API access" switch per company. Off: the API refuses the company's key and the portal hides every
 * API page (key, IP whitelist, fields, usage & logs, docs, usage widgets). New companies start off;
 * companies that exist today keep their API access, so live API clients are not cut off.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->boolean('api_enabled')->default(false)->after('is_active');
        });
        DB::table('companies')->update(['api_enabled' => true]);
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn('api_enabled');
        });
    }
};
