<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Models\Enquiry;
use App\Support\AdminAccess;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/** Dashboard: enquiries by status (New / Contacted / Closed). Only with "Customers → Enquiries" ticked. */
class EnquiryStats extends StatsOverviewWidget
{
    public static function canView(): bool
    {
        return AdminAccess::can('enquiries');
    }

    protected static ?bool $isLazyLoaded = false;

    protected static ?int $sort = -2;

    protected ?string $pollingInterval = '60s';

    protected ?string $heading = 'Enquiries';

    protected function getStats(): array
    {
        $url = EnquiryResource::getUrl('index');
        $by = Enquiry::query()->selectRaw('status, COUNT(*) as n')->groupBy('status')->pluck('n', 'status');
        $new = (int) ($by[Enquiry::STATUS_NEW] ?? 0);

        return [
            Stat::make('New', number_format($new))->description('Not answered yet')
                ->color($new ? 'warning' : 'gray')->icon('heroicon-o-envelope')->url($url),
            Stat::make('Contacted', number_format((int) ($by[1] ?? 0)))->icon('heroicon-o-phone')->color('info')->url($url),
            Stat::make('Closed', number_format((int) ($by[2] ?? 0)))->icon('heroicon-o-check-circle')->color('success')->url($url),
            Stat::make('This month', number_format(Enquiry::query()->where('created_at', '>=', now()->startOfMonth())->count()))
                ->description(number_format(Enquiry::query()->where('created_at', '>=', now()->startOfDay())->count()).' today')->url($url),
        ];
    }
}
