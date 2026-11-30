<?php

namespace App\Filament\Resources\Companies\Pages;

use App\Filament\Resources\Companies\CompanyActions;
use App\Filament\Resources\Companies\CompanyResource;
use App\Filament\Resources\Companies\Widgets\CompanyUsageChart;
use Filament\Actions\ActionGroup;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCompany extends ViewRecord
{
    protected static string $resource = CompanyResource::class;

    /** API key shown in full on the page (Super Admin clicked the eye button). */
    public bool $showApiKey = false;

    protected function getFooterWidgets(): array
    {
        return [CompanyUsageChart::class];
    }

    protected function getHeaderActions(): array
    {
        return [
            CompanyActions::approve(),
            EditAction::make(),
            CompanyActions::preview(),
            ActionGroup::make([
                CompanyActions::viewKey(),
                CompanyActions::generateKey(),
                CompanyActions::testIp(),
                CompanyActions::loginAs(),
            ])->label('More')->button()->color('gray')->icon('heroicon-m-ellipsis-vertical'),
        ];
    }
}
