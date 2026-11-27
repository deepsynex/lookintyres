<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Stock locations (STKLOC of the stock file) a company may see. Empty / null = all locations.
 * Only the codes are stored (company setting), never stock data.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->json('allowed_locations')->nullable()->after('allow_self_regenerate_key')
                ->comment('STKLOC codes this company sees; null = all');
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn('allowed_locations');
        });
    }
};
