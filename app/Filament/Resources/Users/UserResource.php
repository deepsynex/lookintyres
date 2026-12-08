<?php

namespace App\Filament\Resources\Users;

use App\Filament\Exports\UserExporter;
use App\Filament\Imports\UserImporter;
use App\Filament\Resources\Users\Pages\ManageUsers;
use App\Filament\Support\PhoneField;
use App\Filament\Support\Standard;
use App\Models\User;
use App\Support\AdminAccess;
use BackedEnum;
use Closure;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use UnitEnum;

/** Admin Users (PLAN §8.3). Super Admin only. Can't deactivate or delete yourself. */
class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static string|UnitEnum|null $navigationGroup = 'System';

    protected static ?string $navigationLabel = 'Admin users';

    protected static ?int $navigationSort = 1;

    public static function canViewAny(): bool
    {
        return Standard::isSuperAdmin();
    }

    public static function canDelete(Model $record): bool
    {
        return Standard::isSuperAdmin() && $record->getKey() !== auth('web')->id();
    }

    public static function form(Schema $schema): Schema
    {
        AdminAccess::ensurePermissions(); // the section list below

        return $schema->columns(2)->components([
            TextInput::make('name')->required()->maxLength(255),
            TextInput::make('email')->email()->required()->maxLength(255)
                ->rule(fn (?User $record) => Rule::unique('users', 'email')->ignore($record?->id)->whereNull('deleted_at')),
            PhoneField::make('phone'),
            // Admin / Staff …; Super Admin only for the one Super Admin (never given to others)
            Select::make('role')->native(false)->required()
                ->options(fn (?User $record) => $record?->isSuperAdmin() ? [AdminAccess::SUPER_ADMIN => 'Super Admin'] + AdminAccess::roleOptions() : AdminAccess::roleOptions())
                ->default(fn () => array_key_first(AdminAccess::roleOptions()))
                ->in(fn (?User $record) => array_keys($record?->isSuperAdmin() ? [AdminAccess::SUPER_ADMIN => 1] + AdminAccess::roleOptions() : AdminAccess::roleOptions()))
                ->afterStateHydrated(fn (Select $c, ?User $record) => $record && $c->state($record->roles->first()?->name))
                ->disabled(fn (?User $record) => $record?->getKey() === auth('web')->id())
                ->dehydrated(fn (?User $record) => $record?->getKey() !== auth('web')->id())
                ->helperText('A label for the user. What they see is ticked below. Only the Super Admin sees API keys and cost fields, force-deletes, and changes settings.'),
            // what this user sees (not for the Super Admin: everything)
            CheckboxList::make('permissions')->label('What this user can see')->columnSpanFull()
                ->relationship('permissions', 'name', fn (Builder $query) => $query->where('name', 'like', 'section.%'))
                ->getOptionLabelFromRecordUsing(fn (Permission $record) => AdminAccess::SECTIONS[substr($record->name, 8)][0] ?? $record->name)
                ->columns(['default' => 1, 'md' => 2, 'xl' => 3])->bulkToggleable()
                ->hidden(fn (?User $record) => (bool) $record?->isSuperAdmin())
                ->helperText('The menu items this user sees and can open. Nothing ticked = only the Dashboard. Admin users, Settings and Console are for the Super Admin only.'),
            TextInput::make('password')->password()->revealable()
                ->required(fn (string $operation) => $operation === 'create')
                ->dehydrated(fn ($state) => filled($state))
                ->rule(PasswordRule::default())
                ->helperText(fn (string $operation) => $operation === 'edit' ? 'Leave empty to keep the current password.' : null),
            Toggle::make('is_active')->label('Active')->default(true)->inline(false)
                ->disabled(fn (?User $record) => $record?->getKey() === auth('web')->id())
                ->rule(fn (?User $record) => function ($attr, $value, Closure $fail) use ($record) {
                    if ($record?->getKey() === auth('web')->id() && ! $value) {
                        $fail('You cannot deactivate yourself.');
                    }
                }),
        ]);
    }

    public static function table(Table $table): Table
    {
        $isSelf = fn ($record) => $record?->getKey() === auth('web')->id();

        return Standard::table($table)
            ->modifyQueryUsing(fn (Builder $query) => $query->where('email', '!=', User::SYSTEM_EMAIL)->with('roles', 'permissions'))
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('email')->searchable()->sortable(),
                TextColumn::make('roles.name')->label('Role')->badge()
                    ->formatStateUsing(fn ($state) => AdminAccess::roleLabel($state))
                    ->color(fn ($state) => $state === AdminAccess::SUPER_ADMIN ? 'primary' : 'gray')
                    // BelongsToMany can't be sorted by Filament directly: order by the role name subquery
                    ->sortable(query: fn (Builder $query, string $direction) => $query->orderBy(
                        Role::query()->select('roles.name')
                            ->join('model_has_roles', 'roles.id', '=', 'model_has_roles.role_id')
                            ->whereColumn('model_has_roles.model_id', 'users.id')
                            ->where('model_has_roles.model_type', User::class)
                            ->orderBy('roles.name')->limit(1),
                        $direction,
                    )),
                TextColumn::make('sections')->label('Can see')->badge()->color('gray')->wrap()->toggleable()
                    // by how many sections the user sees
                    ->sortable(query: fn (Builder $query, string $direction) => $query->orderBy(
                        Permission::query()->selectRaw('count(*)')
                            ->join('model_has_permissions', 'permissions.id', '=', 'model_has_permissions.permission_id')
                            ->whereColumn('model_has_permissions.model_id', 'users.id')
                            ->where('model_has_permissions.model_type', User::class)
                            ->where('permissions.name', 'like', 'section.%'),
                        $direction,
                    ))
                    ->state(fn (User $r) => $r->isSuperAdmin() ? ['Everything'] : ($r->permissions->pluck('name')->filter(fn ($n) => str_starts_with($n, 'section.'))
                        ->map(fn ($n) => AdminAccess::SECTIONS[substr($n, 8)][0] ?? $n)->values()->all() ?: ['Dashboard only'])),
                TextColumn::make('phone')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('last_login_at')->label('Last login')->since()->sortable()->placeholder('Never')
                    ->tooltip(fn (User $r) => $r->last_login_ip),
                Standard::activeColumn(fn ($record) => $record?->trashed() || $record?->getKey() === auth('web')->id()),
                ...Standard::auditColumns(),
            ])
            ->filters([
                ...Standard::filters(),
                SelectFilter::make('role')->options(fn () => [AdminAccess::SUPER_ADMIN => 'Super Admin'] + AdminAccess::roleOptions())
                    ->query(fn (Builder $query, array $data) => $data['value'] ? $query->role($data['value']) : $query),
                Standard::dateRange('last_login_at', 'Last login'),
                Filter::make('never_logged_in')->label('Never logged in')->toggle()->query(fn (Builder $query) => $query->whereNull('last_login_at')),
            ])
            ->headerActions([Standard::export(UserExporter::class, 'admin_users'), Standard::import(UserImporter::class)])
            ->recordActions([
                Action::make('resetPassword')->label('Reset password')->icon('heroicon-o-key')->color('gray')
                    ->requiresConfirmation()->modalDescription('Send a password reset link by email.')
                    ->action(function (User $record) {
                        Password::broker('users')->sendResetLink(['email' => $record->email]);
                        Notification::make()->success()->title("Reset link sent to {$record->email}")->send();
                    }),
                ...array_map(fn ($a) => match (true) {
                    $a instanceof DeleteAction => $a->hidden($isSelf),
                    $a instanceof EditAction => $a->using(function (User $record, array $data) {
                        $role = $data['role'] ?? null;
                        unset($data['role']);
                        $record->update($data);
                        if ($role && $record->getKey() !== auth('web')->id()) {
                            $record->syncRoles([$role]);
                        }

                        return $record;
                    }),
                    default => $a,
                }, Standard::recordActions(view: false)),
            ])
            ->toolbarActions(Standard::bulkActions(UserExporter::class, canDeactivate: fn ($r) => $r->getKey() !== auth('web')->id()))
            ->defaultSort('name');
    }

    public static function getPages(): array
    {
        return ['index' => ManageUsers::route('/')];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class]);
    }
}
