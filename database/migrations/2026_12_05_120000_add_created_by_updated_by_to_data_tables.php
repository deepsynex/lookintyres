<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * created_by / updated_by on the data tables (App\Support\Actor): admin user id, -1 = automatic
 * (feed build, scheduler, command), null = customer / website visitor. Signed and without a
 * foreign key so -1 fits. companies, company_users and users already have them (HasAudit).
 *
 * Existing rows: feed tables and brands = -1 (all made automatically), feed builds = whoever
 * pressed Rebuild (else -1), settings = the admin who last saved them; orders, carts and
 * enquiries stay empty (made by customers / visitors).
 */
return new class extends Migration
{
    private const TABLES = ['brands', 'locations', 'products', 'stocks', 'orders', 'order_items', 'carts', 'hdweb_enquiry', 'feed_builds', 'settings'];

    public function up(): void
    {
        // settings.updated_by was a foreign key to users: make it a plain signed column like the rest
        if (Schema::hasColumn('settings', 'updated_by')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->dropForeign(['updated_by']);
            });
            Schema::table('settings', function (Blueprint $table) {
                $table->bigInteger('updated_by')->nullable()->change();
            });
        }

        foreach (self::TABLES as $name) {
            if (! Schema::hasTable($name)) {
                continue;
            }
            Schema::table($name, function (Blueprint $table) use ($name) {
                if (! Schema::hasColumn($name, 'created_by')) {
                    $table->bigInteger('created_by')->nullable();
                }
                if (! Schema::hasColumn($name, 'updated_by')) {
                    $table->bigInteger('updated_by')->nullable();
                }
            });
        }

        foreach (['brands', 'locations', 'products', 'stocks'] as $name) {
            DB::table($name)->update(['created_by' => -1, 'updated_by' => -1]);
        }
        DB::table('feed_builds')->update(['created_by' => DB::raw('COALESCE(triggered_by, -1)'), 'updated_by' => DB::raw('COALESCE(triggered_by, -1)')]);
        DB::table('settings')->update(['created_by' => DB::raw('updated_by')]);
    }

    public function down(): void
    {
        foreach (self::TABLES as $name) {
            Schema::table($name, function (Blueprint $table) use ($name) {
                $table->dropColumn($name === 'settings' ? ['created_by'] : ['created_by', 'updated_by']);
            });
        }
        Schema::table('settings', function (Blueprint $table) {
            $table->unsignedBigInteger('updated_by')->nullable()->change();
        });
        DB::table('settings')->whereNotIn('updated_by', DB::table('users')->select('id'))->update(['updated_by' => null]);
        Schema::table('settings', function (Blueprint $table) {
            $table->foreign('updated_by')->references('id')->on('users')->nullOnDelete();
        });
    }
};
