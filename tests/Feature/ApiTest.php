<?php

use App\Models\ApiField;
use App\Models\ApiRequestLog;
use App\Models\Company;
use App\Support\Settings;

beforeEach(function () {
    Settings::flush();
    seedApp();
    useTestFeed();
    buildTestFeed();
    [$this->company, $this->key] = companyWithKey();
});

function api(string $uri, ?string $key = null, array $headers = [])
{
    return test()->withHeaders(array_filter(['X-API-Key' => $key] + $headers))->getJson('/api/v1/'.ltrim($uri, '/'));
}

// ---- keys --------------------------------------------------------------------

it('rejects missing, invalid and URL keys with the standard error format', function () {
    api('products')->assertStatus(401)->assertJsonPath('error.code', 'API_KEY_MISSING')
        ->assertHeader('X-Request-Id')->assertHeader('X-API-Version', '1.0.0');
    api('products', 'kl_wrong')->assertStatus(401)->assertJsonPath('error.code', 'API_KEY_INVALID');
    $this->getJson('/api/v1/products?api_key='.$this->key)->assertStatus(400)->assertJsonPath('error.code', 'KEY_IN_URL');
});

it('accepts the key in X-API-Key or Authorization: Bearer', function () {
    api('me', $this->key)->assertOk()->assertJsonPath('data.company.code', $this->company->company_code);
    $this->withToken($this->key)->getJson('/api/v1/me')->assertOk();
});

it('blocks inactive, deleted and out-of-contract companies', function () {
    $this->company->update(['is_active' => false]);
    api('me', $this->key)->assertStatus(403)->assertJsonPath('error.code', 'ACCOUNT_INACTIVE');

    $this->company->update(['is_active' => true, 'valid_until' => now()->subDay()]);
    api('me', $this->key)->assertStatus(403)->assertJsonPath('error.code', 'CONTRACT_EXPIRED');

    $this->company->update(['valid_until' => null]);
    $this->company->delete();
    api('me', $this->key)->assertStatus(403);
});

it('stops the old key immediately after regeneration', function () {
    $new = $this->company->generateApiKey();
    api('me', $this->key)->assertStatus(401);
    api('me', $new)->assertOk();
});

// ---- IP rules ------------------------------------------------------------------

it('enforces the IP whitelist with single IPs, CIDR and IPv6', function (string $list, string $ip, int $status) {
    $this->company->update(['ip_restriction' => true, 'allowed_ips' => $list]);
    $this->withServerVariables(['REMOTE_ADDR' => $ip]);
    api('me', $this->key)->assertStatus($status);
})->with([
    'single ok' => ['203.0.113.5', '203.0.113.5', 200],
    'single blocked' => ['203.0.113.5', '203.0.113.6', 403],
    'cidr ok' => ['10.0.0.0/24, 198.51.100.7', '10.0.0.77', 200],
    'cidr blocked' => ['10.0.0.0/24', '10.0.1.1', 403],
    'ipv6 ok' => ['2001:db8::/32', '2001:db8::1', 200],
    'ipv6 blocked' => ['2001:db8::/32', '2001:dead::1', 403],
    'empty list blocks' => ['', '203.0.113.5', 403],
]);

it('validates IP entries', function () {
    expect(Company::ipError('0.0.0.0/0'))->toContain('too broad')
        ->and(Company::ipError('192.168.1.10'))->toContain('private')
        ->and(Company::ipError('192.168.1.10', allowPrivate: true))->toBeNull()
        ->and(Company::ipError('::1'))->toContain('reserved')
        ->and(Company::ipError('2a00:1450::/32'))->toBeNull()
        ->and(Company::ipError('not-an-ip'))->toContain('not a valid')
        ->and(Company::ipListErrors('203.0.113.5, 203.0.113.5'))->toContain("'203.0.113.5' is listed more than once.");
});

// ---- field visibility ------------------------------------------------------------

it('returns only whitelisted fields on list and detail', function () {
    $item = api('products/A1', $this->key)->assertOk()->json('data');
    expect($item)->toHaveKeys(['item_code', 'price', 'currency', 'total_stock', 'stocks'])
        ->not->toHaveKeys(['cost', 'rate', 'margin_perc', 'special_price', 'special_price_1', 'STOCK', 'WAVRG']);
    expect($item['currency'])->toBe('AED')->and($item['offer'])->toBe('3+1');

    $list = api('products', $this->key)->json('data');
    expect($list[0])->not->toHaveKey('cost')->not->toHaveKey('stocks'); // stocks only with include=stocks
});

it('refuses filtering or sorting on hidden fields (no cost inference)', function () {
    api('products?filter[cost][gt]=1', $this->key)->assertStatus(422)->assertJsonPath('error.code', 'FIELD_NOT_ALLOWED');
    api('products?sort=-margin_perc', $this->key)->assertStatus(422)->assertJsonPath('error.code', 'FIELD_NOT_ALLOWED');
    api('products?filter[nonsense]=1', $this->key)->assertStatus(422);
});

it('silently drops hidden names from fields=', function () {
    $row = api('products?fields=item_code,cost,price', $this->key)->json('data.0');
    expect(array_keys($row))->toBe(['item_code', 'price', 'currency']);
});

it('serves sensitive fields when the company override enables them', function () {
    $cost = ApiField::query()->where('api_key', 'cost')->value('id');
    $this->company->update(['allowed_fields' => [$cost => true]]);
    expect(api('products/A1', $this->key)->json('data.cost'))->toBe(300.5);
    api('products?sort=-cost&fields=item_code,cost', $this->key)->assertOk()->assertJsonPath('data.0.item_code', 'A3');
});

// ---- filters -----------------------------------------------------------------------

it('applies every filter operator', function (string $query, array $codes) {
    $got = collect(api('products?'.$query.'&sort=item_code', $this->key)->assertOk()->json('data'))->pluck('item_code')->all();
    expect($got)->toBe($codes);
})->with([
    'exact' => ['filter[brand]=BR', ['A2', 'A3']],
    'any of' => ['filter[brand]=MIC,P', ['A1', 'A5']],
    'array any of' => ['filter[brand][]=MIC&filter[brand][]=SM', ['A1', 'A4']],
    'exact is case-sensitive' => ['filter[brand]=br', []],
    'not' => ['filter[brand][not]=BR', ['A1', 'A4', 'A5']],
    'like' => ['filter[description][like]=pilot', ['A1']],
    'gte lte' => ['filter[price][gte]=500&filter[price][lte]=1000', ['A1', 'A3', 'A5']],
    'gt lt' => ['filter[price][gt]=410.25&filter[price][lt]=980', ['A1', 'A5']],
    'between' => ['filter[price][between]=400,600', ['A1', 'A2']],
    'number eq' => ['filter[price]=700', ['A5']],
    'empty true' => ['filter[price][empty]=true', ['A4']],
    'offer has' => ['filter[offer][empty]=false', ['A1', 'A4']],
    'in stock' => ['filter[in_stock]=1', ['A1', 'A5']],
    'not in stock' => ['filter[in_stock]=0', ['A2', 'A3', 'A4']],
    'stock gte' => ['filter[stock][gte]=3', ['A1', 'A5']],
    'warehouse' => ['filter[warehouse]=003', ['A3', 'A5']],
    'warehouse + in stock recalculated' => ['filter[warehouse]=001&filter[in_stock]=1', ['A1', 'A5']],
    'size shortcut dims' => ['filter[size]=205/55R16', ['A1', 'A2']],
    'size compact' => ['filter[size]=2255518', []],
    'dims' => ['filter[width]=205&filter[ratio]=55&filter[diameter]=16', ['A1']],
    'rim size list' => ['filter[rim_size]=16,17', ['A1', 'A2', 'A5']],
    'search all words' => ['search=br 205', ['A2']],
    'combo (plan example)' => ['filter[brand]=BR&filter[price][gte]=300&filter[price][lte]=1000&filter[in_stock]=0', ['A2', 'A3']],
]);

it('recalculates total_stock for selected warehouses', function () {
    $row = api('products/A1', $this->key)->json('data');
    expect($row['total_stock'])->toBe(10);
    $row = api('products?filter[warehouse]=002&include=stocks&fields=item_code,total_stock,stocks', $this->key)->json('data');
    expect($row)->toBe([
        ['item_code' => 'A1', 'total_stock' => 6, 'stocks' => [['warehouse' => '002', 'quantity' => 6]]],
        ['item_code' => 'A2', 'total_stock' => 0, 'stocks' => [['warehouse' => '002', 'quantity' => 0]]],
    ]);
});

it('rejects invalid operators for the field type', function () {
    api('products?filter[brand][gt]=1', $this->key)->assertStatus(422)->assertJsonPath('error.code', 'INVALID_FILTER');
    api('products?filter[price][gte]=abc', $this->key)->assertStatus(422);
});

it('sorts on multiple fields with nulls last and paginates', function () {
    $r = api('products?sort=-price,item_code&per_page=2&page=1', $this->key)->assertOk();
    expect(collect($r->json('data'))->pluck('item_code')->all())->toBe(['A3', 'A5'])
        ->and($r->json('meta.total'))->toBe(5)
        ->and($r->json('meta.last_page'))->toBe(3)
        ->and($r->json('links.prev'))->toBeNull();
    $last = api('products?sort=-price&per_page=2&page=3', $this->key)->json('data');
    expect($last[0]['item_code'])->toBe('A4'); // null price last
    expect(api('products?per_page=9999', $this->key)->json('meta.per_page'))->toBe(500);
});

// ---- other endpoints -----------------------------------------------------------------

it('returns raw stock rows including orphans and negatives', function () {
    $rows = api('stock?filter[quantity][lt]=0', $this->key)->assertOk()->json('data');
    expect($rows)->toBe([['item_code' => 'A3', 'warehouse' => '003', 'quantity' => -2, 'in_catalogue' => true]]);
    api('stock/ZZ9', $this->key)->assertOk()->assertJsonPath('data.in_catalogue', false)->assertJsonPath('data.total_stock', 7);
    api('products/ZZ9', $this->key)->assertStatus(404)->assertJsonPath('error.code', 'NOT_FOUND');
});

it('lists filter options only for visible fields', function () {
    $d = api('filters', $this->key)->assertOk()->json('data');
    expect($d['options'])->toHaveKeys(['brand', 'warehouse', 'offer'])->not->toHaveKey('cost')
        ->and($d['ranges'])->toHaveKey('price')->not->toHaveKey('cost')
        ->and(collect($d['options']['brand'])->firstWhere('value', 'BR')['count'])->toBe(2)
        ->and(collect($d['options']['offer'])->pluck('value')->all())->toBe(['3+1', 'SALE']);
});

it('answers 304 when nothing changed (ETag)', function () {
    $etag = api('products?filter[brand]=BR', $this->key)->assertOk()->headers->get('ETag');
    api('products?filter[brand]=BR', $this->key, ['If-None-Match' => $etag])->assertStatus(304);
    api('products?filter[brand]=MIC', $this->key, ['If-None-Match' => $etag])->assertOk();
});

it('serves the full catalogue as a gzip download', function () {
    $r = $this->withHeaders(['X-API-Key' => $this->key])->get('/api/v1/products/download')->assertOk()
        ->assertHeader('Content-Type', 'application/gzip');
    $json = json_decode(gzdecode(file_get_contents($r->baseResponse->getFile()->getPathname())), true);
    expect($json['data'])->toHaveCount(5)->and($json['data'][0])->not->toHaveKey('cost');
});

it('logs every call, including rejected ones', function () {
    api('products?filter[brand]=BR', $this->key);
    api('me', 'kl_bad');
    $logs = ApiRequestLog::query()->orderBy('id')->get();
    expect($logs)->toHaveCount(2)
        ->and($logs[0]->endpoint)->toBe('products.index')
        ->and($logs[0]->company_id)->toBe($this->company->id)
        ->and($logs[0]->rows_returned)->toBe(2)
        ->and($logs[0]->filters_used)->toBe(['brand' => 'BR'])
        ->and($logs[0]->fields_returned)->toContain('price')
        ->and($logs[1]->status_code)->toBe(401)
        ->and($logs[1]->error_code)->toBe('API_KEY_INVALID')
        ->and($logs[1]->api_key_prefix)->toBe('kl_bad');
});

it('reports health publicly', function () {
    $this->getJson('/api/v1/health')->assertOk()->assertJsonPath('status', 'ok')->assertJsonPath('api_version', '1.0.0');
});

it('sends deprecation headers for deprecated endpoints', function () {
    config(['api.deprecations' => ['me' => ['sunset' => '2027-06-01', 'link' => 'https://example.test/migrate']]]);
    api('me', $this->key)->assertOk()
        ->assertHeader('Deprecation', 'true')
        ->assertHeader('Sunset', 'Mon, 31 May 2027 20:00:00 GMT') // midnight Asia/Dubai
        ->assertHeader('Link', '<https://example.test/migrate>; rel="deprecation"');
    api('products', $this->key)->assertHeaderMissing('Deprecation');
});
