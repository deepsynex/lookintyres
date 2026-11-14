<?php

namespace App\Portal\Resources\UsageLogs\Widgets;

use App\Filament\Widgets\ApiCallsChart;
use App\Portal\Resources\UsageLogs\Pages\ListUsageLogs;

/** Same chart for the customer portal; the page query is already limited to the user's company. */
class UsageCallsChart extends ApiCallsChart
{
    protected function getTablePage(): string
    {
        return ListUsageLogs::class;
    }
}
