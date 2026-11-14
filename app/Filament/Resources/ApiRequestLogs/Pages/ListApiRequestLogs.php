<?php

namespace App\Filament\Resources\ApiRequestLogs\Pages;

use App\Filament\Resources\ApiRequestLogs\ApiRequestLogResource;
use App\Filament\Resources\ApiRequestLogs\Widgets\ApiLogCallsChart;
use App\Filament\Resources\ApiRequestLogs\Widgets\CompanyCallsChart;
use Filament\Pages\Concerns\ExposesTableToWidgets;
use Filament\Resources\Pages\ListRecords;

class ListApiRequestLogs extends ListRecords
{
    use ExposesTableToWidgets;

    protected static string $resource = ApiRequestLogResource::class;

    protected function getHeaderWidgets(): array
    {
        return [ApiLogCallsChart::class, CompanyCallsChart::class];
    }
}
