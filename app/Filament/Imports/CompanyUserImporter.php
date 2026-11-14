<?php

namespace App\Filament\Imports;

use App\Models\Company;
use App\Models\CompanyUser;
use App\Support\PortalInvitation;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Exceptions\RowImportFailedException;

/** Portal users import (Company → Users tab). New users get an invitation email. */
class CompanyUserImporter extends BaseImporter
{
    protected static ?string $model = CompanyUser::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('name')->requiredMapping()->rules(['required', 'max:255'])->example('Sara Ahmed'),
            ImportColumn::make('email')->requiredMapping()->rules(['required', 'email', 'max:255'])->example('sara@acme.ae'),
            ImportColumn::make('phone')->rules(['nullable', 'max:30']),
            ImportColumn::make('role')->rules(['nullable', 'in:owner,member'])->example('member'),
            ImportColumn::make('company_code')->label('Company code')->fillRecordUsing(fn () => null)
                ->helperText('Optional when importing from a company page.'),
        ];
    }

    public function resolveRecord(): CompanyUser
    {
        $companyId = $this->options['company_id'] ?? Company::query()->where('company_code', $this->data['company_code'] ?? null)->value('id');
        if (! $companyId) {
            throw new RowImportFailedException('Unknown company_code.');
        }
        $user = CompanyUser::query()->firstOrNew(['email' => $this->data['email']]);
        if ($user->exists && $user->company_id !== (int) $companyId) {
            throw new RowImportFailedException('This email already belongs to another company.');
        }
        $user->company_id = (int) $companyId;
        $user->role = $this->data['role'] ?: ($user->role ?? 'member');

        return $user;
    }

    protected function afterCreate(): void
    {
        PortalInvitation::send($this->record);
    }
}
