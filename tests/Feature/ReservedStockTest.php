<?php

/*
| Stock held by open orders: while an order is pending / confirmed / processing its quantity is taken
| off the stock shown in the Shop, the cart and checkout; completed or cancelled frees it again.
| Fixture: A1 (MIC) 4 @001 + 6 @002 = 10, A5 (P) 1 @001 + 2 @003.
*/

use App\Filament\Resources\StockReservations\Pages\ListStockReservations;
use App\Models\CartItem;
use App\Models\CompanyUser;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\StockReservation;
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

/** Held quantity per store of an order (stock_reservations rows with status "held"). */
function reservedAt(Order $order): array
{
    return StockReservation::query()->where('order_id', $order->id)->where('status', 'held')->orderBy('location')
        ->get()->mapWithKeys(fn ($r) => [$r->location => (int) $r->quantity])->all();
}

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
        ->and(reservedAt($order))->toBe(['001' => 4, '002' => 3])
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

    expect(fn () => $this->cart->add($this->company, 'A1', 9, $this->user))->toThrow(RuntimeException::class, 'Only 3 left');
    orderA1(2); // someone else takes 2 more
    expect(fn () => $this->cart->add($this->company, 'A1', 3, $this->user))->toThrow(RuntimeException::class, 'Only 1 left');
    CartItem::query()->create(['customer_id' => $this->company->id, 'sku' => 'A1', 'quantity' => 3, 'unit_price' => 1]); // a cart saved before
    expect(fn () => $this->cart->placeOrder($this->company, [], $this->user))->toThrow(RuntimeException::class, 'only 1 available');
});

/* ---------- items in a cart hold their stock from other customers ---------- */

it('takes a cart off what other customers see, in the Shop, the cart and checkout', function () {
    expect($this->cart->add($this->company, 'A1', 7, $this->user))->toBe(7)
        ->and(CartItem::query()->where('customer_id', $this->company->id)->value('stores'))->toBe(['001' => 4, '002' => 3]);

    // Beta sees 10 - 7 = 3; Alpha's own cart and checkout still allow its 7 (orderable 10)
    $shop = Livewire::actingAs($this->buyer, 'company')->test(ProductBrowser::class);
    expect($shop->instance()->stockDetails(['ITCODE' => 'A1']))->toBe(['stores' => ['002' => '3'], 'total' => '3', 'has' => true])
        ->and($this->cart->orderable($this->other, 'A1', $this->buyer))->toBe(3)
        ->and($this->cart->orderable($this->company, 'A1', $this->user))->toBe(10);
    expect(fn () => $this->cart->add($this->other, 'A1', 9, $this->buyer))->toThrow(RuntimeException::class, 'Not enough items for sale. Only 3 left.');
    expect($this->cart->add($this->other, 'A1', 3, $this->buyer))->toBe(3);

    // Alpha can still check out its 7 (Beta's 3 are at 002, Alpha's at 001 + 002)
    $order = $this->cart->placeOrder($this->company, [], $this->user);
    expect(reservedAt($order))->toBe(['001' => 4, '002' => 3])
        ->and($this->cart->count($this->company))->toBe(0); // the order holds it now, not the cart
});

it('shows the cart owner in the Shop only what is left after their own cart', function () {
    // as in the portal (max 40, 39 in my cart → the Shop shows me 1): A1 has 10, 9 in my cart → 1 left
    $user = $this->user;
    $this->cart->add($this->company, 'A1', 9, $user); // 4 @001 + 5 @002

    $shop = Livewire::actingAs($user, 'company')->test(ProductBrowser::class);
    expect($shop->instance()->stockDetails(['ITCODE' => 'A1']))->toBe(['stores' => ['002' => '1'], 'total' => '1', 'has' => true]);

    // more than is left: the message, nothing added
    $shop->set('qty.A1', 2)->call('addToCart', ['ITCODE' => 'A1'])->assertNotified('Not enough items for sale. Only 1 left (9 already in your cart).');
    expect($this->cart->items($this->company)->first()->quantity)->toEqual(9);
    $shop->set('qty.A1', 1)->call('addToCart', ['ITCODE' => 'A1']);
    expect($this->cart->items($this->company)->first()->quantity)->toEqual(10);

    // all of it in the cart: hidden from my Shop; my cart and checkout still allow the 10
    Livewire::actingAs($user, 'company')->test(ProductBrowser::class)->assertCanNotSeeTableRecords(['A1']);
    expect($this->cart->orderable($this->company, 'A1', $user))->toBe(10)
        ->and($this->cart->placeOrder($this->company, [], $user)->items->first()->quantity)->toEqual(10);
});

it('frees the stock when the line is removed, changed or the cart is emptied', function () {
    $this->cart->add($this->company, 'A1', 7, $this->user);
    expect($this->cart->orderable($this->other, 'A1', $this->buyer))->toBe(3);

    $line = $this->cart->items($this->company)->first();
    $this->cart->setQuantity($line, 2, $this->user);
    expect($line->fresh()->stores)->toBe(['001' => 2])
        ->and($this->cart->orderable($this->other, 'A1', $this->buyer))->toBe(8);

    $this->cart->remove($line->fresh());
    expect($this->cart->orderable($this->other, 'A1', $this->buyer))->toBe(10);

    $this->cart->add($this->company, 'A1', 5, $this->user);
    $this->cart->clear($this->company);
    expect($this->cart->orderable($this->other, 'A1', $this->buyer))->toBe(10);
});

it('holds a cart line for CART_HOLD_MINUTES after it was added or changed', function () {
    config(['api.cart_hold_minutes' => 60]);
    $this->cart->add($this->company, 'A1', 7, $this->user);

    $this->travel(59)->minutes();
    ReservedStock::flush();
    expect($this->cart->orderable($this->other, 'A1', $this->buyer))->toBe(3);

    $this->travel(2)->minutes();
    ReservedStock::flush();
    expect($this->cart->orderable($this->other, 'A1', $this->buyer))->toBe(10); // the line stays in the cart, not held

    $this->cart->add($this->company, 'A1', 1, $this->user); // changed again: held again
    expect($this->cart->orderable($this->other, 'A1', $this->buyer))->toBe(2);

    config(['api.cart_hold_minutes' => 0]); // 0 = while it is in the cart
    $this->travel(1)->days();
    ReservedStock::flush();
    expect($this->cart->orderable($this->other, 'A1', $this->buyer))->toBe(2);
});

it('does not hold the cart of an inactive company', function () {
    $this->cart->add($this->company, 'A1', 7, $this->user);
    $this->company->update(['is_active' => false]);
    ReservedStock::flush();
    expect($this->cart->orderable($this->other, 'A1', $this->buyer))->toBe(10);
});

it('takes the cart hold off the other user\'s max qty for the store', function () {
    // Beta may see at most 3 at 002 (6 in stock); Alpha's cart holds 4 @001 + 1 @002 → Beta sees 0 + 2
    $this->buyer->company->update(['store_max_qty' => ['002' => 3]]);
    $this->cart->add($this->company, 'A1', 5, $this->user);
    expect($this->cart->perStore($this->other, 'A1', $this->buyer->fresh()))->toBe(['001' => 0, '002' => 5])
        ->and($this->cart->orderable($this->other, 'A1', $this->buyer->fresh()))->toBe(2);
});

it('takes the held quantity off the user\'s max qty for the store, not off the real stock', function () {
    // 002 has 6; this user may see at most 3 there. An order holds 4 @001 + 1 @002.
    $this->user->company->update(['store_max_qty' => ['002' => 3]]);
    $order = orderA1(5);
    expect(reservedAt($order))->toBe(['001' => 4, '002' => 1]);

    // 002: min(6, 3) - 1 = 2 (before: min(6 - 1, 3) = 3); 001: min(4, 100) - 4 = 0
    $shop = Livewire::actingAs($this->user->fresh(), 'company')->test(ProductBrowser::class);
    expect($shop->instance()->stockDetails(['ITCODE' => 'A1']))->toBe(['stores' => ['002' => '2'], 'total' => '2', 'has' => true])
        ->and($this->cart->orderable($this->company, 'A1', $this->user->fresh()))->toBe(2)
        ->and($this->cart->add($this->company, 'A1', 2, $this->user->fresh()))->toBe(2);

    $mine = $this->cart->placeOrder($this->company, [], $this->user->fresh());
    expect(reservedAt($mine))->toBe(['002' => 2]);

    // both orders completed: their holds are released, the user sees the full max qty again
    $order->update(['order_status' => 'completed']);
    $mine->update(['order_status' => 'completed']);
    ReservedStock::flush();
    expect(reservedAt($order))->toBe([])->and(reservedAt($mine))->toBe([]);
    $shop = Livewire::actingAs($this->user->fresh(), 'company')->test(ProductBrowser::class);
    expect($shop->instance()->stockDetails(['ITCODE' => 'A1']))->toBe(['stores' => ['001' => '4', '002' => '3'], 'total' => '7', 'has' => true])
        ->and($this->cart->orderable($this->company, 'A1', $this->user->fresh()))->toBe(7);

    // cancelled works the same way
    $again = orderA1(5);
    expect($this->cart->orderable($this->company, 'A1', $this->user->fresh()))->toBe(2);
    $again->update(['order_status' => 'cancelled']);
    ReservedStock::flush();
    expect($this->cart->orderable($this->company, 'A1', $this->user->fresh()))->toBe(7);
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

it('keeps one row per store in stock_reservations, released and held again with the order', function () {
    $order = orderA1(7);
    $rows = StockReservation::query()->where('order_id', $order->id)->orderBy('location')->get();
    expect($rows)->toHaveCount(2)
        ->and($rows->pluck('product_code')->unique()->all())->toBe(['A1'])
        ->and($rows->pluck('status')->unique()->all())->toBe(['held'])
        ->and($rows->first()->order_item_id)->toBe($order->items->first()->id)
        ->and($rows->first()->store?->code)->toBe('001');

    $order->update(['order_status' => 'completed']);
    $r = StockReservation::query()->where('order_id', $order->id)->first();
    expect($r->status)->toBe('released')->and($r->release_reason)->toBe('completed')->and($r->released_at)->not->toBeNull()
        ->and(reservedAt($order))->toBe([]);

    $order->update(['order_status' => 'processing']); // reopened by the admin: held again
    expect(reservedAt($order))->toBe(['001' => 4, '002' => 3])
        ->and($this->cart->available($this->company, 'A1', $this->user))->toBe(3);

    $order->items->first()->update(['item_status' => 'cancelled']);
    expect(StockReservation::query()->where('order_id', $order->id)->pluck('release_reason')->unique()->all())->toBe(['line cancelled']);
});

it('makes rows for open orders that have none, from the stores with stock', function () {
    $old = Order::query()->create(['order_number' => 'ORD-OLD-2', 'customer_id' => $this->other->id, 'order_status' => 'pending', 'payment_status' => 'unpaid']);
    OrderItem::query()->create(['order_id' => $old->id, 'sku' => 'A1', 'quantity' => 6, 'item_status' => 'active']);
    $done = Order::query()->create(['order_number' => 'ORD-OLD-3', 'customer_id' => $this->other->id, 'order_status' => 'completed', 'payment_status' => 'paid']);
    OrderItem::query()->create(['order_id' => $done->id, 'sku' => 'A1', 'quantity' => 2, 'item_status' => 'active']);

    expect(ReservedStock::backfill())->toBe(2)            // 4 @001 + 2 @002; nothing for the completed order
        ->and(reservedAt($old))->toBe(['001' => 4, '002' => 2])
        ->and(StockReservation::query()->where('order_id', $done->id)->count())->toBe(0)
        ->and(ReservedStock::backfill())->toBe(0);        // runs once per line
    ReservedStock::flush();
    expect($this->cart->perStore($this->company, 'A1', $this->user))->toBe(['001' => 0, '002' => 4]);
});

it('lists the reservations in the admin', function () {
    $order = orderA1(7);
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    Livewire::actingAs(superAdmin())->test(ListStockReservations::class)
        ->assertOk()->assertCanSeeTableRecords(StockReservation::all())
        ->assertSee($order->order_number)->assertSee('MAIN WAREHOUSE IND#10')->assertSee('Hold')->assertDontSee('Held');
});

it('releases the stock of pending orders after RESERVE_RELEASE_MINUTES, keeping the order pending', function () {
    config(['api.reserve_release_minutes' => 60]);
    $pending = orderA1(4);
    $confirmed = orderA1(3);
    $confirmed->update(['order_status' => 'confirmed']);
    expect($this->cart->available($this->company, 'A1', $this->user))->toBe(3);

    $this->travel(59)->minutes();
    $this->artisan('orders:release-reservations')->assertSuccessful();
    expect(reservedAt($pending))->toBe(['001' => 4]); // not yet

    $this->travel(2)->minutes();
    $this->artisan('orders:release-reservations')->expectsOutputToContain('Released the stock of 1 pending order(s)')->assertSuccessful();
    ReservedStock::flush();
    expect($pending->fresh()->order_status)->toBe('pending')
        ->and(reservedAt($pending))->toBe([])
        ->and(StockReservation::query()->where('order_id', $pending->id)->value('release_reason'))->toBe('expired')
        ->and(reservedAt($confirmed))->toBe(['002' => 3])                       // confirmed orders keep their stock (001 was taken by the first)
        ->and($this->cart->available($this->company, 'A1', $this->user))->toBe(10 - 3)
        ->and($pending->history()->first()->description)->toContain('released automatically');

    // the admin confirms it later: the stock is held again
    $pending->fresh()->update(['order_status' => 'confirmed']);
    expect(reservedAt($pending))->toBe(['001' => 4]);
});

it('does not hold an expired order again while it stays pending', function () {
    config(['api.reserve_release_minutes' => 30]);
    $order = orderA1(5);
    $order->items()->create(['sku' => 'A5', 'quantity' => 1, 'item_status' => 'active']); // a second line, no rows
    $this->travel(31)->minutes();
    $this->artisan('orders:release-reservations')->assertSuccessful();

    $order->items->first()->update(['item_status' => 'active', 'product_name' => 'x']); // a save that is not a status change
    $order->items()->where('sku', 'A5')->first()->update(['item_status' => 'cancelled']);   // a status change → sync
    expect(reservedAt($order))->toBe([]);
});

it('is off when RESERVE_RELEASE_MINUTES is 0', function () {
    config(['api.reserve_release_minutes' => 0]);
    $order = orderA1(4);
    $this->travel(1)->days();
    $this->artisan('orders:release-reservations')->expectsOutputToContain('off')->assertSuccessful();
    expect(reservedAt($order))->toBe(['001' => 4]);
});
