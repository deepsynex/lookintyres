<?php

namespace App\Filament\Imports;

use App\Models\ApiField;
use App\Models\FieldProfile;
use Filament\Actions\Imports\ImportColumn;

class FieldProfileImporter extends BaseImporter
{
    protected static ?string $model = FieldProfile::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('code')->requiredMapping()->rules(['required', 'alpha_dash', 'max:50'])->example('wholesale'),
            ImportColumn::make('name')->requiredMapping()->rules(['required', 'max:100'])->example('Wholesale'),
            ImportColumn::make('description')->rules(['nullable', 'max:255']),
            ImportColumn::make('fields')->label('Fields (API keys, comma separated)')->fillRecordUsing(fn () => null)
                ->example('item_code,description,price,total_stock'),
        ];
    }

    public function resolveRecord(): FieldProfile
    {
        return FieldProfile::query()->firstOrNew(['code' => $this->data['code']]);
    }

    protected function afterSave(): void
    {
        if (filled($this->data['fields'] ?? null)) {
            $keys = array_map('trim', explode(',', $this->data['fields']));
            $this->record->apiFields()->sync(ApiField::query()->whereIn('api_key', $keys)->pluck('id'));
        }
    }
}
