<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Customer "Edit My Profile": first / last name and WhatsApp number on the portal user;
 * TRN, trade license number + expiry and emirate on the company.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('company_users', function (Blueprint $table) {
            $table->string('first_name', 100)->nullable()->after('name');
            $table->string('last_name', 100)->nullable()->after('first_name');
            $table->string('whatsapp', 30)->nullable()->after('phone')->comment('Order details are sent to this number');
        });

        Schema::table('companies', function (Blueprint $table) {
            $table->string('trn', 30)->nullable()->after('company_code')->comment('Tax registration number');
            $table->string('trade_license_number', 50)->nullable()->after('trn');
            $table->date('trade_license_expiry')->nullable()->after('trade_license_number');
            $table->string('emirate', 30)->nullable()->after('city');
        });

        // existing users: split "name" into first / last name
        DB::table('company_users')->whereNull('first_name')->orderBy('id')->each(function ($u) {
            $parts = preg_split('/\s+/', trim((string) $u->name), 2);
            DB::table('company_users')->where('id', $u->id)->update(['first_name' => $parts[0] ?? null, 'last_name' => $parts[1] ?? null]);
        });
    }

    public function down(): void
    {
        Schema::table('company_users', function (Blueprint $table) {
            $table->dropColumn(['first_name', 'last_name', 'whatsapp']);
        });
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn(['trn', 'trade_license_number', 'trade_license_expiry', 'emirate']);
        });
    }
};
