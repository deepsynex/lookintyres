<?php

namespace App\Filament\Exports;

use App\Models\CompanyUser;
use Filament\Actions\Exports\ExportColumn;

class CompanyUserExporter extends BaseExporter
{
    protected static ?string $model = CompanyUser::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')->label('ID'),
            ExportColumn::make('company.company_name')->label('Company'),
            ExportColumn::make('name'),
            ExportColumn::make('email'),
            ExportColumn::make('phone'),
            ExportColumn::make('role'),
            ExportColumn::make('invited_at'),
            ExportColumn::make('last_login_at'),
            ExportColumn::make('last_login_ip')->enabledByDefault(false),
            ...static::auditColumns(),
        ];
    }
}
