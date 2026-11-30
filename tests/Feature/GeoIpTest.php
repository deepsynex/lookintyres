<?php

/*
| IP geolocation for the API logs: DB-IP Lite downloaded by geoip:update (no account needed),
| lookups on this server, past calls filled in by geoip:backfill, DB-IP credit on the logs page.
| The real-database tests use storage/app/private/geoip/asn.mmdb when it is there (skipped otherwise).
*/

use App\Logging\ApiRequestLogger;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    $this->dir = storage_path('app/private/geoip-test');
    File::deleteDirectory($this->dir);
    File::ensureDirectoryExists($this->dir);
    config(['api.geoip_database' => "$this->dir/city.mmdb", 'api.geoip_asn_database' => "$this->dir/asn.mmdb",
        'services.maxmind.account_id' => null, 'services.maxmind.license_key' => null]);
    $this->realAsn = storage_path('app/private/geoip/asn.mmdb');
});

afterEach(fn () => File::deleteDirectory($this->dir));

it('downloads DB-IP Lite without an account, falling back to last month when this month is not out yet', function () {
    if (! is_file($this->realAsn)) {
        $this->markTestSkipped('needs a real DB-IP file at storage/app/private/geoip/asn.mmdb');
    }
    $gz = gzencode(file_get_contents($this->realAsn), 1);
    $this->travelTo(now()->setDate(2026, 12, 1));
    Http::fake([
        'download.db-ip.com/free/dbip-*-lite-2026-12.mmdb.gz' => Http::response('Not Found', 404),
        'download.db-ip.com/free/dbip-*-lite-2026-11.mmdb.gz' => fn () => Http::response($gz),
    ]);

    $this->artisan('geoip:update')->expectsOutputToContain('DB-IP asn lite 2026-11 installed')->assertSuccessful();

    expect(file_exists("$this->dir/asn.mmdb"))->toBeTrue()
        ->and(ApiRequestLogger::geoSource())->toBe('DB-IP');
    Http::assertSent(fn ($r) => str_contains($r->url(), 'dbip-city-lite-2026-12'));
    Http::assertSent(fn ($r) => str_contains($r->url(), 'dbip-asn-lite-2026-11'));
    Http::assertNotSent(fn ($r) => $r->hasHeader('Authorization')); // no account / key
});

it('keeps the current database when a download is broken', function () {
    file_put_contents("$this->dir/city.mmdb", 'current database');
    Http::fake(['download.db-ip.com/*' => fn () => Http::response(gzencode('this is not a database'))]);

    $this->artisan('geoip:update')->expectsOutputToContain('invalid database file')->assertFailed();

    expect(file_get_contents("$this->dir/city.mmdb"))->toBe('current database')
        ->and(glob("$this->dir/*.new"))->toBe([]);
});

it('uses MaxMind instead when its keys are set', function () {
    config(['services.maxmind.account_id' => '123', 'services.maxmind.license_key' => 'k']);
    Http::fake(['download.maxmind.com/*' => Http::response('denied', 401)]);

    $this->artisan('geoip:update')->assertFailed();
    Http::assertSent(fn ($r) => str_contains($r->url(), 'download.maxmind.com'));
    Http::assertNotSent(fn ($r) => str_contains($r->url(), 'db-ip.com'));
});

it('fills in the location of past API calls and credits DB-IP on the admin logs page', function () {
    if (! is_file($this->realAsn)) {
        $this->markTestSkipped('needs a real DB-IP file at storage/app/private/geoip/asn.mmdb');
    }
    copy($this->realAsn, "$this->dir/asn.mmdb");
    seedApp();
    [$company] = companyWithKey();
    foreach (['8.8.8.8', '8.8.8.8', '127.0.0.1'] as $ip) {
        DB::table('api_request_logs')->insert(['request_id' => uniqid(), 'company_id' => $company->id, 'method' => 'GET', 'endpoint' => 'me',
            'path' => 'api/v1/me', 'status_code' => 200, 'response_time_ms' => 5, 'ip' => $ip, 'created_at' => now()]);
    }

    $this->artisan('geoip:backfill')->expectsOutputToContain('1 of 2 IP addresses located; 2 logged calls filled in.')->assertSuccessful();

    expect(DB::table('api_request_logs')->where('ip', '8.8.8.8')->pluck('isp')->unique()->all())->toBe(['Google LLC'])
        ->and(DB::table('api_request_logs')->where('ip', '127.0.0.1')->value('asn'))->toBeNull();

    \Filament\Facades\Filament::setCurrentPanel(\Filament\Facades\Filament::getPanel('admin'));
    \Livewire\Livewire::actingAs(superAdmin())->test(\App\Filament\Resources\ApiRequestLogs\Pages\ListApiRequestLogs::class)
        ->assertSee('IP geolocation by')->assertSee('https://db-ip.com', false)->assertSee('Google LLC');
});

it('refuses to backfill without a database', function () {
    $this->artisan('geoip:backfill')->expectsOutputToContain('Run geoip:update first')->assertFailed();
});
