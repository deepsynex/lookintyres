<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Login tokens of the mobile app (/api/app/v1): one row per signed-in device of a customer portal
 * user. Only the SHA-256 of the token is stored; the app sends the token as "Authorization: Bearer".
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_user_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_user_id')->constrained('company_users')->cascadeOnDelete();
            $table->string('device_name', 100)->nullable(); // e.g. "Pixel 8", sent by the app at login
            $table->string('token_hash', 64)->unique();
            $table->timestamp('last_used_at')->nullable();
            $table->string('last_used_ip', 45)->nullable();
            $table->timestamp('expires_at')->nullable(); // null = until logout
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_user_tokens');
    }
};
