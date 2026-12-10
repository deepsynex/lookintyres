<?php

/*
| Stock locations per company: the admin ticks the locations every portal user of the company sees
| (Company → Edit → Shop). Nothing ticked = every location. The portal Shop and cart use them; the
| API is not limited by them (LocationsTest). Users have no locations of their own any more.
|
| Fixture stock: A1 4@001 + 6@002, A2 0@002, A3 -2@003, A5 1@001 + 2@003, ZZ9@004 (orphan).
*/

use App\Filament\Resources\Companies\Pages\EditCompany;
use App\Filament\Resources\Companies\RelationManagers\UsersRelationManager;
use App\Models\CompanyUser;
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
    [$this->company] = companyWithKey();
    $this->user = CompanyUser::query()->create(['company_id' => $this->company->id, 'name' => 'Store 1', 'email' => 'store1@a.test', 'role' => 'member', 'password' => 'Secret123!'])->refresh();
});

it('uses the company\'s ticked locations for every user of the company', function () {
    expect($this->user->locationList())->toBeNull(); // nothing ticked: every location

    $this->company->update(['allowed_locations' => ['002', '003']]);
    expect($this->user->refresh()->locationList())->toBe(['002', '003']);
});

it('saves the locations from the company form, listing every location', function () {
    $lw = fn () => Livewire::actingAs(superAdmin())->test(EditCompany::class, ['record' => $this->company->getRouteKey()]);

    $lw()->assertSee('Stock locations')->assertSee('004')
        ->fillForm(['store_access' => ['003' => ['on' => true]]])->call('save')->assertHasNoFormErrors();
    expect($this->company->refresh()->allowed_locations)->toBe(['003']);

    $lw()->fillForm(['store_access' => ['003' => ['on' => false]]])->call('save')->assertHasNoFormErrors();
    expect($this->company->refresh()->allowed_locations)->toBeNull();
});

it('has no stores or price on the user forms any more', function () {
    Livewire::actingAs(superAdmin())->test(UsersRelationManager::class, ['ownerRecord' => $this->company, 'pageClass' => EditCompany::class])
        ->mountAction(TestAction::make('edit')->table($this->user))
        ->assertDontSee('Stock locations')->assertDontSee('Price this user sees');
});

it('shows the portal user only stock at their locations and limits the cart to it', function () {
    skipWithoutPortal();
    Filament::setCurrentPanel(Filament::getPanel('portal'));
    $this->company->update(['allowed_locations' => ['002']]);
    $user = $this->user->refresh();

    // A1: 6 @002 (not the 4 @001); A5 has no stock at 002: hidden
    Livewire::actingAs($user, 'company')->test(ProductBrowser::class)
        ->assertCanSeeTableRecords(['A1'])->assertCanNotSeeTableRecords(['A5'])
        ->assertTableColumnStateSet('order_qty', 6, 'A1'); // 6 @002, not the 4 @001

    $cart = app(Cart::class);
    expect($cart->available($this->company, 'A1', $user))->toBe(6)
        ->and($cart->available($this->company, 'A1'))->toBe(10)
        ->and($cart->add($this->company, 'A1', 6, $user))->toBe(6);
    expect(fn () => $cart->add($this->company, 'A1', 50, $user))->toThrow(RuntimeException::class, 'Not enough items for sale');
});
