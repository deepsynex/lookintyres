<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Companies\CompanyResource;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Support\AdminAccess;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/** Dashboard: companies, registrations waiting for approval, portal users. Only with "Customers → Companies" ticked. */
class CompanyStats extends StatsOverviewWidget
{
    public static function canView(): bool
    {
        return AdminAccess::can('companies');
    }

    protected static ?bool $isLazyLoaded = false;

    protected static ?int $sort = -3;

    protected ?string $pollingInterval = '60s';

    protected ?string $heading = 'Customers';

    protected function getStats(): array
    {
        $url = CompanyResource::getUrl('index');
        $waiting = Company::query()->whereNotNull('registered_at')->where('is_active', false)->count();

        return [
            Stat::make('Active companies', number_format(Company::query()->where('is_active', true)->count()))
                ->description(number_format(Company::query()->where('created_at', '>=', now()->startOfMonth())->count()).' new this month')
                ->icon('heroicon-o-building-office-2')->url($url),
            Stat::make('Waiting for approval', number_format($waiting))->description('Registrations to check')
                ->color($waiting ? 'warning' : 'gray')->icon('heroicon-o-user-plus')->url($url),
            Stat::make('Portal users', number_format(CompanyUser::query()->where('is_active', true)->count()))
                ->description('Active users of active companies: '.number_format(CompanyUser::query()->where('is_active', true)->whereHas('company', fn ($q) => $q->where('is_active', true))->count()))
                ->icon('heroicon-o-users'),
        ];
    }
}
