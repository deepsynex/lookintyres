<?php

use App\Filament\Resources\Brands\Pages\ManageBrands;
use App\Filament\Resources\Locations\Pages\ManageLocations;
use App\Models\Brand;
use App\Models\Location;
use App\Models\Stock;
use App\Support\Settings;
use Filament\Actions\Testing\TestAction;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;

beforeEach(function () {
    Settings::flush();
    seedApp();
    Brand::flushMap();
    Location::flushMap();
});

// ---- Brands -----------------------------------------------------------

it('lists the brands in the admin', function () {
    $this->actingAs(superAdmin())->get('/admin/brands')->assertOk()->assertSee('Full name');

    $br = Brand::query()->where('code', 'BR')->firstOrFail();
    Livewire::actingAs(superAdmin())->test(ManageBrands::class)
        ->searchTable('BRIDGESTONE')
        ->assertCanSeeTableRecords([$br]);
});

it('adds a brand (code upper-cased, spaces trimmed) and the Shop sees it at once', function () {
    expect(Brand::label('ZZQ'))->toBe('ZZQ'); // loads the list

    Livewire::actingAs(superAdmin())->test(ManageBrands::class)
        ->callAction('create', ['code' => ' zzq ', 'name' => ' ZED QUALITY '])
        ->assertHasNoActionErrors();

    expect(Brand::query()->where('code', 'ZZQ')->value('name'))->toBe('ZED QUALITY')
        ->and(Brand::label('ZZQ'))->toBe('ZED QUALITY'); // cached list was refreshed
});

it('refuses a brand code that already exists', function () {
    Livewire::actingAs(superAdmin())->test(ManageBrands::class)
        ->callAction('create', ['code' => 'BR', 'name' => 'COPY'])
        ->assertHasActionErrors(['code' => 'unique']);
});

it('edits and deletes a brand', function () {
    $brand = Brand::query()->where('code', 'BR')->firstOrFail();

    Livewire::actingAs(superAdmin())->test(ManageBrands::class)
        ->callAction(TestAction::make('edit')->table($brand), ['code' => 'BR', 'name' => 'BRIDGESTONE JAPAN'])
        ->assertHasNoActionErrors();
    expect(Brand::label('BR'))->toBe('BRIDGESTONE JAPAN');

    Livewire::actingAs(superAdmin())->test(ManageBrands::class)
        ->callAction(TestAction::make('delete')->table($brand));
    expect(Brand::query()->where('code', 'BR')->exists())->toBeFalse()
        ->and(Brand::label('BR'))->toBe('BR'); // shown as the code again
});

// ---- Locations --------------------------------------------------------

it('adds each store of the stock file to locations and links the stock rows', function () {
    useTestFeed();
    buildTestFeed();

    expect(Location::query()->orderBy('code')->pluck('code')->all())->toBe(['001', '002', '003', '004'])
        ->and(Stock::query()->whereNull('location_id')->count())->toBe(0);

    $store = Location::query()->where('code', '002')->firstOrFail();
    expect($store->stocks()->pluck('product_code')->sort()->values()->all())->toBe(['A1', 'A2'])
        ->and(Stock::query()->where('location', '002')->first()->store->is($store))->toBeTrue();
});

it('keeps store names and ids when the feed is built again', function () {
    useTestFeed();
    buildTestFeed();
    $store = Location::query()->where('code', '001')->firstOrFail();
    $store->update(['name' => 'Main Store']);

    $this->travel(2)->seconds();
    $p = json_decode(file_get_contents(base_path('tests/Fixtures/product.json')), true);
    $p[0]['ITDESC'] = 'CHANGED';
    file_put_contents(storage_path('app/private/feed-test/product.json'), json_encode($p));
    expect(buildTestFeed()['status'])->toBe('built');

    expect(Location::query()->where('code', '001')->value('name'))->toBe('Main Store')
        ->and(Location::query()->count())->toBe(4)
        ->and(Stock::query()->where('location', '001')->pluck('location_id')->unique()->all())->toBe([$store->id])
        ->and(Location::label('001'))->toBe('001 · Main Store')
        ->and(Location::label('002'))->toBe('002');
});

it('lists, adds, renames and deletes locations in the admin', function () {
    useTestFeed();
    buildTestFeed();
    $this->actingAs(superAdmin())->get('/admin/locations')->assertOk()->assertSee('No name yet');

    $lw = Livewire::actingAs(superAdmin())->test(ManageLocations::class);
    $lw->callAction('create', ['code' => ' 009 ', 'name' => 'Warehouse Nine'])->assertHasNoActionErrors();
    $lw->callAction('create', ['code' => '001', 'name' => 'Copy'])->assertHasActionErrors(['code' => 'unique']);
    expect(Location::query()->where('code', '009')->value('name'))->toBe('Warehouse Nine');

    $store = Location::query()->where('code', '001')->firstOrFail();
    Livewire::actingAs(superAdmin())->test(ManageLocations::class)
        ->callAction(TestAction::make('edit')->table($store), ['name' => 'Main Store'])
        ->assertHasNoActionErrors();
    expect($store->fresh()->name)->toBe('Main Store')->and($store->fresh()->code)->toBe('001');

    Livewire::actingAs(superAdmin())->test(ManageLocations::class)
        ->callAction(TestAction::make('delete')->table($store));
    expect(Location::query()->whereKey($store->id)->exists())->toBeFalse()
        ->and(Stock::query()->where('location', '001')->whereNotNull('location_id')->count())->toBe(0); // unlinked, not deleted
});

it('hides the Brands and Locations pages until their tables exist', function () {
    Schema::table('stocks', fn ($t) => $t->dropConstrainedForeignId('location_id'));
    Schema::drop('locations');
    Schema::drop('brands');

    $this->actingAs(superAdmin())->get('/admin/brands')->assertForbidden();
    $this->actingAs(superAdmin())->get('/admin/locations')->assertForbidden();
    $this->actingAs(superAdmin())->get('/admin')->assertOk()->assertDontSee('/admin/brands')->assertDontSee('/admin/locations');
});
