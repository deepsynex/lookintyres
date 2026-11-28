<?php

/*
| Per-user stock locations: a portal user can be limited to some of the company's locations
| (admin: Company → Portal users; portal: owner's Users page). Nothing ticked = all of the
| company's locations. The portal Product browser and cart use the signed-in user's locations.
|
| Fixture stock: A1 4@001 + 6@002, A2 0@002, A3 -2@003, A5 1@001 + 2@003, ZZ9@004 (orphan).
*/

use App\Filament\Resources\Companies\Pages\ViewCompany;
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
    [$this->company] = companyWithKey(['allowed_locations' => ['001', '002']]);
    $this->user = CompanyUser::query()->create(['company_id' => $this->company->id, 'name' => 'Store 1', 'email' => 'store1@a.test', 'role' => 'member', 'password' => 'Secret123!'])->refresh();
});

it('keeps a user\'s locations within the company\'s', function () {
    expect($this->user->locationList())->toBe(['001', '002']); // nothing ticked: the company's

    $this->user->update(['allowed_locations' => ['002']]);
    expect($this->user->refresh()->locationList())->toBe(['002']);

    $this->user->update(['allowed_locations' => ['002', '003']]); // 003 is not the company's
    expect($this->user->refresh()->locationList())->toBe(['002']);

    $this->user->update(['allowed_locations' => ['003']]); // none still allowed: the company's apply
    expect($this->user->refresh()->locationList())->toBe(['001', '002']);

    $this->company->update(['allowed_locations' => null]);
    $this->user->update(['allowed_locations' => ['003']]);
    expect($this->user->refresh()->locationList())->toBe(['003']); // company sees all: the user's own ticks
});

it('saves the locations from the admin user form, listing only the company\'s locations', function () {
    expect(UsersRelationManager::locationOptions(['001', '002']))->toHaveKeys(['001', '002'])->not->toHaveKey('003');

    Livewire::actingAs(superAdmin())->test(UsersRelationManager::class, ['ownerRecord' => $this->company, 'pageClass' => EditCompany::class])
        ->callAction(TestAction::make('edit')->table($this->user), ['allowed_locations' => ['002']])
        ->assertHasNoFormErrors();
    expect($this->user->refresh()->allowed_locations)->toBe(['002']);

    Livewire::actingAs(superAdmin())->test(UsersRelationManager::class, ['ownerRecord' => $this->company, 'pageClass' => EditCompany::class])
        ->callAction(TestAction::make('edit')->table($this->user), ['allowed_locations' => []])
        ->assertHasNoFormErrors();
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
        ->assertTableColumnStateSet('stock', 6, 'A1');

    $cart = app(Cart::class);
    expect($cart->available($this->company, 'A1', $user))->toBe(6)
        ->and($cart->available($this->company, 'A1'))->toBe(10)
        ->and($cart->add($this->company, 'A1', 50, $user))->toBe(6);
});
