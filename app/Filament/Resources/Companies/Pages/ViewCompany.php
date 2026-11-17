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

    protected function getFooterWidgets(): array
    {
        return [CompanyUsageChart::class];
    }

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
            CompanyActions::preview(),
            ActionGroup::make([
                CompanyActions::viewKey(),
                CompanyActions::generateKey(),
                CompanyActions::testIp(),
                // CompanyActions::loginAs(), // client portal switched off
            ])->label('More')->button()->color('gray')->icon('heroicon-m-ellipsis-vertical'),
        ];
    }
}
