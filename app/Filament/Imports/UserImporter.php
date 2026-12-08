<?php

namespace App\Filament\Imports;

use App\Models\User;
use App\Support\AdminAccess;
use Filament\Actions\Imports\ImportColumn;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Admin users import. New users get a random password and a reset link. */
class UserImporter extends BaseImporter
{
    protected static ?string $model = User::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('name')->requiredMapping()->rules(['required', 'max:255']),
            ImportColumn::make('email')->requiredMapping()->rules(['required', 'email', 'max:255']),
            ImportColumn::make('phone')->rules(['nullable', 'max:30']),
            ImportColumn::make('role')->rules(['nullable', Rule::in(array_keys(AdminAccess::roleOptions()))])->example('staff'), // a role from System → Roles, never super_admin->fillRecordUsing(fn () => null),
        ];
    }

    public function resolveRecord(): User
    {
        return User::query()->firstOrNew(['email' => $this->data['email']], ['password' => Str::random(40)]);
    }

    protected function afterSave(): void
    {
        if ($this->record->isSuperAdmin()) {
            return; // the one Super Admin keeps that role
        }
        $this->record->syncRoles([$this->data['role'] ?: (array_key_first(AdminAccess::roleOptions()) ?? 'staff')]);
    }

    protected function afterCreate(): void
    {
        Password::broker('users')->sendResetLink(['email' => $this->record->email]);
    }
}
