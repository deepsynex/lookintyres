<?php

namespace App\Filament\Exports;

use Filament\Actions\Exports\ExportColumn;
use Spatie\Activitylog\Models\Activity;

class ActivityExporter extends BaseExporter
{
    protected static ?string $model = Activity::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')->label('ID'),
            ExportColumn::make('created_at')->label('Time'),
            ExportColumn::make('log_name')->label('Module'),
            ExportColumn::make('event')->label('Action'),
            ExportColumn::make('description'),
            ExportColumn::make('subject_type'),
            ExportColumn::make('subject_id'),
            ExportColumn::make('causer.name')->label('User'),
            ExportColumn::make('attribute_changes')->label('Changes')->formatStateUsing(static::json()),
            ExportColumn::make('properties')->formatStateUsing(static::json()),
        ];
    }
}
