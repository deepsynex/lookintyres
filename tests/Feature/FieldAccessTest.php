<?php

use App\Filament\Resources\Companies\Pages\EditCompany;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Portal\Pages\MyFields;
use App\Portal\Pages\ProductBrowser;
use App\Support\Settings;
use Filament\Facades\Filament;
use Livewire\Livewire;

/*
| Company → Field access: the API fields and the portal Shop columns are chosen apart.
| Nothing ticked = everything (as before).
*/

beforeEach(function () {
    config(['api.output' => 'raw']);
    Settings::flush();
    seedApp();
    useTestFeed();
    buildTestFeed();
    [$this->company, $this->key] = companyWithKey();
});

function fieldApi(string $uri)
{
    return test()->withHeaders(['X-API-Key' => test()->key])->getJson('/api/v1/'.$uri);
}

it('returns every key when no API fields are ticked', function () {
    $row = fieldApi('products/A1')->assertOk()->json('data');
    expect($row)->toHaveKeys(['ITCODE', 'ITDESC', 'SPRICE1', 'CPRICE1', 'STOCK']);
});

it('returns only the ticked API fields (plus ITCODE) everywhere', function () {
    $this->company->update(['api_fields' => ['ITDESC', 'SPRICE1']]);

    expect(array_keys(fieldApi('products/A1')->assertOk()->json('data')))->toEqualCanonicalizing(['ITCODE', 'ITDESC', 'SPRICE1']);
    $list = fieldApi('products?per_page=5')->assertOk()->json('data');
    expect($list)->not->toBeEmpty()->and(array_keys($list[0]))->toEqualCanonicalizing(['ITCODE', 'ITDESC', 'SPRICE1']);

    // no filtering or sorting on keys that are not given
    fieldApi('products?filter[CPRICE1][gte]=1')->assertStatus(422)->assertJsonPath('error.code', 'FIELD_NOT_ALLOWED');
    fieldApi('products?sort=-CPRICE1')->assertStatus(422)->assertJsonPath('error.code', 'FIELD_NOT_ALLOWED');
    fieldApi('products?sort=-SPRICE1')->assertOk();

    // stock endpoints need STOCK
    fieldApi('stock')->assertStatus(403)->assertJsonPath('error.code', 'FIELD_NOT_ALLOWED');

    // the full download has the same keys
    $file = $this->withHeaders(['X-API-Key' => $this->key])->get('/api/v1/products/download')->assertOk()->baseResponse->getFile();
    $json = json_decode(gzdecode(file_get_contents($file->getPathname())), true);
    expect(array_keys($json['data'][0]))->toEqualCanonicalizing(['ITCODE', 'ITDESC', 'SPRICE1']);
});

it('shows the portal users only the ticked Shop columns and API fields', function () {
    $this->company->update(['api_enabled' => true, 'shop_columns' => ['ITDESC', 'unit_price'], 'api_fields' => ['ITDESC']]);
    $user = CompanyUser::query()->create(['company_id' => $this->company->id, 'name' => 'Owner', 'email' => 'owner@fa.test', 'role' => 'owner', 'password' => 'Secret123!']);
    Filament::setCurrentPanel(Filament::getPanel('portal'));

    $lw = Livewire::actingAs($user, 'company')->test(ProductBrowser::class);
    foreach (['ITDESC', 'unit_price', 'order_qty'] as $col) {
        $lw->assertTableColumnExists($col);
    }
    foreach (['ITCODE', 'size', 'ITORIGIN', 'ITBRND', 'ITSCAT', 'OFFER', 'stock'] as $col) {
        $lw->assertTableColumnDoesNotExist($col);
    }
    // no Offer / Brand / Year / Origin filters for unticked columns; Keyword and Location stay
    $lw->assertTableFilterExists('keyword')->assertTableFilterExists('location');
    foreach (['has_offer', 'brand', 'year', 'origin'] as $filter) {
        expect(fn () => $lw->assertTableFilterExists($filter))->toThrow(Exception::class);
    }

    Livewire::actingAs($user, 'company')->test(MyFields::class)
        ->assertCanSeeTableRecords(['ITCODE', 'ITDESC'])->assertCanNotSeeTableRecords(['SPRICE1', 'CPRICE1']);
});

it('adds any other product field ticked for the Shop as a column, hidden keys included', function () {
    $user = CompanyUser::query()->create(['company_id' => $this->company->id, 'name' => 'Owner', 'email' => 'owner2@fa.test', 'role' => 'owner', 'password' => 'Secret123!']);
    Filament::setCurrentPanel(Filament::getPanel('portal'));

    // nothing ticked: standard columns, SPRICE (a hidden price key) not shown
    Livewire::actingAs($user, 'company')->test(ProductBrowser::class)
        ->assertTableColumnExists('ITCODE')->assertTableColumnDoesNotExist('SPRICE')->assertTableColumnDoesNotExist('WEBPRICE')
        ->assertTableFilterExists('has_offer')->assertTableFilterExists('brand')->assertTableFilterExists('year')->assertTableFilterExists('origin');

    // price fields are never Shop columns, even when ticked before (one price: Unit Price)
    $this->company->update(['shop_columns' => ['ITCODE', 'unit_price', 'stock', 'SPRICE', 'WEBPRICE', 'RATE']]);
    Livewire::actingAs($user->fresh(), 'company')->test(ProductBrowser::class)
        ->assertTableColumnExists('RATE')->assertTableColumnDoesNotExist('SPRICE')->assertTableColumnDoesNotExist('WEBPRICE')
        ->assertTableColumnDoesNotExist('ITDESC')
        ->assertTableColumnStateSet('RATE', 310, 'A1')
        ->sortTable('RATE', 'desc')->assertSuccessful();
});

it('does not offer the product price fields for the Shop columns', function () {
    $options = array_keys(\App\Filament\Resources\Companies\Schemas\CompanyForm::shopFieldOptions());
    expect($options)->toContain('unit_price')
        ->and(array_values(array_filter($options, fn ($k) => str_contains(strtoupper($k), 'PRICE'))))->toBe(['unit_price']);
    foreach (['SPRICE', 'SPRICE1', 'CPRICE', 'CPRICE1', 'FITTPRICE', 'WPRICE'] as $k) {
        expect(Company::isPriceKey($k))->toBeTrue();
    }
    expect(Company::isPriceKey('unit_price'))->toBeFalse()->and(Company::isPriceKey('RATE'))->toBeFalse();
});

it('exports only the company\'s Shop fields, with the Shop\'s values and no column picker', function () {
    $this->company->update(['shop_columns' => ['ITCODE', 'unit_price', 'stock', 'SPRICE', 'RATE'], 'price_field' => 'CPRICE1']);
    $user = CompanyUser::query()->create(['company_id' => $this->company->id, 'name' => 'Owner', 'email' => 'owner3@fa.test', 'role' => 'owner', 'password' => 'Secret123!']);
    Filament::setCurrentPanel(Filament::getPanel('portal'));

    $lw = Livewire::actingAs($user, 'company')->test(ProductBrowser::class)
        ->mountTableAction('exportFeed')->assertFormFieldDoesNotExist('columns')
        ->setTableActionData(['format' => 'csv'])->callMountedTableAction()->assertHasNoTableActionErrors();
    $csv = base64_decode((string) ($lw->effects['download']['content'] ?? ''));
    $rows = collect(explode("\n", str_replace("\r", '', $csv)))->filter()->map(fn ($l) => str_getcsv(ltrim($l, "\xEF\xBB\xBF")))
        ->reject(fn ($r) => str_starts_with((string) $r[0], '#'))->values(); // the "# Filters applied …" lines
    expect($rows[0])->toBe(['Code', 'Unit Price', 'Rate', 'Stock']); // no SPRICE column
    $a1 = $rows->first(fn ($r) => $r[0] === 'A1');
    expect($a1)->toBe(['A1', '1125', '310', '10']); // the company's price (CPRICE1), RATE, stock
});

it('saves the field access from the company form; the API list only shows when API is on', function () {
    $this->actingAs(superAdmin());
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    $this->company->update(['api_enabled' => false]);

    Livewire::test(EditCompany::class, ['record' => $this->company->getKey()])
        ->assertFormFieldIsVisible('shop_columns')->assertFormFieldIsHidden('api_fields')
        ->assertFormSet(['shop_columns' => array_keys(Company::SHOP_COLUMNS)]) // the Shop's columns start ticked
        ->fillForm(['api_enabled' => true])
        ->assertFormFieldIsVisible('api_fields')
        ->fillForm(['shop_columns' => ['ITDESC', 'stock'], 'api_fields' => ['ITDESC', 'STOCK']])
        ->call('save')->assertHasNoFormErrors();

    $c = $this->company->fresh();
    expect($c->shopColumnKeys())->toBe(['ITDESC', 'stock'])
        ->and($c->apiFieldKeys())->toBe(['ITCODE', 'ITDESC', 'STOCK']);
});
