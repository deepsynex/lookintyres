<?php

namespace App\Filament\Resources\Companies\Schemas;

use App\Feed\FeedRepository;
use App\Feed\FieldCatalogue;
use App\Feed\FieldSet;
use App\Filament\Support\CompanyDocuments;
use App\Filament\Support\PhoneField;
use App\Filament\Support\Standard;
use App\Filament\Support\StoreAccessField;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Portal\Auth\EditMyProfile;
use App\Support\AdminAccess;
use App\Support\UserTime;
use Closure;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;

class CompanyForm
{
    public const COUNTRIES = ['AE' => 'United Arab Emirates', 'SA' => 'Saudi Arabia', 'OM' => 'Oman', 'QA' => 'Qatar', 'BH' => 'Bahrain', 'KW' => 'Kuwait', 'IN' => 'India', 'PK' => 'Pakistan', 'GB' => 'United Kingdom', 'US' => 'United States'];

    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('company')->columnSpanFull()->persistTabInQueryString()->tabs([
                Tab::make('Company')->icon('heroicon-o-building-office')->schema([
                    Grid::make(2)->schema([
                        TextInput::make('company_name')->required()->maxLength(255),
                        TextInput::make('company_code')->required()->maxLength(50)->alphaDash()
                            ->helperText('Unique. Letters, numbers, - and _.')
                            // Unique among non-trashed records; a trashed duplicate must be restored instead (§4.1).
                            ->rule(fn (?Company $record) => Rule::unique('companies', 'company_code')->ignore($record?->id)->whereNull('deleted_at'))
                            ->rule(fn (?Company $record) => function (string $attr, $value, Closure $fail) use ($record) {
                                $trashed = Company::onlyTrashed()->where('company_code', $value)->whereKeyNot($record?->id)->first();
                                if ($trashed) {
                                    $fail("A deleted company already uses this code ({$trashed->company_name}). Restore it from the Trash instead.");
                                }
                            }),
                        Select::make('emirate')->label('Emirate')->options(EditMyProfile::EMIRATES),
                        TextInput::make('website')->url()->maxLength(255),
                        TextInput::make('email')->email()->maxLength(255),
                        PhoneField::make('phone'),
                        Toggle::make('is_active')->label('Active')->default(true)->inline(false)
                            ->helperText('Inactive companies get 403 on the API and their users cannot log in to the portal.'),
                        // Create only: the key that WILL be saved — copy it while creating (Super Admin only, decision #15)
                        TextInput::make('new_api_key')->label('API key (saved when you click Create)')
                            ->default(fn () => Company::newApiKey())
                            ->readOnly()->copyable(copyMessage: 'API key copied')
                            ->extraInputAttributes(['class' => 'font-mono'])
                            ->helperText('Copy it now if you need to hand it over. After saving it can be viewed again with “View / copy key”, and the company owner can copy it in the portal.')
                            ->visible(fn (string $operation, Get $get) => $operation === 'create' && Standard::isSuperAdmin() && $get('api_enabled'))
                            ->columnSpanFull(),
                        // numbers with their certificate upload, last (the upload appears in the same box once the number is entered)
                        CompanyDocuments::pair(TextInput::make('trn')->label('TRN')->maxLength(30)),
                        CompanyDocuments::pair(TextInput::make('vat_number')->label('VAT number')->maxLength(30)),
                        CompanyDocuments::pair(TextInput::make('trade_license_number')->label('Trade license number')->maxLength(50)),
                        DatePicker::make('trade_license_expiry')->label('Trade license expiry'),
                    ]),
                ]),
                Tab::make('Address & contact')->icon('heroicon-o-map-pin')->schema([
                    Grid::make(3)->schema([
                        TextInput::make('address_line1')->label('Address line 1')->maxLength(255)->columnSpan(2),
                        TextInput::make('po_box')->label('P.O. Box')->maxLength(30),
                        TextInput::make('address_line2')->label('Address line 2')->maxLength(255)->columnSpan(3),
                        TextInput::make('city')->maxLength(100),
                        TextInput::make('state')->label('Emirate / state')->maxLength(100),
                        Select::make('country')->options(self::COUNTRIES)->searchable()->default('AE'),
                    ]),
                    Section::make('Contact person')->columns(3)->schema([
                        TextInput::make('contact_person_name')->label('Name')->maxLength(255),
                        PhoneField::make('contact_person_phone')->label('Phone'),
                        TextInput::make('contact_person_email')->label('Email')->email()->maxLength(255),
                    ]),
                ]),
                Tab::make('API access')->icon('heroicon-o-key')->visible(fn () => AdminAccess::can('company_api'))->schema([
                    // Off: the API refuses this company's key and its portal shows no API pages, docs or usage widgets
                    Toggle::make('api_enabled')->label('Enable API access')->default(false)->live()->inline(false)
                        ->helperText('On: the API settings appear below, and the company sees its API key, IP whitelist, fields, usage & logs and the docs in the portal. Off: no API for this company; its portal shows only the shop and orders.'),
                    Grid::make(2)->visible(fn (Get $get) => (bool) $get('api_enabled'))->schema([
                        DatePicker::make('valid_from')->label('Contract valid from'),
                        DatePicker::make('valid_until')->label('Contract valid until')->afterOrEqual('valid_from'),
                        Toggle::make('ip_restriction')->label('Restrict API calls to whitelisted IPs')->live()->inline(false),
                        Placeholder::make('key_info')->label('API key')
                            ->content(fn (?Company $record) => $record?->api_key_prefix
                                ? $record->maskedKey().' · generated '.UserTime::format($record->api_key_generated_at)
                                : 'A key is generated automatically when the company is saved.'),
                        Textarea::make('allowed_ips')->label('Allowed IPs')->rows(3)->columnSpanFull()
                            ->helperText('Comma or new-line separated. Single IPs, CIDR ranges (10.0.0.0/24) and IPv6 are supported.')
                            ->required(fn (Get $get) => (bool) $get('ip_restriction'))
                            ->rule(fn () => function (string $attr, $value, Closure $fail) {
                                // Admins may whitelist private ranges (e.g. VPN), customers may not.
                                foreach (Company::ipListErrors($value, allowPrivate: true) as $e) {
                                    $fail($e);
                                }
                            }),
                        Toggle::make('allow_self_manage_ips')->label('Allow customer to manage IPs (portal)')->default(true),
                        Toggle::make('allow_self_regenerate_key')->label('Allow customer to generate a new key (portal)')->default(true),
                    ]),
                ]),
                Tab::make('Field access')->icon('heroicon-o-adjustments-horizontal')->schema([
                    Section::make('Customer (portal Shop)')->compact()
                        ->description('What the portal users of this company see in the Shop: the Shop columns and any other product field (shown as an extra column). The ticked fields are the Shop columns (other fields come before Stock); nothing ticked = the standard columns. Order Qty is always shown.')
                        ->schema([
                            CheckboxList::make('shop_columns')->hiddenLabel()->options(fn () => self::shopFieldOptions())
                                // the Shop's standard columns start ticked (nothing saved = these)
                                ->default(array_keys(Company::SHOP_COLUMNS))
                                ->afterStateHydrated(fn (CheckboxList $component, $state) => blank($state) ? $component->state(array_keys(Company::SHOP_COLUMNS)) : null)
                                ->columns(['default' => 2, 'md' => 4, 'xl' => 6])->bulkToggleable()->searchable(),
                        ]),
                    Section::make('API')->compact()->visible(fn (Get $get) => (bool) $get('api_enabled') && AdminAccess::can('company_api'))
                        ->description('The product file keys the API returns for this company (product list, single product, full download, filters, My fields). Nothing ticked = every key. ITCODE is always returned; tick STOCK for the stock data.')
                        ->schema([
                            CheckboxList::make('api_fields')->hiddenLabel()->options(fn () => self::apiFieldOptions())
                                ->columns(['default' => 2, 'md' => 4, 'xl' => 6])->bulkToggleable()->searchable(),
                        ]),
                    Placeholder::make('api_fields_off')->hiddenLabel()->visible(fn (Get $get) => ! $get('api_enabled') && AdminAccess::can('company_api'))
                        ->content('API fields appear here when "Enable API access" is on (API access tab).'),
                ]),
                // the same for every portal user of the company (was set per user before)
                Tab::make('Shop')->icon('heroicon-o-shopping-bag')->schema([
                    StoreAccessField::make(),
                    Radio::make('price_field')->label('Price the portal users see')->options(CompanyUser::PRICE_FIELDS)
                        ->default(CompanyUser::DEFAULT_PRICE_FIELD)->required()->inline()->columnSpanFull()
                        ->afterStateHydrated(fn (Radio $component, $state) => blank($state) ? $component->state(CompanyUser::DEFAULT_PRICE_FIELD) : null)
                        ->helperText('The product price shown as Unit Price in the portal (Shop, cart and orders). When it is 0 or empty for an item, SPRICE1 is used.'),
                ]),
                Tab::make('Notes')->icon('heroicon-o-pencil-square')->schema([
                    Textarea::make('notes')->rows(6)->columnSpanFull(),
                ]),
            ]),
        ]);
    }

    /**
     * STKLOC codes of the current stock file, e.g. ["001" => "001 · 3,705 items"] (portal user forms).
     *
     * @return array<string, string>
     */
    public static function locationOptions(): array
    {
        $feed = app(FeedRepository::class);
        if (! $feed->available()) {
            return [];
        }
        $out = [];
        foreach ($feed->facets()['_warehouse'] ?? [] as $code => $n) {
            $out[(string) $code] = $code.' · '.number_format($n).' items';
        }
        ksort($out, SORT_NATURAL);

        return $out;
    }

    /**
     * Keys of the current product file for the API field list, e.g. ["SPRICE1" => "SPRICE1 · Special price 1"]
     * (the known keys when there is no feed yet).
     *
     * @return array<string, string>
     */
    public static function apiFieldOptions(): array
    {
        $out = [];
        foreach (FieldCatalogue::rows(withShortNamesNotInFile: false) as $key => $f) {
            $out[(string) $key] = $f['label'] ? $key.' · '.$f['label'] : (string) $key;
        }
        if ($out === []) {
            foreach (FieldSet::DEFINITIONS as [$json, , $label]) {
                if (! str_starts_with($json, '_')) {
                    $out[$json] = $json.' · '.$label;
                }
            }
            $out['STOCK'] = 'STOCK · Stock';
        }

        return $out;
    }

    /**
     * Customer (portal Shop) list: the standard Shop columns first, then every other product file key.
     *
     * @return array<string, string>
     */
    public static function shopFieldOptions(): array
    {
        $standard = ['ITCODE' => 'Code (ITCODE)', 'ITDESC' => 'Description (ITDESC)', 'size' => 'Size', 'unit_price' => 'Unit Price',
            'ITORIGIN' => 'Origin (ITORIGIN)', 'ITBRND' => 'Brand (ITBRND)', 'ITSCAT' => 'Year (ITSCAT)', 'OFFER' => 'Offer (OFFER)', 'stock' => 'Stock (STOCK)'];

        // no product price fields: the Shop shows one price, Unit Price (Shop tab)
        $other = array_filter(self::apiFieldOptions(), fn ($label, $key) => ! Company::isPriceKey((string) $key), ARRAY_FILTER_USE_BOTH);

        return $standard + array_diff_key($other, $standard, ['STOCK' => true]);
    }

    /** Drops form-only keys before saving. */
    public static function mutateFields(array $data, ?Company $record): array
    {
        unset($data['effective_fields']);

        return $data;
    }
}
