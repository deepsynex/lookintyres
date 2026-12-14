<?php

/*
| Customer cart (portal): rows in the carts table, one per item per company. Fixture: A1 price (CPRICE1)
| 1125, stock 4@001 + 6@002 = 10; A2 price 410.5, stock 0.
*/

use App\Models\CartItem;
use App\Models\CompanyUser;
use App\Models\Order;
use App\Portal\Livewire\CartButton;
use App\Portal\Pages\Cart;
use App\Portal\Pages\Checkout;
use App\Portal\Resources\Orders\OrderResource;
use App\Support\Cart as CartService;
use Filament\Facades\Filament;
use Livewire\Livewire;

beforeEach(function () {
    skipWithoutPortal();
    config(['api.output' => 'raw']);
    seedApp();
    useTestFeed();
    buildTestFeed();
    Filament::setCurrentPanel(Filament::getPanel('portal'));
    [$this->company] = companyWithKey(['company_name' => 'Alpha', 'emirate' => 'Dubai', 'price_field' => 'CPRICE1']);
    $this->owner = CompanyUser::query()->create(['company_id' => $this->company->id, 'name' => 'Owner A', 'email' => 'owner@a.test', 'role' => 'owner', 'password' => 'Secret123!'])->refresh();
    $this->cart = app(CartService::class);
});

it('shows the cart lines, totals and the count on the top-bar cart icon', function () {
    $this->cart->add($this->company, 'A1', 2, $this->owner);

    $this->actingAs($this->owner, 'company')->get('/cart')->assertOk()
        ->assertSee('My Cart')->assertSee('MIC 205/55R16 91V PILOT SPORT 5')->assertSee('Location : ', false)->assertSee('001, 002')
        ->assertSee('Price : AED 1,125', false)->assertSee('AED 2,250')->assertDontSee('Update Cart')
        ->assertSee('Cart Totals')->assertSee('Items Total (Excl. VAT)')->assertSee('Grand Total (Incl.Tax)')->assertSee('Proceed to Checkout');
    Livewire::actingAs($this->owner, 'company')->test(CartButton::class)->assertSee('Cart (1 items)');
});

it('merges the same item and never goes above the stock', function () {
    expect($this->cart->add($this->company, 'A1', 6))->toBe(6);
    expect(fn () => $this->cart->add($this->company, 'A1', 6)) // stock 10: refused, not cut down
        ->toThrow(RuntimeException::class, 'Not enough items for sale. Only 4 left (6 already in your cart).');
    expect($this->cart->add($this->company, 'A1', 4))->toBe(10);
    expect(fn () => $this->cart->add($this->company, 'A1', 1))->toThrow(RuntimeException::class, 'None left (10 already in your cart)');
    expect(fn () => $this->cart->add($this->company, 'A2', 1))->toThrow(RuntimeException::class); // no stock
});

it('changes a quantity and removes a line, keeping the totals right', function () {
    $this->cart->add($this->company, 'A1', 1, $this->owner);
    $line = $this->cart->items($this->company)->first();

    $lw = Livewire::actingAs($this->owner, 'company')->test(Cart::class)->assertSet('qty', [$line->id => 1]);

    // the page calls updateCart() itself half a second after a quantity change (no button, no pop-up)
    $lw->set('qty.'.$line->id, 3);
    expect($this->cart->totals($this->company)['subtotal'])->toBe(1125.0);
    $lw->call('updateCart')->assertNotNotified('Cart updated')->assertSee('AED 3,375');
    expect($this->cart->totals($this->company))->toBe(['subtotal' => 3375.0, 'tax' => 0.0, 'total' => 3375.0]); // no VATPER in the fixture

    // never above the stock the user may order (10) or below 1
    $lw->set('qty.'.$line->id, 11)->call('updateCart')->assertNotified('Quantity not saved');
    $lw->set('qty.'.$line->id, 0)->call('updateCart')->assertNotified('Quantity not saved');
    expect((int) $line->fresh()->quantity)->toBe(3);

    $lw->call('removeLine', $line->id)->assertNotified('Item removed')->assertSee('Your cart is empty');
    expect($this->cart->count($this->company))->toBe(0);
});

it('places the order: number, pending, delivery details; the cart is then empty', function () {
    $this->cart->add($this->company, 'A1', 2, $this->owner);

    // Cart -> Proceed to Checkout (a changed quantity is saved on the way)
    $line = $this->cart->items($this->company)->first();
    Livewire::actingAs($this->owner, 'company')->test(Cart::class)->set('qty.'.$line->id, 2)->call('proceedToCheckout')->assertRedirect(Checkout::getUrl());

    // the form starts with the dealer's details; "Your order" lists the lines and totals
    $lw = Livewire::actingAs($this->owner, 'company')->test(Checkout::class)
        ->assertSchemaStateSet(['delivery_first_name' => 'Owner', 'delivery_last_name' => 'A', 'delivery_company' => 'Alpha', 'shipping_city' => 'Dubai', 'delivery_email' => 'owner@a.test'])
        ->assertSee('Delivery Details')->assertSee('Additional information')->assertSee('Your order')
        ->assertSee('MIC 205/55R16 91V PILOT SPORT 5')->assertSee('Items Total (Excl. VAT)')->assertSee('AED 2,250')->assertSee('Place order');

    // required fields
    $lw->fillForm(['delivery_mobile' => '', 'shipping_address' => ''])->call('placeOrder')->assertHasFormErrors(['delivery_mobile', 'shipping_address']);
    expect(Order::query()->count())->toBe(0);

    $lw->fillForm(['delivery_first_name' => 'Hetal', 'delivery_last_name' => 'Patel', 'delivery_company' => 'DSP Trade Hub FZ LLC', 'delivery_mobile' => '+971501234567',
        'shipping_city' => 'Dubai', 'delivery_email' => 'info@dsp.test', 'shipping_address' => 'Al Quoz 3', 'shipping_complete_address' => 'Warehouse 12', 'customer_notes' => 'Morning delivery'])
        ->call('placeOrder')->assertHasNoFormErrors()
        ->assertRedirect(OrderResource::getUrl('view', ['record' => Order::query()->first()]));

    $order = Order::query()->where('customer_id', $this->company->id)->first();
    expect($order->order_number)->toBe('ORD-'.now()->year.'-00001')
        ->and($order->order_status)->toBe('pending')->and($order->payment_status)->toBe('unpaid')
        ->and($order->shipping_city)->toBe('Dubai')->and($order->grand_total)->toBe('2250.00')
        ->and($order->only(['delivery_first_name', 'delivery_last_name', 'delivery_company', 'delivery_mobile', 'delivery_email', 'shipping_address', 'shipping_complete_address', 'customer_notes']))
        ->toBe(['delivery_first_name' => 'Hetal', 'delivery_last_name' => 'Patel', 'delivery_company' => 'DSP Trade Hub FZ LLC', 'delivery_mobile' => '+971501234567', 'delivery_email' => 'info@dsp.test', 'shipping_address' => 'Al Quoz 3', 'shipping_complete_address' => 'Warehouse 12', 'customer_notes' => 'Morning delivery'])
        ->and($order->order_date)->not->toBeNull()
        ->and($order->items)->toHaveCount(1)->and($order->items[0]->sku)->toBe('A1')
        ->and($this->cart->count($this->company))->toBe(0); // cart emptied

    // the next order gets the next number
    $this->cart->add($this->company, 'A1', 1, $this->owner);
    expect($this->cart->placeOrder($this->company, ['shipping_city' => 'Dubai'])->order_number)->toBe('ORD-'.now()->year.'-00002');
});

it('keeps the cart in its own carts table, not in orders', function () {
    $this->cart->add($this->company, 'A1', 2, $this->owner);

    expect(CartItem::query()->where('customer_id', $this->company->id)->first())
        ->sku->toBe('A1')->company_user_id->toBe($this->owner->id)
        ->and(Order::query()->count())->toBe(0); // nothing in orders until the order is placed
});

it('caps each store at 100 in the cart, even with more stock', function () {
    // A1 has 4 @001 + 6 @002 in the fixture: rebuild the feed with 250 @001
    $stock = json_decode(file_get_contents(base_path('tests/Fixtures/stock.json')), true);
    $stock[0]['STOCK'] = 250;
    file_put_contents(storage_path('app/private/feed-test/stock.json'), json_encode($stock));
    buildTestFeed();
    $cart = app(CartService::class);
    expect($cart->available($this->company, 'A1'))->toBe(256);

    expect($cart->orderable($this->company, 'A1'))->toBe(106) // 001: 100 (of 250) + 002: 6
        ->and($cart->add($this->company, 'A1', 80))->toBe(80);
    expect(fn () => $cart->add($this->company, 'A1', 80))->toThrow(RuntimeException::class, 'Only 26 left'); // not 160
});

it('sends an empty cart from the checkout back to the cart', function () {
    Livewire::actingAs($this->owner, 'company')->test(Checkout::class)->assertRedirect(Cart::getUrl());
});

it('emails "order placed" to the customer with the admins on BCC', function () {
    Illuminate\Support\Facades\Mail::fake();
    config(['site.enquiry_email' => 'admin@lookintyre.test, sales@lookintyre.test', 'site.enquiry_cc' => 'boss@lookintyre.test']);
    $this->cart->add($this->company, 'A1', 2, $this->owner);

    Livewire::actingAs($this->owner, 'company')->test(Checkout::class)
        ->fillForm(['delivery_mobile' => '+971501234567', 'delivery_email' => 'info@dsp.test', 'shipping_address' => 'Al Quoz 3', 'customer_notes' => 'Morning delivery'])
        ->call('placeOrder')->assertHasNoFormErrors();

    $order = Order::query()->where('customer_id', $this->company->id)->first();
    Illuminate\Support\Facades\Mail::assertQueued(App\Mail\OrderPlacedMail::class, 1);
    Illuminate\Support\Facades\Mail::assertQueued(App\Mail\OrderPlacedMail::class, fn (App\Mail\OrderPlacedMail $m) => $m->order->is($order)
        && $m->hasTo('info@dsp.test') && ! $m->hasCc('admin@lookintyre.test')
        && $m->hasBcc('admin@lookintyre.test') && $m->hasBcc('sales@lookintyre.test') && $m->hasBcc('boss@lookintyre.test'));

    $html = (new App\Mail\OrderPlacedMail($order))->render();
    expect($html)->toContain($order->order_number)->toContain('Status')->toContain('Pending')->toContain('MIC 205/55R16 91V PILOT SPORT 5')->toContain('#A1')
        ->toContain('Items ordered')->toContain('Grand total')->toContain('AED 2,250')->toContain('Morning delivery')
        ->toContain('Al Quoz 3')->toContain(OrderResource::getUrl('view', ['record' => $order], panel: 'portal'));
});

it('sends the hidden admin copy to .env ORDER_MAIL_BCC when it is set', function () {
    Illuminate\Support\Facades\Mail::fake();
    config(['site.enquiry_email' => 'admin@lookintyre.test', 'site.enquiry_cc' => 'boss@lookintyre.test', 'site.order_bcc' => 'orders@lookintyre.test, desk@lookintyre.test']);
    $this->cart->add($this->company, 'A1', 2, $this->owner);

    Livewire::actingAs($this->owner, 'company')->test(Checkout::class)
        ->fillForm(['delivery_mobile' => '+971501234567', 'delivery_email' => 'info@dsp.test', 'shipping_address' => 'Al Quoz 3'])
        ->call('placeOrder')->assertHasNoFormErrors();

    Illuminate\Support\Facades\Mail::assertQueued(App\Mail\OrderPlacedMail::class, fn (App\Mail\OrderPlacedMail $m) => $m->hasTo('info@dsp.test')
        && $m->hasBcc('orders@lookintyre.test') && $m->hasBcc('desk@lookintyre.test')
        && ! $m->hasBcc('admin@lookintyre.test') && ! $m->hasBcc('boss@lookintyre.test'));
});

it('does not email anybody when the order is not placed', function () {
    Illuminate\Support\Facades\Mail::fake();
    $this->cart->add($this->company, 'A1', 2, $this->owner);

    Livewire::actingAs($this->owner, 'company')->test(Checkout::class)
        ->fillForm(['delivery_mobile' => '', 'shipping_address' => ''])->call('placeOrder')->assertHasFormErrors(['delivery_mobile']);

    expect(Order::query()->count())->toBe(0);
    Illuminate\Support\Facades\Mail::assertNothingQueued();
});
