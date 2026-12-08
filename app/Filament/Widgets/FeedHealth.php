<?php

namespace App\Filament\Widgets;

use App\Feed\FeedRepository;
use App\Models\FeedBuild;
use App\Support\AdminAccess;
use App\Support\SchedulerHeartbeat;
use App\Support\UserTime;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/** Feed health: last build, age, item counts, rejected uploads (PLAN §7, §8.3). */
class FeedHealth extends StatsOverviewWidget
{
    /** Dashboard: only for admin users with this section ticked (System → Admin users). */
    public static function canView(): bool
    {
        return AdminAccess::can('feed_builds');
    }

    protected static ?bool $isLazyLoaded = false; // load with the page, no placeholder

    protected static ?int $sort = 0;

    protected ?string $pollingInterval = '60s';

    protected ?string $heading = 'Feed';

    protected function getStats(): array
    {
        $feed = app(FeedRepository::class);
        $meta = $feed->meta();
        $built = isset($meta['built_at']) ? Carbon::parse($meta['built_at']) : null;
        $age = $built ? (int) $built->diffInMinutes(now(), true) : null;
        $stale = $age === null || $age > (int) config('feed.stale_after_minutes', 90);
        $last = FeedBuild::query()->latest('id')->first();
        $rejected = FeedBuild::query()->whereIn('status', ['rejected', 'failed'])->where('created_at', '>=', now()->subDays(7))->count();
        $history = FeedBuild::query()->where('status', 'built')->latest('id')->limit(14)->pluck('product_rows')->reverse()->values()->all();

        return [
            Stat::make('Feed updated', $built ? $built->diffForHumans() : 'never')
                ->description($built ? UserTime::format($built) : 'Run php artisan feed:build')
                ->color($stale ? 'danger' : 'success')
                ->icon($stale ? 'heroicon-o-exclamation-triangle' : 'heroicon-o-check-circle'),
            Stat::make('Products', number_format($meta['product_rows'] ?? 0))
                ->description(number_format($meta['in_stock_products'] ?? 0).' in stock')->chart($history),
            Stat::make('Stock rows', number_format($meta['stock_rows'] ?? 0))
                ->description(number_format($meta['orphan_stock_codes'] ?? 0).' orphan codes · '.($meta['skipped_stock_rows'] ?? 0).' skipped · '.($meta['negative_stock_rows'] ?? 0).' negative'),
            Stat::make('Scheduler last ran', ($sched = SchedulerHeartbeat::lastRun()) ? $sched->diffForHumans() : 'never')
                ->description(SchedulerHeartbeat::running()
                    ? 'Cron job OK · feed check '.(($check = SchedulerHeartbeat::lastRun('feed-check')) ? $check->diffForHumans() : 'not yet')
                    : 'Cron job not running: the feed does not update by itself')
                ->color(SchedulerHeartbeat::running() ? 'success' : 'danger')
                ->icon(SchedulerHeartbeat::running() ? 'heroicon-o-check-circle' : 'heroicon-o-exclamation-triangle'),
            Stat::make('Last build', $last ? ucfirst(str_replace('_', ' ', $last->status)) : '—')
                ->description($rejected ? "$rejected rejected/failed in 7 days" : ($last?->message ? Str::limit($last->message, 60) : ''))
                ->color(match ($last?->status) {
                    'built', 'rolled_back' => 'success', 'skipped' => 'gray', null => 'gray', default => 'danger'
                }),
        ];
    }
}
