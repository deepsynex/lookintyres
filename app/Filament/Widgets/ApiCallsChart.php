<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * API calls over time for an API-log table page. Uses the page's FILTERED table query, so the
 * graph always matches what the table shows (company, status, endpoint, date range, search…).
 * Bucket size follows the range: hourly (≤ 2 days), daily (≤ 120 days), otherwise monthly.
 */
abstract class ApiCallsChart extends ChartWidget
{
    protected static ?bool $isLazyLoaded = false; // load with the page, no placeholder

    use InteractsWithPageTable;

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '260px';

    protected ?string $pollingInterval = null;

    public function getHeading(): ?string
    {
        return 'API calls ('.$this->bucketLabel().')';
    }

    public function getDescription(): ?string
    {
        return 'Follows the table filters below.';
    }

    /** Logs to chart: the page table's filtered query by default (override for a fixed scope). */
    protected function baseQuery(): Builder
    {
        return $this->getPageTableQuery()->clone()->reorder();
    }

    /** @return array{0: Carbon, 1: Carbon, 2: string} [from, to, unit] */
    protected function range(): array
    {
        $q = $this->baseQuery();
        $min = $q->clone()->min('created_at');
        $max = $q->clone()->max('created_at');
        $to = $max ? Carbon::parse($max) : now();
        $from = $min ? Carbon::parse($min) : now()->subDays(13);
        if ($from->diffInDays($to) < 6 && $from->diffInHours($to) > 48) {
            $from = $to->copy()->subDays(6);
        }
        $hours = $from->diffInHours($to);
        $unit = $hours <= 48 ? 'hour' : ($from->diffInDays($to) <= 120 ? 'day' : 'month');

        return [$from->copy()->startOf($unit), $to->copy()->endOf($unit), $unit];
    }

    protected function bucketLabel(): string
    {
        return ['hour' => 'per hour', 'day' => 'per day', 'month' => 'per month'][$this->range()[2]];
    }

    protected function getData(): array
    {
        [$from, $to, $unit] = $this->range();
        $fmt = ['hour' => '%Y-%m-%d %H:00', 'day' => '%Y-%m-%d', 'month' => '%Y-%m'][$unit];
        $phpFmt = ['hour' => 'Y-m-d H:00', 'day' => 'Y-m-d', 'month' => 'Y-m'][$unit];
        $labelFmt = ['hour' => 'd M H:00', 'day' => 'd M', 'month' => 'M Y'][$unit];

        $rows = $this->baseQuery()
            ->whereBetween('created_at', [$from, $to])
            ->groupBy('bucket')
            ->get([
                DB::raw("DATE_FORMAT(created_at, '$fmt') as bucket"),
                DB::raw('SUM(status_code < 400) as ok'),
                DB::raw('SUM(status_code >= 400) as errors'),
                DB::raw('ROUND(AVG(response_time_ms)) as avg_ms'),
            ])->keyBy('bucket');

        $labels = $ok = $errors = $avg = [];
        for ($t = $from->copy(); $t->lte($to); $t->add(1, $unit)) {
            $r = $rows[$t->format($phpFmt)] ?? null;
            $labels[] = $t->format($labelFmt);
            $ok[] = (int) ($r->ok ?? 0);
            $errors[] = (int) ($r->errors ?? 0);
            $avg[] = $r ? (int) $r->avg_ms : null;
        }

        return [
            'datasets' => [
                ['type' => 'bar', 'label' => 'Successful', 'data' => $ok, 'backgroundColor' => '#050B20', 'stack' => 'calls', 'borderRadius' => 3, 'yAxisID' => 'y'],
                ['type' => 'bar', 'label' => 'Errors (4xx/5xx)', 'data' => $errors, 'backgroundColor' => '#DF0024', 'stack' => 'calls', 'borderRadius' => 3, 'yAxisID' => 'y'],
                ['type' => 'line', 'label' => 'Avg response (ms)', 'data' => $avg, 'borderColor' => '#94a3b8', 'backgroundColor' => '#94a3b8', 'cubicInterpolationMode' => 'monotone', 'spanGaps' => true, 'pointRadius' => 2, 'yAxisID' => 'y1'],
            ],
            'labels' => $labels,
        ];
    }

    protected function getOptions(): array
    {
        return [
            'interaction' => ['mode' => 'index', 'intersect' => false],
            'scales' => [
                'x' => ['stacked' => true, 'grid' => ['display' => false]],
                'y' => ['stacked' => true, 'beginAtZero' => true, 'ticks' => ['precision' => 0], 'title' => ['display' => true, 'text' => 'calls']],
                'y1' => ['position' => 'right', 'beginAtZero' => true, 'grid' => ['drawOnChartArea' => false], 'title' => ['display' => true, 'text' => 'ms']],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
