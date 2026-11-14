<?php

namespace App\Portal\Resources\UsageLogs\Pages;

use App\Portal\Resources\UsageLogs\UsageLogResource;
use App\Portal\Resources\UsageLogs\Widgets\UsageCallsChart;
use Filament\Pages\Concerns\ExposesTableToWidgets;
use Filament\Resources\Pages\ListRecords;

class ListUsageLogs extends ListRecords
{
    use ExposesTableToWidgets;

    protected static string $resource = UsageLogResource::class;

    protected function getHeaderWidgets(): array
    {
        return [UsageCallsChart::class];
    }
}
