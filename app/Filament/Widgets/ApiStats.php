<?php

namespace App\Filament\Widgets;

use App\Models\ApiRequestLog;
use App\Reports\UsageReport;
use App\Support\AdminAccess;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/** Calls today / 7 / 30 days, error rate, average response time (PLAN §7). */
class ApiStats extends StatsOverviewWidget
{
    /** Dashboard: only for admin users with this section ticked (System → Admin users). */
    public static function canView(): bool
    {
        return AdminAccess::can('api_logs');
    }

    protected static ?bool $isLazyLoaded = false; // load with the page, no placeholder

    use InteractsWithPageFilters;

    protected static ?int $sort = 1;

    protected ?string $pollingInterval = '60s';

    protected function getStats(): array
    {
        $f = array_intersect_key($this->pageFilters ?? [], array_flip(['company_id', 'endpoint', 'country']));
        $count = fn (int $days) => (new UsageReport($f + ['from' => now()->subDays($days - 1)->toDateString(), 'to' => now()->toDateString()]))->raw()->count();
        $range = (new UsageReport($this->pageFilters ?? []))->totals();
        $spark = array_column((new UsageReport($f + ['from' => now()->subDays(13)->toDateString()]))->perDay(), 'calls');
        $blocked = (new UsageReport($this->pageFilters ?? []))->raw()->where('ip_allowed', false)->count();

        return [
            Stat::make('Calls today', number_format($count(1))),
            Stat::make('Last 7 days', number_format($count(7))),
            Stat::make('Last 30 days', number_format($count(30)))->chart($spark)->color('primary'),
            Stat::make('Error rate', $range['error_rate'].'%')
                ->description(number_format($range['errors']).' errors in range')
                ->color($range['error_rate'] > 5 ? 'danger' : 'success'),
            Stat::make('Avg response', $range['avg_ms'].' ms')->color($range['avg_ms'] > 300 ? 'warning' : 'success'),
            Stat::make('Blocked IP attempts', number_format($blocked))->color($blocked ? 'warning' : 'gray')
                ->description('Last call '.(ApiRequestLog::query()->latest('id')->value('created_at')?->diffForHumans() ?? 'never')),
        ];
    }
}
