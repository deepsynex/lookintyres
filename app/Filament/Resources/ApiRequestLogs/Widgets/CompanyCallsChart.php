<?php

namespace App\Filament\Resources\ApiRequestLogs\Widgets;

use App\Filament\Resources\ApiRequestLogs\Pages\ListApiRequestLogs;
use App\Filament\Widgets\ApiCallsChart;
use App\Models\Company;
use Illuminate\Support\Facades\DB;

/**
 * Calls per company over time (top 6 companies, the rest as "Others"), following the table filters.
 * Calls without a valid key (rejected) are shown as "No company".
 */
class CompanyCallsChart extends ApiCallsChart
{
    private const COLORS = ['#0059BC', '#FF5E14', '#10b981', '#8b5cf6', '#f59e0b', '#0ea5e9', '#94a3b8', '#e11d48'];

    protected function getTablePage(): string
    {
        return ListApiRequestLogs::class;
    }

    public function getHeading(): ?string
    {
        return 'Calls per company ('.$this->bucketLabel().')';
    }

    protected function getData(): array
    {
        [$from, $to, $unit] = $this->range();
        $fmt = ['hour' => '%Y-%m-%d %H:00', 'day' => '%Y-%m-%d', 'month' => '%Y-%m'][$unit];
        $phpFmt = ['hour' => 'Y-m-d H:00', 'day' => 'Y-m-d', 'month' => 'Y-m'][$unit];
        $labelFmt = ['hour' => 'd M H:00', 'day' => 'd M', 'month' => 'M Y'][$unit];

        $rows = $this->baseQuery()->whereBetween('created_at', [$from, $to])
            ->groupBy('company_id', 'bucket')
            ->get(['company_id', DB::raw("DATE_FORMAT(created_at, '$fmt') as bucket"), DB::raw('COUNT(*) as n')]);

        // top 6 companies by calls in range; everything else => "Others". Rejected calls (no company) => "none".
        $key = fn ($r) => $r->company_id === null ? 'none' : (string) $r->company_id;
        $totals = [];
        foreach ($rows as $r) {
            $totals[$key($r)] = ($totals[$key($r)] ?? 0) + (int) $r->n;
        }
        arsort($totals);
        $top = array_map('strval', array_slice(array_keys($totals), 0, 6)); // PHP turns '5' keys into int 5
        $names = Company::withTrashed()->whereIn('id', array_filter($top, 'is_numeric'))->pluck('company_name', 'id');

        $series = [];
        foreach ($rows as $r) {
            $k = in_array($key($r), $top, true) ? $key($r) : 'others';
            $series[$k][$r->bucket] = ($series[$k][$r->bucket] ?? 0) + (int) $r->n;
        }

        $buckets = $labels = [];
        for ($t = $from->copy(); $t->lte($to); $t->add(1, $unit)) {
            $buckets[] = $t->format($phpFmt);
            $labels[] = $t->format($labelFmt);
        }

        $datasets = [];
        $i = 0;
        foreach ($series as $key => $points) {
            $label = match ($key) {
                'none' => 'No company (rejected key)',
                'others' => 'Others',
                default => $names[(int) $key] ?? "#$key",
            };
            $color = self::COLORS[$i++ % count(self::COLORS)];
            $datasets[] = [
                'label' => $label,
                'data' => array_map(fn ($b) => $points[$b] ?? 0, $buckets),
                'borderColor' => $color,
                'backgroundColor' => $color,
                'cubicInterpolationMode' => 'monotone',
                'pointRadius' => 2,
            ];
        }

        return ['datasets' => $datasets, 'labels' => $labels];
    }

    protected function getOptions(): array
    {
        return [
            'interaction' => ['mode' => 'index', 'intersect' => false],
            'scales' => ['y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]], 'x' => ['grid' => ['display' => false]]],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
