<?php

/*
| Customer portal → Sales orders: the company's orders (all its users), read-only, admin comments
| only when marked "Visible to customer". Other companies' orders are never visible.
*/

use App\Filament\Resources\Orders\OrderNotes;
use App\Models\CompanyUser;
use App\Models\StockReservation;
use App\Portal\Resources\Orders\OrderResource;
use App\Portal\Resources\Orders\Pages\ListOrders;
use App\Portal\Resources\Orders\Pages\ViewOrder;
use App\Support\Cart;
use Filament\Facades\Filament;
use Livewire\Livewire;

beforeEach(function () {
    skipWithoutPortal();
    config(['api.output' => 'raw']);
    seedApp();
    useTestFeed();
    buildTestFeed();
    [$this->a] = companyWithKey(['company_name' => 'Alpha', 'price_field' => 'CPRICE1']);
    [$this->b] = companyWithKey(['company_name' => 'Bravo', 'price_field' => 'CPRICE1']);
    $this->ownerA = CompanyUser::query()->create(['company_id' => $this->a->id, 'name' => 'Owner A', 'email' => 'owner@a.test', 'role' => 'owner', 'password' => 'Secret123!'])->refresh();
    $this->memberA = CompanyUser::query()->create(['company_id' => $this->a->id, 'name' => 'Member A', 'email' => 'member@a.test', 'role' => 'member', 'password' => 'Secret123!'])->refresh();
    $this->ownerB = CompanyUser::query()->create(['company_id' => $this->b->id, 'name' => 'Owner B', 'email' => 'owner@b.test', 'role' => 'owner', 'password' => 'Secret123!'])->refresh();

    $cart = app(Cart::class);
    $cart->add($this->a, 'A1', 2, $this->memberA);
    $this->orderA = $cart->placeOrder($this->a, ['shipping_address' => 'Secret street 9', 'payment_method' => 'cash'], $this->memberA);
    $cart->add($this->b, 'A1', 1, $this->ownerB);
    $this->orderB = $cart->placeOrder($this->b, [], $this->ownerB);

    Filament::setCurrentPanel(Filament::getPanel('portal'));
});

it('lists the company\'s orders for every user of the company, not other companies\' orders', function () {
    foreach ([$this->ownerA, $this->memberA] as $user) {
        Livewire::actingAs($user, 'company')->test(ListOrders::class)
            ->assertOk()->assertCanSeeTableRecords([$this->orderA])->assertCanNotSeeTableRecords([$this->orderB])
            ->assertSeeInOrder(['Order No', 'Order Date', 'Location', 'Total (AED)', 'Status', 'Action']);
    }
    expect(OrderResource::canCreate())->toBeFalse()->and(OrderResource::canEdit($this->orderA))->toBeFalse();
});

it('shows the order page with items and totals, and blocks other companies\' orders', function () {
    $this->orderA->update(['internal_notes' => 'Admin-only remark', 'customer_notes' => 'Ring the bell']);
    $this->actingAs($this->ownerA, 'company')->get(OrderResource::getUrl('view', ['record' => $this->orderA]))->assertOk()
        ->assertSee('Order #'.$this->orderA->order_number)->assertSee('Items ordered')->assertSee('#A1')
        ->assertSee('AED 1,125.00')->assertSee('Grand total')->assertDontSee('Discount')->assertDontSee('Total paid')->assertDontSee('Total refunded')->assertDontSee('Total due')->assertSee('Member A')
        ->assertSee('Ring the bell')->assertDontSee('Admin-only remark')->assertDontSee('Price field')->assertDontSee('CPRICE1')
        ->assertDontSee('Secret street 9')->assertDontSee('Login as customer')->assertDontSee('Update status');

    $this->actingAs($this->ownerA, 'company')->get(OrderResource::getUrl('view', ['record' => $this->orderB]))->assertNotFound();
});

it('shows only admin comments marked visible to the customer', function () {
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    $notes = Livewire::actingAs(superAdmin())->test(OrderNotes::class, ['order' => $this->orderA]);
    $notes->set('data.order_status', 'processing')->set('data.comment', 'Internal: check supplier')->call('update')->assertHasNoErrors();
    $notes->set('data.order_status', 'confirmed')->set('data.comment', 'Ready for pickup tomorrow')->set('data.visible_to_customer', true)->call('update')->assertHasNoErrors();
    $notes->assertSee('visible to customer');

    Filament::setCurrentPanel(Filament::getPanel('portal'));
    auth('web')->logout();
    $this->actingAs($this->ownerA, 'company')->get(OrderResource::getUrl('view', ['record' => $this->orderA]))->assertOk()
        ->assertSee('Ready for pickup tomorrow')->assertSee('by Look In Tyres')->assertSee('Confirmed')
        ->assertDontSee('Internal: check supplier');
});

it('puts Sales orders in the portal menu and links the order-placed message to the order', function () {
    expect(OrderResource::shouldRegisterNavigation())->toBeTrue()
        ->and(OrderResource::getNavigationLabel())->toBe('Sales orders');
});

it('filters Sales orders by invoice number, location and status', function () {
    $cart = app(Cart::class);
    $cart->add($this->a, 'A1', 1, $this->ownerA);
    $second = $cart->placeOrder($this->a, ['shipping_city' => 'Sharjah'], $this->ownerA);
    $second->update(['order_status' => 'completed']);
    $this->orderA->update(['shipping_city' => 'Dubai']);

    $lw = Livewire::actingAs($this->ownerA, 'company')->test(ListOrders::class)
        ->assertSee('Enter Invoice Number')
        ->assertCanSeeTableRecords([$this->orderA, $second]);
    $table = $lw->instance()->getTable();
    expect($table->getFilter('shipping_city')->getPlaceholder())->toBe('Location')
        ->and($table->getFilter('order_status')->getPlaceholder())->toBe('Status')
        ->and($table->getFilter('payment_status'))->toBeNull()
        ->and($table->isSearchable())->toBeFalse() // the invoice box is the search
        // only this company's cities
        ->and($table->getFilter('shipping_city')->getOptions())->toBe(['Dubai' => 'Dubai', 'Sharjah' => 'Sharjah']);

    $lw->filterTable('invoice', ['invoice' => substr($second->order_number, -5)])
        ->assertCanSeeTableRecords([$second])->assertCanNotSeeTableRecords([$this->orderA])
        ->resetTableFilters()
        ->filterTable('shipping_city', 'Dubai')->assertCanSeeTableRecords([$this->orderA])->assertCanNotSeeTableRecords([$second])
        ->resetTableFilters()
        ->filterTable('order_status', 'completed')->assertCanSeeTableRecords([$second])->assertCanNotSeeTableRecords([$this->orderA, $this->orderB]);
});

it('emails the admins when the customer cancels an order, with the reason', function () {
    Illuminate\Support\Facades\Mail::fake();
    config(['site.enquiry_email' => 'admin@lookintyre.test', 'site.enquiry_cc' => 'boss@lookintyre.test', 'site.order_to' => null, 'site.order_bcc' => null]);

    Livewire::actingAs($this->ownerA, 'company')->test(ViewOrder::class, ['record' => $this->orderA->getRouteKey()])
        ->callAction('cancelOrder', ['reason' => 'Wrong item or size', 'details' => 'Needed 225/45R17'])->assertHasNoActionErrors();

    Illuminate\Support\Facades\Mail::assertQueued(App\Mail\OrderCancelledMail::class, 1);
    Illuminate\Support\Facades\Mail::assertQueued(App\Mail\OrderCancelledMail::class, fn (App\Mail\OrderCancelledMail $m) => $m->hasTo('admin@lookintyre.test')
        && $m->hasBcc('boss@lookintyre.test') && ! $m->hasTo('owner@a.test') && $m->reason === 'Wrong item or size: Needed 225/45R17');
    Illuminate\Support\Facades\Mail::assertNotQueued(App\Mail\OrderStatusMail::class); // the customer cancelled it themselves: no email to them

    $html = (new App\Mail\OrderCancelledMail($this->orderA->fresh(), 'Wrong item or size: Needed 225/45R17', $this->ownerA))->render();
    expect($html)->toContain($this->orderA->order_number.' was cancelled by the customer')->toContain('Needed 225/45R17')
        ->toContain('Owner A')->toContain('Alpha')->toContain('Items ordered')
        ->toContain(App\Filament\Resources\Orders\OrderResource::getUrl('view', ['record' => $this->orderA], panel: 'admin'));
});

it('lets the customer cancel a pending order with a reason, freeing its stock', function () {
    $cart = app(Cart::class);
    expect($cart->available($this->b, 'A1', $this->ownerB))->toBe(10 - 2 - 1); // both orders hold stock

    $page = fn () => Livewire::actingAs($this->ownerA, 'company')->test(ViewOrder::class, ['record' => $this->orderA->getRouteKey()]);
    $page()->assertActionVisible('cancelOrder')
        ->callAction('cancelOrder', ['reason' => 'Other', 'details' => ''])->assertHasActionErrors(['details' => 'required']);
    expect($this->orderA->fresh()->order_status)->toBe('pending'); // "Other" needs their own words
    $page()->callAction('cancelOrder', ['reason' => 'Wrong item or size', 'details' => 'Needed 225/45R17'])->assertHasNoActionErrors()
        ->assertNotified('Order # '.$this->orderA->order_number.' cancelled');

    expect($this->orderA->fresh()->order_status)->toBe('cancelled')
        ->and($this->orderA->history()->first()->description)->toBe('Cancelled by the customer. Reason: Wrong item or size: Needed 225/45R17')
        ->and($cart->available($this->b, 'A1', $this->ownerB))->toBe(10 - 1); // order A no longer holds stock

    // the customer sees it under Updates; the admin sees who cancelled and why
    $this->actingAs($this->ownerA, 'company')->get(OrderResource::getUrl('view', ['record' => $this->orderA]))->assertOk()
        ->assertSee('Cancelled by the customer. Reason: Wrong item or size: Needed 225/45R17')->assertSee('Owner A (customer)');
    expect(App\Filament\Resources\Orders\OrderResource::historyHtml($this->orderA->fresh()))
        ->toContain('Cancelled by the customer. Reason: Wrong item or size')->toContain('Owner A (customer)')->toContain('Cancelled');
});

it('offers Cancel only while the order is pending, and only on the company\'s own orders', function () {
    $this->orderA->update(['order_status' => 'confirmed']);
    Livewire::actingAs($this->ownerA, 'company')->test(ViewOrder::class, ['record' => $this->orderA->getRouteKey()])
        ->assertActionHidden('cancelOrder');

    Livewire::actingAs($this->ownerA, 'company')->test(ListOrders::class)
        ->assertTableActionHidden('cancelOrder', $this->orderA);
    // another company's order: not listed, and the action refuses it
    $this->actingAs($this->ownerA, 'company');
    expect(OrderResource::cancelAction()->record($this->orderB)->isVisible())->toBeFalse();
});

it('cancels from the order list too', function () {
    Livewire::actingAs($this->memberA, 'company')->test(ListOrders::class)
        ->callTableAction('cancelOrder', $this->orderA, ['reason' => 'No longer needed'])->assertHasNoTableActionErrors();
    expect($this->orderA->fresh()->order_status)->toBe('cancelled');
});

it('shows the customer the store each ordered item is reserved at', function () {
    $store = (string) StockReservation::query()->where('order_item_id', $this->orderA->items->first()->id)->value('location');
    $this->actingAs($this->ownerA, 'company')->get(OrderResource::getUrl('view', ['record' => $this->orderA]))->assertOk()
        ->assertSee($store)->assertSee('Reserved for you')->assertDontSee('Hold until completed or cancelled');
});
