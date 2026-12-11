<?php

namespace App\Filament\Resources\Companies\Tables;

use App\Filament\Resources\Companies\Schemas\CompanyForm;
use App\Filament\Support\Standard;
use App\Models\Company;
use App\Portal\Auth\EditMyProfile;
use App\Support\AdminAccess;
use App\Support\UserTime;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CompaniesTable
{
    public static function configure(Table $table): Table
    {
        return Standard::table($table)
            ->columns([
                TextColumn::make('company_name')->label('Company')->searchable()->sortable()->weight('medium')
                    ->description(fn (Company $r) => $r->company_code),
                TextColumn::make('company_code')->label('Code')->searchable()->sortable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('trn')->label('TRN')->searchable()->sortable()->placeholder('—')->toggleable(),
                TextColumn::make('vat_number')->label('VAT number')->searchable()->sortable()->placeholder('—')->toggleable(),
                TextColumn::make('trade_license_number')->label('Trade license')->searchable()->sortable()->placeholder('—')->toggleable(),
                TextColumn::make('trade_license_expiry')->label('License expiry')->date()->sortable()->placeholder('—')->toggleable()
                    ->color(fn (Company $r) => $r->trade_license_expiry?->isPast() ? 'danger' : ($r->trade_license_expiry?->lte(now()->addDays(30)) ? 'warning' : null)),
                TextColumn::make('emirate')->sortable()->placeholder('—')->toggleable(),
                TextColumn::make('city')->searchable()->sortable()->toggleable(),
                TextColumn::make('country')->sortable()->toggleable()->visibleFrom('2xl'),
                IconColumn::make('api_enabled')->label('API')->boolean()->sortable()->toggleable()->visible(fn () => AdminAccess::can('company_api')),
                TextColumn::make('api_key_prefix')->visible(fn () => AdminAccess::can('company_api'))->visibleFrom('2xl')->label('Key')->fontFamily('mono')->placeholder('—')->toggleable(),
                IconColumn::make('ip_restriction')->label('IP lock')->boolean()->toggleable()->visible(fn () => AdminAccess::can('company_api'))->visibleFrom('2xl'),
                TextColumn::make('api_key_last_used_at')->label('Last API call')->since()->sortable()->placeholder('Never')->visible(fn () => AdminAccess::can('company_api'))
                    ->tooltip(fn (Company $r) => UserTime::format($r->api_key_last_used_at).($r->last_api_ip ? ' from '.$r->last_api_ip : '')),
                TextColumn::make('valid_until')->label('Contract until')->date()->sortable()->toggleable()
                    ->color(fn (Company $r) => $r->valid_until?->isPast() ? 'danger' : ($r->valid_until?->lte(now()->addDays(30)) ? 'warning' : null)),
                TextColumn::make('users_count')->label('Users')->counts('users')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('email')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('phone')->toggleable(isToggledHiddenByDefault: true),
                Standard::activeColumn(),
                ...Standard::auditColumns(),
            ])
            ->filters([
                Filter::make('pending_approval')->label('Pending approval (registered on the website)')->toggle()
                    ->query(fn ($query) => $query->whereNotNull('registered_at')->where('is_active', false)),
                ...Standard::filters(),
                SelectFilter::make('country')->options(CompanyForm::COUNTRIES)->multiple(),
                SelectFilter::make('emirate')->options(EditMyProfile::EMIRATES)->multiple(),
                SelectFilter::make('trade_license')->label('Trade license')->options([
                    'valid' => 'Valid', 'expired' => 'Expired', 'expiring' => 'Expiring in 30 days', 'missing' => 'Not entered',
                ])->query(fn (Builder $query, array $data) => match ($data['value'] ?? null) {
                    'valid' => $query->whereDate('trade_license_expiry', '>=', now()),
                    'expired' => $query->whereDate('trade_license_expiry', '<', now()),
                    'expiring' => $query->whereBetween('trade_license_expiry', [now()->toDateString(), now()->addDays(30)->toDateString()]),
                    'missing' => $query->whereNull('trade_license_expiry'),
                    default => $query,
                }),
                SelectFilter::make('city')->options(fn () => Company::query()->whereNotNull('city')->distinct()->orderBy('city')->pluck('city', 'city'))->multiple(),
                TernaryFilter::make('api_enabled')->label('API access')->visible(fn () => AdminAccess::can('company_api')),
                TernaryFilter::make('ip_restriction')->label('IP restriction'),
                SelectFilter::make('contract')->label('Contract')->options([
                    'valid' => 'Valid', 'expired' => 'Expired', 'expiring' => 'Expiring in 30 days',
                ])->query(fn (Builder $query, array $data) => match ($data['value'] ?? null) {
                    'valid' => $query->where(fn ($query) => $query->whereNull('valid_until')->orWhereDate('valid_until', '>=', now()))
                        ->where(fn ($query) => $query->whereNull('valid_from')->orWhereDate('valid_from', '<=', now())),
                    'expired' => $query->whereDate('valid_until', '<', now()),
                    'expiring' => $query->contractExpiringWithin(30),
                    default => $query,
                }),
                Standard::dateRange('api_key_last_used_at', 'Last API call'),
                Filter::make('never_called')->label('Never called the API')->toggle()->query(fn (Builder $query) => $query->whereNull('api_key_last_used_at')),
            ])
            ->filtersLayout(FiltersLayout::AboveContent) // filters shown above the table, not behind the filter button
            ->filtersFormColumns(['md' => 3, 'lg' => 4, 'xl' => 6, '2xl' => 8]) // narrower boxes on wide screens
            ->recordActions(Standard::recordActions())
            ->toolbarActions(Standard::bulkActions())
            ->defaultSort('company_name');
    }
}
