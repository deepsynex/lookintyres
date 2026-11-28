<?php

use App\Models\ApiRequestLog;

/*
| API v2 = v1, but only products from 2015 onward (year = ITSCAT, "above 2014").
| Fixture years: A1 2026, A2 2015, A3 2014, A4 2016, A5 2020.
*/

beforeEach(function () {
    config(['api.output' => 'raw']);
    seedApp();
    useTestFeed();
    buildTestFeed();
    [$this->company, $this->key] = companyWithKey();
});

function api2(string $uri, string $key)
{
    return test()->withHeaders(['X-API-Key' => $key])->getJson('/api/'.ltrim($uri, '/'));
}

it('lists only products from 2015 onward in v2, every year in v1', function () {
    $codes = fn (string $uri) => collect(api2($uri, $this->key)->assertOk()->json('data'))->pluck('ITCODE')->sort()->values()->all();

    expect($codes('v2/products?per_page=100'))->toBe(['A1', 'A2', 'A4', 'A5'])
        ->and($codes('v1/products?per_page=100'))->toBe(['A1', 'A2', 'A3', 'A4', 'A5'])
        ->and($codes('v2/products?per_page=100&filter[year]=2016-2020'))->toBe(['A4', 'A5'])  // v1 filters still work
        ->and($codes('v2/products?per_page=100&filter[year]=2010-2014'))->toBe([]);
});

it('hides older products and their stock in v2 single-item and stock endpoints', function () {
    api2('v2/products/A3', $this->key)->assertNotFound();
    api2('v1/products/A3', $this->key)->assertOk();
    api2('v2/products/A2', $this->key)->assertOk()->assertJsonPath('data.ITCODE', 'A2');

    api2('v2/stock/A3', $this->key)->assertNotFound();
    $codes = collect(api2('v2/stock?per_page=1000', $this->key)->assertOk()->json('data'))->pluck('ITCODE')->unique()->values()->all();
    expect($codes)->not->toContain('A3')->not->toContain('ZZ9'); // older product + orphan stock row
});

it('serves a v2 full download with products from 2015 onward only', function () {
    $file = $this->withHeaders(['X-API-Key' => $this->key])->get('/api/v2/products/download')->assertOk()->baseResponse->getFile();
    $json = json_decode(gzdecode(file_get_contents($file->getPathname())), true);

    expect(collect($json['data'])->pluck('ITCODE')->sort()->values()->all())->toBe(['A1', 'A2', 'A4', 'A5']);
});

it('logs v2 calls with their own endpoint name and keeps the key, health and account endpoints', function () {
    api2('v2/products', 'kl_wrong')->assertStatus(401);
    api2('v2/health', $this->key)->assertOk();
    api2('v2/me', $this->key)->assertOk();
    api2('v2/products', $this->key)->assertOk();

    expect(ApiRequestLog::query()->latest('id')->value('endpoint'))->toBe('v2.products.index');
    api2('v2/nope', $this->key)->assertNotFound();
});
