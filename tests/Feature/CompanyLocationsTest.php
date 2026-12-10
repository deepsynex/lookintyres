<?php

/*
| Per-user stock locations: a portal user can be limited to some locations (admin: Company →
| Portal users; portal: owner's Users page). Nothing ticked = every location. The portal Product
| browser and cart use the signed-in user's locations. (Companies no longer have locations.)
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

it('uses only the user\'s own ticked locations', function () {
    expect($this->user->locationList())->toBeNull(); // nothing ticked: every location

    $this->user->update(['allowed_locations' => ['002', '003']]);
    expect($this->user->refresh()->locationList())->toBe(['002', '003']);
});

it('saves the locations from the admin user form, listing every location', function () {
    $lw = fn () => Livewire::actingAs(superAdmin())->test(UsersRelationManager::class, ['ownerRecord' => $this->company, 'pageClass' => EditCompany::class]);

    $lw()->callAction(TestAction::make('edit')->table($this->user), ['store_access' => ['003' => ['on' => true]]])->assertHasNoFormErrors();
    expect($this->user->refresh()->allowed_locations)->toBe(['003']);

    $lw()->callAction(TestAction::make('edit')->table($this->user), ['store_access' => ['003' => ['on' => false]]])->assertHasNoFormErrors();
    expect($this->user->refresh()->allowed_locations)->toBeNull();
});

it('shows the portal user only stock at their locations and limits the cart to it', function () {
    skipWithoutPortal();
    Filament::setCurrentPanel(Filament::getPanel('portal'));
    $this->user->update(['allowed_locations' => ['002']]);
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
