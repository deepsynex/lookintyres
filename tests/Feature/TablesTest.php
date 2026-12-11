<?php

use App\Filament\Exports\ClientApiRequestLogExporter;
use App\Filament\Pages\ApiFields;
use App\Filament\Pages\FeedProducts;
use App\Filament\Resources\Activities\Pages\ListActivities;
use App\Filament\Resources\ApiRequestLogs\ApiRequestLogResource;
use App\Filament\Resources\ApiRequestLogs\Pages\ListApiRequestLogs;
use App\Filament\Resources\Companies\Pages\ListCompanies;
use App\Filament\Resources\Companies\Pages\ViewCompany;
use App\Filament\Resources\Companies\RelationManagers\RequestLogsRelationManager;
use App\Filament\Resources\Companies\RelationManagers\UsersRelationManager;
use App\Filament\Resources\Enquiries\Pages\ManageEnquiries;
use App\Filament\Resources\FeedBuilds\Pages\ListFeedBuilds;
use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Filament\Resources\Users\Pages\ManageUsers;
use App\Models\ApiRequestLog;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Models\Product;
use App\Portal\Pages\MyFields;
use App\Portal\Pages\ProductBrowser;
use App\Portal\Resources\CompanyUsers\Pages\ManageCompanyUsers;
use App\Portal\Resources\UsageLogs\Pages\ListUsageLogs;
use App\Support\Settings;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

/*
| Every table in /admin and the portal must paginate, and every column must be sortable in both
| directions without errors (incl. relationship, computed and custom-data columns).
*/

beforeEach(function () {
    Settings::flush();
    seedApp();
    useTestFeed();
    buildTestFeed();
    [$this->company, $this->key] = companyWithKey(['company_name' => 'Zulu Tyres']);
    companyWithKey(['company_name' => 'Alpha Wheels']);
    $this->owner = CompanyUser::query()->create(['company_id' => $this->company->id, 'name' => 'Owner', 'email' => 'owner@zulu.test', 'role' => 'owner', 'password' => 'Secret123!'])->refresh();
    CompanyUser::query()->create(['company_id' => $this->company->id, 'name' => 'Member', 'email' => 'member@zulu.test', 'role' => 'member', 'password' => 'Secret123!']);
    staffUser();

    // log rows + activity rows so every table has data to sort
    $this->withHeaders(['X-API-Key' => $this->key])->getJson('/api/v1/products?filter[brand]=BR');
    $this->withHeaders(['X-API-Key' => $this->key])->getJson('/api/v1/me');
    $this->withHeaders(['X-API-Key' => 'kl_wrong'])->getJson('/api/v1/me');
});

function assertEveryColumnSorts($lw, string $label): void
{
    $table = $lw->instance()->getTable();
    expect($table->isPaginated())->toBeTrue("$label is not paginated");

    $columns = $table->getColumns();
    expect($columns)->not->toBeEmpty();
    foreach ($columns as $name => $column) {
        expect($column->isSortable())->toBeTrue("$label → column '$name' is not sortable");
        $lw->sortTable($name)->assertHasNoErrors();
        $lw->sortTable($name, 'desc')->assertHasNoErrors();
    }
}

it('sorts every column of every admin table and paginates', function (string $class, bool $needsCompany = false) {
    $params = $needsCompany ? ['ownerRecord' => $this->company, 'pageClass' => ViewCompany::class] : [];
    assertEveryColumnSorts(Livewire::actingAs(superAdmin())->test($class, $params), class_basename($class));
})->with([
    'companies' => [ListCompanies::class],
    'orders' => [ListOrders::class],
    'enquiries' => [ManageEnquiries::class],
    'admin users' => [ManageUsers::class],
    'feed builds' => [ListFeedBuilds::class],
    'api logs' => [ListApiRequestLogs::class],
    'activity log' => [ListActivities::class],
    'feed products' => [FeedProducts::class],
    'api fields' => [ApiFields::class],
    'company → portal users' => [UsersRelationManager::class, true],
    'company → API usage' => [RequestLogsRelationManager::class, true],
]);

it('sorts every column of every portal table and paginates', function (string $class) {
    skipWithoutPortal();
    Filament::setCurrentPanel(Filament::getPanel('portal'));
    assertEveryColumnSorts(Livewire::actingAs($this->owner, 'company')->test($class), class_basename($class));
})->with([
    'usage logs' => [ListUsageLogs::class],
    'users' => [ManageCompanyUsers::class],
    'my fields' => [MyFields::class],
    'product browser' => [ProductBrowser::class],
    'my orders' => [App\Portal\Resources\Orders\Pages\ListOrders::class],
]);

it('really reverses the order when sorting', function () {
    $alpha = Company::query()->where('company_name', 'Alpha Wheels')->first();
    Livewire::actingAs(superAdmin())->test(ListCompanies::class)
        ->sortTable('company_name')->assertCanSeeTableRecords([$alpha, $this->company], inOrder: true)
        ->sortTable('company_name', 'desc')->assertCanSeeTableRecords([$this->company, $alpha], inOrder: true);

    // feed products: stock per store (A1 4 @001 + 6 @002, A5 1 @001 + 2 @003)
    $p = fn (string $code) => Product::query()->where('code', $code)->firstOrFail();
    Livewire::actingAs(superAdmin())->test(FeedProducts::class)
        ->filterTable('store', ['001'])
        ->toggleAllTableColumns() // store columns are unticked by default
        ->sortTable('store_001')->assertCanSeeTableRecords([$p('A5'), $p('A1')], inOrder: true)  // 1 before 4
        ->sortTable('store_001', 'desc')->assertCanSeeTableRecords([$p('A1'), $p('A5')], inOrder: true);
});

it('paginates with 25 rows by default and lets users pick 10 to 250', function () {
    $table = Livewire::actingAs(superAdmin())->test(ListApiRequestLogs::class)->instance()->getTable();
    expect($table->getDefaultPaginationPageOption())->toBe(25)
        ->and($table->getPaginationPageOptions())->toBe([10, 25, 50, 100, 250]);
});

it('shows the network, location and client fields as API log columns', function () {
    $withUa = ApiRequestLog::query()->latest('id')->firstOrFail();
    // logs are append-only (the model refuses edits), so the test data is set in the table directly
    DB::table('api_request_logs')->where('id', $withUa->id)->update(['country' => 'United Arab Emirates', 'country_code' => 'AE', 'region' => 'Dubai', 'city' => 'Dubai', 'isp' => 'Emirates Telecom', 'asn' => 5384,
        'user_agent' => 'PostmanRuntime/7.39.0', 'client_tool' => 'Postman', 'host' => 'api.hditsolutions.com']);
    $noUa = ApiRequestLog::query()->whereKeyNot($withUa->id)->firstOrFail();
    DB::table('api_request_logs')->where('id', $noUa->id)->update(['user_agent' => null]);

    Livewire::actingAs(superAdmin())->test(ListApiRequestLogs::class)
        ->assertCanSeeTableRecords([$withUa])->assertTableColumnStateSet('country', 'United Arab Emirates', $withUa)
        ->assertTableColumnExists('country')->assertTableColumnExists('region')->assertTableColumnExists('isp')
        ->assertTableColumnExists('user_agent')->assertTableColumnExists('x_forwarded_for')->assertTableColumnExists('accept_language')
        ->assertTableColumnExists('referer')->assertTableColumnExists('origin')->assertTableColumnExists('host')
        ->assertSee('United Arab Emirates (AE)')->assertSee('Emirates Telecom')->assertSee('AS5384')->assertSee('PostmanRuntime/7.39.0')
        ->assertSee('Not sent')
        ->filterTable('user_agent', false)->assertCanSeeTableRecords([$noUa])->assertCanNotSeeTableRecords([$withUa]);
});

it('hides the network, location and client fields from the customer', function () {
    $log = ApiRequestLog::query()->where('company_id', $this->company->id)->latest('id')->firstOrFail();
    DB::table('api_request_logs')->where('id', $log->id)->update(['ip' => '189.72.177.68', 'country' => 'Brazil', 'user_agent' => 'PostmanRuntime/7.39.0']);

    // customer portal: no such columns, filters or detail sections, and not in the export
    Filament::setCurrentPanel(Filament::getPanel('portal'));
    $portal = Livewire::actingAs($this->owner, 'company')->test(ListUsageLogs::class)
        ->assertCanSeeTableRecords([$log])
        ->assertDontSee('189.72.177.68')->assertDontSee('Brazil')->assertDontSee('PostmanRuntime');
    foreach (['ip', 'country', 'city', 'isp', 'client_tool', 'browser', 'os', 'user_agent', 'referer'] as $col) {
        expect($portal->instance()->getTable()->getColumn($col)?->isVisible() ?? false)->toBeFalse("column $col visible");
    }
    foreach (['ip', 'country_code', 'city', 'browser', 'user_agent', 'ip_allowed'] as $filter) {
        expect($portal->instance()->getTable()->getFilter($filter))->toBeNull("filter $filter present");
    }
    $sections = fn (bool $admin) => collect(ApiRequestLogResource::detail($admin))
        ->filter(fn ($s) => ! $s->isHidden())->map(fn ($s) => $s->getHeading())->values()->all();
    expect($sections(false))->toBe(['Request', 'Result'])
        ->and($sections(true))->toBe(['Request', 'Result', 'Network & location', 'Client']);
    expect(collect(ClientApiRequestLogExporter::getColumns())->map->getName()->all())
        ->not->toContain('ip')->not->toContain('country')->not->toContain('user_agent')->toContain('endpoint');

    // admin still sees everything
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    Livewire::actingAs(superAdmin(), 'web')->test(ListApiRequestLogs::class)
        ->assertSee('189.72.177.68')->assertSee('Brazil')->assertSee('PostmanRuntime/7.39.0');
});
