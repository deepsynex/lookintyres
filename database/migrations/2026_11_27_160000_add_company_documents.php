<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Uploaded certificates for the TRN, VAT number and trade license (file paths on the private disk,
 * storage/app/private/company-documents).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->string('trn_document')->nullable()->after('trn');
            $table->string('vat_document')->nullable()->after('vat_number');
            $table->string('trade_license_document')->nullable()->after('trade_license_expiry');
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn(['trn_document', 'vat_document', 'trade_license_document']);
        });
    }
};
