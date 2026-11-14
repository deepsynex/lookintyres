<?php

namespace App\Filament\Resources\ApiRequestLogs\Widgets;

use App\Filament\Resources\ApiRequestLogs\Pages\ListApiRequestLogs;
use App\Filament\Widgets\ApiCallsChart;

class ApiLogCallsChart extends ApiCallsChart
{
    protected function getTablePage(): string
    {
        return ListApiRequestLogs::class;
    }
}
