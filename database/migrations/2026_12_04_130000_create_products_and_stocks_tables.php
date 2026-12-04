<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Database copy of the item feed (ITMAST.json → products, ITSTK.json → stocks), refreshed after every
 * successful feed build (App\Feed\FeedDatabaseSync). The API and the Shop still read the snapshot;
 * these tables hold the same data for reports, joins and other tools.
 *
 * Main fields are real columns; `data` holds the whole row exactly as in the file.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();             // ITCODE
            $table->string('description')->nullable();        // ITDESC
            $table->string('brand_code', 20)->nullable()->index(); // ITBRND (full name: brands table)
            $table->string('item_group', 50)->nullable()->index(); // ITGRP
            $table->string('category', 50)->nullable();       // ITCATE
            $table->string('origin', 100)->nullable();        // ITORIGIN
            $table->string('size', 20)->nullable();           // ITSIZE
            $table->string('year', 20)->nullable();           // ITSCAT
            $table->string('unit', 20)->nullable();           // ITUNIT
            $table->decimal('wprice', 14, 3)->nullable();     // WPRICE
            $table->decimal('sprice', 14, 3)->nullable();     // SPRICE
            $table->decimal('sprice1', 14, 3)->nullable();    // SPRICE1
            $table->decimal('cprice', 14, 3)->nullable();     // CPRICE
            $table->decimal('cprice1', 14, 3)->nullable();    // CPRICE1
            $table->decimal('fitting_price', 14, 3)->nullable(); // FITTPRICE
            $table->decimal('vat_percent', 6, 2)->nullable(); // VATPER
            $table->decimal('stock_total', 14, 3)->default(0); // sum over the stock file (what the API shows)
            $table->longText('data');                         // JSON: the row exactly as in ITMAST.json (text keeps the key order; MySQL JSON would sort it)
            $table->string('snapshot_id', 40)->nullable();    // feed snapshot this row came from
            $table->timestamp('synced_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->string('product_code', 50);               // ITCODE
            $table->string('location', 20)->index();          // STKLOC
            $table->string('batch_no', 50)->nullable();       // BATCHNO
            $table->decimal('quantity', 14, 3)->nullable();   // STOCK
            $table->boolean('orphan')->default(false);        // stock for a code that is not in the product file
            $table->longText('data');                         // JSON: the row exactly as in ITSTK.json
            $table->string('snapshot_id', 40)->nullable();
            $table->timestamp('synced_at')->nullable();
            $table->index(['product_code', 'location']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stocks');
        Schema::dropIfExists('products');
    }
};
