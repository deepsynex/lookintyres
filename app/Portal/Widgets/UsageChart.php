<?php

namespace App\Portal\Widgets;

use App\Portal\Portal;
use App\Reports\UsageReport;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class UsageChart extends ChartWidget
{
    protected static ?bool $isLazyLoaded = false; // load with the page, no placeholder

    use InteractsWithPageFilters;

    protected static ?int $sort = 2;

    /** Only for companies with API access (admin → company → API access). */
    public static function canView(): bool
    {
        return Portal::apiEnabled();
    }

    protected int|string|array $columnSpan = 'full';

    protected ?string $heading = 'Your API calls per day';

    protected ?string $maxHeight = '260px';

    protected function getData(): array
    {
        $range = array_intersect_key($this->pageFilters ?? [], array_flip(['from', 'to']));
        $days = (new UsageReport(['company_id' => Portal::companyId()] + $range))->perDay();

        return [
            'datasets' => [
                ['label' => 'Calls', 'data' => array_column($days, 'calls'), 'borderColor' => '#050B20', 'backgroundColor' => 'rgba(5,11,32,.08)', 'fill' => true, 'tension' => 0.3],
                ['label' => 'Errors', 'data' => array_column($days, 'errors'), 'borderColor' => '#DF0024', 'backgroundColor' => 'transparent', 'tension' => 0.3],
            ],
            'labels' => array_map(fn ($d) => substr($d, 5), array_keys($days)),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
