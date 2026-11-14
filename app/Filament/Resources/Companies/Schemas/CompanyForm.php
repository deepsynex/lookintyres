<?php

namespace App\Filament\Resources\Companies\Schemas;

use App\Feed\FieldVisibility;
use App\Filament\Support\Standard;
use App\Models\Company;
use App\Models\FieldProfile;
use App\Support\UserTime;
use Closure;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;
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
                        TextInput::make('website')->url()->maxLength(255),
                        TextInput::make('email')->email()->maxLength(255),
                        TextInput::make('phone')->tel()->maxLength(30),
                        Toggle::make('is_active')->label('Active')->default(true)->inline(false)
                            ->helperText('Inactive companies get 403 on the API and their users cannot log in to the portal.'),
                        // Create only: the key that WILL be saved — copy it while creating (Super Admin only, decision #15)
                        TextInput::make('new_api_key')->label('API key (saved when you click Create)')
                            ->default(fn () => Company::newApiKey())
                            ->readOnly()->copyable(copyMessage: 'API key copied')
                            ->extraInputAttributes(['class' => 'font-mono'])
                            ->helperText('Copy it now if you need to hand it over. After saving it can be viewed again with “View / copy key”, and the company owner can copy it in the portal.')
                            ->visible(fn (string $operation) => $operation === 'create' && Standard::isSuperAdmin())
                            ->columnSpanFull(),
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
                        TextInput::make('contact_person_phone')->label('Phone')->tel()->maxLength(30),
                        TextInput::make('contact_person_email')->label('Email')->email()->maxLength(255),
                    ]),
                ]),
                Tab::make('API access')->icon('heroicon-o-key')->schema([
                    Grid::make(2)->schema([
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
                Tab::make('API fields')->icon('heroicon-o-adjustments-horizontal')->schema([
                    Select::make('field_profile_id')->label('Field profile')
                        ->options(fn () => FieldProfile::query()->active()->orderBy('name')->pluck('name', 'id'))
                        ->default(fn () => FieldProfile::query()->where('code', 'retail')->value('id'))
                        ->required()->live()
                        ->afterStateUpdated(function (Set $set, $state) {
                            // re-start from the new profile's fields
                            $set('effective_fields', array_map('strval', FieldVisibility::profileIds((int) $state)));
                        })
                        ->helperText('Start from a profile, then tick or untick individual fields on top of it.'),
                    Placeholder::make('sensitive_note')->hiddenLabel()
                        ->content(new HtmlString('<span class="text-sm text-danger-600 dark:text-danger-400">Fields marked “sensitive” (special prices, cost, margin) expose confidential data. Only a Super Admin can enable them.</span>')),
                    CheckboxList::make('effective_fields')->label('Fields this company receives')
                        ->options(fn () => FieldVisibility::flatOptions())
                        ->columns(2)->bulkToggleable()->dehydrated(true)
                        ->afterStateHydrated(function (CheckboxList $component, ?Company $record, Get $get) {
                            $ids = $record
                                ? FieldVisibility::effectiveIds($record->field_profile_id, $record->allowed_fields)
                                : FieldVisibility::profileIds((int) $get('field_profile_id'));
                            $component->state(array_map('strval', $ids));
                        })
                        ->disableOptionWhen(fn (string $value, ?Company $record) => ! Standard::isSuperAdmin()
                            && in_array((int) $value, FieldVisibility::sensitiveIds(), true)),
                ]),
                Tab::make('Notes')->icon('heroicon-o-pencil-square')->schema([
                    Textarea::make('notes')->rows(6)->columnSpanFull(),
                ]),
            ]),
        ]);
    }

    /**
     * Turn the ticked list into overrides on top of the profile. Staff can never ADD a
     * sensitive field; any sensitive field already enabled is preserved for them.
     */
    public static function mutateFields(array $data, ?Company $record): array
    {
        $selected = array_map('intval', (array) ($data['effective_fields'] ?? []));
        if (! Standard::isSuperAdmin()) {
            $sensitive = FieldVisibility::sensitiveIds();
            $before = $record ? FieldVisibility::effectiveIds($record->field_profile_id, $record->allowed_fields) : FieldVisibility::profileIds((int) ($data['field_profile_id'] ?? 0));
            $selected = array_values(array_unique(array_merge(
                array_diff($selected, $sensitive),
                array_intersect($before, $sensitive),
            )));
        }
        $data['allowed_fields'] = FieldVisibility::overridesFor((int) ($data['field_profile_id'] ?? 0), $selected) ?: null;
        unset($data['effective_fields']);

        return $data;
    }
}
