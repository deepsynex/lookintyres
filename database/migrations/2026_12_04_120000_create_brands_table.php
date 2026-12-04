<?php

use Database\Seeders\BrandSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Brands: the brand code used in the feed (ITBRND, e.g. "BR") and its full name ("BRIDGESTONE").
 * Filled from database/data/brands.json (BRAND_DIRECT list) when the table is created.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique(); // as in the feed (ITBRND)
            $table->string('name', 100);
            $table->timestamps();
        });

        (new BrandSeeder)->run();
    }

    public function down(): void
    {
        Schema::dropIfExists('brands');
    }
};
