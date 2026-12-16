<?php

use App\Feed\FeedExport;
use App\Feed\FieldSet;
use App\Filament\Auth\ThrottledLogin;
use App\Filament\Pages\FeedProducts;
use App\Filament\Resources\Companies\Pages\EditCompany;
use App\Filament\Resources\Companies\RelationManagers\UsersRelationManager;
use App\Http\Responses\LoginResponse;
use App\Mail\CompanyNoticeMail;
use App\Models\ApiRequestLog;
use App\Models\Brand;
use App\Models\CartItem;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Models\Order;
use App\Models\Product;
use App\Notifications\PortalResetPassword;
use App\Portal\Auth\EditMyProfile;
use App\Portal\Livewire\CartButton;
use App\Portal\Pages\ApiKey;
use App\Portal\Pages\Cart;
use App\Portal\Pages\Dashboard;
use App\Portal\Pages\IpWhitelist;
use App\Portal\Pages\MyFields;
use App\Portal\Pages\ProductBrowser;
use App\Portal\Resources\CompanyUsers\Pages\ManageCompanyUsers;
use App\Portal\Resources\UsageLogs\Pages\ListUsageLogs;
use App\Portal\Resources\UsageLogs\UsageLogResource;
use App\Portal\Widgets\OrderCards;
use App\Portal\Widgets\UsageChart;
use App\Portal\Widgets\UsageStats;
use App\Support\Changelog;
use App\Support\PortalInvitation;
use App\Support\Settings;
use App\Support\VisibleStock;
use Filament\Actions\Testing\TestAction;
use Filament\Auth\Pages\PasswordReset\ResetPassword;
use Filament\Facades\Filament;
use Filament\Tables\Enums\FiltersLayout;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;

beforeEach(function () {
    skipWithoutPortal();
    Settings::flush();
    seedApp();
    useTestFeed();
    buildTestFeed();
    Filament::setCurrentPanel(Filament::getPanel('portal'));

    [$this->a, $this->keyA] = companyWithKey(['company_name' => 'Alpha', 'price_field' => 'CPRICE1']);
    [$this->b, $this->keyB] = companyWithKey(['company_name' => 'Bravo', 'price_field' => 'CPRICE1']);
    $this->ownerA = CompanyUser::query()->create(['company_id' => $this->a->id, 'name' => 'Owner A', 'email' => 'owner@a.test', 'role' => 'owner', 'password' => 'Secret123!'])->refresh();
    $this->memberA = CompanyUser::query()->create(['company_id' => $this->a->id, 'name' => 'Member A', 'email' => 'member@a.test', 'role' => 'member', 'password' => 'Secret123!'])->refresh();
    $this->ownerB = CompanyUser::query()->create(['company_id' => $this->b->id, 'name' => 'Owner B', 'email' => 'owner@b.test', 'role' => 'owner', 'password' => 'Secret123!'])->refresh();
});

function portalAs(CompanyUser $u)
{
    return test()->actingAs($u, 'company');
}

it('renders every portal page for an owner', function (string $url) {
    portalAs($this->ownerA)->get($url)->assertOk();
})->with(['/dashboard', '/api-key', '/ip-whitelist', '/my-fields', '/product-browser', '/usage', '/users', '/profile']);

it('limits members to read-only pages', function () {
    portalAs($this->memberA)->get('/dashboard')->assertOk();
    portalAs($this->memberA)->get('/product-browser')->assertOk();
    portalAs($this->memberA)->get('/usage')->assertOk();
    portalAs($this->memberA)->get('/api-key')->assertForbidden();
    portalAs($this->memberA)->get('/ip-whitelist')->assertForbidden();
    portalAs($this->memberA)->get('/users')->assertForbidden();
});

it('does not let an admin login open the portal', function () {
    $this->actingAs(superAdmin())->get('/dashboard')->assertRedirect('/login');
});

it('does not let a portal login open the admin', function () {
    portalAs($this->ownerA)->get('/admin')->assertRedirect('/admin/login');
});

it('blocks all users of an inactive or deleted company', function () {
    $this->a->update(['is_active' => false]);
    portalAs($this->ownerA)->get('/dashboard')->assertForbidden();
    $this->a->update(['is_active' => true]);
    $this->a->delete();
    portalAs($this->ownerA->refresh())->get('/dashboard')->assertForbidden();
});

it('never shows another company\'s logs or users (isolation)', function () {
    $this->withHeaders(['X-API-Key' => $this->keyA])->getJson('/api/v1/me');
    $this->withHeaders(['X-API-Key' => $this->keyB])->getJson('/api/v1/me');
    $logA = ApiRequestLog::query()->where('company_id', $this->a->id)->first();
    $logB = ApiRequestLog::query()->where('company_id', $this->b->id)->first();

    Livewire::actingAs($this->ownerA, 'company')->test(ListUsageLogs::class)
        ->assertCanSeeTableRecords([$logA])
        ->assertCanNotSeeTableRecords([$logB]);

    Livewire::actingAs($this->ownerA, 'company')->test(ManageCompanyUsers::class)
        ->assertCanSeeTableRecords([$this->ownerA, $this->memberA])
        ->assertCanNotSeeTableRecords([$this->ownerB]);
});

it('shows and regenerates only the own key, with notices', function () {
    Mail::fake();
    Livewire::actingAs($this->ownerA, 'company')->test(ApiKey::class)
        ->callAction('reveal')->assertSet('revealed', $this->keyA)
        ->callAction('regenerate');

    $this->withHeaders(['X-API-Key' => $this->keyA])->getJson('/api/v1/me')->assertStatus(401);
    expect($this->b->refresh()->plainApiKey())->toBe($this->keyB);
    Mail::assertQueued(CompanyNoticeMail::class, fn ($m) => $m->hasTo('owner@a.test'));
    Mail::assertQueued(CompanyNoticeMail::class, fn ($m) => $m->hasTo('info@lookintyre.com'));
});

it('hides regeneration when the admin turned self-service off', function () {
    $this->a->update(['allow_self_regenerate_key' => false]);
    Livewire::actingAs($this->ownerA, 'company')->test(ApiKey::class)->assertActionHidden('regenerate');
});

it('saves a valid IP whitelist and applies it to the API', function () {
    Mail::fake();
    Livewire::actingAs($this->ownerA, 'company')->test(IpWhitelist::class)
        ->fillForm(['ip_restriction' => true, 'ips' => [['ip' => '203.0.113.9'], ['ip' => '198.51.100.0/24']]])
        ->call('save')->assertHasNoErrors();

    expect($this->a->refresh()->allowed_ips)->toBe('203.0.113.9, 198.51.100.0/24');
    $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.20'])->withHeaders(['X-API-Key' => $this->keyA])->getJson('/api/v1/me')->assertOk();
    $this->withServerVariables(['REMOTE_ADDR' => '8.8.8.8'])->withHeaders(['X-API-Key' => $this->keyA])->getJson('/api/v1/me')->assertStatus(403);
    Mail::assertQueued(CompanyNoticeMail::class);
    expect(Activity::query()->where('event', 'ip_whitelist_changed')->first()->properties['source'])->toBe('portal');
});

it('blocks unsafe IP lists', function (array $ips, bool $on) {
    Livewire::actingAs($this->ownerA, 'company')->test(IpWhitelist::class)
        ->fillForm(['ip_restriction' => $on, 'ips' => array_map(fn ($ip) => ['ip' => $ip], $ips)])
        ->call('save')->assertHasErrors();
    expect($this->a->refresh()->ip_restriction)->toBeFalse();
})->with([
    'empty list with restriction on' => [[], true],
    'catch-all' => [['0.0.0.0/0'], true],
    'private range' => [['192.168.1.0/24'], true],
    'duplicate' => [['203.0.113.9', '203.0.113.9'], true],
    'garbage' => [['hello'], false],
]);

it('shows shop-style product rows and adds an item to the cart', function () {
    config(['api.output' => 'raw']);
    $lw = Livewire::actingAs($this->ownerA, 'company')->test(ProductBrowser::class)
        ->assertCanSeeTableRecords(['A1'])->assertCanNotSeeTableRecords(['A2']) // A2 has no stock: hidden on the customer side
        ->assertTableColumnExists('ITCODE')->assertTableColumnExists('size')->assertTableColumnExists('unit_price')
        ->assertTableColumnExists('order_qty');

    // A1: dealer price 1125, stock 10 (001 + 002) -> 2 into the cart; A2: stock 0 -> cannot be ordered
    $lw->set('qty.A1', 2)->call('addToCart', ['ITCODE' => 'A1']);
    $lines = CartItem::query()->where('customer_id', $this->a->id)->get();
    expect($lines)->toHaveCount(1)
        ->and($lines[0]->sku)->toBe('A1')->and($lines[0]->quantity)->toBe('2.00')
        ->and($lines[0]->unit_price)->toBe('1125.00')->and($lines[0]->subtotal())->toBe(2250.0);
    $lw->call('addToCart', ['ITCODE' => 'A2']);
    expect(CartItem::query()->where('customer_id', $this->a->id)->count())->toBe(1);

    expect(ProductBrowser::size('P 255/50R19 107W SC VERDE RFT * 2026'))->toBe('255/50R19')
        ->and(ProductBrowser::price(1125))->toBe('AED 1,125')->and(ProductBrowser::price(0))->toBeNull();
});

it('shows each user the price the admin chose for the company (default SPRICE1, SPRICE1 when it is 0 or empty)', function () {
    config(['api.output' => 'raw']);
    $item = ['SPRICE' => 200, 'SPRICE1' => 210, 'CPRICE' => 148, 'CPRICE1' => 210.5];
    $as = fn (string $field) => (new CompanyUser)->setRelation('company', new Company(['price_field' => $field]));
    expect(ProductBrowser::unitPrice($item))->toBe(210.0)                        // no user: SPRICE1
        ->and(ProductBrowser::unitPrice($item, new CompanyUser))->toBe(210.0)    // nothing chosen: SPRICE1
        ->and(ProductBrowser::unitPrice($item, $as('SPRICE')))->toBe(200.0)
        ->and(ProductBrowser::unitPrice($item, $as('CPRICE')))->toBe(148.0)
        ->and(ProductBrowser::unitPrice($item, $as('CPRICE1')))->toBe(210.5)
        ->and(ProductBrowser::unitPrice($item, $as('bogus')))->toBe(210.0)
        ->and(ProductBrowser::unitPrice(['CPRICE1' => 0, 'SPRICE1' => 360], $as('CPRICE1')))->toBe(360.0)
        ->and(ProductBrowser::unitPrice(['CPRICE' => '', 'SPRICE1' => '360'], $as('CPRICE')))->toBe(360.0)
        ->and(ProductBrowser::unitPrice(['CPRICE1' => 0, 'SPRICE1' => 0], $as('CPRICE1')))->toBeNull()
        ->and(ProductBrowser::unitPrice(null))->toBeNull();

    // a company with nothing chosen (default SPRICE1): A1 shown and ordered at SPRICE1 360, not CPRICE1 1125
    $plainCo = companyWithKey(['company_name' => 'Plain Co'])[0];
    $plain = CompanyUser::query()->create(['company_id' => $plainCo->id, 'name' => 'Plain', 'email' => 'plain@a.test', 'role' => 'owner', 'password' => 'Secret123!'])->refresh();
    expect($plainCo->fresh()->price_field)->toBeNull()->and($plain->priceField())->toBe('SPRICE1');
    $lw = Livewire::actingAs($plain, 'company')->test(ProductBrowser::class)
        ->assertTableColumnStateSet('unit_price', 'AED 360', 'A1');
    $lw->set('qty.A1', 1)->call('addToCart', ['ITCODE' => 'A1']);
    expect(CartItem::query()->where('customer_id', $plainCo->id)->where('sku', 'A1')->value('unit_price'))->toBe('360.00');

    // CPRICE1 company: A1 at 1125; A5 has no CPRICE1, so SPRICE1 410
    Livewire::actingAs($this->ownerA, 'company')->test(ProductBrowser::class)
        ->assertTableColumnStateSet('unit_price', 'AED 1,125', 'A1')
        ->assertTableColumnStateSet('unit_price', 'AED 410', 'A5');
});

it('lets the admin pick the price for the company, the same for all its portal users', function () {
    $this->actingAs(superAdmin());
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    Livewire::test(EditCompany::class, ['record' => $this->a->getRouteKey()])
        ->assertSchemaStateSet(['price_field' => 'CPRICE1'])
        ->fillForm(['price_field' => 'CPRICE'])->call('save')->assertHasNoFormErrors();
    expect($this->a->fresh()->price_field)->toBe('CPRICE')
        ->and($this->ownerA->fresh()->priceField())->toBe('CPRICE')
        ->and($this->memberA->fresh()->priceField())->toBe('CPRICE')
        ->and($this->ownerB->fresh()->priceField())->toBe('CPRICE1'); // another company: unchanged
});

it('exports the product browser with only allowed fields', function () {
    $fields = FieldSet::all(includeSensitive: false);
    $path = FeedExport::write($fields, ['filters' => ['brand' => 'BR'], 'columns' => [], 'format' => 'csv', 'module' => 't', 'filter_labels' => ['Brand = BR']]);
    $csv = file_get_contents($path);
    @unlink($path);
    expect($csv)->toContain('item_code')->toContain('A2')->toContain('A3')
        ->not->toContain('A1,')->not->toContain('cost')->not->toContain('special_price')
        ->and(str_starts_with($csv, "\xEF\xBB\xBF"))->toBeTrue();
});

it('sends a signed invitation link valid for 48 hours', function () {
    Notification::fake();
    PortalInvitation::send($this->memberA);
    Notification::assertSentTo($this->memberA, PortalResetPassword::class, function ($n) {
        $url = $n->toMail($this->memberA)->actionUrl;

        return $n->invitation && str_contains($url, '/password-reset/reset') && str_contains($url, 'signature=');
    });
    expect(config('auth.passwords.company_users.expire'))->toBe(2880);
});

it('lets an admin log in as a portal user once, with a banner', function () {
    $url = URL::temporarySignedRoute('portal.impersonate', now()->addMinute(), ['user' => $this->ownerA->id, 'admin' => superAdmin()->id]);
    $this->actingAs(superAdmin())->get($url)->assertRedirect('/dashboard');
    $this->get('/dashboard')->assertOk()->assertSee('Viewing as Owner A');
    $this->actingAs(superAdmin())->get($url)->assertForbidden(); // single use
});

it('adds the current IP and loads the saved list back', function () {
    $this->a->update(['allowed_ips' => '203.0.113.9']);
    $lw = Livewire::actingAs($this->ownerA, 'company')->test(IpWhitelist::class);
    expect(collect($lw->get('data.ips'))->pluck('ip')->all())->toBe(['203.0.113.9']);
});

it('serves branded docs and pre-fills the key only for owners', function () {
    portalAs($this->memberA)->get('/docs')->assertOk()->assertSee('Look In Tyres API')->assertSee('/docs/prefill.js', false);
    $this->get('/docs/prefill.js')->assertOk()->assertDontSee('kl_');
    portalAs($this->memberA)->get('/docs/prefill.js')->assertDontSee($this->keyA);
    portalAs($this->ownerA)->get('/docs/prefill.js')->assertSee($this->keyA)->assertHeader('Cache-Control', 'no-store, private');
});

it('renders the docs with the Tailwind theme and keeps try-it-out hooks', function () {
    $html = portalAs($this->memberA)->get('/docs')->assertOk()->getContent();
    expect($html)
        ->not->toContain('theme-default.style.css')      // Scribe's own stylesheet is gone
        ->not->toContain('lodash')
        ->toContain('data-lang-tab="bash"')
        ->toContain('id="docs-sidebar"')
        ->toContain('class="hidden mt-2')                // param inputs start hidden via Tailwind
        ->toContain('auth-value')                        // key prefill + tryitout.js
        ->toContain('id="form-')
        ->toContain('tryitout-');
    expect(substr_count($html, 'style="display: none"'))->toBe(0);
});

it('shows Look In Tyres error pages on web routes but JSON errors on the API', function () {
    $this->get('/this-page-does-not-exist')->assertNotFound()->assertSee('Page not found')->assertSee('Look In Tyres');
    $this->getJson('/api/v1/nope')->assertNotFound()->assertJsonPath('error.code', 'NOT_FOUND');
});

it('serves the landing page at / and the customer login at /login', function () {
    $this->get('/')->assertOk()->assertSee('Who We Are')->assertSee('Dealer Portal')->assertSee('href="/product-browser"', false)->assertSee('images/logo.png', false);
    $this->get('/dashboard')->assertRedirect('/login');
    $this->get('/login')->assertOk()->assertSee('images/logo.png', false);
    portalAs($this->ownerA)->get('/')->assertOk();                  // landing with the customer's own data
});

it('shows the API changelog in the API docs', function () {
    $md = Changelog::apiDocsMarkdown();
    expect($md)->toStartWith('# API changelog')
        ->toContain('## '.Changelog::latestVersion('api'))
        ->toContain('X-API-Version');
    portalAs($this->memberA)->get('/docs')->assertOk()->assertSee('id="api-changelog"', false)->assertSee('href="#api-changelog"', false);
    $this->get('/api-changelog')->assertRedirect('/docs#api-changelog');   // the old portal page
});

it('only shows the API docs to signed-in users; guests go to the client login', function () {
    foreach (['/docs', '/docs.postman', '/docs.openapi'] as $url) {
        $this->get($url)->assertRedirect('/login');
    }
    $this->get('/docs');
    expect(session('url.intended'))->toEndWith('/docs');                  // back to the docs after login

    $this->actingAs(superAdmin())->get('/docs')->assertOk();              // admins too
    $this->memberA->update(['is_active' => false]);
    $this->app['auth']->forgetGuards();
    portalAs($this->memberA->refresh())->get('/docs')->assertRedirect('/login');
});

it('serves the About Us page with the shared header and footer', function () {
    $this->get('/about-us')->assertOk()
        ->assertSee('Driving Performance. Building Trust.')
        ->assertSeeText('Our Mission')->assertSeeText('Our Vision')->assertSeeText('Our Values')
        ->assertSee('Mutual Respect')->assertSee('Partner With Us')
        ->assertSee('aria-current="page"', false)
        ->assertSee(config('site.contact.email'));
    $this->get('/')->assertSee('href="'.url('/about-us').'"', false);
    $this->get('/about')->assertRedirect('/about-us')->assertStatus(301); // old address
});

it('lists the JSON keys of the product file on My fields', function () {
    portalAs($this->ownerA)->get('/my-fields')->assertOk()
        ->assertSee('ITCODE')->assertSee('ITDESC')->assertSee('WEBPRICE')->assertSee('WAVRG')
        ->assertSee('item_code'); // short name next to its key
});

it('sends a dealer to the Products page after login; admins to their dashboard', function () {
    Filament::setCurrentPanel(Filament::getPanel('portal'));
    Livewire::test(ThrottledLogin::class)
        ->fillForm(['email' => 'owner@a.test', 'password' => 'Secret123!'])
        ->call('authenticate')
        ->assertRedirect(url('/product-browser'));

    // Dealer Portal button: guests go to the login and come back to Products
    auth('company')->logout();
    $this->app['auth']->forgetGuards();
    $this->get('/product-browser')->assertRedirect('/login');
    expect(session('url.intended'))->toEndWith('/product-browser');
});

it('shows the order cards at the top of the customer dashboard', function () {
    $make = fn (int $company, string $status, float $total, float $discount, int $qty, string $n) => Order::query()
        ->create(['order_number' => $n, 'customer_id' => $company, 'order_status' => $status, 'grand_total' => $total, 'discount_amount' => $discount])
        ->items()->create(['sku' => 'A1', 'quantity' => $qty, 'unit_price' => 1, 'line_total' => $total]);
    $make($this->a->id, 'pending', 1000, 50, 4, 'O-1');
    $make($this->a->id, 'completed', 250.5, 0, 2, 'O-2');
    $make($this->a->id, 'cancelled', 999, 99, 9, 'O-3'); // not counted
    $make($this->a->id, 'cart', 999, 99, 9, 'O-4');      // not counted
    $make($this->b->id, 'pending', 777, 7, 7, 'O-5');    // another company

    expect(OrderCards::totals($this->a->id))->toBe(['value' => 1250.5, 'orders' => 2, 'saved' => 50.0, 'qty' => 6.0]);

    $html = portalAs($this->ownerA)->get('/dashboard')->assertOk()
        ->assertSeeInOrder(['Order Value', 'AED 1,250.50', 'Order Qty', 'Sales Order', 'Sales Enquiry', 'DXB: 04-2263333', 'SHJ: 06-5505045', 'info@lookintyre.com', 'You Saved', 'AED 50'])
        ->assertSee('https://wa.me/97142263333', false)->getContent();
    // the cards come before the date range
    expect(strpos($html, 'Order Value'))->toBeLessThan(strpos($html, 'tableFilters') ?: strpos($html, '>From<') ?: PHP_INT_MAX);
});

it('shows Profile in the portal menu instead of Users', function () {
    portalAs($this->ownerA)->get('/dashboard')->assertOk()
        ->assertSee('href="'.url('/profile').'"', false)
        ->assertDontSee('href="'.url('/users').'"', false);
    portalAs($this->ownerA)->get('/profile')->assertOk();
});

it('shows Edit My Profile and saves the dealer and company details (owner)', function () {
    Filament::setCurrentPanel(Filament::getPanel('portal'));
    $this->a->update(['trn' => '105036835400003']);
    $html = portalAs($this->ownerA)->get('/profile')->assertOk()->getContent();
    expect($html)->toContain('Edit My Profile')->toContain('Whatsapp Number')->toContain('Trade License Number')
        ->not->toContain('Order details will send to given whatsapp number');
    if (getenv('SAVE_PROFILE_HTML')) {
        file_put_contents(getenv('SAVE_PROFILE_HTML'), $html);
    }

    Livewire::actingAs($this->ownerA, 'company')->test(EditMyProfile::class)
        ->fillForm([
            'first_name' => 'Hetal', 'last_name' => 'Patel', 'company_name' => 'DSP Trade Hub FZ LLC', 'trn' => '105036835400003',
            'whatsapp' => '0505069575', 'phone' => '0505069575', 'email' => 'owner@a.test',
            'trade_license_number' => '5033149', 'trade_license_expiry' => '2026-05-26', 'emirate' => 'Ras Al Khaimah',
        ])
        ->call('save')->assertHasNoFormErrors();

    $u = $this->ownerA->refresh();
    expect($u->name)->toBe('Hetal Patel')->and($u->whatsapp)->toBe('0505069575')
        ->and($u->company->company_name)->toBe('DSP Trade Hub FZ LLC')->and($u->company->emirate)->toBe('Ras Al Khaimah')
        ->and($u->company->trade_license_expiry->toDateString())->toBe('2026-05-26');
});

it('does not let a non-owner change the company details on the profile', function () {
    Filament::setCurrentPanel(Filament::getPanel('portal'));
    $before = $this->a->company_name;
    Livewire::actingAs($this->memberA, 'company')->test(EditMyProfile::class)
        ->fillForm(['first_name' => 'Mem', 'last_name' => 'Ber', 'whatsapp' => '+971 50 111 2222', 'phone' => '050 111 2222', 'email' => 'member@a.test', 'company_name' => 'Hacked'])
        ->call('save')->assertHasNoFormErrors();
    expect($this->a->refresh()->company_name)->toBe($before)->and($this->memberA->refresh()->name)->toBe('Mem Ber');
});

it('shows no feed summary on the customer Product browser and keeps Export in the search row', function () {
    $html = portalAs($this->ownerA)->get('/product-browser')->assertOk()->getContent();
    expect($html)->not->toContain('stock rows')->not->toContain('Feed updated')->toContain('Export');
});

it('lets an invited user (no password yet) set a password from the invitation link and log in', function () {
    $u = CompanyUser::query()->create(['company_id' => $this->a->id, 'name' => 'Deep Patel', 'email' => 'deep@a.test', 'role' => 'owner'])->refresh();
    expect($u->password)->toBeNull();
    $token = Password::broker('company_users')->createToken($u);

    Livewire::test(ResetPassword::class, ['email' => 'deep@a.test', 'token' => $token])
        ->fillForm(['password' => 'Secret123!x', 'passwordConfirmation' => 'Secret123!x'])->call('resetPassword');
    expect(Hash::check('Secret123!x', $u->refresh()->password))->toBeTrue();

    auth('company')->logout();
    Livewire::test(ThrottledLogin::class)
        ->fillForm(['email' => 'deep@a.test', 'password' => 'Secret123!x'])->call('authenticate')
        ->assertRedirect(url('/product-browser'));
});

it('still refuses a login without a password', function () {
    CompanyUser::query()->create(['company_id' => $this->a->id, 'name' => 'No Pass', 'email' => 'nopass@a.test', 'role' => 'member']);
    Livewire::test(ThrottledLogin::class)
        ->fillForm(['email' => 'nopass@a.test', 'password' => ''])->call('authenticate')
        ->assertHasFormErrors();
    expect(auth('company')->check())->toBeFalse();
});

it('shows the total stock and lets the order qty go up to it in the customer Product browser', function () {
    config(['api.output' => 'raw']);
    // A1: 4 @001 + 6 @002 = 10
    Livewire::actingAs($this->ownerA, 'company')->test(ProductBrowser::class)
        ->assertTableColumnStateSet('stock', '10', 'A1') // under 100: the real number
        ->assertTableColumnStateSet('order_qty', 4, 'A1') // the dropdown starts at 4, not at the maximum
        ->call('addToCart', ['ITCODE' => 'A1']);
    expect(CartItem::query()->where('customer_id', $this->a->id)->value('quantity'))->toBe('4.00');
    expect(ProductBrowser::qtyOptions(70))->toHaveCount(70)
        ->and(max(ProductBrowser::qtyOptions(70)))->toBe(70)       // under 100: the actual stock
        ->and(array_values(ProductBrowser::qtyOptions(5)))->toBe([5, 4, 3, 2, 1]) // highest first
        ->and(ProductBrowser::qtyOptions(0))->toBe([1 => 1]);
});

it('filters the customer Product browser by keyword, offer, brand, year and origin', function () {
    config(['api.output' => 'raw']);
    // in stock for Alpha: A1 (MIC, FRANCE, 2026, offer 3+1) and A5 (P, ITALY, 2020, no offer)
    $lw = Livewire::actingAs($this->ownerA, 'company')->test(ProductBrowser::class)
        ->assertCanSeeTableRecords(['A1', 'A5'])
        ->assertSee('Enter your keyword and press Tab key');
    $table = $lw->instance()->getTable();
    expect(array_map(fn ($name) => $table->getFilter($name)->getPlaceholder(), ['has_offer', 'brand', 'year', 'origin']))
        ->toBe(['With/Without Offer', 'All Brands', 'All Year', 'All Origin'])
        ->and($table->getFiltersLayout())->toBe(FiltersLayout::AboveContentCollapsible) // phones: Filters button
        ->and($table->isSearchable())->toBeFalse(); // the keyword box is the search

    // the lists only hold what this user can see (A2 BR / JAPAN has no stock)
    expect($lw->instance()->filterValues('ITBRND'))->toBe(['MIC' => 'MIC', 'P' => 'P'])
        ->and($lw->instance()->brandOptions())->toBe(['MIC' => 'MICHELIN', 'P' => 'PIRELLI']) // full names, A-Z
        ->and(array_values($lw->instance()->filterValues('ITSCAT')))->toBe(['2026', '2020']) // newest first
        ->and($lw->instance()->filterValues('ITORIGIN'))->toBe(['FRANCE' => 'FRANCE', 'ITALY' => 'ITALY'])
        ->and($lw->instance()->getTable()->getFilter('in_stock'))->toBeNull();

    $lw->filterTable('has_offer', true)->assertCanSeeTableRecords(['A1'])->assertCanNotSeeTableRecords(['A5'])
        ->filterTable('has_offer', false)->assertCanSeeTableRecords(['A5'])->assertCanNotSeeTableRecords(['A1'])
        ->resetTableFilters()
        ->filterTable('brand', 'P')->assertCanSeeTableRecords(['A5'])->assertCanNotSeeTableRecords(['A1'])
        ->resetTableFilters()
        ->filterTable('year', '2026')->assertCanSeeTableRecords(['A1'])->assertCanNotSeeTableRecords(['A5'])
        ->resetTableFilters()
        ->filterTable('origin', 'ITALY')->assertCanSeeTableRecords(['A5'])->assertCanNotSeeTableRecords(['A1'])
        ->resetTableFilters()
        ->filterTable('keyword', ['keyword' => 'a5'])->assertCanSeeTableRecords(['A5'])->assertCanNotSeeTableRecords(['A1']);

    // still only in-stock products: A2 (BR, 2015) never shows
    $lw->resetTableFilters()->filterTable('brand', 'BR')->assertCanNotSeeTableRecords(['A2', 'A3']);
});

it('hides products without stock on the customer side only', function () {
    config(['api.output' => 'raw']);
    // A1 stock 10, A2 stock 0, A3 stock -2 (fixture)
    $lw = Livewire::actingAs($this->ownerA, 'company')->test(ProductBrowser::class)
        ->assertCanSeeTableRecords(['A1'])->assertCanNotSeeTableRecords(['A2', 'A3']);
    expect($lw->instance()->getTable()->getFilter('in_stock'))->toBeNull(); // no In stock filter needed

    Filament::setCurrentPanel(Filament::getPanel('admin'));
    Livewire::actingAs(superAdmin(), 'web')->test(FeedProducts::class)
        ->assertCanSeeTableRecords(Product::query()->whereIn('code', ['A1', 'A2', 'A3'])->get()); // admin still sees every product
});

it('shows the cart in the top bar only (no Cart button on the Shop page), not in the sidebar', function () {
    expect(Cart::shouldRegisterNavigation())->toBeFalse();

    portalAs($this->ownerA)->get(ProductBrowser::getUrl())->assertOk()
        ->assertSeeLivewire(CartButton::class);

    Livewire::actingAs($this->ownerA, 'company')->test(CartButton::class)
        ->assertSee('Cart')->assertDontSee('Cart (1 items)');

    $lw = Livewire::actingAs($this->ownerA, 'company')->test(ProductBrowser::class)
        ->assertActionDoesNotExist('cart');
    $lw->call('addToCart', ['ITCODE' => 'A1'])->assertDispatched('cart-updated')
        // "Added to cart" pop-up: the item name, Proceed to cart / Continue shopping
        ->assertDispatched('open-modal', id: 'added-to-cart')
        ->assertSet('addedName', 'MIC 205/55R16 91V PILOT SPORT 5')
        ->assertSee('Proceed to cart')->assertSee('Continue shopping')->assertSee('href="'.Cart::getUrl().'"', false);

    Livewire::actingAs($this->ownerA, 'company')->test(CartButton::class)
        ->assertSee('Cart (1 items)');
});

it('ignores a remembered admin page when a dealer logs in on the client login (and vice versa)', function () {
    // the browser opened an /admin page earlier, then the dealer logs in on /login
    Filament::setCurrentPanel(Filament::getPanel('portal'));
    session(['url.intended' => url('/admin/companies')]);
    Livewire::test(ThrottledLogin::class)
        ->fillForm(['email' => 'owner@a.test', 'password' => 'Secret123!'])->call('authenticate')
        ->assertRedirect(url('/product-browser'));

    // a remembered portal page still works for the dealer
    auth('company')->logout();
    session(['url.intended' => url('/docs')]);
    Livewire::test(ThrottledLogin::class)
        ->fillForm(['email' => 'owner@a.test', 'password' => 'Secret123!'])->call('authenticate')
        ->assertRedirect(url('/docs'));

    // an admin with a remembered portal page goes to the admin dashboard
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    $admin = superAdmin();
    $admin->forceFill(['password' => 'AdminPass123!'])->save();
    session(['url.intended' => url('/product-browser')]);
    Livewire::test(ThrottledLogin::class)
        ->fillForm(['email' => $admin->email, 'password' => 'AdminPass123!'])->call('authenticate')
        ->assertRedirect(url('/admin'));

    expect(LoginResponse::belongsToPanel('https://evil.test/product-browser', 'portal'))->toBeFalse();
});

it('shows the stock as a plain number and the stock per store behind the eye button', function () {
    expect(VisibleStock::label(6))->toBe('6')
        ->and(VisibleStock::label(100))->toBe('100'); // no "+"

    // A1: 4 @001 + 6 @002
    $lw = Livewire::actingAs($this->ownerA, 'company')->test(ProductBrowser::class);
    expect($lw->instance()->storeStock('A1'))->toBe(['001' => 4, '002' => 6]);

    // a company limited to store 002 only sees that store
    $this->a->update(['allowed_locations' => ['002']]);
    $lw = Livewire::actingAs($this->ownerA->refresh(), 'company')->test(ProductBrowser::class)
        ->assertTableColumnStateSet('stock', '6', 'A1');
    expect($lw->instance()->storeStock('A1'))->toBe(['002' => 6]);
});

it('opens the store stock pop-up from the Stock column', function () {
    $lw = Livewire::actingAs($this->ownerA, 'company')->test(ProductBrowser::class)
        ->mountAction(TestAction::make('storeStock')->table('A1'))
        ->assertActionMounted(TestAction::make('storeStock')->table('A1'));

    $action = $lw->instance()->getMountedAction();
    expect($action->getModalHeading())->toBe('#A1 · stock per store')
        ->and((string) $action->getModalContent())->toContain('MAIN WAREHOUSE IND#10')->toContain('WAREHOUSE H 19')->toContain('Total')->toContain('>10<'); // store names, not codes
});

it('sends "Try it out" requests to the site showing the docs (so the filled-in key matches)', function () {
    portalAs($this->ownerA)->get('http://localhost/docs')->assertOk()
        ->assertSee('var tryItOutBaseUrl = "http:\/\/localhost";', false)
        ->assertDontSee('var tryItOutBaseUrl = "https://api.hditsolutions.com"', false);

    portalAs($this->ownerA)->get('https://api.hditsolutions.com/docs')->assertOk()
        ->assertSee('var tryItOutBaseUrl = "https:\/\/api.hditsolutions.com";', false);
});

it('starts the docs API key boxes empty (a pre-filled "{YOUR_API_KEY}" was sent as the key)', function () {
    $html = portalAs($this->memberA)->get('/docs')->assertOk()->getContent();
    expect($html)->not->toContain('value="{YOUR_API_KEY}"')
        ->and(substr_count($html, 'placeholder="Paste your API key"'))->toBe(substr_count($html, 'name="X-API-Key"'))
        ->and(substr_count($html, 'name="X-API-Key"'))->toBeGreaterThan(10);
});

it('finds a size in the Shop keyword box however it is typed', function (string $typed) {
    config(['api.output' => 'raw']);
    // fixture: A1 MIC 205/55R16 (in stock), A5 P 265/65R17 (in stock)
    Livewire::actingAs($this->ownerA, 'company')->test(ProductBrowser::class)
        ->filterTable('keyword', ['keyword' => $typed])
        ->assertCanSeeTableRecords(['A1'])->assertCanNotSeeTableRecords(['A5']);
})->with(['205/55R16', '205\55\16', '205\5516', '205 5516', '2055516', '20555R16', '205/55/16 mic']);

it('combines a size with other words and finds nothing for a size with a wrong brand', function () {
    config(['api.output' => 'raw']);
    $lw = Livewire::actingAs($this->ownerA, 'company')->test(ProductBrowser::class);
    expect($lw->instance()->feedQueryInput(['keyword' => ['keyword' => '205\55\16 pilot']])['filters']['size'])->toBe('205/55R16')
        ->and($lw->instance()->feedQueryInput(['keyword' => ['keyword' => '205\55\16 pilot']])['search'])->toBe('pilot');
    $lw->filterTable('keyword', ['keyword' => '265 6517 scorpion'])->assertCanSeeTableRecords(['A5'])->assertCanNotSeeTableRecords(['A1'])
        ->filterTable('keyword', ['keyword' => '205/55R16 scorpion'])->assertCanNotSeeTableRecords(['A1', 'A5']);
});

it('loads every dashboard widget and relation tab with the page (no lazy placeholders)', function () {
    // every widget / relation manager file under app/, turned into its class name
    $classes = collect(glob(app_path('{Filament,Portal}/{Widgets,Resources/*/RelationManagers}/*.php'), GLOB_BRACE))
        ->map(fn (string $file) => 'App'.str_replace('/', '\\', substr(realpath($file), strlen(realpath(app_path())), -4)));
    expect($classes->count())->toBeGreaterThan(8);
    $classes->each(fn (string $class) => expect($class::isLazyLoaded())->toBeFalse($class.' is lazy'));
});

it('hides every API page, the docs and the usage widgets from a company without API access', function () {
    // (with API access the menu has them: see the next test; one request per test, the menu is built once)
    $this->a->update(['api_enabled' => false]);
    portalAs($this->ownerA->refresh())->get(Dashboard::getUrl())->assertOk()
        ->assertSee('Sales orders')->assertSee('Shop')
        ->assertDontSee('API key')->assertDontSee('IP whitelist')->assertDontSee('My fields')->assertDontSee('API usage')->assertDontSee('Documentation');
    foreach ([ApiKey::getUrl(), IpWhitelist::getUrl(), MyFields::getUrl(), UsageLogResource::getUrl()] as $url) {
        $this->get($url)->assertForbidden();
    }
    $this->get('/docs')->assertForbidden();
    expect(UsageStats::canView())->toBeFalse()->and(UsageChart::canView())->toBeFalse()
        ->and(OrderCards::canView())->toBeTrue();
    $this->get('/docs/prefill.js')->assertDontSee($this->keyA);

    // the API refuses the key too
    $this->withHeaders(['X-API-Key' => $this->keyA])->getJson('/api/v1/me')->assertStatus(403)->assertJsonPath('error.code', 'API_DISABLED');
});
it('shows the API pages, the docs link and the usage widgets to a company with API access', function () {
    portalAs($this->ownerA)->get(Dashboard::getUrl())->assertOk()
        ->assertSee('API key')->assertSee('IP whitelist')->assertSee('My fields')->assertSee('API usage &amp; logs', false)->assertSee('Documentation');
    expect(UsageStats::canView())->toBeTrue()->and(UsageChart::canView())->toBeTrue();
    $this->get('/docs')->assertOk();
});

it('shows full brand names in the Shop column and dropdown, one option per name', function () {
    config(['api.output' => 'raw']);
    Brand::flushMap();
    $lw = Livewire::actingAs($this->ownerA, 'company')->test(ProductBrowser::class)
        ->assertTableColumnFormattedStateSet('ITBRND', 'MICHELIN', 'A1')
        ->assertTableColumnFormattedStateSet('ITBRND', 'PIRELLI', 'A5');

    // two codes with the same name are one option that finds both; a code not in the list shows as it is
    Brand::query()->where('code', 'P')->update(['name' => 'MICHELIN']);
    Brand::query()->where('code', 'MIC')->delete();
    Brand::query()->create(['code' => 'MIC', 'name' => 'Michelin']);
    Brand::flushMap();
    expect($lw->instance()->brandOptions())->toBe(['MIC,P' => 'Michelin'])
        ->and(Brand::label('NEWCODE'))->toBe('NEWCODE');
    $lw->filterTable('brand', 'MIC,P')->assertCanSeeTableRecords(['A1', 'A5']);
    Brand::flushMap();
});
