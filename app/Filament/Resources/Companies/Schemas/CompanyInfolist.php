<?php

namespace App\Filament\Resources\Companies\Schemas;

use App\Filament\Support\CompanyDocuments;
use App\Filament\Support\Standard;
use App\Models\Company;
use App\Support\CompanyEvents;
use Filament\Actions\Action;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Js;

class CompanyInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(3)->columnSpanFull()->schema([
                Section::make('Company')->columnSpan(2)->columns(2)->schema([
                    TextEntry::make('company_name'),
                    TextEntry::make('company_code')->copyable(),
                    TextEntry::make('trn')->label('TRN')->copyable()->placeholder('—'),
                    TextEntry::make('vat_number')->label('VAT number')->copyable()->placeholder('—'),
                    TextEntry::make('trade_license_number')->label('Trade license number')->placeholder('—'),
                    TextEntry::make('trade_license_expiry')->label('Trade license expiry')->date('d-M-Y')->placeholder('—')
                        ->color(fn (Company $r) => $r->trade_license_expiry?->isPast() ? 'danger' : null),
                    TextEntry::make('emirate')->placeholder('—'),
                    CompanyDocuments::entry('trn'),
                    CompanyDocuments::entry('vat_number'),
                    CompanyDocuments::entry('trade_license_number'),
                    TextEntry::make('email')->placeholder('—'),
                    TextEntry::make('phone')->placeholder('—'),
                    TextEntry::make('website')->url(fn ($state) => $state)->openUrlInNewTab()->placeholder('—'),
                    TextEntry::make('address')->state(fn (Company $r) => collect([$r->address_line1, $r->address_line2, $r->po_box ? 'P.O. Box '.$r->po_box : null, $r->city, $r->state, $r->country])->filter()->implode(', '))->placeholder('—'),
                    TextEntry::make('contact_person_name')->label('Contact')->placeholder('—')
                        ->state(fn (Company $r) => collect([$r->contact_person_name, $r->contact_person_phone, $r->contact_person_email])->filter()->implode(' · ')),
                    TextEntry::make('notes')->placeholder('—')->columnSpanFull(),
                ]),
                Section::make('API access')->columnSpan(1)->schema([
                    IconEntry::make('is_active')->label('Active')->boolean(),
                    TextEntry::make('api_key_prefix')->label('API key')->fontFamily('mono')
                        ->state(fn (Company $r, $livewire) => ($livewire->showApiKey ?? false) && Standard::isSuperAdmin()
                            ? $r->plainApiKey()
                            : ($r->maskedKey() ?? 'No key'))
                        ->suffixActions([
                            // Super Admin only: show the full key here / copy it (both are written to the audit log)
                            Action::make('showApiKey')->iconButton()
                                ->icon(fn ($livewire) => ($livewire->showApiKey ?? false) ? 'heroicon-o-eye-slash' : 'heroicon-o-eye')
                                ->tooltip(fn ($livewire) => ($livewire->showApiKey ?? false) ? 'Hide key' : 'Show key')
                                ->visible(fn (Company $record) => Standard::isSuperAdmin() && filled($record->api_key_encrypted))
                                ->action(function ($livewire, Company $record) {
                                    $livewire->showApiKey = ! ($livewire->showApiKey ?? false);
                                    if ($livewire->showApiKey) {
                                        CompanyEvents::log($record, auth('web')->user(), 'api_key_viewed', 'API key viewed (admin)');
                                    }
                                }),
                            Action::make('copyApiKey')->iconButton()->icon('heroicon-o-clipboard-document')->tooltip('Copy key')
                                ->visible(fn (Company $record) => Standard::isSuperAdmin() && filled($record->api_key_encrypted))
                                ->action(function ($livewire, Company $record) {
                                    $livewire->js('window.navigator.clipboard.writeText('.Js::from($record->plainApiKey()).')');
                                    CompanyEvents::log($record, auth('web')->user(), 'api_key_copied', 'API key copied (admin)');
                                    Notification::make()->success()->title('API key copied')->send();
                                }),
                        ]),
                    TextEntry::make('api_key_generated_at')->label('Key generated')->dateTime('Y-m-d H:i')->placeholder('—'),
                    TextEntry::make('api_key_last_used_at')->label('Last API call')->dateTime('Y-m-d H:i')->placeholder('Never')
                        ->helperText(fn (Company $r) => $r->last_api_ip ? 'from '.$r->last_api_ip : null),
                    TextEntry::make('contract')->state(fn (Company $r) => ($r->valid_from?->toDateString() ?? '…').' → '.($r->valid_until?->toDateString() ?? 'open'))
                        ->color(fn (Company $r) => $r->isWithinContract() ? 'success' : 'danger'),
                    TextEntry::make('locations')->label('Stock locations')
                        ->state(fn (Company $r) => $r->locationList() ? implode(', ', $r->locationList()) : 'All locations'),
                    TextEntry::make('ip_restriction')->label('IP restriction')
                        ->state(fn (Company $r) => $r->ip_restriction ? (implode(', ', $r->allowedIpList()) ?: 'ON (empty list!)') : 'Off'),
                    TextEntry::make('self_service')->label('Self-service')
                        ->state(fn (Company $r) => collect(['IPs' => $r->allow_self_manage_ips, 'new key' => $r->allow_self_regenerate_key])->map(fn ($on, $k) => $k.': '.($on ? 'yes' : 'no'))->implode(' · ')),
                ]),
            ]),
            Section::make('Audit')->columnSpanFull()->collapsed()->columns(4)->schema([
                TextEntry::make('creator.name')->label('Created by')->placeholder('—'),
                TextEntry::make('created_at')->dateTime('Y-m-d H:i'),
                TextEntry::make('updater.name')->label('Updated by')->placeholder('—'),
                TextEntry::make('updated_at')->dateTime('Y-m-d H:i'),
            ]),
        ]);
    }
}
