<?php

namespace App\Filament\Exports;

use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Number;
use Illuminate\Support\Str;

/** Common export bits: audit columns + completion message (PLAN §8.1). */
abstract class BaseExporter extends Exporter
{
    protected static function yesNo(): \Closure
    {
        return fn ($state) => $state ? 'Yes' : 'No';
    }

    protected static function json(): \Closure
    {
        return fn ($state) => is_array($state) ? json_encode($state, JSON_UNESCAPED_UNICODE) : $state;
    }

    protected static function auditColumns(): array
    {
        return [
            ExportColumn::make('is_active')->label('Active')->formatStateUsing(static::yesNo()),
            ExportColumn::make('creator.name')->label('Created by')->enabledByDefault(false),
            ExportColumn::make('created_at')->label('Created at'),
            ExportColumn::make('updater.name')->label('Updated by')->enabledByDefault(false),
            ExportColumn::make('updated_at')->label('Updated at')->enabledByDefault(false),
            ExportColumn::make('deleted_at')->label('Deleted at')->enabledByDefault(false),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your export has completed: '.Number::format($export->successful_rows).' '.Str::plural('row', $export->successful_rows).' exported. The file is kept for 7 days.';
        if ($failed = $export->getFailedRowsCount()) {
            $body .= ' '.Number::format($failed).' '.Str::plural('row', $failed).' failed.';
        }

        return $body;
    }
}
