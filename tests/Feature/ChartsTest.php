<?php

use App\Filament\Resources\ApiRequestLogs\Pages\ListApiRequestLogs;
use App\Filament\Resources\ApiRequestLogs\Widgets\ApiLogCallsChart;
use App\Filament\Resources\ApiRequestLogs\Widgets\CompanyCallsChart;
use App\Filament\Resources\Companies\Widgets\CompanyUsageChart;
use App\Models\ApiRequestLog;
use App\Models\CompanyUser;
use App\Portal\Resources\UsageLogs\Widgets\UsageCallsChart;
use App\Support\Settings;
use Filament\Facades\Filament;
use Livewire\Livewire;

beforeEach(function () {
    Settings::flush();
    seedApp();
    useTestFeed();
    buildTestFeed();
    [$this->a, $ka] = companyWithKey(['company_name' => 'Alpha']);
    [$this->b, $kb] = companyWithKey(['company_name' => 'Bravo']);
    foreach ([$ka, $ka, $ka, $kb] as $k) {
        $this->withHeaders(['X-API-Key' => $k])->getJson('/api/v1/me');
    }
    $this->withHeaders(['X-API-Key' => 'kl_bad'])->getJson('/api/v1/me');
});

function chartData($lw): array
{
    return (fn () => $this->getData())->call($lw->instance());
}

it('charts successful vs error calls on the API logs page', function () {
    $lw = Livewire::actingAs(superAdmin())->test(ApiLogCallsChart::class, ['tableColumnSearches' => [], 'tableFilters' => null, 'tableSearch' => '']);
    $d = chartData($lw);
    expect(array_sum($d['datasets'][0]['data']))->toBe(4)   // successful
        ->and(array_sum($d['datasets'][1]['data']))->toBe(1); // rejected key
    $this->actingAs(superAdmin())->get('/admin/api-request-logs')->assertOk(); // widgets load lazily
});

it('follows the table filters', function () {
    $lw = Livewire::actingAs(superAdmin())->test(ApiLogCallsChart::class, ['tableFilters' => ['company_id' => ['values' => [(string) $this->b->id]]], 'tableColumnSearches' => [], 'tableSearch' => '']);
    $d = chartData($lw);
    expect(array_sum($d['datasets'][0]['data']) + array_sum($d['datasets'][1]['data']))->toBe(1);
});

it('charts calls per company', function () {
    $lw = Livewire::actingAs(superAdmin())->test(CompanyCallsChart::class, ['tableFilters' => null, 'tableColumnSearches' => [], 'tableSearch' => '']);
    $series = collect(chartData($lw)['datasets'])->mapWithKeys(fn ($s) => [$s['label'] => array_sum($s['data'])]);
    expect($series['Alpha'])->toBe(3)->and($series['Bravo'])->toBe(1)->and($series['No company (rejected key)'])->toBe(1);
});

it('charts one company on its own page', function () {
    $lw = Livewire::actingAs(superAdmin())->test(CompanyUsageChart::class, ['record' => $this->a]);
    expect(array_sum(chartData($lw)['datasets'][0]['data']))->toBe(3);
    $this->actingAs(superAdmin())->get('/admin/companies/'.$this->a->id)->assertOk();
});

it('shows a customer only their own calls in the portal chart', function () {
    skipWithoutPortal();
    Filament::setCurrentPanel(Filament::getPanel('portal'));
    $owner = CompanyUser::query()->create(['company_id' => $this->b->id, 'name' => 'B', 'email' => 'b@b.test', 'role' => 'owner', 'password' => 'Secret123!'])->refresh();
    $lw = Livewire::actingAs($owner, 'company')->test(UsageCallsChart::class, ['tableFilters' => null, 'tableColumnSearches' => [], 'tableSearch' => '']);
    $d = chartData($lw);
    expect(array_sum($d['datasets'][0]['data']) + array_sum($d['datasets'][1]['data']))->toBe(1);
    $this->actingAs($owner, 'company')->get('/usage')->assertOk();
});

it('shows browser, OS and response size in the log detail view', function () {
    $log = ApiRequestLog::query()->latest('id')->first();
    ApiRequestLog::query()->whereKey($log->id)->update(['browser' => 'Chrome', 'browser_version' => '157.0', 'os' => 'Windows', 'os_version' => '10', 'response_bytes' => 3967]);
    Livewire::actingAs(superAdmin())->test(ListApiRequestLogs::class)
        ->mountTableAction('view', $log->id)
        ->assertMountedActionModalSee('Chrome 157.0')
        ->assertMountedActionModalSee('Windows 10')
        ->assertMountedActionModalSee('4 KB');
});
