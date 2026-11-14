<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Admin + logging tables (PLAN §4). Item data (products/stock) is NOT stored
 * in MySQL: it is served from the JSON feed snapshot (§3).
 */
return new class extends Migration
{
    public function up(): void
    {
        // §5 – output fields, seeded from the JSON keys.
        Schema::create('api_fields', function (Blueprint $table) {
            $table->id();
            $table->string('json_key', 50)->nullable()->comment('Key in the feed JSON; null for computed stock fields');
            $table->string('api_key', 50)->index()->comment('Output key sent to customers');
            $table->string('label', 100);
            $table->string('type', 20)->default('string'); // string | number | list
            $table->string('group', 20)->default('Basic');  // Basic | Size | Price | Cost | Stock
            $table->boolean('is_sensitive')->default(false);
            $table->boolean('is_default')->default(true);
            $table->boolean('filterable')->default(true);
            $table->boolean('sortable')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->string('description')->nullable();
            $table->auditColumns();
        });

        Schema::create('field_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('code', 50)->index();
            $table->string('description')->nullable();
            $table->auditColumns();
        });

        Schema::create('field_profile_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('field_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('api_field_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['field_profile_id', 'api_field_id']);
        });

        // §4.2 – customer accounts.
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('company_code', 50)->index();
            $table->string('website')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('address_line1')->nullable();
            $table->string('address_line2')->nullable();
            $table->string('city', 100)->nullable()->index();
            $table->string('state', 100)->nullable()->comment('Emirate / state');
            $table->string('country', 2)->nullable()->index();
            $table->string('po_box', 30)->nullable();
            $table->string('contact_person_name')->nullable();
            $table->string('contact_person_phone', 30)->nullable();
            $table->string('contact_person_email')->nullable();

            $table->string('api_key_prefix', 8)->nullable()->index();
            $table->char('api_key_hash', 64)->nullable()->unique();
            $table->text('api_key_encrypted')->nullable();
            $table->timestamp('api_key_generated_at')->nullable();
            $table->timestamp('api_key_last_used_at')->nullable();
            $table->string('last_api_ip', 45)->nullable();

            $table->boolean('ip_restriction')->default(false);
            $table->text('allowed_ips')->nullable()->comment('Comma separated IPs / CIDR, IPv4 + IPv6');
            $table->boolean('allow_self_manage_ips')->default(true);
            $table->boolean('allow_self_regenerate_key')->default(true);

            $table->foreignId('field_profile_id')->nullable()->constrained()->nullOnDelete();
            $table->json('allowed_fields')->nullable()->comment('Per-company overrides {api_field_id: true|false}');

            $table->date('valid_from')->nullable();
            $table->date('valid_until')->nullable();
            $table->text('notes')->nullable();
            $table->auditColumns();
        });

        // §8.4 – customer portal logins.
        Schema::create('company_users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('email')->index();
            $table->string('phone', 30)->nullable();
            $table->string('password')->nullable();
            $table->string('role', 10)->default('member'); // owner | member
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('invited_at')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->string('last_login_ip', 45)->nullable();
            $table->rememberToken();
            $table->auditColumns();
        });

        Schema::create('company_password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // §7 – append-only request log, kept forever.
        Schema::create('api_request_logs', function (Blueprint $table) {
            $table->id();
            $table->uuid('request_id')->index();
            $table->foreignId('company_id')->nullable()->constrained()->nullOnDelete();
            $table->string('api_key_prefix', 8)->nullable();

            $table->string('method', 8);
            $table->string('endpoint', 60)->index()->comment('Route pattern, e.g. products.show');
            $table->string('path', 500);
            $table->json('query_params')->nullable();
            $table->json('filters_used')->nullable();
            $table->json('fields_returned')->nullable();

            $table->unsignedSmallInteger('status_code');
            $table->string('error_code', 40)->nullable()->index();
            $table->unsignedInteger('response_time_ms')->default(0);
            $table->unsignedInteger('rows_returned')->default(0);
            $table->unsignedBigInteger('response_bytes')->default(0);
            $table->string('snapshot_hash', 16)->nullable();

            $table->string('ip', 45)->nullable()->index();
            $table->string('x_forwarded_for', 255)->nullable();
            $table->boolean('ip_allowed')->default(true);
            $table->string('host', 100)->nullable();

            $table->char('country_code', 2)->nullable()->index();
            $table->string('country', 60)->nullable();
            $table->string('region', 60)->nullable();
            $table->string('city', 60)->nullable();
            $table->decimal('lat', 8, 5)->nullable();
            $table->decimal('lng', 8, 5)->nullable();
            $table->string('timezone', 40)->nullable();
            $table->unsignedInteger('asn')->nullable();
            $table->string('isp', 100)->nullable();

            $table->string('user_agent', 500)->nullable();
            $table->string('browser', 40)->nullable();
            $table->string('browser_version', 20)->nullable();
            $table->string('os', 40)->nullable();
            $table->string('os_version', 20)->nullable();
            $table->string('device_type', 20)->nullable();
            $table->string('device_brand', 40)->nullable();
            $table->boolean('is_bot')->default(false);
            $table->string('client_tool', 30)->nullable();

            $table->string('referer', 255)->nullable();
            $table->string('origin', 255)->nullable();
            $table->string('accept_language', 100)->nullable();

            $table->timestamp('created_at')->useCurrent();

            $table->index(['company_id', 'created_at']);
            $table->index(['status_code', 'created_at']);
            $table->index('created_at');
        });

        // Nightly roll-up so reports never scan the raw log.
        Schema::create('api_usage_daily', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->foreignId('company_id')->nullable()->constrained()->nullOnDelete();
            $table->string('endpoint', 60);
            $table->unsignedInteger('calls')->default(0);
            $table->unsignedInteger('errors')->default(0);
            $table->unsignedInteger('avg_ms')->default(0);
            $table->unsignedBigInteger('rows_returned')->default(0);
            $table->timestamp('created_at')->useCurrent();
            $table->unique(['date', 'company_id', 'endpoint']);
        });

        // §3.1 step 7 – build history (status only, no item data). Append-only.
        Schema::create('feed_builds', function (Blueprint $table) {
            $table->id();
            $table->string('status', 12)->index(); // built | skipped | rejected | failed | rolled_back
            $table->string('snapshot_id', 40)->nullable();
            $table->string('snapshot_hash', 16)->nullable();
            $table->string('product_file')->nullable();
            $table->unsignedBigInteger('product_size')->nullable();
            $table->timestamp('product_mtime')->nullable();
            $table->string('stock_file')->nullable();
            $table->unsignedBigInteger('stock_size')->nullable();
            $table->timestamp('stock_mtime')->nullable();
            $table->unsignedInteger('product_rows')->nullable();
            $table->unsignedInteger('stock_rows')->nullable();
            $table->unsignedInteger('skipped_rows')->nullable();
            $table->unsignedInteger('orphan_stock')->nullable();
            $table->unsignedInteger('build_ms')->nullable();
            $table->text('message')->nullable();
            $table->foreignId('triggered_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent()->index();
        });

        // Key/value settings editable in Admin → Settings.
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 80)->unique();
            $table->json('value')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Read badges for the portal "API Changelog" / admin "What's new".
        Schema::create('changelog_reads', function (Blueprint $table) {
            $table->id();
            $table->morphs('reader');
            $table->string('scope', 10); // api | admin
            $table->string('version', 20);
            $table->timestamp('created_at')->useCurrent();
            $table->unique(['reader_type', 'reader_id', 'scope']);
        });
    }

    public function down(): void
    {
        foreach (['changelog_reads', 'settings', 'feed_builds', 'api_usage_daily', 'api_request_logs',
            'company_password_reset_tokens', 'company_users', 'companies', 'field_profile_items',
            'field_profiles', 'api_fields'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
