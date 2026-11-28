<?php

namespace App\Filament\Resources\Companies\RelationManagers;

use App\Filament\Resources\Companies\Schemas\CompanyForm;
use App\Filament\Support\Standard;
use App\Models\CompanyUser;
use App\Support\PortalInvitation;
use Closure;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Validation\Rule;

/** Company page → Users tab: customer portal logins (PLAN §8.4 "How accounts are created"). */
class UsersRelationManager extends RelationManager
{
    protected static string $relationship = 'users';

    protected static ?string $title = 'Portal users';

    public bool $sendInvite = true;

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(255),
            TextInput::make('email')->email()->required()->maxLength(255)
                ->rule(fn (?CompanyUser $record) => Rule::unique('company_users', 'email')->ignore($record?->id)->whereNull('deleted_at'))
                ->rule(fn (?CompanyUser $record) => function ($attr, $value, Closure $fail) use ($record) {
                    if (CompanyUser::onlyTrashed()->where('email', $value)->whereKeyNot($record?->id)->exists()) {
                        $fail('A deleted portal user has this email. Restore it from the Trash instead.');
                    }
                }),
            TextInput::make('phone')->tel()->maxLength(30),
            Select::make('role')->options(['owner' => 'Owner', 'member' => 'Member'])->default('member')->required()
                ->helperText('Owners can view/copy and regenerate the API key, manage IPs and invite colleagues.'),
            CheckboxList::make('allowed_locations')->label('Stock locations this user sees')
                ->options(fn () => self::locationOptions($this->getOwnerRecord()->locationList()))
                ->columns(3)->bulkToggleable()->columnSpanFull()
                ->dehydrateStateUsing(fn ($state) => CompanyUser::normaliseLocations($state))
                ->helperText('Tick the stores this user sees in the portal (Product browser, stock, cart). Only the company\'s own locations are listed. Tick nothing = all of the company\'s locations.'),
            Toggle::make('is_active')->label('Active')->default(true),
            Toggle::make('send_invite')->label('Email an invitation now')->default(true)
                ->visibleOn('create'),
        ]);
    }

    /**
     * Location choices for a user: the company's locations (all locations when the company has none ticked).
     *
     * @param  list<string>|null  $companyLocations
     * @return array<string, string>
     */
    public static function locationOptions(?array $companyLocations): array
    {
        $all = CompanyForm::locationOptions();

        return $companyLocations === null ? $all : array_intersect_key($all, array_flip($companyLocations));
    }

    public function table(Table $table): Table
    {
        return Standard::table($table)
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('email')->searchable()->copyable(),
                TextColumn::make('role')->badge()->color(fn ($state) => $state === 'owner' ? 'primary' : 'gray'),
                TextColumn::make('allowed_locations')->label('Locations')->badge()->color('gray')->placeholder('All')->toggleable(),
                TextColumn::make('invited_at')->label('Invited')->since()->placeholder('—')->sortable(),
                TextColumn::make('last_login_at')->label('Last login')->since()->placeholder('Never')->sortable(),
                Standard::activeColumn(),
                ...Standard::auditColumns(),
            ])
            ->filters([...Standard::filters(), SelectFilter::make('role')->options(['owner' => 'Owner', 'member' => 'Member'])])
            ->headerActions([
                CreateAction::make()->label('Add user')
                    ->mutateDataUsing(function (array $data) {
                        $this->sendInvite = (bool) ($data['send_invite'] ?? true);
                        unset($data['send_invite']);

                        return $data;
                    })
                    ->after(function (CompanyUser $record) {
                        if ($this->sendInvite) {
                            PortalInvitation::send($record);
                            Notification::make()->success()->title("Invitation sent to {$record->email}")->send();
                        }
                    }),
            ])
            ->recordActions([
                Action::make('invite')->label(fn (CompanyUser $r) => $r->invited_at ? 'Resend invite' : 'Send invite')->iconButton()->tooltip(fn (CompanyUser $r) => $r->invited_at ? 'Resend invite' : 'Send invite')
                    ->icon('heroicon-o-envelope')->color('gray')->requiresConfirmation()
                    ->visible(fn (CompanyUser $r) => ! $r->trashed())
                    ->action(function (CompanyUser $record) {
                        PortalInvitation::send($record);
                        Notification::make()->success()->title("Invitation sent to {$record->email}")->send();
                    }),
                ...Standard::recordActions(view: false),
            ])
            ->toolbarActions(Standard::bulkActions())
            ->modifyQueryUsing(fn ($query) => $query->withoutGlobalScopes([SoftDeletingScope::class]));
    }
}
