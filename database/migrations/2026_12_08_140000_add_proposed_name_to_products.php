<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Proposed product name, typed by an admin (Feed → Products → Edit). Kept when the feed updates
 * the row. Shown as PROPOSED_NAME (admin products, Shop, API) and used as the order line name.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('proposed_name', 255)->nullable()->after('description')
                ->comment('proposed product name typed by an admin; kept by the feed sync');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('proposed_name');
        });
    }
};
