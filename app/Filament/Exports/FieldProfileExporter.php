<?php

namespace App\Filament\Exports;

use App\Models\FieldProfile;
use Filament\Actions\Exports\ExportColumn;

class FieldProfileExporter extends BaseExporter
{
    protected static ?string $model = FieldProfile::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')->label('ID'),
            ExportColumn::make('code'),
            ExportColumn::make('name'),
            ExportColumn::make('description'),
            ExportColumn::make('apiFields.api_key')->label('Fields'),
            ExportColumn::make('companies_count')->label('Companies')->counts('companies'),
            ...static::auditColumns(),
        ];
    }
}
