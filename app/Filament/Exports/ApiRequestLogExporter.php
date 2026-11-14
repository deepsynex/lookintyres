<?php

namespace App\Filament\Exports;

use App\Models\ApiRequestLog;
use Filament\Actions\Exports\ExportColumn;

class ApiRequestLogExporter extends BaseExporter
{
    protected static ?string $model = ApiRequestLog::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')->label('ID'),
            ExportColumn::make('created_at')->label('Time'),
            ExportColumn::make('request_id'),
            ExportColumn::make('company.company_name')->label('Company'),
            ExportColumn::make('api_key_prefix')->label('Key prefix'),
            ExportColumn::make('method'),
            ExportColumn::make('endpoint'),
            ExportColumn::make('path'),
            ExportColumn::make('query_params')->formatStateUsing(static::json()),
            ExportColumn::make('filters_used')->formatStateUsing(static::json()),
            ExportColumn::make('status_code'),
            ExportColumn::make('error_code'),
            ExportColumn::make('response_time_ms'),
            ExportColumn::make('rows_returned'),
            ExportColumn::make('response_bytes'),
            ExportColumn::make('ip'),
            ExportColumn::make('ip_allowed')->formatStateUsing(static::yesNo()),
            ExportColumn::make('country_code'),
            ExportColumn::make('country'),
            ExportColumn::make('city'),
            ExportColumn::make('isp')->enabledByDefault(false),
            ExportColumn::make('browser'),
            ExportColumn::make('os'),
            ExportColumn::make('device_type'),
            ExportColumn::make('client_tool'),
            ExportColumn::make('is_bot')->formatStateUsing(static::yesNo()),
            ExportColumn::make('user_agent')->enabledByDefault(false),
            ExportColumn::make('referer')->enabledByDefault(false),
        ];
    }
}
