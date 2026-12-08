<?php

namespace App\Filament\Widgets;

use App\Support\AdminAccess;
use App\Support\DatabaseSize as Size;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;

/** Database size vs. the configured host quota; warns at 70% (PLAN §7). */
class DatabaseSize extends StatsOverviewWidget
{
    /** Dashboard: only for admin users with this section ticked (System → Admin users). */
    public static function canView(): bool
    {
        return AdminAccess::can('feed_builds');
    }

    protected static ?bool $isLazyLoaded = false; // load with the page, no placeholder

    protected static ?int $sort = 5;

    protected ?string $pollingInterval = null;

    protected function getStats(): array
    {
        $s = Size::measure();

        return [
            Stat::make('Database size', Number::fileSize($s['bytes']))
                ->description($s['percent'].'% of the '.Number::fileSize($s['quota']).' quota')
                ->color($s['percent'] >= 70 ? 'danger' : 'success'),
            Stat::make('API log rows', number_format($s['log_rows']))
                ->description(Number::fileSize($s['log_bytes']).' on disk'),
        ];
    }
}
