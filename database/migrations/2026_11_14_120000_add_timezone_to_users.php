<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Per-user display time zone (admin users and portal users). Null = app default (config app.timezone). */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['users', 'company_users'] as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->string('timezone', 64)->nullable()->after('phone');
            });
        }
    }

    public function down(): void
    {
        foreach (['users', 'company_users'] as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->dropColumn('timezone'));
        }
    }
};
