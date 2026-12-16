<?php

/*
| Mobile app API (/api/app/v1): the customer portal as JSON. Login gives a token; the Shop, cart,
| checkout, orders and profile follow the same rules as the web portal.
| Fixture: A1 (MIC, 360) 4 @001 + 6 @002, A5 (P, 410) 1 @001 + 2 @003.
*/

use App\Models\Brand;
use App\Models\CompanyUser;
use App\Models\CompanyUserToken;
use App\Models\Order;
use App\Models\ShopSlide;
use App\Portal\Pages\ProductBrowser;
use App\Support\ShopCatalog;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function () {
    config(['api.output' => 'raw']);
    seedApp();
    useTestFeed();
    buildTestFeed();
    Mail::fake();
    [$this->company] = companyWithKey(['company_name' => 'App Tyres LLC', 'emirate' => 'Dubai']);
    $this->user = CompanyUser::query()->create(['company_id' => $this->company->id, 'name' => 'App Owner', 'email' => 'app@a.test', 'role' => 'owner', 'password' => 'Secret123!', 'phone' => '+971501234567'])->refresh();
});

function appLogin(string $email = 'app@a.test', string $password = 'Secret123!'): string
{
    return test()->postJson('/api/app/v1/auth/login', ['email' => $email, 'password' => $password, 'device_name' => 'Test phone'])
        ->assertOk()->json('data.token');
}

/** Headers of a signed-in app. */
function appAuth(?string $token = null): array
{
    return ['Authorization' => 'Bearer '.($token ?? appLogin())];
}

function appDelivery(array $over = []): array
{
    return array_merge([
        'delivery_first_name' => 'App', 'delivery_last_name' => 'Owner', 'delivery_mobile' => '+971501234567',
        'delivery_email' => 'app@a.test', 'shipping_city' => 'Dubai', 'shipping_address' => 'Al Quoz 3',
    ], $over);
}

// ---- Login -------------------------------------------------------------

it('logs in with the portal email and password and gets a token', function () {
    $r = $this->postJson('/api/app/v1/auth/login', ['email' => 'APP@a.test', 'password' => 'Secret123!', 'device_name' => 'Pixel 8'])->assertOk();

    expect($r->json('data.token'))->toStartWith(CompanyUserToken::PREFIX)
        ->and($r->json('data.user.email'))->toBe('app@a.test')
        ->and($r->json('data.user.is_owner'))->toBeTrue()
        ->and($r->json('data.company.name'))->toBe('App Tyres LLC')
        ->and(CompanyUserToken::query()->where('device_name', 'Pixel 8')->value('token_hash'))->toBe(hash('sha256', $r->json('data.token')))
        ->and($this->user->fresh()->last_login_at)->not->toBeNull();

    $this->getJson('/api/app/v1/me', appAuth($r->json('data.token')))->assertOk()->assertJsonPath('data.user.name', 'App Owner');
});

it('refuses a wrong password, and locks after 5 failures', function () {
    foreach (range(1, 5) as $i) {
        $this->postJson('/api/app/v1/auth/login', ['email' => 'app@a.test', 'password' => 'wrong'])
            ->assertStatus(401)->assertJsonPath('error.code', 'INVALID_CREDENTIALS');
    }
    $this->postJson('/api/app/v1/auth/login', ['email' => 'app@a.test', 'password' => 'Secret123!'])
        ->assertStatus(429)->assertJsonPath('error.code', 'TOO_MANY_ATTEMPTS');
    RateLimiter::clear('app-login:'.sha1('app@a.test|127.0.0.1'));
});

it('refuses calls without a token, inactive accounts and accounts waiting for approval', function () {
    $this->getJson('/api/app/v1/cart')->assertStatus(401)->assertJsonPath('error.code', 'UNAUTHENTICATED');
    $this->getJson('/api/app/v1/cart', ['Authorization' => 'Bearer '.CompanyUserToken::PREFIX.'nope'])->assertStatus(401);

    $token = appLogin();
    $this->company->update(['is_active' => false]);
    $this->getJson('/api/app/v1/cart', appAuth($token))->assertStatus(403)->assertJsonPath('error.code', 'ACCOUNT_INACTIVE');
    expect(CompanyUserToken::query()->count())->toBe(0); // the token is gone

    $this->company->update(['registered_at' => now()]);
    $this->postJson('/api/app/v1/auth/login', ['email' => 'app@a.test', 'password' => 'Secret123!'])
        ->assertStatus(403)->assertJsonPath('error.code', 'PENDING_APPROVAL');
});

it('logs out: the token stops working', function () {
    $token = appLogin();
    $this->postJson('/api/app/v1/auth/logout', [], appAuth($token))->assertOk();
    auth('company')->forgetUser();
    $this->getJson('/api/app/v1/me', appAuth($token))->assertStatus(401);
});

it('answers the same for a known and an unknown email on forgot password', function () {
    $a = $this->postJson('/api/app/v1/auth/forgot-password', ['email' => 'app@a.test'])->assertOk()->json('data.message');
    $b = $this->postJson('/api/app/v1/auth/forgot-password', ['email' => 'nobody@a.test'])->assertOk()->json('data.message');
    expect($a)->toBe($b);
    RateLimiter::clear('app-forgot:'.sha1('127.0.0.1'));
});

// ---- Profile -----------------------------------------------------------

it('updates the profile; only the owner changes the company', function () {
    $body = ['first_name' => 'New', 'last_name' => 'Name', 'whatsapp' => '+971 50 111 2222', 'phone' => '+97142263333', 'email' => 'app@a.test',
        'company_name' => 'Renamed LLC', 'emirate' => 'Sharjah', 'trade_license_number' => 'TL-9', 'trade_license_expiry' => '2028-01-31'];
    $this->putJson('/api/app/v1/me', $body, appAuth())->assertOk()
        ->assertJsonPath('data.user.name', 'New Name')->assertJsonPath('data.company.name', 'Renamed LLC')->assertJsonPath('data.company.trade_license_expiry', '2028-01-31');

    $member = CompanyUser::query()->create(['company_id' => $this->company->id, 'name' => 'Mem Ber', 'email' => 'member@a.test', 'role' => 'member', 'password' => 'Secret123!']);
    $token = appLogin('member@a.test');
    auth('company')->forgetUser();
    $this->putJson('/api/app/v1/me', ['first_name' => 'Mem', 'last_name' => 'Ber', 'whatsapp' => '+971501112222', 'phone' => '+971501112222', 'email' => 'member@a.test', 'company_name' => 'Hacked'], appAuth($token))
        ->assertOk()->assertJsonPath('data.company.name', 'Renamed LLC')->assertJsonPath('data.company.can_edit', false);

    $this->putJson('/api/app/v1/me', ['first_name' => 'Mem', 'last_name' => 'Ber', 'whatsapp' => 'abc', 'phone' => '+971501112222', 'email' => 'app@a.test'], appAuth($token))
        ->assertStatus(422)->assertJsonPath('error.code', 'VALIDATION_ERROR')->assertJsonStructure(['error' => ['details' => ['whatsapp', 'email']]]);
});

it('changes the password and signs the other devices out', function () {
    $other = appLogin();
    $token = appLogin();
    $this->putJson('/api/app/v1/me/password', ['current_password' => 'nope', 'password' => 'Fresh#Pass99', 'password_confirmation' => 'Fresh#Pass99'], appAuth($token))->assertStatus(422);
    $this->putJson('/api/app/v1/me/password', ['current_password' => 'Secret123!', 'password' => 'Fresh#Pass99', 'password_confirmation' => 'Fresh#Pass99'], appAuth($token))->assertOk();

    auth('company')->forgetUser();
    $this->getJson('/api/app/v1/me', appAuth($other))->assertStatus(401);
    auth('company')->forgetUser();
    $this->getJson('/api/app/v1/me', appAuth($token))->assertOk();
    expect(appLogin('app@a.test', 'Fresh#Pass99'))->toBeString();
});

// ---- Shop --------------------------------------------------------------

it('lists the Shop products with price, stock per store and filters', function () {
    $h = appAuth();
    $r = $this->getJson('/api/app/v1/products?sort=code', $h)->assertOk();
    $a1 = collect($r->json('data'))->firstWhere('code', 'A1');

    expect($a1['name'])->toBe('MIC 205/55R16 91V PILOT SPORT 5')
        ->and($a1['size'])->toBe('205/55R16')
        ->and($a1['unit_price'])->toEqual(360)->and($a1['unit_price_label'])->toBe('AED 360')
        ->and($a1['stock'])->toBe(10)->and($a1['max_quantity'])->toBe(10)->and($a1['default_quantity'])->toBe(4)
        ->and(collect($a1['stores'])->pluck('quantity', 'code')->all())->toBe(['001' => 4, '002' => 6])
        ->and($a1['can_order'])->toBeTrue()->and($a1['in_cart'])->toBe(0)
        ->and($r->json('meta.total'))->toBe(count($r->json('data')));

    $this->getJson('/api/app/v1/products?keyword=scorpion', $h)->assertOk()->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.code', 'A5');
    $this->getJson('/api/app/v1/products?keyword=2055516&brand=MIC', $h)->assertOk()->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.code', 'A1');
    $this->getJson('/api/app/v1/products?location=003', $h)->assertOk()->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.stock', 2);
    $this->getJson('/api/app/v1/products?sort=-price&per_page=1', $h)->assertOk()->assertJsonPath('meta.per_page', 1)->assertJsonPath('meta.last_page', $r->json('meta.total'));
    $this->getJson('/api/app/v1/products?sort=hack', $h)->assertStatus(422);

    $this->getJson('/api/app/v1/products/A1', $h)->assertOk()->assertJsonPath('data.code', 'A1');
    $this->getJson('/api/app/v1/products/NOPE', $h)->assertStatus(404)->assertJsonPath('error.code', 'NOT_FOUND');

    $f = $this->getJson('/api/app/v1/filters', $h)->assertOk();
    expect(collect($f->json('data.brands'))->pluck('value')->all())->toContain('MIC')
        ->and(collect($f->json('data.locations'))->pluck('value')->all())->toContain('001')
        ->and($f->json('data.cities'))->toContain('Dubai')
        ->and($f->json('data.cancel_reasons'))->toContain('Other');
});

it('shows the same products as the web Shop', function () {
    skipWithoutPortal();
    $api = collect(ShopCatalog::for($this->user)->products(['per_page' => 100])['items'])->pluck('code')->sort()->values()->all();

    Filament::setCurrentPanel(Filament::getPanel('portal'));
    $web = Livewire::actingAs($this->user, 'company')->test(ProductBrowser::class)->instance()->getTableRecords();
    $web = collect($web->items())->pluck('ITCODE')->map(fn ($c) => (string) $c)->sort()->values()->all();

    expect($api)->toBe($web)->and($api)->not->toBeEmpty();
});

it('follows the company stores, max qty, price field and switched-off brands', function () {
    $this->company->update(['allowed_locations' => ['001'], 'store_max_qty' => ['001' => 3], 'price_field' => 'SPRICE']);
    $h = appAuth();
    $items = collect($this->getJson('/api/app/v1/products', $h)->assertOk()->json('data'))->keyBy('code');
    $sprice = (float) (collect(json_decode(file_get_contents(base_path('tests/Fixtures/product.json')), true))->firstWhere('ITCODE', 'A1')['SPRICE'] ?? 0);

    expect($items['A1']['stock'])->toBe(3) // 4 at store 001, capped by the max qty 3; store 002 is not theirs
        ->and(collect($items['A1']['stores'])->pluck('code')->all())->toBe(['001'])
        ->and($items['A5']['stock'])->toBe(1)
        ->and($items['A1']['unit_price'])->toEqual($sprice > 0 ? $sprice : 360) // SPRICE, or SPRICE1 when it is empty
        ->and(collect($this->getJson('/api/app/v1/filters', $h)->json('data.locations'))->pluck('value')->all())->toBe(['001']);
    $this->getJson('/api/app/v1/products?location=002', $h)->assertOk()->assertJsonPath('meta.total', 0);
    $this->postJson('/api/app/v1/cart/items', ['code' => 'A1', 'quantity' => 4], $h)->assertStatus(422);

    Brand::query()->where('code', 'MIC')->update(['is_active' => false]);
    Brand::flushMap();
    expect(collect($this->getJson('/api/app/v1/products', $h)->json('data'))->pluck('code')->all())->not->toContain('A1');
    $this->getJson('/api/app/v1/products/A1', $h)->assertStatus(404);
});

it('returns the Shop banners', function () {
    Storage::fake(ShopSlide::DISK);
    ShopSlide::query()->delete();
    Storage::disk(ShopSlide::DISK)->put('uploads/d.jpg', 'x');
    Storage::disk(ShopSlide::DISK)->put('uploads/m.jpg', 'x');
    ShopSlide::query()->create(['title' => 'Offer', 'image_desktop' => 'uploads/d.jpg', 'image_mobile' => 'uploads/m.jpg',
        'content' => '<h2 onclick="x()">Big</h2><p>Small</p>', 'text_position' => 'bottom-right', 'text_color' => 'dark']);
    ShopSlide::flush();

    $s = $this->getJson('/api/app/v1/slider', appAuth())->assertOk()->json('data.0');
    expect($s['images']['mobile'])->toEndWith('images/shop-slider/uploads/m.jpg')
        ->and($s['images']['tablet'])->toEndWith('images/shop-slider/uploads/d.jpg')
        ->and($s['text'])->toBe('Big Small')->and($s['text_html'])->not->toContain('onclick')
        ->and($s['text_position'])->toBe('bottom-right')->and($s['text_color'])->toBe('dark');
});

// ---- Cart, checkout, orders -------------------------------------------

it('adds to the cart, changes a quantity, and refuses more than the stock', function () {
    $h = appAuth();
    $cart = $this->postJson('/api/app/v1/cart/items', ['code' => 'A1', 'quantity' => 4], $h)->assertStatus(201)->json('data');
    expect($cart['count'])->toBe(1)->and($cart['items'][0]['quantity'])->toBe(4)->and($cart['items'][0]['max_quantity'])->toBe(10)
        ->and($cart['subtotal'])->toEqual(1440)->and($cart['items'][0]['unit_price'])->toEqual(360);

    // the Shop now shows what is left to add
    $this->getJson('/api/app/v1/products/A1', $h)->assertJsonPath('data.in_cart', 4)->assertJsonPath('data.max_quantity', 6);

    $this->postJson('/api/app/v1/cart/items', ['code' => 'A1', 'quantity' => 7], $h)->assertStatus(422)->assertJsonPath('error.code', 'CART_NOT_UPDATED');
    $this->postJson('/api/app/v1/cart/items', ['code' => 'NOPE', 'quantity' => 1], $h)->assertStatus(422);

    $id = $cart['items'][0]['id'];
    $this->putJson("/api/app/v1/cart/items/$id", ['quantity' => 11], $h)->assertStatus(422)->assertJsonPath('error.details.max_quantity', 10);
    $this->putJson("/api/app/v1/cart/items/$id", ['quantity' => 2], $h)->assertOk()->assertJsonPath('data.items.0.quantity', 2);
    $this->getJson('/api/app/v1/home', $h)->assertOk()->assertJsonPath('data.cart_count', 1);

    $this->deleteJson("/api/app/v1/cart/items/$id", [], $h)->assertOk()->assertJsonPath('data.count', 0);
    $this->deleteJson("/api/app/v1/cart/items/$id", [], $h)->assertStatus(404);
    $this->postJson('/api/app/v1/cart/items', ['code' => 'A5', 'quantity' => 1], $h)->assertStatus(201);
    $this->deleteJson('/api/app/v1/cart', [], $h)->assertOk()->assertJsonPath('data.count', 0);
});

it('does not let one company touch another company\'s cart or orders', function () {
    $h = appAuth();
    $id = $this->postJson('/api/app/v1/cart/items', ['code' => 'A1', 'quantity' => 1], $h)->json('data.items.0.id');
    $order = $this->postJson('/api/app/v1/checkout', appDelivery(), $h)->assertStatus(201)->json('data.id');
    $id2 = $this->postJson('/api/app/v1/cart/items', ['code' => 'A1', 'quantity' => 1], $h)->json('data.items.0.id');

    [$other] = companyWithKey();
    CompanyUser::query()->create(['company_id' => $other->id, 'name' => 'Other', 'email' => 'other@b.test', 'role' => 'owner', 'password' => 'Secret123!']);
    $token = appLogin('other@b.test');
    auth('company')->forgetUser();
    $o = appAuth($token);
    $this->putJson("/api/app/v1/cart/items/$id2", ['quantity' => 2], $o)->assertStatus(404);
    $this->deleteJson("/api/app/v1/cart/items/$id2", [], $o)->assertStatus(404);
    $this->getJson("/api/app/v1/orders/$order", $o)->assertStatus(404);
    $this->postJson("/api/app/v1/orders/$order/cancel", ['reason' => 'No longer needed'], $o)->assertStatus(404);
    $this->getJson('/api/app/v1/orders', $o)->assertOk()->assertJsonPath('meta.total', 0);
});

it('checks out: prefilled delivery details, order placed, cart emptied, stock held', function () {
    $h = appAuth();
    $this->postJson('/api/app/v1/checkout', appDelivery(), $h)->assertStatus(422)->assertJsonPath('error.code', 'ORDER_NOT_PLACED'); // empty cart
    $this->postJson('/api/app/v1/cart/items', ['code' => 'A1', 'quantity' => 4], $h);

    $this->getJson('/api/app/v1/checkout', $h)->assertOk()
        ->assertJsonPath('data.delivery.delivery_first_name', 'App')->assertJsonPath('data.delivery.shipping_city', 'Dubai')
        ->assertJsonPath('data.delivery.delivery_mobile', '+971501234567')->assertJsonPath('data.cart.count', 1);

    $this->postJson('/api/app/v1/checkout', appDelivery(['shipping_city' => 'Mars', 'delivery_mobile' => 'x']), $h)
        ->assertStatus(422)->assertJsonStructure(['error' => ['details' => ['shipping_city', 'delivery_mobile']]]);

    $r = $this->postJson('/api/app/v1/checkout', appDelivery(['customer_notes' => 'Call first']), $h)->assertStatus(201);
    $order = Order::query()->findOrFail($r->json('data.id'));
    expect($r->json('data.order_number'))->toStartWith('ORD-')
        ->and($r->json('data.status'))->toBe('pending')->and($r->json('data.can_cancel'))->toBeTrue()
        ->and($r->json('data.items.0.code'))->toBe('A1')->and($r->json('data.items.0.quantity'))->toEqual(4)
        ->and($r->json('data.totals.subtotal'))->toEqual(1440)
        ->and($order->company_user_id)->toBe($this->user->id)->and($order->customer_notes)->toBe('Call first')
        ->and($this->getJson('/api/app/v1/cart', $h)->json('data.count'))->toBe(0)
        ->and($this->getJson('/api/app/v1/products/A1', $h)->json('data.stock'))->toBe(6); // 4 held by the order
});

it('lists, shows and cancels orders', function () {
    $h = appAuth();
    $this->postJson('/api/app/v1/cart/items', ['code' => 'A1', 'quantity' => 2], $h);
    $id = $this->postJson('/api/app/v1/checkout', appDelivery(), $h)->assertStatus(201)->json('data.id');
    $number = Order::query()->whereKey($id)->value('order_number');

    $this->getJson('/api/app/v1/orders', $h)->assertOk()->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.order_number', $number)
        ->assertJsonPath('data.0.city', 'Dubai')->assertJsonPath('meta.cities', ['Dubai']);
    $this->getJson('/api/app/v1/orders?invoice='.substr($number, -5).'&status=pending', $h)->assertJsonPath('meta.total', 1);
    $this->getJson('/api/app/v1/orders?status=completed', $h)->assertJsonPath('meta.total', 0);
    $this->getJson('/api/app/v1/home', $h)->assertJsonPath('data.cards.orders', 1)->assertJsonPath('data.cards.order_quantity', 2);

    $show = $this->getJson("/api/app/v1/orders/$id", $h)->assertOk();
    expect($show->json('data.delivery.address'))->toBe('Al Quoz 3')
        ->and($show->json('data.placed_by.email'))->toBe('app@a.test')
        ->and($show->json('data.updates'))->toHaveCount(1);

    $this->postJson("/api/app/v1/orders/$id/cancel", ['reason' => 'Other'], $h)->assertStatus(422); // "Other" needs details
    $this->postJson("/api/app/v1/orders/$id/cancel", ['reason' => 'Because'], $h)->assertStatus(422);
    $done = $this->postJson("/api/app/v1/orders/$id/cancel", ['reason' => 'Other', 'details' => 'Changed my mind'], $h)->assertOk();
    expect($done->json('data.status'))->toBe('cancelled')->and($done->json('data.can_cancel'))->toBeFalse()
        ->and($done->json('data.updates.0.text'))->toContain('Other: Changed my mind')
        ->and($this->getJson('/api/app/v1/products/A1', $h)->json('data.stock'))->toBe(10); // the stock is free again

    $this->postJson("/api/app/v1/orders/$id/cancel", ['reason' => 'No longer needed'], $h)->assertStatus(409)->assertJsonPath('error.code', 'ORDER_NOT_CANCELLABLE');
});

it('answers unknown endpoints and wrong methods in the API error format', function () {
    $this->getJson('/api/app/v1/nope', appAuth())->assertStatus(404)->assertJsonPath('error.code', 'NOT_FOUND');
    $this->postJson('/api/app/v1/products', [], appAuth())->assertStatus(405)->assertJsonPath('error.message', 'This method is not allowed on this endpoint.');
});
