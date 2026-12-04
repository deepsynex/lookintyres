<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Stores: the stock location code used in the feed (STKLOC, e.g. "001") and the store's name.
 * stocks.location_id points at the store. New codes are added by the feed copy (name empty until
 * an admin fills it in: Admin → Feed → Locations).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique(); // STKLOC as in the feed
            $table->string('name', 100)->nullable();
            $table->timestamps();
        });

        Schema::table('stocks', function (Blueprint $table) {
            $table->foreignId('location_id')->nullable()->after('location')->constrained('locations')->nullOnDelete();
        });

        // stores already in the stock copy
        $now = now();
        $codes = DB::table('stocks')->distinct()->orderBy('location')->pluck('location');
        DB::table('locations')->insertOrIgnore($codes->map(fn ($c) => ['code' => $c, 'created_at' => $now, 'updated_at' => $now])->all());
        foreach (DB::table('locations')->pluck('id', 'code') as $code => $id) {
            DB::table('stocks')->where('location', $code)->update(['location_id' => $id]);
        }
    }

    public function down(): void
    {
        Schema::table('stocks', function (Blueprint $table) {
            $table->dropConstrainedForeignId('location_id');
        });
        Schema::dropIfExists('locations');
    }
};
