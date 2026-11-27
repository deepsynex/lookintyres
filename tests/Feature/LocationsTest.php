<?php

/*
| Company "Locations" tab: a company sees only stock (and products stocked) at its ticked
| locations (STKLOC). Nothing ticked = all locations.
|
| Fixture stock: A1@001, A1@002, A2@002, A3@003, A5@001, A5@003, ZZ9@004 (orphan).
*/

use App\Filament\Resources\Companies\Pages\CreateCompany;
use App\Filament\Resources\Companies\Schemas\CompanyForm;
use App\Models\Company;
use Livewire\Livewire;

beforeEach(function () {
    config(['api.output' => 'raw']);
    seedApp();
    useTestFeed();
    buildTestFeed();
    [$this->limited, $this->key] = companyWithKey(['allowed_locations' => ['002']]);
    [, $this->allKey] = companyWithKey();
});

function locApi(string $uri, string $key)
{
    return test()->withHeaders(['X-API-Key' => $key])->getJson('/api/v1/'.ltrim($uri, '/'));
}

it('lists only products stocked at the company locations', function () {
    $codes = fn (string $key, string $q = '') => collect(locApi('products?per_page=100'.$q, $key)->assertOk()->json('data'))->pluck('ITCODE')->sort()->values()->all();

    expect($codes($this->key))->toBe(['A1', 'A2'])
        ->and($codes($this->allKey))->toBe(['A1', 'A2', 'A3', 'A4', 'A5'])
        ->and($codes($this->key, '&filter[warehouse]=001'))->toBe([]); // not one of its locations
});

it('returns only stock rows of the company locations', function () {
    $rows = locApi('stock?per_page=100', $this->key)->assertOk()->json('data');
    expect(collect($rows)->pluck('STKLOC')->unique()->values()->all())->toBe(['002'])
        ->and($rows)->toHaveCount(2);

    expect(locApi('stock/A1', $this->key)->json('data'))->toBe([['ITCODE' => 'A1', 'STKLOC' => '002', 'STOCK' => 6]]);
    locApi('stock/A3', $this->key)->assertNotFound();
    locApi('products/A3', $this->key)->assertNotFound();
    locApi('products/A1', $this->key)->assertOk();
});

it('offers only the company locations as warehouse filter values', function () {
    expect(collect(locApi('filters', $this->key)->json('data.options.warehouse'))->pluck('value')->all())->toBe(['002'])
        ->and(collect(locApi('filters', $this->allKey)->json('data.options.warehouse'))->pluck('value')->all())->toContain('001', '002', '003');
});

it('limits the full download to products stocked at the company locations', function () {
    $file = $this->withHeaders(['X-API-Key' => $this->key])->get('/api/v1/products/download')->assertOk()->baseResponse->getFile();
    $json = json_decode(gzdecode(file_get_contents($file->getPathname())), true);

    expect(collect($json['data'])->pluck('ITCODE')->sort()->values()->all())->toBe(['A1', 'A2']);
});

it('saves the ticked locations from the company Locations tab', function () {
    expect(CompanyForm::locationOptions())->toHaveKeys(['001', '002', '003', '004']);

    Livewire::actingAs(superAdmin())->test(CreateCompany::class)
        ->fillForm(['company_name' => 'Store Co', 'company_code' => 'STORE', 'allowed_locations' => ['001', '003']])
        ->call('create')->assertHasNoFormErrors();

    $c = Company::query()->where('company_code', 'STORE')->first();
    expect($c->locationList())->toBe(['001', '003']);

    $c->update(['allowed_locations' => []]);
    expect($c->refresh()->locationList())->toBeNull(); // nothing ticked = all locations
});

it('shows STOCK at the company locations in product rows and the download', function () {
    // A1: 4 @001 + 6 @002; the limited company only has 002
    expect(locApi('products/A1', $this->key)->json('data.STOCK'))->toBe(6)
        ->and(collect(locApi('products?per_page=100', $this->key)->json('data'))->firstWhere('ITCODE', 'A1')['STOCK'])->toBe(6);

    $file = $this->withHeaders(['X-API-Key' => $this->key])->get('/api/v1/products/download')->assertOk()->baseResponse->getFile();
    $json = json_decode(gzdecode(file_get_contents($file->getPathname())), true);
    expect(collect($json['data'])->firstWhere('ITCODE', 'A1')['STOCK'])->toBe(6);

    // a company with every location keeps the product file's own STOCK value
    $fileStock = collect(json_decode(file_get_contents(base_path('tests/Fixtures/product.json')), true))->firstWhere('ITCODE', 'A1')['STOCK'];
    expect(locApi('products/A1', $this->allKey)->json('data.STOCK'))->toBe($fileStock);
});
