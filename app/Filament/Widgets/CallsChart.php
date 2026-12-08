<?php

namespace App\Filament\Widgets;

use App\Reports\UsageReport;
use App\Support\AdminAccess;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class CallsChart extends ChartWidget
{
    /** Dashboard: only for admin users with this section ticked (System → Admin users). */
    public static function canView(): bool
    {
        return AdminAccess::can('api_logs');
    }

    protected static ?bool $isLazyLoaded = false; // load with the page, no placeholder

    use InteractsWithPageFilters;

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected ?string $heading = 'API calls per day';

    protected ?string $maxHeight = '260px';

    protected function getData(): array
    {
        $days = (new UsageReport($this->pageFilters ?? []))->perDay();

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
