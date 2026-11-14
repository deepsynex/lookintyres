<?php

namespace App\Portal\Resources\CompanyUsers\Pages;

use App\Portal\Resources\CompanyUsers\CompanyUserResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageCompanyUsers extends ManageRecords
{
    protected static string $resource = CompanyUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Invite user')
                ->using(fn (array $data) => CompanyUserResource::createForPortal($data))
                ->successNotificationTitle('Invitation sent'),
        ];
    }
}
