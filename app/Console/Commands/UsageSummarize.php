<?php

namespace App\Console\Commands;

use App\Models\ApiRequestLog;
use App\Models\ApiUsageDaily;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

#[Signature('usage:summarize {--date= : Day to roll up (default: yesterday)} {--days=1 : Number of days ending on --date}')]
#[Description('Roll api_request_logs up into api_usage_daily (nightly, PLAN §4.2)')]
class UsageSummarize extends Command
{
    public function handle(): int
    {
        $end = Carbon::parse($this->option('date') ?: now()->subDay()->toDateString());
        for ($i = (int) $this->option('days') - 1; $i >= 0; $i--) {
            $day = $end->copy()->subDays($i);
            $rows = ApiRequestLog::query()
                ->whereBetween('created_at', [$day->copy()->startOfDay(), $day->copy()->endOfDay()])
                ->groupBy('company_id', 'endpoint')
                ->get(['company_id', 'endpoint',
                    DB::raw('COUNT(*) as calls'),
                    DB::raw('SUM(status_code >= 400) as errors'),
                    DB::raw('ROUND(AVG(response_time_ms)) as avg_ms'),
                    DB::raw('SUM(rows_returned) as rows_returned')]);

            DB::transaction(function () use ($day, $rows) {
                ApiUsageDaily::query()->whereDate('date', $day)->delete();
                foreach ($rows as $r) {
                    ApiUsageDaily::query()->create([
                        'date' => $day->toDateString(), 'company_id' => $r->company_id, 'endpoint' => $r->endpoint,
                        'calls' => $r->calls, 'errors' => $r->errors, 'avg_ms' => $r->avg_ms, 'rows_returned' => $r->rows_returned,
                    ]);
                }
            });
            $this->info($day->toDateString().': '.$rows->count().' rows');
        }

        return self::SUCCESS;
    }
}
