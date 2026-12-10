<?php

/*
| Max qty per store for a portal user (user form: a box next to each store). The user sees and can
| order at most that many of an item from that store (shown as a plain number); empty box = 100.
|
| Fixture stock: A1 4 @001 + 6 @002, A5 1 @001 + 2 @003.
*/

use App\Filament\Resources\Companies\Pages\EditCompany;
use App\Filament\Resources\Companies\RelationManagers\UsersRelationManager;
use App\Models\CompanyUser;
use App\Portal\Pages\ProductBrowser;
use App\Support\Cart;
use App\Support\VisibleStock;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Livewire\Livewire;

beforeEach(function () {
    config(['api.output' => 'raw']);
    seedApp();
    useTestFeed();
    buildTestFeed();
    [$this->company] = companyWithKey();
    $this->user = CompanyUser::query()->create(['company_id' => $this->company->id, 'name' => 'Store user', 'email' => 'store@a.test', 'role' => 'member', 'password' => 'Secret123!'])->refresh();
});

it('caps each store by the user\'s max qty, 100 when empty', function () {
    $this->user->update(['store_max_qty' => ['001' => 3]]);
    $v = VisibleStock::forStores(['001' => 4, '002' => 6, '003' => 250], $this->user->refresh());

    expect($v['stores'])->toBe(['001' => ['qty' => 3, 'more' => true], '002' => ['qty' => 6, 'more' => false], '003' => ['qty' => 100, 'more' => true]])
        ->and($v['total'])->toBe(109)->and($v['more'])->toBeTrue()
        ->and(VisibleStock::label($v['total']))->toBe('109');
});

it('saves the ticks and the max qty boxes from the admin user form', function () {
    $lw = fn () => Livewire::actingAs(superAdmin())->test(UsersRelationManager::class, ['ownerRecord' => $this->company, 'pageClass' => EditCompany::class]);

    $lw()->callAction(TestAction::make('edit')->table($this->user), [
        'store_access' => ['001' => ['on' => true, 'max' => 2], '002' => ['on' => true, 'max' => null], '003' => ['on' => false, 'max' => 50]],
    ])->assertHasNoFormErrors();

    $u = $this->user->refresh();
    expect($u->allowed_locations)->toBe(['001', '002'])
        ->and($u->store_max_qty)->toBe(['001' => 2, '003' => 50])
        ->and($u->storeMax('001'))->toBe(2)->and($u->storeMax('002'))->toBe(100)
        ->and($u->store_access['001'])->toBe(['on' => true, 'max' => 2]); // filled back into the form

    // a max qty of 0 is refused
    $lw()->callAction(TestAction::make('edit')->table($u), ['store_access' => ['001' => ['on' => true, 'max' => 0]]])
        ->assertHasFormErrors(['store_access.001.max']);
});

it('uses the max qty in the Product browser stock, the eye pop-up, Order Qty and the cart', function () {
    skipWithoutPortal();
    Filament::setCurrentPanel(Filament::getPanel('portal'));
    $this->user->update(['store_max_qty' => ['001' => 2]]); // A1: 001 shows 2 (of 4) + 002: 6 = 8+
    $user = $this->user->refresh();

    $lw = Livewire::actingAs($user, 'company')->test(ProductBrowser::class)
        ->assertTableColumnStateSet('stock', '8', 'A1') // no "+"
        ->assertTableColumnStateSet('order_qty', 8, 'A1');

    $action = $lw->mountAction(TestAction::make('storeStock')->table('A1'))->instance()->getMountedAction();
    $html = (string) $action->getModalContent();
    expect($html)->toContain('>2<')->toContain('>6<')->toContain('>8<')->not->toContain('+');

    $cart = app(Cart::class);
    expect($cart->orderable($this->company, 'A1', $user))->toBe(8)
        ->and($cart->add($this->company, 'A1', 8, $user))->toBe(8);
    expect(fn () => $cart->add($this->company, 'A1', 1, $user))->toThrow(RuntimeException::class, 'Not enough items for sale');
});

it('does not list stores without stock in the eye pop-up', function () {
    skipWithoutPortal();
    Filament::setCurrentPanel(Filament::getPanel('portal'));
    // A2 has 0 @002 only -> no rows; A1 at a user who also sees 003 (no A1 there) -> 001 and 002 only
    $lw = Livewire::actingAs($this->user, 'company')->test(ProductBrowser::class);
    $html = (string) $lw->mountAction(TestAction::make('storeStock')->table('A1'))->instance()->getMountedAction()->getModalContent();
    expect($html)->toContain('001')->toContain('002')->not->toContain('Out of stock');
});
it('only accepts digits in the max qty box', function () {
    $lw = Livewire::actingAs(superAdmin())->test(UsersRelationManager::class, ['ownerRecord' => $this->company, 'pageClass' => EditCompany::class]);

    // the box blocks non-digit keys and pastes in the browser
    $lw->mountAction(TestAction::make('edit')->table($this->user));
    $schema = $lw->instance()->getSchema($lw->instance()->getMountedActionSchemaName());
    $box = collect($schema->getFlatFields(withAbsoluteKeys: true))->first(fn ($f) => str_ends_with($f->getName(), 'store_access.001.max'));
    expect($box)->not->toBeNull()
        ->and($box->getExtraInputAttributes())->toMatchArray(['inputmode' => 'numeric', 'pattern' => '[0-9]*'])
        ->and($box->getExtraInputAttributes())->toHaveKey('x-on:keydown')->toHaveKey('x-on:paste');

    // and the server refuses anything that is not a whole number
    foreach (['abc', '1e3', '2.5', '-4'] as $bad) {
        Livewire::actingAs(superAdmin())->test(UsersRelationManager::class, ['ownerRecord' => $this->company, 'pageClass' => EditCompany::class])
            ->callAction(TestAction::make('edit')->table($this->user), ['store_access' => ['001' => ['on' => true, 'max' => $bad]]])
            ->assertHasFormErrors(['store_access.001.max']);
    }
    expect($this->user->refresh()->store_max_qty)->toBeNull();
});

it('shows the stock per store in the Stock column hover card', function () {
    skipWithoutPortal();
    Filament::setCurrentPanel(Filament::getPanel('portal'));
    $this->user->update(['store_max_qty' => ['001' => 2]]);

    $lw = Livewire::actingAs($this->user->refresh(), 'company')->test(ProductBrowser::class);
    $feed = app(\App\Feed\FeedRepository::class);
    $details = fn (string $code) => $lw->instance()->stockDetails($feed->rawProduct($feed->product($code)));

    expect($details('A1'))->toBe(['stores' => ['001' => '2', '002' => '6'], 'total' => '8', 'has' => true]) // 001 capped at 2
        ->and($details('A5')['stores'])->toBe(['001' => '1', '003' => '2']);

    // the card is in the page with the same Store / Stock / Total table as the pop-up
    $lw->assertSeeHtml('x-teleport="body"')->assertSee('Store')->assertSee('Total');
});
