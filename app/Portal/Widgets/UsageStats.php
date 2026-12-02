<?php

namespace App\Portal\Widgets;

use App\Feed\FeedRepository;
use App\Portal\Portal;
use App\Reports\UsageReport;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class UsageStats extends StatsOverviewWidget
{
    protected static ?bool $isLazyLoaded = false; // load with the page, no placeholder

    use InteractsWithPageFilters;

    protected static ?int $sort = 1;

    /** Only for companies with API access (admin → company → API access). */
    public static function canView(): bool
    {
        return Portal::apiEnabled();
    }

    protected ?string $pollingInterval = '60s';

    private function report(array $range): UsageReport
    {
        // company is ALWAYS forced from the session, never from input
        return new UsageReport(['company_id' => Portal::companyId()] + $range);
    }

    protected function getStats(): array
    {
        $count = fn (int $days) => $this->report(['from' => now()->subDays($days - 1)->toDateString(), 'to' => now()->toDateString()])->raw()->count();
        $range = $this->report(array_intersect_key($this->pageFilters ?? [], array_flip(['from', 'to'])))->totals();
        $company = Portal::company();
        $feed = app(FeedRepository::class)->updatedAt();

        return [
            Stat::make('Calls today', number_format($count(1))),
            Stat::make('Last 7 days', number_format($count(7))),
            Stat::make('Last 30 days', number_format($count(30))),
            Stat::make('Errors in range', number_format($range['errors']))->description($range['error_rate'].'% of '.number_format($range['calls']).' calls')
                ->color($range['errors'] ? 'warning' : 'success'),
            Stat::make('Last call', $company->api_key_last_used_at?->diffForHumans() ?? 'Never')
                ->description($company->last_api_ip ? 'from '.$company->last_api_ip : null),
            Stat::make('Feed last updated', $feed ? Carbon::parse($feed)->diffForHumans() : '—')
                ->description('Updates about every 30 minutes'),
        ];
    }
}
