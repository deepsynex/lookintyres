<?php

use App\Filament\Pages\ApiFields;
use App\Filament\Pages\FeedProducts;
use App\Filament\Resources\Companies\CompanyActions;
use App\Filament\Resources\Companies\Pages\CreateCompany;
use App\Filament\Resources\Companies\Pages\EditCompany;
use App\Filament\Resources\Companies\Pages\ListCompanies;
use App\Filament\Resources\Companies\Pages\ViewCompany;
use App\Filament\Resources\FeedBuilds\Pages\ListFeedBuilds;
use App\Filament\Support\Standard;
use App\Mail\CompanyNoticeMail;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Models\FeedBuild;
use App\Models\Location;
use App\Models\Product;
use App\Models\User;
use App\Support\Settings;
use Database\Seeders\DatabaseSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;

beforeEach(function () {
    Settings::flush();
    seedApp();
    useTestFeed();
    buildTestFeed();
    companyWithKey(['company_name' => 'Acme Test Tyres']);
});

it('renders every admin page for a Super Admin', function (string $url) {
    $company = Company::query()->first();
    $this->actingAs(superAdmin())->get(str_replace('{company}', (string) $company->id, $url))->assertOk();
})->with([
    '/admin', '/admin/companies', '/admin/companies/create', '/admin/companies/{company}', '/admin/companies/{company}/edit',
    '/admin/users', '/admin/api-fields', '/admin/feed-products',
    '/admin/feed-builds', '/admin/api-request-logs', '/admin/activities', '/admin/settings', '/admin/profile',
]);

it('keeps Staff out of users and settings, and hides keys and cost fields', function () {
    $staff = staffUser();
    $this->actingAs($staff)->get('/admin/users')->assertForbidden();
    $this->actingAs($staff)->get('/admin/settings')->assertForbidden();
    $this->actingAs($staff)->get('/admin/companies')->assertOk();

    $company = Company::query()->first();
    Livewire::actingAs($staff)->test(ViewCompany::class, ['record' => $company->id])
        ->assertActionHidden('viewKey');

    Livewire::actingAs($staff)->test(FeedProducts::class)
        ->assertCanSeeTableRecords([Product::query()->where('code', 'A1')->firstOrFail()])
        ->assertTableColumnExists('ITCODE')->assertTableColumnExists('ITDESC')   // headers = JSON keys
        ->assertTableColumnDoesNotExist('WAVRG')
        ->assertTableColumnDoesNotExist('SPRICE');
    Livewire::actingAs(superAdmin())->test(FeedProducts::class)->assertTableColumnExists('WAVRG')->assertTableColumnExists('SPRICE');
});

it('blocks inactive admins from logging in', function () {
    $staff = staffUser();
    $staff->update(['is_active' => false]);
    $this->actingAs($staff)->get('/admin')->assertForbidden();
});

it('creates a company with an auto-generated key', function () {
    Livewire::actingAs(superAdmin())->test(CreateCompany::class)
        ->fillForm(['company_name' => 'Acme', 'company_code' => 'ACME'])
        ->call('create')->assertHasNoFormErrors();

    expect(Company::query()->where('company_code', 'ACME')->first()->api_key_hash)->not->toBeNull();
});
it('rejects a duplicate code and points to Restore for a trashed one', function () {
    $c = Company::query()->first();
    Livewire::actingAs(superAdmin())->test(CreateCompany::class)
        ->fillForm(['company_name' => 'Dup', 'company_code' => $c->company_code])
        ->call('create')->assertHasFormErrors(['company_code']);

    $c->delete();
    Livewire::actingAs(superAdmin())->test(CreateCompany::class)
        ->fillForm(['company_name' => 'Dup', 'company_code' => $c->company_code])
        ->call('create')->assertHasFormErrors(['company_code']);
});

it('soft deletes, restores and records who did it', function () {
    $c = Company::query()->first();
    $this->actingAs(superAdmin());
    $c->delete();
    expect($c->refresh()->trashed())->toBeTrue()->and($c->deleted_by)->toBe(superAdmin()->id);
    $c->restore();
    expect($c->refresh()->trashed())->toBeFalse()->and($c->deleted_by)->toBeNull();
    expect(Activity::query()->where('subject_id', $c->id)->where('event', 'deleted')->exists())->toBeTrue();
});

it('regenerates a key from the company page and logs it', function () {
    $c = Company::query()->first();
    $old = $c->api_key_hash;
    Livewire::actingAs(superAdmin())->test(ViewCompany::class, ['record' => $c->id])
        ->callAction('generateKey');
    expect($c->refresh()->api_key_hash)->not->toBe($old)
        ->and(Activity::query()->where('event', 'api_key_regenerated')->exists())->toBeTrue();
});

it('emails owners and admin when IPs change', function () {
    Mail::fake();
    $c = Company::query()->first();
    Livewire::actingAs(superAdmin())->test(EditCompany::class, ['record' => $c->id])
        ->fillForm(['ip_restriction' => true, 'allowed_ips' => "203.0.113.5\n198.51.100.0/24"])
        ->call('save')->assertHasNoFormErrors();
    expect($c->refresh()->allowed_ips)->toBe('203.0.113.5, 198.51.100.0/24');
    Mail::assertQueued(CompanyNoticeMail::class);
});

it('requires IPs when restriction is turned on', function () {
    $c = Company::query()->first();
    Livewire::actingAs(superAdmin())->test(EditCompany::class, ['record' => $c->id])
        ->fillForm(['ip_restriction' => true, 'allowed_ips' => ''])
        ->call('save')->assertHasFormErrors(['allowed_ips']);
});

it('exports exactly the filtered list (what you see is what you export)', function () {
    Company::query()->create(['company_name' => 'Inactive Co', 'company_code' => 'OFF', 'is_active' => false]);
    Company::query()->create(['company_name' => 'Another', 'company_code' => 'ON2', 'is_active' => true]);

    $lw = Livewire::actingAs(superAdmin())->test(ListCompanies::class)
        ->filterTable('is_active', true);
    $visible = $lw->instance()->getFilteredTableQuery()->count();
    expect($visible)->toBe(Company::query()->where('is_active', true)->count())
        ->and(Standard::count($lw->instance()))->toBe($visible)
        ->and(Standard::exportSummary($lw->instance()))->toContain("Exporting $visible records with filters");
});

it('builds the feed from the Feed Builds page', function () {
    Livewire::actingAs(superAdmin())->test(ListFeedBuilds::class)
        ->callAction(TestAction::make('rebuild')->table())
        ->assertNotified();
    expect(FeedBuild::query()->where('status', 'built')->whereNotNull('triggered_by')->exists())->toBeTrue();
});

it('filters and searches the feed browser (database copy)', function () {
    $p = fn (string ...$codes) => Product::query()->whereIn('code', $codes)->get();
    Livewire::actingAs(superAdmin())->test(FeedProducts::class)
        ->filterTable('brand', ['BR'])
        ->assertCanSeeTableRecords($p('A2', 'A3'))
        ->assertCanNotSeeTableRecords($p('A1', 'A4'))
        ->searchTable('POTENZA')
        ->assertCanSeeTableRecords($p('A3'))
        ->assertCanNotSeeTableRecords($p('A2'));
});

it('shows the stock per store after STOCK, headed with the store name', function () {
    Location::query()->where('code', '001')->update(['name' => 'MAIN WAREHOUSE']);
    Location::flushMap();
    $lw = Livewire::actingAs(superAdmin())->test(FeedProducts::class);
    $names = array_keys($lw->instance()->getTable()->getColumns());
    $at = array_search('STOCK', $names, true);
    expect(array_slice($names, $at + 1, 4))->toBe(['store_001', 'store_002', 'store_003', 'store_004'])
        ->and($lw->instance()->getTable()->getColumn('store_001')->getLabel())->toBe('MAIN WAREHOUSE');

    $a1 = Product::query()->where('code', 'A1')->firstOrFail();
    $lw->assertTableColumnStateSet('store_001', 4, $a1)
        ->assertTableColumnStateSet('store_002', 6, $a1)
        ->assertTableColumnStateSet('store_003', null, $a1);

    // hovering STOCK lists the stores that have stock (name + quantity)
    $tip = (string) FeedProducts::stockTooltip($lw->instance()->getTableRecords()->firstWhere('code', 'A1'), ['001', '002', '003', '004']);
    expect($tip)->toContain('MAIN WAREHOUSE', '>4<', '>6<')->not->toContain('>001')->not->toContain('>002'); // store names, not codes
    expect((string) FeedProducts::stockTooltip($lw->instance()->getTableRecords()->firstWhere('code', 'A2'), ['001', '002']))->toBe('No stock at any store');
});

it('seeds reference data only: no demo company, no demo users, no known passwords', function () {
    DB::table('companies')->delete();
    CompanyUser::query()->forceDelete();
    User::query()->where('email', '!=', User::SYSTEM_EMAIL)->forceDelete();

    (new DatabaseSeeder)->run();

    expect(Company::query()->count())->toBe(0)
        ->and(CompanyUser::query()->count())->toBe(0)
        ->and(User::query()->pluck('email')->all())->toBe([User::SYSTEM_EMAIL])
        ->and(User::query()->first()->is_active)->toBeFalse()
        ->and(Schema::hasTable('api_fields'))->toBeFalse();
});

it('creates and resets a Super Admin with admin:create (strong password required)', function () {
    $this->artisan('admin:create', ['--email' => 'boss@klever.ae', '--name' => 'Boss', '--password' => 'weak'])->assertFailed();
    $this->artisan('admin:create', ['--email' => 'boss@klever.ae', '--name' => 'Boss', '--password' => 'Str0ng!Passw0rd'])->assertSuccessful();
    $u = User::query()->where('email', 'boss@klever.ae')->first();
    expect($u->isSuperAdmin())->toBeTrue()->and(Hash::check('Str0ng!Passw0rd', $u->password))->toBeTrue();

    $this->artisan('admin:create', ['--email' => 'boss@klever.ae', '--password' => 'An0ther!Passw0rd'])->assertSuccessful();
    expect(Hash::check('An0ther!Passw0rd', $u->refresh()->password))->toBeTrue();
});

it('shows a copyable key while creating and saves exactly that key', function () {
    $lw = Livewire::actingAs(superAdmin())->test(CreateCompany::class);
    $shown = $lw->get('data.new_api_key');
    expect(Company::isValidApiKeyFormat($shown))->toBeTrue();

    $lw->fillForm(['company_name' => 'Copy Co', 'company_code' => 'COPYCO', 'api_enabled' => true])
        ->call('create')->assertHasNoFormErrors()
        ->assertNotified('Company created — this is its API key');

    $c = Company::query()->where('company_code', 'COPYCO')->first();
    expect($c->plainApiKey())->toBe($shown);
    $this->withHeaders(['X-API-Key' => $shown])->getJson('/api/v1/me')->assertOk();
});

it('replaces a tampered key from the create form with a fresh valid one', function () {
    Livewire::actingAs(superAdmin())->test(CreateCompany::class)
        ->fillForm(['company_name' => 'Tamper Co', 'company_code' => 'TAMPER', 'api_enabled' => true, 'new_api_key' => 'kl_short'])
        ->call('create')->assertHasNoFormErrors()
        ->assertNotified('Company created — a new API key was generated');

    $key = Company::query()->where('company_code', 'TAMPER')->first()->plainApiKey();
    expect($key)->not->toBe('kl_short')->and(Company::isValidApiKeyFormat($key))->toBeTrue();
});

it('never shows the key field to Staff, but still generates a key', function () {
    Livewire::actingAs(staffUser())->test(CreateCompany::class)
        ->assertFormFieldIsHidden('new_api_key')
        ->fillForm(['company_name' => 'Staff Co', 'company_code' => 'STAFFCO'])
        ->call('create')->assertHasNoFormErrors();

    expect(Company::query()->where('company_code', 'STAFFCO')->first()->api_key_hash)->not->toBeNull();
});

it('offers a Copy button after regenerating a key', function () {
    $c = Company::query()->first();
    Livewire::actingAs(superAdmin())->test(ViewCompany::class, ['record' => $c->id])
        ->callAction('generateKey')
        ->assertNotified('New key generated');

    // the notification carries the key and a Copy button for Super Admins …
    $this->actingAs(superAdmin());
    $key = $c->refresh()->plainApiKey();
    $n = CompanyActions::keyNotification($key, 't');
    expect(collect($n->getActions())->map->getName()->all())->toContain('copyKey')
        ->and((string) $n->getBody())->toContain($key);

    // … and never the key for Staff
    $this->actingAs(staffUser());
    $n = CompanyActions::keyNotification($key, 't');
    expect((string) $n->getBody())->not->toContain($key)->and($n->getActions())->toBeEmpty();
});

it('serves the admin at /admin, with its own login at /admin/login', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
    $this->get('/admin/login')->assertOk();
    $this->actingAs(superAdmin())->get('/admin')->assertOk();
});

it('sends old /portal links to the same customer page at the site root', function () {
    $this->get('/portal')->assertRedirect('/dashboard')->assertStatus(301);
    $this->get('/portal/usage?x=1')->assertRedirect('/usage?x=1');
    $this->get('/api-key')->assertRedirect('/login');
});

it('sends guests from the API docs to the customer login', function () {
    $this->get('/docs')->assertRedirect('/login');
    $this->actingAs(superAdmin())->get('/docs')->assertOk();
});

it('lists the API fields from the JSON file without a database table', function () {
    expect(Schema::hasTable('api_fields'))->toBeFalse();

    Livewire::actingAs(staffUser())->test(ApiFields::class)
        ->assertCanSeeTableRecords(['ITCODE', 'ITDESC', 'WEBPRICE', 'WAVRG'])
        ->searchTable('price')->assertCanSeeTableRecords(['WEBPRICE'])->assertCanNotSeeTableRecords(['ITCODE']);
});

it('shows the company details (TRN, trade license, emirate) in the Companies list and view', function () {
    $c = Company::query()->first();
    $c->update(['trn' => '105036835400003', 'vat_number' => 'VAT-778899', 'trade_license_number' => '5033149', 'trade_license_expiry' => '2026-05-26', 'emirate' => 'Ras Al Khaimah']);

    Livewire::actingAs(superAdmin())->test(ListCompanies::class)
        ->assertTableColumnExists('trn')->assertTableColumnExists('vat_number')->assertTableColumnExists('trade_license_number')
        ->assertTableColumnExists('trade_license_expiry')->assertTableColumnExists('emirate')
        ->filterTable('emirate', ['Ras Al Khaimah'])->assertCanSeeTableRecords([$c])
        ->searchTable('105036835400003')->assertCanSeeTableRecords([$c]);

    $this->actingAs(superAdmin())->get('/admin/companies/'.$c->id)->assertOk()
        ->assertSee('105036835400003')->assertSee('VAT-778899')->assertSee('5033149')->assertSee('26 May 2026')->assertSee('Ras Al Khaimah');
});

it('shows each certificate upload once its number is entered and saves the file privately', function () {
    Storage::fake('local');
    $c = Company::query()->first();

    $lw = Livewire::actingAs(superAdmin())->test(EditCompany::class, ['record' => $c->getKey()])
        ->assertFormFieldDoesNotExist('trn')->assertFormFieldDoesNotExist('trn_document') // no TRN box
        ->assertFormFieldHidden('vat_document')->assertFormFieldHidden('trade_license_document')
        ->fillForm(['vat_number' => 'VAT-1'])
        ->assertFormFieldVisible('vat_document')->assertFormFieldHidden('trade_license_document')
        ->fillForm(['vat_document' => UploadedFile::fake()->create('vat.pdf', 80, 'application/pdf')])
        ->call('save')->assertHasNoFormErrors();

    $path = $c->refresh()->vat_document;
    expect($path)->toStartWith('company-documents/');
    Storage::disk('local')->assertExists($path);
    $this->actingAs(superAdmin())->get('/admin/companies/'.$c->id)->assertOk()->assertSee('VAT certificate')->assertSee('Download');
});

it('shows and copies the API key on the company view (Super Admin only, logged)', function () {
    $c = Company::query()->first();
    $key = $c->plainApiKey();
    $show = TestAction::make('showApiKey')->schemaComponent('api_key_prefix', schema: 'infolist');
    $copy = TestAction::make('copyApiKey')->schemaComponent('api_key_prefix', schema: 'infolist');

    Livewire::actingAs(superAdmin())->test(ViewCompany::class, ['record' => $c->getKey()])
        ->assertDontSee($key)
        ->callAction($show)->assertSet('showApiKey', true)->assertSee($key)
        ->callAction($show)->assertSet('showApiKey', false)->assertDontSee($key)
        ->callAction($copy)->assertNotified('API key copied');

    expect(Activity::query()->where('event', 'api_key_copied')->exists())->toBeTrue()
        ->and(Activity::query()->where('event', 'api_key_viewed')->exists())->toBeTrue();

    Livewire::actingAs(staffUser())->test(ViewCompany::class, ['record' => $c->getKey()])
        ->assertActionHidden($show)->assertActionHidden($copy)->assertDontSee($key);
});

it('switches API access per company: settings only when on, the API refuses the key when off', function () {
    // create: off by default, so the API settings and the key field stay hidden until it is switched on
    $lw = Livewire::actingAs(superAdmin())->test(CreateCompany::class)
        ->assertFormSet(['api_enabled' => false])
        ->assertFormFieldIsHidden('ip_restriction')->assertFormFieldIsHidden('valid_until')->assertFormFieldIsHidden('new_api_key')
        ->fillForm(['api_enabled' => true])
        ->assertFormFieldIsVisible('ip_restriction')->assertFormFieldIsVisible('valid_until')->assertFormFieldIsVisible('new_api_key')
        ->fillForm(['company_name' => 'Shop Only', 'company_code' => 'SHOPONLY', 'api_enabled' => false])
        ->call('create')->assertHasNoFormErrors()->assertNotified('Company created');

    $c = Company::query()->where('company_code', 'SHOPONLY')->first();
    expect($c->api_enabled)->toBeFalse()->and($c->plainApiKey())->not->toBeNull(); // a key exists for later
    $this->withHeaders(['X-API-Key' => $c->plainApiKey()])->getJson('/api/v1/me')
        ->assertStatus(403)->assertJsonPath('error.code', 'API_DISABLED');

    // edit: switching it on shows the settings and opens the API
    Livewire::actingAs(superAdmin())->test(EditCompany::class, ['record' => $c->getKey()])
        ->assertFormFieldIsHidden('allowed_ips')
        ->fillForm(['api_enabled' => true])->assertFormFieldIsVisible('allowed_ips')
        ->call('save')->assertHasNoFormErrors();
    expect($c->refresh()->api_enabled)->toBeTrue();
    $this->withHeaders(['X-API-Key' => $c->plainApiKey()])->getJson('/api/v1/me')->assertOk();
});
