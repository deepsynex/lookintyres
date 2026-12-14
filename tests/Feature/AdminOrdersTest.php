<?php

/*
| Admin → Customers → Orders: who placed each order and what they ordered (order page like the
| shop's order view, without the address / delivery / payment & shipping blocks).
*/

use App\Filament\Resources\Orders\OrderNotes;
use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Filament\Resources\Orders\Pages\ViewOrder;
use App\Models\CompanyUser;
use App\Models\Location;
use App\Models\Order;
use App\Models\StockReservation;
use App\Support\Cart;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Support\Str;
use Livewire\Livewire;

beforeEach(function () {
    config(['api.output' => 'raw']);
    seedApp();
    useTestFeed();
    buildTestFeed();
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    [$this->company] = companyWithKey(['company_name' => 'Tyres Vision', 'price_field' => 'CPRICE1']);
    $this->user = CompanyUser::query()->create(['company_id' => $this->company->id, 'name' => 'Parth Buyer', 'email' => 'parth@tv.test', 'phone' => '0501112222', 'role' => 'owner', 'password' => 'Secret123!'])->refresh();

    $cart = app(Cart::class);
    $cart->add($this->company, 'A1', 2, $this->user);
    $this->order = $cart->placeOrder($this->company, ['shipping_city' => 'Dubai', 'shipping_address' => 'Secret street 9', 'payment_method' => 'cash', 'customer_notes' => 'Call first'], $this->user);
});

it('shows Discount on the order page only when the order has a discount', function () {
    $url = OrderResource::getUrl('view', ['record' => $this->order]);
    expect($this->order->fresh()->hasDiscount())->toBeFalse();
    $this->actingAs(superAdmin())->get($url)->assertOk()->assertSee('Grand total')->assertDontSee('Discount');

    $this->order->items()->first()->update(['discount_amount' => 50]);
    $this->order->update(['discount_amount' => 50]);
    expect($this->order->fresh()->hasDiscount())->toBeTrue();
    $this->actingAs(superAdmin())->get($url)->assertOk()->assertSee('Discount')->assertSee('AED 50.00');
});

it('shows each line\'s Row total in the items table, with or without a discount', function () {
    $url = OrderResource::getUrl('view', ['record' => $this->order]);
    $items = fn () => Str::between($this->actingAs(superAdmin())->get($url)->assertOk()->getContent(), 'Items ordered', 'Order total');

    $line = $this->order->items()->first();
    $line->update(['line_total' => 1234.56]); // a value no other cell has
    expect($items())->toContain('AED 1,234.56');

    // with a discount the Discount column comes in and Row total still has its value
    $line->update(['discount_amount' => 50, 'line_total' => 700]);
    $this->order->update(['discount_amount' => 50]);
    expect($items())->toContain('AED 50.00')->toContain('AED 700.00');
});

it('saves which price each line was charged at', function () {
    expect($this->order->items[0]->price_field)->toBe('CPRICE1');

    // the company switched to SPRICE1 (the default): the next order line says SPRICE1
    $this->user->company->update(['price_field' => 'SPRICE1']);
    $cart = app(Cart::class);
    $cart->add($this->company, 'A1', 1, $this->user);
    $line = $cart->placeOrder($this->company, ['shipping_city' => 'Dubai'], $this->user)->items[0];
    expect($line->price_field)->toBe('SPRICE1')->and($line->unit_price)->toBe('360.00');
});

it('saves who placed the order', function () {
    expect($this->order->company_user_id)->toBe($this->user->id)
        ->and($this->order->placedBy->email)->toBe('parth@tv.test')
        ->and($this->order->company->company_name)->toBe('Tyres Vision');
});

it('lists orders with the company and the user who placed them', function () {
    Livewire::actingAs(superAdmin())->test(ListOrders::class)
        ->assertOk()->assertCanSeeTableRecords([$this->order])
        ->assertSee($this->order->order_number)->assertSee('Tyres Vision')->assertSee('Parth Buyer')
        ->assertTableColumnStateSet('items_count', 1, $this->order)
        ->searchTable('Parth')->assertCanSeeTableRecords([$this->order])
        ->searchTable('nobody')->assertCanNotSeeTableRecords([$this->order]);
});

it('shows the order page without address, delivery or payment details', function () {
    $this->actingAs(superAdmin())->get(OrderResource::getUrl('view', ['record' => $this->order]))->assertOk()
        ->assertSee('#'.$this->order->order_number)
        ->assertSee('Order &amp; account information', false)->assertSee('Parth Buyer')->assertSee('parth@tv.test')
        ->assertSee('Items ordered')->assertSee('#A1')->assertSee('AED 1,125.00')->assertSee('Price field')->assertSee('CPRICE1')
        ->assertSee('Order totals')->assertSee('Grand total')->assertDontSee('Total paid')->assertDontSee('Total refunded')->assertDontSee('Total due')->assertSee('Order placed by Parth Buyer')
        ->assertDontSee('Secret street 9')->assertDontSee('Payment method')->assertDontSee('Cash on delivery')
        ->assertDontSee('Shipping address')->assertDontSee('Delivery');
});

it('shows "Notes for this order" on the order page and saves status + comment with Update', function () {
    $this->actingAs(superAdmin())->get(OrderResource::getUrl('view', ['record' => $this->order]))->assertOk()
        ->assertSee('Notes for this order')->assertSee('Visible to customer')->assertSee('Comments history')
        ->assertDontSee('Update status');

    Livewire::actingAs(superAdmin())->test(OrderNotes::class, ['order' => $this->order])
        ->assertSet('data.order_status', 'pending')
        ->assertSet('data.payment_status', null) // status only: payment is changed with Edit on Order information
        ->set('data.order_status', 'processing')->set('data.comment', 'Fitted at the outlet')
        ->call('update')->assertHasNoErrors()->assertDispatched('order-updated')
        ->assertSee('Fitted at the outlet')->assertSee('Status: Pending → Processing')
        ->assertSet('data.comment', null); // form cleared for the next note

    $order = $this->order->refresh();
    expect($order->order_status)->toBe('processing')->and($order->payment_status)->toBe('unpaid') // unchanged
        ->and($order->history)->toHaveCount(1);
});

it('cannot create, edit or delete orders in the admin', function () {
    expect(OrderResource::canCreate())->toBeFalse()
        ->and(OrderResource::canEdit($this->order))->toBeFalse()
        ->and(OrderResource::canDelete($this->order))->toBeFalse()
        ->and(OrderResource::getNavigationBadge())->toBe('1');
});

it('edits the order information from the Edit button and logs it in the history', function () {
    $lw = Livewire::actingAs(superAdmin())->test(ViewOrder::class, ['record' => $this->order->getRouteKey()]);
    $lw->callAction(TestAction::make('editOrderInfo')->schemaComponent('orderInfo'), [
        'order_date' => '2026-11-27 09:30',
        'order_status' => 'confirmed',
        'payment_status' => 'pending',
        'customer_notes' => 'Call before delivery',
        'internal_notes' => 'VIP dealer',
    ])->assertHasNoActionErrors();

    $order = $this->order->refresh();
    expect($order->order_status)->toBe('confirmed')->and($order->payment_status)->toBe('pending')
        ->and($order->customer_notes)->toBe('Call before delivery')->and($order->internal_notes)->toBe('VIP dealer')
        ->and($order->order_date->format('Y-m-d H:i'))->toBe('2026-11-27 09:30')
        ->and($order->history)->toHaveCount(1)
        ->and($order->history->first()->properties['visible_to_customer'])->toBeFalse();

    $lw->assertSee('VIP dealer')->assertDispatched('order-updated');
    Livewire::actingAs(superAdmin())->test(OrderNotes::class, ['order' => $order])
        ->assertSee('Status: Pending → Confirmed')->assertSet('data.order_status', 'confirmed');

    // nothing changed -> no history entry
    $lw->callAction(TestAction::make('editOrderInfo')->schemaComponent('orderInfo'));
    expect($order->refresh()->history)->toHaveCount(1);
});

it('shows on the order page which stores hold the ordered stock', function () {
    $alloc = StockReservation::query()->where('order_item_id', $this->order->items->first()->id)->pluck('quantity', 'location')->all();
    expect($alloc)->not->toBeEmpty();
    $store = (string) array_key_first($alloc);

    $this->actingAs(superAdmin())->get(OrderResource::getUrl('view', ['record' => $this->order]))->assertOk()
        ->assertSee('Store (stock hold)')->assertSee(Location::nameFor($store) ?? $store)->assertSee('Hold until completed or cancelled');

    $this->order->update(['order_status' => 'completed']);
    $this->actingAs(superAdmin())->get(OrderResource::getUrl('view', ['record' => $this->order]))->assertOk()
        ->assertSee('Released')->assertDontSee('Hold until completed or cancelled');

    // the customer's order page shows the stores too, without the admin wording
    $this->actingAs($this->user, 'company')->get(App\Portal\Resources\Orders\OrderResource::getUrl('view', ['record' => $this->order], panel: 'portal'))
        ->assertOk()->assertDontSee('Store (stock hold)')->assertSee('Store')->assertDontSee('Reserved for you'); // completed: no longer reserved
});

it('emails the customer when an admin changes the order status, with the comment only when it is visible to them', function () {
    Illuminate\Support\Facades\Mail::fake();
    config(['site.enquiry_email' => 'admin@lookintyre.test']);

    // a comment only, status unchanged: no email
    Livewire::actingAs(superAdmin())->test(OrderNotes::class, ['order' => $this->order])
        ->set('data.comment', 'Called the customer')->call('update')->assertHasNoErrors();
    Illuminate\Support\Facades\Mail::assertNothingQueued();

    // status changed, internal comment: email without the comment, to the customer only
    Livewire::actingAs(superAdmin())->test(OrderNotes::class, ['order' => $this->order])
        ->set('data.order_status', 'confirmed')->set('data.comment', 'Internal: stock checked')->call('update')->assertHasNoErrors();
    Illuminate\Support\Facades\Mail::assertQueued(App\Mail\OrderStatusMail::class, fn (App\Mail\OrderStatusMail $m) => $m->hasTo('parth@tv.test')
        && ! $m->hasBcc('admin@lookintyre.test') && $m->oldStatus === 'pending' && $m->newStatus === 'confirmed' && $m->comment === null);

    // status changed with a comment marked visible to the customer: the comment is in the email
    Livewire::actingAs(superAdmin())->test(OrderNotes::class, ['order' => $this->order->refresh()])
        ->set('data.order_status', 'completed')->set('data.comment', 'Delivered this morning')->set('data.visible_to_customer', true)
        ->call('update')->assertHasNoErrors();
    Illuminate\Support\Facades\Mail::assertQueued(App\Mail\OrderStatusMail::class, fn (App\Mail\OrderStatusMail $m) => $m->newStatus === 'completed' && $m->comment === 'Delivered this morning');
    Illuminate\Support\Facades\Mail::assertQueued(App\Mail\OrderStatusMail::class, 2);

    $html = (new App\Mail\OrderStatusMail($this->order->refresh(), 'confirmed', 'completed', 'Delivered this morning'))->render();
    expect($html)->toContain($this->order->order_number.' is now Completed')->toContain('Delivered this morning')
        ->toContain('Items ordered')->toContain('Grand total')->not->toContain('Internal: stock checked');
});

it('emails the customer when the status is changed with Edit on Order information, not for other edits', function () {
    Illuminate\Support\Facades\Mail::fake();
    $lw = Livewire::actingAs(superAdmin())->test(ViewOrder::class, ['record' => $this->order->getRouteKey()]);

    $lw->callAction(TestAction::make('editOrderInfo')->schemaComponent('orderInfo'), ['internal_notes' => 'VIP dealer'])->assertHasNoActionErrors();
    Illuminate\Support\Facades\Mail::assertNothingQueued();

    $lw->callAction(TestAction::make('editOrderInfo')->schemaComponent('orderInfo'), ['order_status' => 'cancelled'])->assertHasNoActionErrors();
    Illuminate\Support\Facades\Mail::assertQueued(App\Mail\OrderStatusMail::class, fn (App\Mail\OrderStatusMail $m) => $m->hasTo('parth@tv.test') && $m->oldStatus === 'pending' && $m->newStatus === 'cancelled');
});
