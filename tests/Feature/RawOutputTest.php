<?php

/*
| API_OUTPUT=raw: products and stock rows are returned exactly as in the JSON files
| (every key, original names, original values) while filters, search, sorting and paging still work.
*/

beforeEach(function () {
    config(['api.output' => 'raw']);
    seedApp();
    useTestFeed();
    buildTestFeed();
    [$this->company, $this->key] = companyWithKey(); // Retail profile: would normally hide costs
});

function rawApi(string $uri, string $key)
{
    return test()->withHeaders(['X-API-Key' => $key])->getJson('/api/v1/'.ltrim($uri, '/'));
}

/** The row as in the file, plus PROPOSED_NAME (typed in Products → Edit; null when none). */
function fixtureProduct(string $code): array
{
    $row = collect(json_decode(file_get_contents(base_path('tests/Fixtures/product.json')), true))->firstWhere('ITCODE', $code);
    return $row + ['PROPOSED_NAME' => null, 'BRAND_NAME' => \App\Models\Brand::nameFor($row['ITBRND'] ?? null)];
}

it('returns a product exactly as in the JSON file', function () {
    $item = rawApi('products/A1', $this->key)->assertOk()->json('data');

    expect($item)->toBe(fixtureProduct('A1')); // same keys, same order, same values — incl. WAVRG, RATE, PERC, STOCK — then PROPOSED_NAME
});

it('keeps empty strings as they are in the file', function () {
    $item = rawApi('products/A2', $this->key)->assertOk()->json('data');

    expect($item['WIDTH'])->toBe('')->and($item)->toBe(fixtureProduct('A2'));
});

it('lists raw products with filters, search, sort and paging still working', function () {
    $r = rawApi('products?filter[brand]=MIC,BR&sort=-price&per_page=1', $this->key)->assertOk();

    expect($r->json('data.0'))->toHaveKeys(['ITCODE', 'ITDESC', 'WEBPRICE', 'WAVRG', 'STOCK'])
        ->and($r->json('data.0'))->not->toHaveKey('item_code')
        ->and($r->json('meta.per_page'))->toBe(1)
        ->and($r->json('meta.total'))->toBeGreaterThan(1);

    $prices = collect(rawApi('products?filter[brand]=MIC,BR&sort=-price', $this->key)->json('data'))->pluck('WEBPRICE')->all();
    expect($prices)->toBe(collect($prices)->sortDesc()->values()->all());

    expect(rawApi('products?search=turanza', $this->key)->json('data.0.ITCODE'))->toBe('A2');
});

it('lets fields= pick JSON keys', function () {
    $item = rawApi('products/A1?fields=ITCODE,WEBPRICE', $this->key)->json('data');

    expect($item)->toBe(['ITCODE' => 'A1', 'WEBPRICE' => 520.0]);
});

it('returns stock rows exactly as in the stock file', function () {
    $rows = rawApi('stock/A1', $this->key)->assertOk()->json('data');
    expect($rows)->toBe([['ITCODE' => 'A1', 'STKLOC' => '001', 'STOCK' => 4], ['ITCODE' => 'A1', 'STKLOC' => '002', 'STOCK' => 6]]);

    expect(rawApi('stock?filter[warehouse]=003', $this->key)->json('data'))
        ->toContain(['ITCODE' => 'A3', 'STKLOC' => '003', 'STOCK' => -2]);
});

it('serves the full download with the raw rows', function () {
    $file = $this->withHeaders(['X-API-Key' => $this->key])->get('/api/v1/products/download')->assertOk()->baseResponse->getFile();
    $json = json_decode(gzdecode(file_get_contents($file->getPathname())), true);

    expect(collect($json['data'])->firstWhere('ITCODE', 'A1'))->toBe(fixtureProduct('A1'));
});

it('returns the renamed fields again with API_OUTPUT=mapped', function () {
    config(['api.output' => 'mapped']);

    expect(rawApi('products/A1', $this->key)->json('data'))->toHaveKey('item_code')->not->toHaveKey('ITCODE');
});

it('filters and sorts on any JSON key by its own name', function () {
    $codes = fn (string $q) => collect(rawApi('products?'.$q, $this->key)->assertOk()->json('data'))->pluck('ITCODE')->all();

    expect($codes('filter[ITCODE]=A1'))->toBe(['A1'])
        ->and($codes('filter[ITBRND]=MIC'))->toBe($codes('filter[brand]=MIC'))
        ->and($codes('filter[WEBPRICE][gte]=500'))->toBe($codes('filter[price][gte]=500'))
        ->and($codes('filter[WEBPRICE]=520'))->toContain('A1')
        ->and($codes('filter[ITDESC][like]=turanza'))->toBe(['A2']);

    $prices = collect(rawApi('products?sort=-WEBPRICE', $this->key)->json('data'))->pluck('WEBPRICE')->filter(fn ($p) => $p !== '')->values()->all();
    expect($prices)->toBe(collect($prices)->sortDesc()->values()->all());
});

it('rejects keys that are not in the JSON file', function () {
    rawApi('products?filter[NOPE]=1', $this->key)->assertStatus(422);
    rawApi('products?filter[_search]=x', $this->key)->assertStatus(422);
});

it('filters products by year, one year or a range', function () {
    // fixture years: A1 2026, A2 2015, A3 2014, A4 2016, A5 2020
    $codes = fn (string $q) => collect(rawApi('products?per_page=100&'.$q, $this->key)->assertOk()->json('data'))->pluck('ITCODE')->sort()->values()->all();

    expect($codes('filter[year]=2014-2016'))->toBe(['A2', 'A3', 'A4'])
        ->and($codes('filter[year]=2016-2014'))->toBe(['A2', 'A3', 'A4'])          // order does not matter
        ->and($codes('filter[year][between]=2014,2016'))->toBe(['A2', 'A3', 'A4'])
        ->and($codes('filter[year]=2026'))->toBe(['A1'])
        ->and($codes('filter[year][gte]=2020'))->toBe(['A1', 'A5'])
        ->and($codes('filter[year][lte]=2014'))->toBe(['A3'])
        ->and($codes('filter[ITSCAT]=2014-2016'))->toBe(['A2', 'A3', 'A4']);     // by the JSON key too

    rawApi('products?filter[year]=abc', $this->key)->assertStatus(422);
});
