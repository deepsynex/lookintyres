<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * products.overrides: the fields an admin changed in Feed → Products → Edit, e.g. {"SPRICE1": 420,
 * "ITBRND": "MIC"}. Laid over the file row by every feed copy (FeedDatabaseSync), so the edit stays
 * when the feed updates; the API lays them over its rows too. Item code and description are not editable.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('products', 'overrides')) {
            Schema::table('products', function (Blueprint $table) {
                $table->longText('overrides')->nullable()->after('data'); // JSON text, like `data`
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('products', 'overrides')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('overrides');
            });
        }
    }
};
