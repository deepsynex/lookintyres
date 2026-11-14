<?php

namespace App\Filament\Exports;

use App\Models\ApiField;
use Filament\Actions\Exports\ExportColumn;

class ApiFieldExporter extends BaseExporter
{
    protected static ?string $model = ApiField::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')->label('ID'),
            ExportColumn::make('json_key')->label('JSON key'),
            ExportColumn::make('api_key')->label('API key'),
            ExportColumn::make('label'),
            ExportColumn::make('type'),
            ExportColumn::make('group'),
            ExportColumn::make('is_sensitive')->label('Sensitive')->formatStateUsing(static::yesNo()),
            ExportColumn::make('is_default')->label('Default')->formatStateUsing(static::yesNo()),
            ExportColumn::make('sort_order'),
            ExportColumn::make('description'),
            ...static::auditColumns(),
        ];
    }
}
