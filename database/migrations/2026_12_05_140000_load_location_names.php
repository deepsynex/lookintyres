<?php

use Database\Seeders\LocationSeeder;
use Illuminate\Database\Migrations\Migration;

/** Store names from database/data/locations.csv (ERP location list: 16 stores, code + name). */
return new class extends Migration
{
    public function up(): void
    {
        (new LocationSeeder)->run();
    }

    public function down(): void
    {
        // names are data: kept
    }
};
