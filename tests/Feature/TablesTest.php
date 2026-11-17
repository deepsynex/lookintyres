<?php

use App\Filament\Pages\FeedProducts;
use App\Filament\Pages\FeedStock;
use App\Filament\Resources\Activities\Pages\ListActivities;
use App\Filament\Resources\ApiFields\Pages\ManageApiFields;
use App\Filament\Resources\ApiRequestLogs\Pages\ListApiRequestLogs;
use App\Filament\Resources\Companies\Pages\ListCompanies;
use App\Filament\Resources\Companies\Pages\ViewCompany;
use App\Filament\Resources\Companies\RelationManagers\RequestLogsRelationManager;
use App\Filament\Resources\Companies\RelationManagers\UsersRelationManager;
use App\Filament\Resources\FeedBuilds\Pages\ListFeedBuilds;
use App\Filament\Resources\FieldProfiles\Pages\ManageFieldProfiles;
use App\Filament\Resources\Users\Pages\ManageUsers;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Portal\Pages\MyFields;
use App\Portal\Pages\ProductBrowser;
use App\Portal\Resources\CompanyUsers\Pages\ManageCompanyUsers;
use App\Portal\Resources\UsageLogs\Pages\ListUsageLogs;
use App\Support\Settings;
use Filament\Facades\Filament;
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
    'admin users' => [ManageUsers::class],
    'field profiles' => [ManageFieldProfiles::class],
    'api fields' => [ManageApiFields::class],
    'feed builds' => [ListFeedBuilds::class],
    'api logs' => [ListApiRequestLogs::class],
    'activity log' => [ListActivities::class],
    'feed products' => [FeedProducts::class],
    'feed stock' => [FeedStock::class],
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
]);

it('really reverses the order when sorting', function () {
    $alpha = Company::query()->where('company_name', 'Alpha Wheels')->first();
    Livewire::actingAs(superAdmin())->test(ListCompanies::class)
        ->sortTable('company_name')->assertCanSeeTableRecords([$alpha, $this->company], inOrder: true)
        ->sortTable('company_name', 'desc')->assertCanSeeTableRecords([$this->company, $alpha], inOrder: true);

    Livewire::actingAs(superAdmin())->test(FeedStock::class)
        ->sortTable('quantity')->assertCanSeeTableRecords(['A3@003', 'A2@002'], inOrder: true)   // -2 before 0
        ->sortTable('quantity', 'desc')->assertCanSeeTableRecords(['ZZ9@004', 'A1@002'], inOrder: true); // 7 before 6
});

it('paginates with 25 rows by default and lets users pick 10 to 250', function () {
    $table = Livewire::actingAs(superAdmin())->test(ListApiRequestLogs::class)->instance()->getTable();
    expect($table->getDefaultPaginationPageOption())->toBe(25)
        ->and($table->getPaginationPageOptions())->toBe([10, 25, 50, 100, 250]);
});
