<?php

use App\Feed\FieldSet;
use App\Feed\FieldVisibility;
use App\Filament\Pages\FeedProducts;
use App\Filament\Resources\Companies\Pages\CreateCompany;
use App\Filament\Resources\Companies\Pages\EditCompany;
use App\Filament\Resources\Companies\Pages\ListCompanies;
use App\Filament\Resources\Companies\Pages\ViewCompany;
use App\Filament\Resources\Companies\Schemas\CompanyForm;
use App\Filament\Resources\FeedBuilds\Pages\ListFeedBuilds;
use App\Filament\Support\Standard;
use App\Mail\CompanyNoticeMail;
use App\Models\ApiField;
use App\Models\Company;
use App\Models\FeedBuild;
use App\Models\FieldProfile;
use App\Support\Settings;
use Filament\Actions\Testing\TestAction;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;

beforeEach(function () {
    Settings::flush();
    seedApp();
    useTestFeed();
    buildTestFeed();
});

it('renders every admin page for a Super Admin', function (string $url) {
    $company = Company::query()->first();
    $this->actingAs(superAdmin())->get(str_replace('{company}', (string) $company->id, $url))->assertOk();
})->with([
    '/admin', '/admin/companies', '/admin/companies/create', '/admin/companies/{company}', '/admin/companies/{company}/edit',
    '/admin/users', '/admin/field-profiles', '/admin/api-fields', '/admin/feed-products', '/admin/feed-stock',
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
        ->assertCanSeeTableRecords(['A1'])
        ->assertTableColumnDoesNotExist('cost')
        ->assertTableColumnDoesNotExist('special_price');
    Livewire::actingAs(superAdmin())->test(FeedProducts::class)->assertTableColumnExists('cost');
});

it('blocks inactive admins from logging in', function () {
    $staff = staffUser();
    $staff->update(['is_active' => false]);
    $this->actingAs($staff)->get('/admin')->assertForbidden();
});

it('creates a company with an auto-generated key and field overrides', function () {
    $cost = ApiField::query()->where('api_key', 'cost')->value('id');
    $retail = FieldProfile::query()->where('code', 'retail')->value('id');
    $offer = ApiField::query()->where('api_key', 'offer')->value('id');
    $retailIds = FieldVisibility::profileIds($retail);

    Livewire::actingAs(superAdmin())->test(CreateCompany::class)
        ->fillForm([
            'company_name' => 'Acme', 'company_code' => 'ACME', 'field_profile_id' => $retail,
            'effective_fields' => array_map('strval', array_values(array_diff([...$retailIds, $cost], [$offer]))),
        ])
        ->call('create')->assertHasNoFormErrors();

    $c = Company::query()->where('company_code', 'ACME')->first();
    expect($c->api_key_hash)->not->toBeNull()
        ->and($c->allowed_fields)->toEqual([$offer => false, $cost => true])
        ->and(FieldSet::forCompany($c)->has('cost'))->toBeTrue()
        ->and(FieldSet::forCompany($c)->has('offer'))->toBeFalse();
});

it('does not let Staff add sensitive fields', function () {
    $c = Company::query()->first();
    $cost = ApiField::query()->where('api_key', 'cost')->value('id');
    $ids = FieldVisibility::effectiveIds($c->field_profile_id, $c->allowed_fields);

    $this->actingAs(staffUser());
    $data = CompanyForm::mutateFields(
        ['field_profile_id' => $c->field_profile_id, 'effective_fields' => [...$ids, $cost]], $c,
    );
    expect($data['allowed_fields'])->toBeNull();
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

it('filters the feed browser with the API engine', function () {
    Livewire::actingAs(superAdmin())->test(FeedProducts::class)
        ->filterTable('brand', ['BR'])
        ->assertCanSeeTableRecords(['A2', 'A3'])
        ->assertCanNotSeeTableRecords(['A1', 'A4'])
        ->searchTable('POTENZA')
        ->assertCanSeeTableRecords(['A3'])
        ->assertCanNotSeeTableRecords(['A2']);
});
