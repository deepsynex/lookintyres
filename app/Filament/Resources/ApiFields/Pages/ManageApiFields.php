<?php

namespace App\Filament\Resources\ApiFields\Pages;

use App\Filament\Resources\ApiFields\ApiFieldResource;
use Filament\Resources\Pages\ManageRecords;

class ManageApiFields extends ManageRecords
{
    protected static string $resource = ApiFieldResource::class;
}
