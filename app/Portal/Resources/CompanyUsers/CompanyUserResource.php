<?php

namespace App\Portal\Resources\CompanyUsers;

use App\Filament\Exports\CompanyUserExporter;
use App\Filament\Resources\Companies\RelationManagers\UsersRelationManager;
use App\Filament\Support\Standard;
use App\Models\CompanyUser;
use App\Portal\Portal;
use App\Portal\Resources\CompanyUsers\Pages\ManageCompanyUsers;
use App\Support\CompanyEvents;
use App\Support\PortalInvitation;
use BackedEnum;
use Closure;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

/**
 * Users (owner only, PLAN §8.4): invite or deactivate colleagues in their own company.
 * Owners can't deactivate themselves. Scoped by company_id.
 */
class CompanyUserResource extends Resource
{
    protected static ?string $model = CompanyUser::class;

    protected static ?string $slug = 'users';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $navigationLabel = 'Users';

    protected static ?string $modelLabel = 'user';

    protected static ?int $navigationSort = 7;

    /** Not in the portal menu any more ("Profile" took its place); the page still works for owners. */
    protected static bool $shouldRegisterNavigation = false;

    public static function canViewAny(): bool
    {
        return Portal::isOwner();
    }

    public static function canEdit(Model $record): bool
    {
        return Portal::isOwner() && (int) $record->company_id === Portal::companyId();
    }

    public static function canDelete(Model $record): bool
    {
        return false; // owners deactivate; deletion is done by Klever
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('company_id', Portal::companyId());
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('name')->required()->maxLength(255),
            TextInput::make('email')->email()->required()->maxLength(255)
                ->rule(fn (?CompanyUser $record) => Rule::unique('company_users', 'email')->ignore($record?->id)->whereNull('deleted_at'))
                ->rule(fn (?CompanyUser $record) => function ($attr, $value, Closure $fail) use ($record) {
                    if (CompanyUser::onlyTrashed()->where('email', $value)->whereKeyNot($record?->id)->exists()) {
                        $fail('This email cannot be used. Contact Klever support.');
                    }
                }),
            TextInput::make('phone')->tel()->maxLength(30),
            Select::make('role')->options(['member' => 'Member', 'owner' => 'Owner'])->default('member')->required()
                ->disabled(fn (?CompanyUser $record) => $record?->is(Portal::user()))
                ->helperText('Owners can manage the API key, IP whitelist and users.'),
            CheckboxList::make('allowed_locations')->label('Stock locations this user sees')
                ->options(fn () => UsersRelationManager::locationOptions(Portal::company()?->locationList()))
                ->columns(3)->bulkToggleable()->columnSpanFull()
                ->dehydrateStateUsing(fn ($state) => CompanyUser::normaliseLocations($state))
                ->helperText('Tick nothing = all of your company\'s locations.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        $isSelf = fn ($record) => $record?->is(Portal::user());

        return Standard::table($table)
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('role')->badge()->color(fn ($state) => $state === 'owner' ? 'primary' : 'gray'),
                TextColumn::make('last_login_at')->label('Last login')->since()->placeholder('Never'),
                TextColumn::make('invited_at')->label('Invited')->since()->placeholder('—')->toggleable(),
                ToggleColumn::make('is_active')->label('Active')->disabled($isSelf),
            ])
            ->filters([
                TernaryFilter::make('is_active')->label('Status')->trueLabel('Active')->falseLabel('Inactive'),
                SelectFilter::make('role')->options(['owner' => 'Owner', 'member' => 'Member']),
            ])
            ->headerActions([Standard::export(CompanyUserExporter::class, 'company_users')])
            ->recordActions([
                Action::make('invite')->label(fn (CompanyUser $r) => $r->invited_at ? 'Resend invite' : 'Send invite')->iconButton()->tooltip(fn (CompanyUser $r) => $r->invited_at ? 'Resend invite' : 'Send invite')
                    ->icon('heroicon-o-envelope')->color('gray')->requiresConfirmation()->hidden($isSelf)
                    ->action(function (CompanyUser $record) {
                        PortalInvitation::send($record);
                        Notification::make()->success()->title("Invitation sent to {$record->email}")->send();
                    }),
                EditAction::make()->iconButton()->tooltip('Edit'),
            ])
            ->toolbarActions([BulkActionGroup::make([
                BulkAction::make('deactivate')->label('Deactivate')->color('warning')->requiresConfirmation()
                    ->action(fn (Collection $records) => $records->reject(fn ($r) => $r->is(Portal::user()))->each->update(['is_active' => false])),
                BulkAction::make('activate')->label('Activate')->color('success')
                    ->action(fn (Collection $records) => $records->each->update(['is_active' => true])),
            ])]);
    }

    /** Create within the logged-in company and send the invitation (no password is ever emailed). */
    public static function createForPortal(array $data): CompanyUser
    {
        $user = CompanyUser::query()->create($data + ['company_id' => Portal::companyId(), 'is_active' => true]);
        PortalInvitation::send($user);
        CompanyEvents::log(Portal::company(), Portal::actor(), 'user_invited', "Invited {$user->email} (portal)");

        return $user;
    }

    public static function getPages(): array
    {
        return ['index' => ManageCompanyUsers::route('/')];
    }
}
