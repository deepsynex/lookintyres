<?php

namespace App\Filament\Resources\Companies\RelationManagers;

use App\Filament\Support\PhoneField;
use App\Filament\Support\Standard;
use App\Filament\Support\StoreAccessField;
use App\Models\CompanyUser;
use App\Support\PortalInvitation;
use Closure;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Company page → Users tab: customer portal logins (PLAN §8.4 "How accounts are created"). */
class UsersRelationManager extends RelationManager
{
    protected static ?bool $isLazyLoaded = false; // load with the page, no placeholder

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
            PhoneField::make('phone'),
            Select::make('role')->options(['owner' => 'Owner', 'member' => 'Member'])->default('member')->required()
                ->helperText('Owners can view/copy and regenerate the API key, manage IPs and invite colleagues.'),
            StoreAccessField::make(),
            Radio::make('price_field')->label('Price this user sees')->options(CompanyUser::PRICE_FIELDS)
                ->default(CompanyUser::DEFAULT_PRICE_FIELD)->required()->inline()->columnSpanFull()
                ->helperText('The product price shown as Unit Price in the portal (Shop, cart and orders). When it is 0 or empty for an item, SPRICE1 is used.'),
            Toggle::make('is_active')->label('Active')->default(true),
            Toggle::make('send_invite')->label('Email an invitation now')->default(true)
                ->visibleOn('create'),
        ]);
    }

    public function table(Table $table): Table
    {
        return Standard::table($table)
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('email')->searchable()->copyable(),
                TextColumn::make('role')->badge()->color(fn ($state) => $state === 'owner' ? 'primary' : 'gray'),
                TextColumn::make('price_field')->label('Price')->badge()->color('success')
                    ->state(fn (CompanyUser $r) => $r->priceField())->toggleable(),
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
                self::setPasswordAction(),
                ...Standard::recordActions(view: false),
            ])
            ->toolbarActions(Standard::bulkActions())
            ->modifyQueryUsing(fn ($query) => $query->withoutGlobalScopes([SoftDeletingScope::class]));
    }

    /**
     * Set a new password for a portal user. Saved passwords are stored as a one-way hash and can
     * never be shown; the new one is visible (eye icon) and copyable here until the form is saved.
     * The user's other sessions end (AuthenticateSession) because the password hash changes.
     */
    public static function setPasswordAction(): Action
    {
        return Action::make('setPassword')->label('Change password')
            ->icon('heroicon-o-key')->color('gray')->iconButton()->tooltip('Change password')
            ->visible(fn (CompanyUser $r) => ! $r->trashed())
            ->modalHeading(fn (CompanyUser $r) => "Change password: {$r->name}")
            ->modalDescription('Saved passwords cannot be shown (they are stored with one-way encryption). Type or generate a new one, copy it and give it to the user.')
            ->modalSubmitActionLabel('Save password')
            ->schema([
                TextInput::make('password')->label('New password')
                    ->password()->revealable()->copyable(copyMessage: 'Password copied')
                    ->required()->minLength(8)->maxLength(100)
                    ->suffixAction(Action::make('generate')->icon('heroicon-o-sparkles')->tooltip('Generate a password')
                        ->action(fn (Set $set) => $set('password', Str::password(12, symbols: false)))),
            ])
            ->action(function (CompanyUser $record, array $data) {
                $record->forceFill(['password' => $data['password']])->save();
                Notification::make()->success()->title("Password changed for {$record->email}")
                    ->body('Give the new password to the user. It cannot be shown again.')->send();
            });
    }
}
