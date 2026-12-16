<?php

/*
| The API follows the company's Shop settings (Company → Edit → Shop → Stock locations), like its
| portal users: only the ticked stores (nothing ticked = all) and, per store, never more than the
| max qty of that store (typed, or 100 when empty: the Shop's rule). Stock held by orders is not taken off in the API.
|
| Fixture stock: A1@001 4, A1@002 6, A2@002 0, A3@003 -2, A5@001 1, A5@003 2, ZZ9@004 7 (orphan).
*/

use App\Filament\Resources\Companies\Pages\EditCompany;
use Livewire\Livewire;

beforeEach(function () {
    config(['api.output' => 'raw']);
    seedApp();
    useTestFeed();
    buildTestFeed();
    [$this->company, $this->key] = companyWithKey();
});

function locApi(string $uri, string $key)
{
    return test()->withHeaders(['X-API-Key' => $key])->getJson('/api/v1/'.ltrim($uri, '/'));
}

function locDownload(string $key): array
{
    $file = test()->withHeaders(['X-API-Key' => $key])->get('/api/v1/products/download')->assertOk()->baseResponse->getFile();

    return collect(json_decode(gzdecode(file_get_contents($file->getPathname())), true)['data'])->pluck('STOCK', 'ITCODE')->all();
}

it('shows every location, and the file stock when no store is above the max qty', function () {
    expect(collect(locApi('products?per_page=100', $this->key)->assertOk()->json('data'))->pluck('ITCODE')->sort()->values()->all())
        ->toBe(['A1', 'A2', 'A3', 'A4', 'A5'])
        ->and(collect(locApi('stock?per_page=100', $this->key)->json('data'))->pluck('STKLOC')->filter()->unique()->sort()->values()->all())
        ->toBe(['001', '002', '003', '004'])
        ->and(collect(locApi('filters', $this->key)->json('data.options.warehouse'))->pluck('value')->all())->toContain('001', '002', '003');

    // the product file's own STOCK value, not a per-location sum
    $fileStock = collect(json_decode(file_get_contents(base_path('tests/Fixtures/product.json')), true))->firstWhere('ITCODE', 'A1')['STOCK'];
    expect(locApi('products/A1', $this->key)->json('data.STOCK'))->toBe($fileStock)
        ->and(array_keys(locDownload($this->key)))->toEqualCanonicalizing(['A1', 'A2', 'A3', 'A4', 'A5']);
});

it('limits the API to the stock locations ticked for the company', function () {
    $this->company->update(['allowed_locations' => ['002']]);

    expect(collect(locApi('products?per_page=100', $this->key)->assertOk()->json('data'))->pluck('STOCK', 'ITCODE')->all())->toBe(['A1' => 6, 'A2' => 0])
        ->and(collect(locApi('stock?per_page=100', $this->key)->json('data'))->pluck('STKLOC')->unique()->values()->all())->toBe(['002'])
        ->and(collect(locApi('stock?filter[warehouse]=001,002', $this->key)->json('data'))->pluck('STKLOC')->unique()->values()->all())->toBe(['002'])
        ->and(locApi('stock?filter[warehouse]=001', $this->key)->assertOk()->json('data'))->toBe([])
        ->and(collect(locApi('filters', $this->key)->json('data.options.warehouse'))->pluck('value')->all())->toBe(['002'])
        ->and(locApi('feed/status', $this->key)->json('data.warehouses'))->toBe(['002'])
        ->and(locApi('products/A1', $this->key)->json('data.STOCK'))->toBe(6)
        ->and(collect(locApi('stock/A1', $this->key)->json('data'))->pluck('STKLOC')->all())->toBe(['002'])
        ->and(locDownload($this->key))->toBe(['A1' => 6, 'A2' => 0]);
    locApi('products/A3', $this->key)->assertNotFound(); // stocked at 003 only
    locApi('stock/A3', $this->key)->assertNotFound();
});

it('never sends a store quantity above the max qty typed for the company', function () {
    $etag = locApi('stock?per_page=100', $this->key)->headers->get('ETag');
    $this->company->update(['store_max_qty' => ['002' => 5, '004' => 3]]);

    $rows = collect(locApi('stock?per_page=100', $this->key)->assertOk()->json('data'))->filter(fn ($r) => $r['ITCODE'] !== null)
        ->mapWithKeys(fn ($r) => [$r['ITCODE'].'@'.$r['STKLOC'] => $r['STOCK']])->all();
    expect($rows)->toMatchArray(['A1@001' => 4, 'A1@002' => 5, 'A2@002' => 0, 'A3@003' => -2, 'ZZ9@004' => 3]) // 001 and 003: no max, real stock
        ->and(locApi('stock?per_page=100', $this->key)->headers->get('ETag'))->not->toBe($etag) // no stale 304 after the admin's change
        ->and(collect(locApi('stock/A1', $this->key)->json('data'))->pluck('STOCK', 'STKLOC')->all())->toBe(['001' => 4, '002' => 5])
        ->and(locApi('products/A1', $this->key)->json('data.STOCK'))->toBe(98) // the file's 99 less the 1 above the max at 002
        ->and(locDownload($this->key)['A1'])->toBe(98)
        // quantity filters test what the caller is shown
        ->and(collect(locApi('stock?filter[quantity][gte]=5', $this->key)->json('data'))->pluck('ITCODE')->all())->toBe(['A1'])
        ->and(collect(locApi('products?filter[stock][gte]=9', $this->key)->json('data'))->pluck('ITCODE')->all())->toBe(['A1']) // stock rows 4 + 5
        ->and(locApi('products?filter[stock][gte]=10', $this->key)->json('data'))->toBe([]);

    // with locations too: only store 002, up to 5
    $this->company->update(['allowed_locations' => ['002']]);
    expect(locApi('products/A1', $this->key)->json('data.STOCK'))->toBe(5)
        ->and(locDownload($this->key))->toBe(['A1' => 5, 'A2' => 0]);
});

it('caps a store at 100 when no max qty is typed, like the Shop', function () {
    expect($this->company->storeCaps())->toBe(['*' => 100]);
    $this->company->update(['store_max_qty' => ['001' => 40]]);
    $caps = $this->company->fresh()->storeCaps();
    $row = [0 => [['warehouse' => '001', 'quantity' => 254], ['warehouse' => '002', 'quantity' => 300], ['warehouse' => '003', 'quantity' => 7]]];

    expect($caps)->toBe(['001' => 40, '*' => 100])
        ->and(App\Feed\FeedRepository::capped(254, '001', $caps))->toBe(40)   // typed max
        ->and(App\Feed\FeedRepository::capped(300, '002', $caps))->toBe(100)  // empty box
        ->and(App\Feed\FeedRepository::capped(7, '003', $caps))->toBe(7)
        ->and(App\Feed\FeedRepository::capped(-2, '003', $caps))->toBe(-2)
        ->and(App\Feed\FeedRepository::visibleTotal($row, ['_stocks' => 0], null, $caps, 561))->toBe(147)         // 40 + 100 + 7
        ->and(App\Feed\FeedRepository::visibleTotal($row, ['_stocks' => 0], ['001', '003'], $caps, 561))->toBe(47); // 40 + 7
});

it('uses the same limits in API v2 and in the non-raw output', function () {
    $this->company->update(['allowed_locations' => ['001', '002'], 'store_max_qty' => ['002' => 5]]);
    config(['api.output' => 'fields']);

    expect(collect(locApi('stock?per_page=100', $this->key)->assertOk()->json('data'))->mapWithKeys(fn ($r) => [$r['item_code'].'@'.$r['warehouse'] => $r['quantity']])->all())
        ->toBe(['A1@001' => 4, 'A1@002' => 5, 'A2@002' => 0, 'A5@001' => 1])
        ->and(locApi('stock/A1', $this->key)->json('data.total_stock'))->toBe(9);
});

it('says on the company form that the API follows the stock locations', function () {
    Livewire::actingAs(superAdmin())->test(EditCompany::class, ['record' => $this->company->getRouteKey()])
        ->assertOk()->assertSee('and the API')->assertDontSee('The API is not limited by this');
});
