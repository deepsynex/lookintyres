<?php

namespace App\Filament\Imports;

use App\Models\Company;
use App\Models\FieldProfile;
use Filament\Actions\Imports\ImportColumn;

/** Companies import: keys are generated automatically for new companies (PLAN §8.3). */
class CompanyImporter extends BaseImporter
{
    protected static ?string $model = Company::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('company_code')->requiredMapping()->rules(['required', 'max:50', 'alpha_dash'])->example('ACME'),
            ImportColumn::make('company_name')->requiredMapping()->rules(['required', 'max:255'])->example('Acme Tyres LLC'),
            ImportColumn::make('email')->rules(['nullable', 'email', 'max:255'])->example('info@acme.ae'),
            ImportColumn::make('phone')->rules(['nullable', 'max:30']),
            ImportColumn::make('website')->rules(['nullable', 'url', 'max:255']),
            ImportColumn::make('address_line1')->rules(['nullable', 'max:255']),
            ImportColumn::make('address_line2')->rules(['nullable', 'max:255']),
            ImportColumn::make('city')->rules(['nullable', 'max:100'])->example('Dubai'),
            ImportColumn::make('state')->label('Emirate / state')->rules(['nullable', 'max:100']),
            ImportColumn::make('country')->rules(['nullable', 'size:2'])->example('AE'),
            ImportColumn::make('po_box')->rules(['nullable', 'max:30']),
            ImportColumn::make('contact_person_name')->rules(['nullable', 'max:255']),
            ImportColumn::make('contact_person_phone')->rules(['nullable', 'max:30']),
            ImportColumn::make('contact_person_email')->rules(['nullable', 'email', 'max:255']),
            ImportColumn::make('fieldProfile')->label('Field profile code')->relationship(resolveUsing: 'code')->example('retail'),
            ImportColumn::make('valid_from')->rules(['nullable', 'date']),
            ImportColumn::make('valid_until')->rules(['nullable', 'date']),
            ImportColumn::make('is_active')->boolean()->rules(['nullable', 'boolean'])->example('yes'),
            ImportColumn::make('notes'),
        ];
    }

    public function resolveRecord(): Company
    {
        return Company::query()->firstOrNew(['company_code' => $this->data['company_code']]);
    }

    protected function beforeCreate(): void
    {
        $this->record->field_profile_id ??= FieldProfile::query()->where('code', 'retail')->value('id');
        $this->record->is_active ??= true;
    }

    protected function afterCreate(): void
    {
        $this->record->generateApiKey();
    }
}
