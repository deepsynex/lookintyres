<?php

namespace App\Filament\Imports;

use App\Models\ApiField;
use Filament\Actions\Imports\Exceptions\RowImportFailedException;
use Filament\Actions\Imports\ImportColumn;

/** API Fields import updates labels/descriptions only (PLAN §8.3 "Import ✔ (labels)"). */
class ApiFieldImporter extends BaseImporter
{
    protected static ?string $model = ApiField::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('json_key')->label('JSON key')->requiredMapping()->rules(['required'])->example('WEBPRICE')->fillRecordUsing(fn () => null),
            ImportColumn::make('label')->requiredMapping()->rules(['required', 'max:100'])->example('Price'),
            ImportColumn::make('description')->rules(['nullable', 'max:255']),
        ];
    }

    public function resolveRecord(): ApiField
    {
        $field = ApiField::query()->where('json_key', $this->data['json_key'])->first();
        if (! $field) {
            throw new RowImportFailedException("Unknown JSON key '{$this->data['json_key']}'. Fields can't be created by import.");
        }

        return $field;
    }
}
