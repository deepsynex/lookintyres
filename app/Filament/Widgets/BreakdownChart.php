<?php

namespace App\Filament\Widgets;

use App\Reports\UsageReport;
use App\Support\AdminAccess;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

/**
 * One bar chart with a selector: calls per company, top endpoints, status codes, countries,
 * cities, client tools, browsers, OS, most searched sizes / brands, blocked IPs (PLAN §7).
 */
class BreakdownChart extends ChartWidget
{
    /** Dashboard: only for admin users with this section ticked (System → Admin users). */
    public static function canView(): bool
    {
        return AdminAccess::can('api_logs');
    }

    protected static ?bool $isLazyLoaded = false; // load with the page, no placeholder

    use InteractsWithPageFilters;

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    protected ?string $heading = 'Breakdown';

    protected ?string $maxHeight = '300px';

    public ?string $filter = 'company';

    protected function getFilters(): ?array
    {
        return [
            'company' => 'Calls per company',
            'endpoint' => 'Top endpoints',
            'status' => 'Status codes',
            'country' => 'Countries',
            'city' => 'Cities',
            'client' => 'Client tools',
            'browser' => 'Browsers',
            'os' => 'Operating systems',
            'bot' => 'Bots vs humans',
            'sizes' => 'Most searched sizes',
            'brands' => 'Most searched brands',
            'blocked' => 'Blocked IP attempts per company',
        ];
    }

    protected function getData(): array
    {
        $r = new UsageReport($this->pageFilters ?? []);
        $data = match ($this->filter) {
            'endpoint' => $r->topBy('endpoint'),
            'status' => $r->topBy('status_code'),
            'country' => $r->topBy('country_code'),
            'city' => $r->topBy('city'),
            'client' => $r->topBy('client_tool'),
            'browser' => $r->topBy('browser'),
            'os' => $r->topBy('os'),
            'bot' => collect($r->topBy('is_bot'))->mapWithKeys(fn ($n, $k) => [$k ? 'Bot' : 'Not a bot' => $n])->all(),
            'sizes' => $r->topSearched(['size', 'width', 'rim_size', 'diameter']),
            'brands' => $r->topSearched(['brand']),
            'blocked' => $r->blockedIpAttempts(),
            default => $r->topBy('company_id'),
        };

        return [
            'datasets' => [[
                'label' => $this->getFilters()[$this->filter] ?? 'Calls',
                'data' => array_values($data),
                'backgroundColor' => '#050B20',
                'borderRadius' => 4,
            ]],
            'labels' => array_map('strval', array_keys($data)),
        ];
    }

    protected function getOptions(): array
    {
        return ['indexAxis' => 'y', 'plugins' => ['legend' => ['display' => false]]];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
