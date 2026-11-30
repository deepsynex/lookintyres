<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * hdweb_enquiry: website enquiries (Contact Us form and other forms via form_type), exactly as the
 * given CREATE TABLE. status: 0 = new.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hdweb_enquiry', function (Blueprint $table) {
            $table->engine('InnoDB');
            $table->charset('utf8mb3');
            $table->collation('utf8mb3_general_ci');
            $table->comment('Hdweb Enquiry Table');

            $table->increments('enquiry_id');
            $table->string('name', 255)->nullable()->comment('Name');
            $table->string('email', 255)->nullable()->comment('Email');
            $table->string('number', 255)->nullable()->comment('Number');
            $table->string('enquiry_for', 255)->nullable()->comment('Enquiry For');
            $table->mediumText('message')->nullable()->comment('Message');
            $table->integer('status')->default(0)->comment('Status');
            $table->timestamp('created_at')->useCurrent()->comment('Created At');
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate()->comment('Updated At');
            $table->string('form_type', 50)->nullable()->comment('Form Type');
            $table->string('model', 50)->nullable()->comment('model');
            $table->string('make', 50)->nullable()->comment('Make');
            $table->string('year', 50)->nullable()->comment('Year');
            $table->string('spec', 50)->nullable()->comment('Spec');
            $table->string('current_insurance', 50)->nullable()->comment('Current Insurance');
            $table->string('vehicle', 255)->nullable()->comment('Vehicle');
            $table->string('tyre_size', 255)->nullable()->comment('Tyre Size');
            $table->string('city', 255)->nullable()->comment('City');

            $table->index('email', 'idx_hdweb_email');
            $table->index('status', 'idx_hdweb_status');
            $table->index('created_at', 'idx_hdweb_created_at');
            $table->index('form_type', 'idx_hdweb_form_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hdweb_enquiry');
    }
};
