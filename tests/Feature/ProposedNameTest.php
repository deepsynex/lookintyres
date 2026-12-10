<?php

/*
| Proposed product name: typed by an admin in Feed → Products → Edit, kept by the feed sync, shown in
| the Shop and the API as PROPOSED_NAME (when ticked in Field access) and used as the order line name.
*/

use App\Feed\DatabaseFeed;
use App\Feed\FeedDatabaseSync;
use App\Filament\Pages\FeedProducts;
use App\Models\CompanyUser;
use App\Models\Product;
use App\Portal\Pages\ProductBrowser;
use App\Support\Cart;
use Filament\Facades\Filament;
use Livewire\Livewire;

beforeEach(function () {
    config(['api.output' => 'raw']);
    seedApp();
    useTestFeed();
    buildTestFeed();
    [$this->company, $this->key] = companyWithKey();
});

function proposeName(string $code, string $name): void
{
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    Livewire::actingAs(superAdmin(), 'web')->test(FeedProducts::class)
        ->callTableAction('editName', Product::query()->where('code', $code)->firstOrFail(), data: ['proposed_name' => $name])
        ->assertHasNoTableActionErrors();
    app(DatabaseFeed::class)->refresh();
}

it('is typed in Feed → Products → Edit, listed there, and kept by the feed sync', function () {
    proposeName('A1', 'Michelin Primacy 4 205/55R16');
    expect(Product::query()->where('code', 'A1')->value('proposed_name'))->toBe('Michelin Primacy 4 205/55R16');

    Livewire::actingAs(superAdmin(), 'web')->test(FeedProducts::class)
        ->assertTableColumnExists('proposed_name')
        ->assertTableColumnStateSet('proposed_name', 'Michelin Primacy 4 205/55R16', Product::query()->where('code', 'A1')->first());

    app(FeedDatabaseSync::class)->sync(full: true);
    expect(Product::query()->where('code', 'A1')->value('proposed_name'))->toBe('Michelin Primacy 4 205/55R16');
});

it('shows it in the Shop when ticked, and uses it as the order line name', function () {
    proposeName('A1', 'Michelin Primacy 4 205/55R16');
    $user = CompanyUser::query()->create(['company_id' => $this->company->id, 'name' => 'Owner', 'email' => 'owner@pn.test', 'role' => 'owner', 'password' => 'Secret123!'])->refresh();
    $this->company->update(['shop_columns' => ['ITCODE', 'ITDESC', 'PROPOSED_NAME', 'unit_price', 'stock']]);
    Filament::setCurrentPanel(Filament::getPanel('portal'));

    Livewire::actingAs($user, 'company')->test(ProductBrowser::class)
        ->assertTableColumnExists('PROPOSED_NAME')
        ->assertTableColumnStateSet('PROPOSED_NAME', 'Michelin Primacy 4 205/55R16', 'A1');

    $cart = app(Cart::class);
    $cart->add($this->company, 'A1', 1, $user);
    $order = $cart->placeOrder($this->company, ['shipping_city' => 'Dubai'], $user);
    expect($order->items[0]->product_name)->toBe('Michelin Primacy 4 205/55R16')
        ->and($order->items[0]->product_description)->not->toBe('Michelin Primacy 4 205/55R16'); // the description stays
});

it('shows the proposed name in the Shop Description column, else the description', function () {
    proposeName('A1', 'Michelin Primacy 4 205/55R16');
    $user = CompanyUser::query()->create(['company_id' => $this->company->id, 'name' => 'Owner', 'email' => 'owner-d@pn.test', 'role' => 'owner', 'password' => 'Secret123!'])->refresh();
    Filament::setCurrentPanel(Filament::getPanel('portal'));

    Livewire::actingAs($user, 'company')->test(ProductBrowser::class)
        ->assertTableColumnStateSet('ITDESC', 'Michelin Primacy 4 205/55R16', 'A1')
        ->assertTableColumnStateSet('size', '205/55R16', 'A1')                   // the size still comes from ITDESC
        ->assertTableColumnStateSet('ITDESC', 'P 265/65R17 112H SCORPION', 'A5'); // no proposed name: the description
});

it('returns PROPOSED_NAME in the API, unless the company was not given it', function () {
    proposeName('A1', 'Michelin Primacy 4 205/55R16');
    $api = fn (string $uri) => $this->withHeaders(['X-API-Key' => $this->key])->getJson('/api/v1/'.$uri);

    $api('products/A1')->assertOk()->assertJsonPath('data.PROPOSED_NAME', 'Michelin Primacy 4 205/55R16');
    $api('products/A2')->assertOk()->assertJsonPath('data.PROPOSED_NAME', null);
    $file = $this->withHeaders(['X-API-Key' => $this->key])->get('/api/v1/products/download')->assertOk()->baseResponse->getFile();
    $rows = collect(json_decode(gzdecode(file_get_contents($file->getPathname())), true)['data'])->keyBy('ITCODE');
    expect($rows['A1']['PROPOSED_NAME'])->toBe('Michelin Primacy 4 205/55R16');

    $this->company->update(['api_fields' => ['ITDESC']]);
    expect($api('products/A1')->assertOk()->json('data'))->not->toHaveKey('PROPOSED_NAME');
    $this->company->update(['api_fields' => ['ITDESC', 'PROPOSED_NAME']]);
    $api('products/A1')->assertOk()->assertJsonPath('data.PROPOSED_NAME', 'Michelin Primacy 4 205/55R16');
});
