<?php

/*
| Stock held by open orders: while an order is pending / confirmed / processing its quantity is taken
| off the stock shown in the Shop, the cart and checkout; completed or cancelled frees it again.
| Fixture: A1 (MIC) 4 @001 + 6 @002 = 10, A5 (P) 1 @001 + 2 @003.
*/

use App\Models\CompanyUser;
use App\Models\Order;
use App\Models\OrderItem;
use App\Portal\Pages\ProductBrowser;
use App\Support\Cart;
use App\Support\ReservedStock;
use Filament\Facades\Filament;
use Livewire\Livewire;

beforeEach(function () {
    config(['api.output' => 'raw']);
    seedApp();
    useTestFeed();
    buildTestFeed();
    [$this->company] = companyWithKey(['company_name' => 'Alpha']);
    [$this->other] = companyWithKey(['company_name' => 'Beta']);
    $this->user = CompanyUser::query()->create(['company_id' => $this->company->id, 'name' => 'A', 'email' => 'held-a@a.test', 'role' => 'owner', 'password' => 'Secret123!'])->refresh();
    $this->buyer = CompanyUser::query()->create(['company_id' => $this->other->id, 'name' => 'B', 'email' => 'held-b@b.test', 'role' => 'owner', 'password' => 'Secret123!'])->refresh();
    $this->cart = app(Cart::class);
    Filament::setCurrentPanel(Filament::getPanel('portal'));
});

/** The other company orders $qty of A1 through the cart: the order is pending. */
function orderA1(int $qty): Order
{
    $cart = app(Cart::class);
    $cart->add(test()->other, 'A1', $qty, test()->buyer);

    return $cart->placeOrder(test()->other, [], test()->buyer);
}

it('takes a pending order off the stock until it is completed', function () {
    expect($this->cart->available($this->company, 'A1', $this->user))->toBe(10);

    $order = orderA1(7);
    expect($order->order_status)->toBe('pending')
        ->and(json_decode($order->items->first()->stock_allocation, true))->toBe(['001' => 4, '002' => 3])
        ->and($this->cart->available($this->company, 'A1', $this->user))->toBe(3)
        ->and($this->cart->perStore($this->company, 'A1', $this->user))->toBe(['001' => 0, '002' => 3]);

    $order->update(['order_status' => 'confirmed']);
    expect($this->cart->available($this->company, 'A1', $this->user))->toBe(3);
    $order->update(['order_status' => 'processing']);
    expect($this->cart->available($this->company, 'A1', $this->user))->toBe(3);

    $order->update(['order_status' => 'completed']);
    expect($this->cart->available($this->company, 'A1', $this->user))->toBe(10);
});

it('frees the stock when the order or the line is cancelled', function () {
    $order = orderA1(7);
    $order->update(['order_status' => 'cancelled']);
    expect($this->cart->available($this->company, 'A1', $this->user))->toBe(10);

    $order = orderA1(5);
    expect($this->cart->available($this->company, 'A1', $this->user))->toBe(5);
    $order->items->first()->update(['item_status' => 'cancelled']);
    expect($this->cart->available($this->company, 'A1', $this->user))->toBe(5 + 5);
});

it('shows the remaining stock in the Shop and limits the cart and checkout to it', function () {
    orderA1(7);

    $shop = Livewire::actingAs($this->user, 'company')->test(ProductBrowser::class);
    expect($shop->instance()->stockDetails(['ITCODE' => 'A1']))->toBe(['stores' => ['002' => '3'], 'total' => '3', 'has' => true]);

    expect($this->cart->add($this->company, 'A1', 9, $this->user))->toBe(3); // capped at what is left
    orderA1(2); // someone else takes 2 more meanwhile
    expect(fn () => $this->cart->placeOrder($this->company, [], $this->user))->toThrow(RuntimeException::class, 'only 1 available');
});

it('hides an item from the Shop when open orders hold all its stock', function () {
    orderA1(10);

    Livewire::actingAs($this->user, 'company')->test(ProductBrowser::class)
        ->assertCanNotSeeTableRecords(['A1'])->assertCanSeeTableRecords(['A5']);
    expect($this->cart->available($this->company, 'A1', $this->user))->toBe(0);
});

it('takes a line without recorded stores from the stores in order', function () {
    $order = Order::query()->create(['order_number' => 'ORD-OLD-1', 'customer_id' => $this->other->id, 'order_status' => 'pending', 'payment_status' => 'unpaid']);
    OrderItem::query()->create(['order_id' => $order->id, 'sku' => 'A1', 'quantity' => 6, 'item_status' => 'active']);

    expect(ReservedStock::total('A1'))->toBe(6)
        ->and($this->cart->perStore($this->company, 'A1', $this->user))->toBe(['001' => 0, '002' => 4]); // 4 from 001, 2 from 002
});
