<?php

namespace App\Filament\Exports;

use App\Models\Company;
use Filament\Actions\Exports\ExportColumn;

/** API keys are never exported for anyone; only the 8-char prefix (PLAN §8.1). */
class CompanyExporter extends BaseExporter
{
    protected static ?string $model = Company::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')->label('ID'),
            ExportColumn::make('company_code')->label('Code'),
            ExportColumn::make('company_name')->label('Company'),
            ExportColumn::make('email'),
            ExportColumn::make('phone'),
            ExportColumn::make('website'),
            ExportColumn::make('address_line1'),
            ExportColumn::make('address_line2'),
            ExportColumn::make('city'),
            ExportColumn::make('state')->label('Emirate / state'),
            ExportColumn::make('country'),
            ExportColumn::make('po_box'),
            ExportColumn::make('contact_person_name'),
            ExportColumn::make('contact_person_phone'),
            ExportColumn::make('contact_person_email'),
            ExportColumn::make('api_key_prefix')->label('Key prefix'),
            ExportColumn::make('api_key_generated_at'),
            ExportColumn::make('api_key_last_used_at')->label('Last API call'),
            ExportColumn::make('ip_restriction')->formatStateUsing(static::yesNo()),
            ExportColumn::make('allowed_ips'),
            ExportColumn::make('fieldProfile.name')->label('Field profile'),
            ExportColumn::make('valid_from'),
            ExportColumn::make('valid_until'),
            ExportColumn::make('notes')->enabledByDefault(false),
            ...static::auditColumns(),
        ];
    }
}
