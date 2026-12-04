<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Enable / disable a brand or a store (Admin → Feed → Brands / Locations). Disabled = hidden from
 * customers in the Shop and the cart; the API and the database copy are not affected.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['brands', 'locations'] as $name) {
            if (! Schema::hasColumn($name, 'is_active')) {
                Schema::table($name, function (Blueprint $table) {
                    $table->boolean('is_active')->default(true)->after('name');
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['brands', 'locations'] as $name) {
            Schema::table($name, fn (Blueprint $table) => $table->dropColumn('is_active'));
        }
    }
};
