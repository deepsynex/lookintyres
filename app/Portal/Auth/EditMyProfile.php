<?php

namespace App\Portal\Auth;

use App\Filament\Auth\EditProfile;
use App\Filament\Support\CompanyDocuments;
use App\Models\CompanyUser;
use App\Support\UserTime;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use SensitiveParameter;

/**
 * Customer portal "Edit My Profile": the dealer's own details (name, WhatsApp, phone, email,
 * password, time zone) plus the company's (name, TRN, trade license, emirate). Only the company
 * owner may change the company details; other users see them read-only.
 */
class EditMyProfile extends EditProfile
{
    public const EMIRATES = [
        'Abu Dhabi' => 'Abu Dhabi', 'Dubai' => 'Dubai', 'Sharjah' => 'Sharjah', 'Ajman' => 'Ajman',
        'Umm Al Quwain' => 'Umm Al Quwain', 'Ras Al Khaimah' => 'Ras Al Khaimah', 'Fujairah' => 'Fujairah',
    ];

    private const COMPANY_FIELDS = ['company_name', 'trn', 'trn_document', 'vat_number', 'vat_document', 'trade_license_number', 'trade_license_expiry', 'trade_license_document', 'emirate'];

    public static function getLabel(): string
    {
        return 'Profile';
    }

    public function getTitle(): string|Htmlable
    {
        return 'Edit My Profile';
    }

    private function isOwner(): bool
    {
        $user = $this->getUser();

        return $user instanceof CompanyUser && $user->isOwner();
    }

    public function form(Schema $schema): Schema
    {
        $company = fn () => ! $this->isOwner(); // read-only for non-owners

        return $schema->inlineLabel(false)->components([ // labels inside the top of each box, as in the design
            Grid::make(['default' => 1, 'md' => 2])->extraAttributes(['class' => 'lit-profile'])->schema([
                TextInput::make('first_name')->label('First Name')->required()->maxLength(100),
                TextInput::make('last_name')->label('Last Name')->required()->maxLength(100),

                TextInput::make('company_name')->label('Company Name')->required(fn () => $this->isOwner())->maxLength(255)->disabled($company),
                Select::make('emirate')->label('Emirates')->options(self::EMIRATES)->required(fn () => $this->isOwner())->native(false)->disabled($company),

                TextInput::make('whatsapp')->label('Whatsapp Number')->tel()->required()->maxLength(30),
                TextInput::make('phone')->label('Phone')->tel()->required()->maxLength(30),

                $this->getEmailFormComponent()->label('Email'),
                TextInput::make('password_mask')->label('Password')->password()->dehydrated(false)
                    ->placeholder('••••••••••')->disabled()
                    ->visible(fn (Get $get) => $get('change_password') !== 'yes'),
                TextInput::make('password')->label('New Password')->password()->revealable()
                    ->required(fn (Get $get) => $get('change_password') === 'yes')
                    ->rule(Password::default())->autocomplete('new-password')
                    ->same('passwordConfirmation')
                    ->dehydrated(fn (#[SensitiveParameter] $state): bool => filled($state))
                    ->dehydrateStateUsing(fn (#[SensitiveParameter] $state): string => Hash::make($state))
                    ->visible(fn (Get $get) => $get('change_password') === 'yes'),

                Radio::make('change_password')->label('Change Your Password?')->options(['no' => 'No', 'yes' => 'Yes'])
                    ->default('no')->inline()->live()->dehydrated(false),
                Select::make('timezone')->label('Time zone')->options(fn () => UserTime::options())->searchable()
                    ->placeholder('Default ('.config('app.timezone').')')->rule(Rule::in(array_keys(UserTime::options()))),

                TextInput::make('passwordConfirmation')->label('Confirm New Password')->password()->revealable()
                    ->required(fn (Get $get) => $get('change_password') === 'yes')->dehydrated(false)
                    ->visible(fn (Get $get) => $get('change_password') === 'yes'),
                TextInput::make('currentPassword')->label('Current Password')->password()->revealable()
                    ->required(fn (Get $get) => $get('change_password') === 'yes')->rule('current_password:company')
                    ->dehydrated(false)->visible(fn (Get $get) => $get('change_password') === 'yes'),

                // numbers with their certificate upload (upload appears in the same box once the number is entered)
                CompanyDocuments::pair(TextInput::make('trn')->label('TRN')->maxLength(30)->disabled($company), $company),
                CompanyDocuments::pair(TextInput::make('vat_number')->label('VAT Number')->maxLength(30)->disabled($company), $company),

                CompanyDocuments::pair(TextInput::make('trade_license_number')->label('Trade License Number')->required(fn () => $this->isOwner())->maxLength(50)->disabled($company), $company),
                DatePicker::make('trade_license_expiry')->label('Expiry Date')->required(fn () => $this->isOwner())->native(false)
                    ->displayFormat('d-M-Y')->disabled($company),
            ]),
        ]);
    }

    /** Fill: the user's fields, the company's fields, first / last name split from "name" if empty. */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        $user = $this->getUser();
        if (blank($data['first_name'] ?? null) && filled($user->name ?? null)) {
            [$data['first_name'], $data['last_name']] = array_pad(preg_split('/\s+/', trim($user->name), 2), 2, null);
        }
        $company = $user instanceof CompanyUser ? $user->company : null;
        foreach (self::COMPANY_FIELDS as $f) {
            $data[$f] = $company?->{$f} instanceof \DateTimeInterface ? $company->{$f}->format('Y-m-d') : $company?->{$f};
        }
        $data['change_password'] = 'no';

        return $data;
    }

    /** Save: user fields on the login, company fields on the company (owners only). */
    protected function handleRecordUpdate(Model $record, #[SensitiveParameter] array $data): Model
    {
        $companyData = array_intersect_key($data, array_flip(self::COMPANY_FIELDS));
        $data = array_diff_key($data, $companyData);
        $data['name'] = trim(($data['first_name'] ?? '').' '.($data['last_name'] ?? ''));

        if ($companyData && $record instanceof CompanyUser && $record->isOwner() && $record->company) {
            $record->company->update($companyData);
        }

        return parent::handleRecordUpdate($record, $data);
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')->label('Update')->submit('save')->keyBindings(['mod+s'])
                ->icon('heroicon-o-arrow-up-right')->iconPosition('after')->size('lg')
                ->extraAttributes(['class' => 'min-w-64']),
        ];
    }
}
