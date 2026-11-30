<?php

namespace App\Portal\Auth;

use App\Filament\Auth\ThrottledLogin;
use App\Filament\Support\CompanyDocuments;
use App\Filament\Support\PhoneField;
use App\Mail\DealerRegisteredMail;
use App\Models\Company;
use App\Models\CompanyUser;
use Closure;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * Customer portal /login in the website's frame (header, hero, footer): Login on the left (the normal
 * throttled login), Register on the right. A registration creates the company and its owner login
 * INACTIVE (companies.registered_at set), emails the admin, and waits for Company → Approve.
 */
class DealerLogin extends ThrottledLogin
{
    protected static string $layout = 'site.auth.layout';

    protected string $view = 'site.auth.dealer-login';

    /** Registration form state. */
    public ?array $registerData = [];

    public bool $registered = false;

    public const SELLER_TYPES = ['private' => 'Private seller', 'business' => 'Business seller'];

    public function mount(): void
    {
        parent::mount();
        $this->registerForm->fill(['seller_type' => 'private']);
    }

    public function registerForm(Schema $schema): Schema
    {
        return $schema->statePath('registerData')->columns(['default' => 1, 'sm' => 2])->components([
            TextInput::make('first_name')->label('First Name')->required()->maxLength(60),
            TextInput::make('last_name')->label('Last Name')->required()->maxLength(60),
            TextInput::make('company_name')->label('Company Name')->required()->maxLength(150),
            Select::make('emirate')->label('Emirates')->options(EditMyProfile::EMIRATES)->required()->native(false)->placeholder('Select Emirates'),
            Placeholder::make('whatsapp_note')->hiddenLabel()->columnSpanFull()
                ->content(new HtmlString('<span class="text-sm font-medium text-success-600 dark:text-success-400">Note: Order details will be sent to the given WhatsApp number.</span>')),
            PhoneField::make('whatsapp')->label('Whatsapp Number')->required(),
            PhoneField::make('phone')->label('Phone')->placeholder('Landline Number')->required(),
            TextInput::make('email')->label('Email')->email()->required()->maxLength(120)
                ->rule(fn () => Rule::unique('company_users', 'email')->whereNull('deleted_at'))
                ->validationMessages(['unique' => 'This email is already registered. Log in, or use "Forgot password?".']),
            TextInput::make('password')->label('Password')->password()->revealable()->required()->minLength(8)->maxLength(100),
            // numbers with their certificate upload (as on the Profile page; upload appears once the number is typed)
            CompanyDocuments::pair(TextInput::make('trn')->label('TRN')->maxLength(30)),
            CompanyDocuments::pair(TextInput::make('vat_number')->label('VAT Number')->maxLength(30)),
            CompanyDocuments::pair(TextInput::make('trade_license_number')->label('Trade License Number')->required()->maxLength(50)),
            DatePicker::make('trade_license_expiry')->label('Expiry Date')->required()->native(false)->displayFormat('d-M-Y')
                ->rule(fn () => function (string $attr, $value, Closure $fail) {
                    if ($value && now()->startOfDay()->gt($value)) {
                        $fail('The trade licence has expired.');
                    }
                }),
            Radio::make('seller_type')->hiddenLabel()->options(self::SELLER_TYPES)->required()->inline()->default('private')->columnSpanFull(),
        ]);
    }

    /** Wrong password for an account that waits for approval: say so instead of "no match". */
    public function authenticate(): ?LoginResponse
    {
        try {
            return parent::authenticate();
        } catch (ValidationException $e) {
            $email = Str::lower(trim((string) ($this->data['email'] ?? '')));
            $user = $email !== '' ? CompanyUser::query()->where('email', $email)->first() : null;
            if ($user && $user->company?->isPendingApproval() && Hash::check((string) ($this->data['password'] ?? ''), (string) $user->password)) {
                throw ValidationException::withMessages([
                    'data.email' => 'Your registration is waiting for approval. We will email you as soon as your account is active.',
                ]);
            }

            throw $e;
        }
    }

    public function register(): void
    {
        $key = 'dealer-register:'.request()->ip();
        if (RateLimiter::tooManyAttempts($key, 3)) {
            Notification::make()->danger()->title('Too many registrations')
                ->body('Please try again in '.ceil(RateLimiter::availableIn($key) / 60).' minutes, or contact us.')->send();

            return;
        }

        $data = $this->registerForm->getState();
        RateLimiter::hit($key, 1800);

        [$company, $user] = DB::transaction(function () use ($data) {
            $company = Company::query()->create([
                'company_name' => $data['company_name'],
                'company_code' => self::newCompanyCode($data['company_name']),
                'trn' => $data['trn'] ?: null,
                'trn_document' => $data['trn_document'] ?? null,
                'vat_number' => $data['vat_number'] ?: null,
                'vat_document' => $data['vat_document'] ?? null,
                'trade_license_document' => $data['trade_license_document'] ?? null,
                'trade_license_number' => $data['trade_license_number'],
                'trade_license_expiry' => $data['trade_license_expiry'],
                'emirate' => $data['emirate'],
                'phone' => $data['phone'],
                'email' => Str::lower($data['email']),
                'contact_person_name' => trim($data['first_name'].' '.$data['last_name']),
                'contact_person_phone' => $data['whatsapp'],
                'contact_person_email' => Str::lower($data['email']),
                'seller_type' => $data['seller_type'],
                'registered_at' => now(),
                'is_active' => false,
                'notes' => 'Registered on the website; waiting for approval.',
            ]);
            $user = CompanyUser::query()->create([
                'company_id' => $company->id,
                'name' => trim($data['first_name'].' '.$data['last_name']),
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => Str::lower($data['email']),
                'whatsapp' => $data['whatsapp'],
                'phone' => $data['phone'],
                'password' => $data['password'],
                'role' => 'owner',
                'is_active' => false,
            ]);

            return [$company, $user];
        });

        $list = fn (?string $value) => array_values(array_unique(array_filter(array_map('trim', explode(',', (string) $value)))));
        $to = $list(config('site.enquiry_email'));
        try {
            Mail::to($to)->cc(array_values(array_diff($list(config('site.enquiry_cc')), $to)))->queue(new DealerRegisteredMail($company, $user));
        } catch (Throwable $e) {
            report($e);
            Log::warning('[register] saved but the admin email was not queued', ['company_id' => $company->id]);
        }

        $this->registerForm->fill(['seller_type' => 'private']);
        $this->registered = true;
        Notification::make()->success()->persistent()->title('Thank you for registering!')
            ->body('We will review your details and email '.$user->email.' as soon as your account is active.')->send();
    }

    /** e.g. "TYRESV-4821": unique company code from the name. */
    public static function newCompanyCode(string $name): string
    {
        $base = Str::upper(Str::substr(preg_replace('/[^A-Za-z0-9]/', '', Str::ascii($name)) ?: 'DEALER', 0, 8));
        do {
            $code = $base.'-'.random_int(1000, 9999);
        } while (Company::withTrashed()->where('company_code', $code)->exists());

        return $code;
    }
}
