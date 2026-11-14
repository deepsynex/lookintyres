<?php

namespace App\Portal\Resources\UsageLogs\Pages;

use App\Portal\Resources\UsageLogs\UsageLogResource;
use Filament\Resources\Pages\ListRecords;

class ListUsageLogs extends ListRecords
{
    protected static string $resource = UsageLogResource::class;
}
