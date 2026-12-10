<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Stock locations, max qty per store and the price shown move from each portal user to the company
 * (Company → Edit → Shop): every user of a company sees the same. Each company takes the settings of
 * its owner, else of its first user that has any (companies.allowed_locations, left over from before
 * the per-user setting, is overwritten). The company_users columns stay, unused, so this can be rolled back.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            if (! Schema::hasColumn('companies', 'allowed_locations')) {
                $table->json('allowed_locations')->nullable();
            }
            if (! Schema::hasColumn('companies', 'store_max_qty')) {
                $table->json('store_max_qty')->nullable();
            }
            if (! Schema::hasColumn('companies', 'price_field')) {
                $table->string('price_field', 10)->nullable();
            }
        });

        $userCols = array_values(array_filter(['allowed_locations', 'store_max_qty', 'price_field'], fn ($c) => Schema::hasColumn('company_users', $c)));
        foreach (DB::table('companies')->pluck('id') as $id) {
            $users = DB::table('company_users')->where('company_id', $id)->whereNull('deleted_at')
                ->orderByRaw("CASE WHEN role = 'owner' THEN 0 ELSE 1 END")->orderBy('id')->get(array_merge(['id'], $userCols));
            $from = $users->first(fn ($u) => collect($userCols)->contains(fn ($c) => filled($u->{$c}) && $u->{$c} !== '[]' && $u->{$c} !== 'null'));
            DB::table('companies')->where('id', $id)->update([
                'allowed_locations' => $from->allowed_locations ?? null,
                'store_max_qty' => $from->store_max_qty ?? null,
                'price_field' => $from->price_field ?? null,
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn(['store_max_qty', 'price_field']); // allowed_locations was there before
        });
    }
};
