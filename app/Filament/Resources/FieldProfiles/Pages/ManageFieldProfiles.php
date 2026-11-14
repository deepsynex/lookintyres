<?php

namespace App\Filament\Resources\FieldProfiles\Pages;

use App\Filament\Resources\FieldProfiles\FieldProfileResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageFieldProfiles extends ManageRecords
{
    protected static string $resource = FieldProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
