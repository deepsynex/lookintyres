<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Activities\ActivityResource;
use App\Support\AdminAccess;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Spatie\Activitylog\Models\Activity;

/** Dashboard: how much was changed in the admin and the portal. Only with "System → Activity log" ticked. */
class ActivityStats extends StatsOverviewWidget
{
    public static function canView(): bool
    {
        return AdminAccess::can('activity_log');
    }

    protected static ?bool $isLazyLoaded = false;

    protected static ?int $sort = 4;

    protected ?string $heading = 'Activity';

    protected function getStats(): array
    {
        $url = ActivityResource::getUrl('index');
        $since = fn ($from) => Activity::query()->where('created_at', '>=', $from);

        return [
            Stat::make('Changes today', number_format($since(now()->startOfDay())->count()))->icon('heroicon-o-clipboard-document-list')->url($url),
            Stat::make('Last 7 days', number_format($since(now()->subDays(7))->count()))->url($url),
            Stat::make('Exports in 7 days', number_format($since(now()->subDays(7))->where('log_name', 'export')->count()))->color('gray')->url($url),
        ];
    }
}
