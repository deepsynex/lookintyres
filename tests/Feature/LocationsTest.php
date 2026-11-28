<?php

/*
| Stock locations are set per portal user (see UserLocationsTest), not per company: the API is
| called with the company key and always shows every location, even for a company that still has
| an old value in companies.allowed_locations.
|
| Fixture stock: A1@001, A1@002, A2@002, A3@003, A5@001, A5@003, ZZ9@004 (orphan).
*/

use App\Filament\Resources\Companies\Pages\EditCompany;
use App\Models\Company;
use Livewire\Livewire;

beforeEach(function () {
    config(['api.output' => 'raw']);
    seedApp();
    useTestFeed();
    buildTestFeed();
    [$this->company, $this->key] = companyWithKey();
    Company::query()->whereKey($this->company->id)->update(['allowed_locations' => json_encode(['002'])]); // old company setting
});

function locApi(string $uri, string $key)
{
    return test()->withHeaders(['X-API-Key' => $key])->getJson('/api/v1/'.ltrim($uri, '/'));
}

it('shows every location in the API, whatever the company had ticked before', function () {
    expect(collect(locApi('products?per_page=100', $this->key)->assertOk()->json('data'))->pluck('ITCODE')->sort()->values()->all())
        ->toBe(['A1', 'A2', 'A3', 'A4', 'A5'])
        ->and(collect(locApi('stock?per_page=100', $this->key)->json('data'))->pluck('STKLOC')->filter()->unique()->sort()->values()->all())
        ->toBe(['001', '002', '003', '004'])
        ->and(collect(locApi('filters', $this->key)->json('data.options.warehouse'))->pluck('value')->all())->toContain('001', '002', '003');

    // the product file's own STOCK value, not a per-location sum
    $fileStock = collect(json_decode(file_get_contents(base_path('tests/Fixtures/product.json')), true))->firstWhere('ITCODE', 'A1')['STOCK'];
    expect(locApi('products/A1', $this->key)->json('data.STOCK'))->toBe($fileStock);

    $file = $this->withHeaders(['X-API-Key' => $this->key])->get('/api/v1/products/download')->assertOk()->baseResponse->getFile();
    $json = json_decode(gzdecode(file_get_contents($file->getPathname())), true);
    expect(collect($json['data'])->pluck('ITCODE')->sort()->values()->all())->toBe(['A1', 'A2', 'A3', 'A4', 'A5']);
});

it('has no Locations tab on the company form any more', function () {
    Livewire::actingAs(superAdmin())->test(EditCompany::class, ['record' => $this->company->getRouteKey()])
        ->assertOk()->assertDontSee('Stock locations this company sees');
});
