<?php

/*
| Enable / disable brands and stores (Admin → Settings → Brands / Locations). Disabled = hidden from
| customers in the Shop, the cart and checkout; the API is not affected.
|
| Fixture: A1 (MIC) 4 @001 + 6 @002, A5 (P) 1 @001 + 2 @003; other products have no stock.
*/

use App\Filament\Resources\Brands\Pages\ManageBrands;
use App\Filament\Resources\Locations\Pages\ManageLocations;
use App\Models\Brand;
use App\Models\CompanyUser;
use App\Models\Location;
use App\Portal\Pages\ProductBrowser;
use App\Support\Cart;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Livewire\Livewire;

beforeEach(function () {
    config(['api.output' => 'raw']);
    seedApp();
    useTestFeed();
    buildTestFeed();
    [$this->company, $this->key] = companyWithKey();
    $this->user = CompanyUser::query()->create(['company_id' => $this->company->id, 'name' => 'Shop user', 'email' => 'shop@a.test', 'role' => 'owner', 'password' => 'Secret123!'])->refresh();
    Brand::query()->updateOrCreate(['code' => 'MIC'], ['name' => 'MICHELIN']);
    Brand::query()->updateOrCreate(['code' => 'P'], ['name' => 'PIRELLI']);
    Filament::setCurrentPanel(Filament::getPanel('portal'));
});

function shop(CompanyUser $u)
{
    return Livewire::actingAs($u, 'company')->test(ProductBrowser::class);
}

it('shows everything while all brands and stores are enabled', function () {
    shop($this->user)->assertCanSeeTableRecords(['A1', 'A5']);
    expect($this->user->locationList())->toBeNull()
        ->and(Brand::query()->where('code', 'MIC')->value('is_active'))->toBeTrue();
});

it('hides a disabled brand from the Shop, its Brand list, the cart and checkout', function () {
    Brand::query()->where('code', 'MIC')->first()->update(['is_active' => false]);

    $lw = shop($this->user)->assertCanSeeTableRecords(['A5'])->assertCanNotSeeTableRecords(['A1']);
    expect($lw->instance()->brandOptions())->not->toHaveKey('MIC')->toHaveKey('P')
        ->and(app(Cart::class)->available($this->company, 'A1', $this->user))->toBe(0)
        ->and(app(Cart::class)->available($this->company, 'A5', $this->user))->toBe(3)
        ->and(Brand::label('MIC'))->toBe('MICHELIN'); // name still known (admin, API)

    // the API is not affected
    $this->withHeaders(['X-API-Key' => $this->key])->getJson('/api/v1/products/A1')->assertOk();
});

it('hides the stock of a disabled store', function () {
    Location::query()->where('code', '001')->first()->update(['is_active' => false]);
    $this->user->refresh();

    expect($this->user->locationList())->toBe(['002', '003', '004'])
        ->and(app(Cart::class)->available($this->company, 'A1', $this->user))->toBe(6)  // 001 gone
        ->and(app(Cart::class)->available($this->company, 'A5', $this->user))->toBe(2);

    // a company limited to 001 only sees nothing now
    $this->user->company->update(['allowed_locations' => ['001']]);
    expect($this->user->refresh()->locationList())->toBe(['__none__']);
    shop($this->user)->assertCanNotSeeTableRecords(['A1', 'A5']);
});

it('switches brands and stores on and off in the admin', function () {
    $mic = Brand::query()->where('code', 'MIC')->first();
    $p = Brand::query()->where('code', 'P')->first();
    Livewire::actingAs(superAdmin())->test(ManageBrands::class)
        ->callTableBulkAction('disable', [$mic, $p]);
    expect(Brand::disabledCodes())->toContain('MIC', 'P');

    Livewire::actingAs(superAdmin())->test(ManageBrands::class)
        ->callTableBulkAction('enable', [$mic]);
    expect(Brand::disabledCodes())->not->toContain('MIC')->toContain('P');

    $store = Location::query()->where('code', '002')->first();
    Livewire::actingAs(superAdmin())->test(ManageLocations::class)
        ->callAction(TestAction::make('edit')->table($store), ['name' => 'Branch 2', 'is_active' => false])
        ->assertHasNoActionErrors()
        ->filterTable('is_active', false)->assertCanSeeTableRecords([$store]);
    expect(Location::disabledCodes())->toBe(['002']);
});
