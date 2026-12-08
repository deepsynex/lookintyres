<?php

namespace App\Filament\Resources\Companies\Widgets;

use App\Filament\Widgets\ApiCallsChart;
use App\Models\ApiRequestLog;
use App\Support\AdminAccess;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** Company page: this company's API calls over time (last 30 days). */
class CompanyUsageChart extends ApiCallsChart
{
    public static function canView(): bool
    {
        return AdminAccess::can('company_api'); // API calls: only with "API access & API calls" ticked
    }

    public ?Model $record = null;

    protected function getTablePage(): string
    {
        return '';
    }

    public function getDescription(): ?string
    {
        return 'Last 30 days. Full details in the "API usage" tab below.';
    }

    protected function baseQuery(): Builder
    {
        return ApiRequestLog::query()
            ->where('company_id', $this->record?->getKey() ?? 0)
            ->where('created_at', '>=', now()->subDays(29)->startOfDay());
    }
}
