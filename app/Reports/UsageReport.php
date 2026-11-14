<?php

namespace App\Reports;

use App\Models\ApiRequestLog;
use App\Models\ApiUsageDaily;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Report queries for the admin dashboard (PLAN §7). Totals per day/company/endpoint use the
 * nightly api_usage_daily roll-up plus today's raw rows; breakdowns that need raw columns
 * (country, client, searched sizes/brands) read the indexed raw log for the selected range.
 */
class UsageReport
{
    public Carbon $from;

    public Carbon $to;

    public function __construct(public array $filters = [])
    {
        $this->from = Carbon::parse($filters['from'] ?? now()->subDays(29)->toDateString())->startOfDay();
        $this->to = Carbon::parse($filters['to'] ?? now()->toDateString())->endOfDay();
    }

    public function raw(): Builder
    {
        return ApiRequestLog::query()
            ->whereBetween('created_at', [$this->from, $this->to])
            ->when($this->filters['company_id'] ?? null, fn ($q, $v) => $q->where('company_id', $v))
            ->when($this->filters['endpoint'] ?? null, fn ($q, $v) => $q->where('endpoint', $v))
            ->when($this->filters['country'] ?? null, fn ($q, $v) => $q->where('country_code', $v));
    }

    /** True when the raw log must be used for everything (country filter isn't in the roll-up). */
    private function needsRaw(): bool
    {
        return filled($this->filters['country'] ?? null);
    }

    /** @return array<string, array{calls: int, errors: int}> keyed by Y-m-d */
    public function perDay(): array
    {
        $days = [];
        for ($d = $this->from->copy(); $d->lte($this->to); $d->addDay()) {
            $days[$d->toDateString()] = ['calls' => 0, 'errors' => 0];
        }

        if (! $this->needsRaw()) {
            ApiUsageDaily::query()
                ->whereBetween('date', [$this->from->toDateString(), min($this->to->toDateString(), now()->subDay()->toDateString())])
                ->when($this->filters['company_id'] ?? null, fn ($q, $v) => $q->where('company_id', $v))
                ->when($this->filters['endpoint'] ?? null, fn ($q, $v) => $q->where('endpoint', $v))
                ->groupBy('date')
                ->get(['date', DB::raw('SUM(calls) as calls'), DB::raw('SUM(errors) as errors')])
                ->each(function ($r) use (&$days) {
                    $days[$r->date->toDateString()] = ['calls' => (int) $r->calls, 'errors' => (int) $r->errors];
                });
        }

        $raw = $this->raw();
        if (! $this->needsRaw()) {
            $raw->where('created_at', '>=', now()->startOfDay());
        }
        $raw->groupBy(DB::raw('DATE(created_at)'))
            ->get([DB::raw('DATE(created_at) as d'), DB::raw('COUNT(*) as calls'), DB::raw('SUM(status_code >= 400) as errors')])
            ->each(function ($r) use (&$days) {
                $days[(string) $r->d] = ['calls' => (int) $r->calls, 'errors' => (int) $r->errors];
            });

        return $days;
    }

    public function totals(): array
    {
        $q = $this->raw();
        $row = $q->selectRaw('COUNT(*) as calls, SUM(status_code >= 400) as errors, AVG(response_time_ms) as avg_ms')->first();
        $calls = (int) ($row->calls ?? 0);

        return [
            'calls' => $calls,
            'errors' => (int) ($row->errors ?? 0),
            'error_rate' => $calls ? round(100 * $row->errors / $calls, 1) : 0.0,
            'avg_ms' => (int) round((float) ($row->avg_ms ?? 0)),
        ];
    }

    /** @return array<string, int> label => count */
    public function topBy(string $column, int $limit = 10, ?string $labelJoin = null): array
    {
        $q = $this->raw()->whereNotNull($column)->groupBy($column)->orderByDesc('n')->limit($limit);
        if ($column === 'company_id') {
            return $q->with('company:id,company_name')->get([$column, DB::raw('COUNT(*) as n')])
                ->mapWithKeys(fn ($r) => [$r->company?->company_name ?? "#{$r->company_id}" => (int) $r->n])->all();
        }

        return $q->get([$column, DB::raw('COUNT(*) as n')])->mapWithKeys(fn ($r) => [(string) $r->{$column} => (int) $r->n])->all();
    }

    /**
     * Most searched values of a filter key (e.g. brand, size, width) from filters_used JSON.
     *
     * @return array<string, int>
     */
    public function topSearched(array $keys, int $limit = 10): array
    {
        $counts = [];
        $this->raw()->whereNotNull('filters_used')->where('endpoint', 'products.index')
            ->select('filters_used')->orderByDesc('id')->limit(20000)
            ->cursor()->each(function ($r) use (&$counts, $keys) {
                foreach ($keys as $k) {
                    $v = $r->filters_used[$k] ?? null;
                    if (is_string($v) || is_numeric($v)) {
                        foreach (explode(',', (string) $v) as $one) {
                            $one = trim($one);
                            if ($one !== '') {
                                $counts[$one] = ($counts[$one] ?? 0) + 1;
                            }
                        }
                    }
                }
            });
        arsort($counts);

        return array_slice($counts, 0, $limit, true);
    }

    public function blockedIpAttempts(): array
    {
        return $this->raw()->where('ip_allowed', false)->groupBy('company_id')
            ->with('company:id,company_name')->get(['company_id', DB::raw('COUNT(*) as n')])
            ->mapWithKeys(fn ($r) => [$r->company?->company_name ?? '—' => (int) $r->n])->all();
    }
}
