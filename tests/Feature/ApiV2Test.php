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

it('filters v2 products by stock: in stock, a minimum / maximum, a range, per warehouse', function () {
    // stock: A1 4@001 + 6@002 = 10, A2 0@002, A4 none, A5 1@001 + 2@003 = 3 (A3 is 2014: never in v2)
    $codes = fn (string $q) => collect(api2('v2/products?per_page=100&'.$q, $this->key)->assertOk()->json('data'))->pluck('ITCODE')->sort()->values()->all();

    expect($codes('filter[in_stock]=1'))->toBe(['A1', 'A5'])
        ->and($codes('filter[stock][gte]=5'))->toBe(['A1'])
        ->and($codes('filter[stock][lte]=3'))->toContain('A5')->not->toContain('A1')
        ->and($codes('filter[stock]=1-5'))->toBe(['A5'])
        ->and($codes('filter[stock]=10'))->toBe(['A1'])
        ->and($codes('filter[warehouse]=002&filter[stock][gte]=6'))->toBe(['A1'])   // only store 002 counted
        ->and($codes('filter[warehouse]=001&filter[stock][gte]=6'))->toBe([]);

    api2('v2/products?filter[stock][gte]=abc', $this->key)->assertStatus(422)->assertJsonPath('error.message', "filter[stock] expects a number, got 'abc'.");
});

it('documents the stock filter on the v1 and v2 products endpoints', function () {
    $owner = \App\Models\CompanyUser::query()->create(['company_id' => $this->company->id, 'name' => 'Owner', 'email' => 'docs-owner@a.test', 'role' => 'owner', 'password' => 'Secret123!'])->refresh();
    $html = $this->actingAs($owner, 'company')->get('/docs')->assertOk()->getContent();
    foreach (['GETapi-v1-products', 'GETapi-v2-products'] as $id) {
        $start = strpos($html, 'id="form-'.$id.'"');
        $section = substr($html, $start, strpos($html, 'id="form-', $start + 10) - $start);
        expect($section)->toContain('name="filter[stock]"')->toContain('filter[stock][gte]=50');
    }
});
