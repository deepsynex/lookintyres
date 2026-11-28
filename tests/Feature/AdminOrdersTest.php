<?php

/*
| Admin → Customers → Orders: who placed each order and what they ordered (order page like the
| shop's order view, without the address / delivery / payment & shipping blocks).
*/

use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Filament\Resources\Orders\Pages\ViewOrder;
use App\Models\CompanyUser;
use App\Models\Order;
use App\Support\Cart;
use Filament\Facades\Filament;
use Livewire\Livewire;

beforeEach(function () {
    config(['api.output' => 'raw']);
    seedApp();
    useTestFeed();
    buildTestFeed();
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    [$this->company] = companyWithKey(['company_name' => 'Tyres Vision']);
    $this->user = CompanyUser::query()->create(['company_id' => $this->company->id, 'name' => 'Parth Buyer', 'email' => 'parth@tv.test', 'phone' => '0501112222', 'role' => 'owner', 'password' => 'Secret123!'])->refresh();

    $cart = app(Cart::class);
    $cart->add($this->company, 'A1', 2, $this->user);
    $this->order = $cart->placeOrder($this->company, ['shipping_city' => 'Dubai', 'shipping_address' => 'Secret street 9', 'payment_method' => 'cash', 'customer_notes' => 'Call first'], $this->user);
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
        ->assertSee('Items ordered')->assertSee('#A1')->assertSee('AED 1,125.00')
        ->assertSee('Order totals')->assertSee('Grand total')->assertSee('Order placed by Parth Buyer')
        ->assertDontSee('Secret street 9')->assertDontSee('Payment method')->assertDontSee('Cash on delivery')
        ->assertDontSee('Shipping address')->assertDontSee('Delivery');
});

it('updates the status with a comment and shows it in the history', function () {
    Livewire::actingAs(superAdmin())->test(ViewOrder::class, ['record' => $this->order->getRouteKey()])
        ->callAction('updateStatus', ['order_status' => 'processing', 'payment_status' => 'paid', 'comment' => 'Fitted at the outlet'])
        ->assertHasNoActionErrors()
        ->assertSee('Fitted at the outlet')->assertSee('Status: Pending → Processing');

    $order = $this->order->refresh();
    expect($order->order_status)->toBe('processing')->and($order->payment_status)->toBe('paid')
        ->and($order->totalDue())->toBe(0.0)->and($order->history)->toHaveCount(1);
});

it('cannot create, edit or delete orders in the admin', function () {
    expect(OrderResource::canCreate())->toBeFalse()
        ->and(OrderResource::canEdit($this->order))->toBeFalse()
        ->and(OrderResource::canDelete($this->order))->toBeFalse()
        ->and(OrderResource::getNavigationBadge())->toBe('1');
});
