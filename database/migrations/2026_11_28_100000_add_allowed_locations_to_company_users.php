<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Stock locations (STKLOC) a portal user may see, within the company's own locations.
 * Empty / null = every location of the company. Only the codes are stored, never stock data.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('company_users', function (Blueprint $table) {
            $table->json('allowed_locations')->nullable()->after('role')
                ->comment('STKLOC codes this user sees (within the company\'s); null = all of the company\'s');
        });
    }

    public function down(): void
    {
        Schema::table('company_users', function (Blueprint $table) {
            $table->dropColumn('allowed_locations');
        });
    }
};
