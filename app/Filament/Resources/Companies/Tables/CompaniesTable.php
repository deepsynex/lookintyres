<?php

namespace App\Filament\Resources\Companies\Tables;

use App\Feed\FieldVisibility;
use App\Filament\Exports\CompanyExporter;
use App\Filament\Imports\CompanyImporter;
use App\Filament\Resources\Companies\Schemas\CompanyForm;
use App\Filament\Support\Standard;
use App\Models\Company;
use App\Models\FieldProfile;
use App\Support\UserTime;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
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
                TextColumn::make('city')->searchable()->sortable()->toggleable(),
                TextColumn::make('country')->sortable()->toggleable()->visibleFrom('2xl'),
                TextColumn::make('fieldProfile.name')->label('Field profile')->badge()->color('gray')->toggleable(),
                TextColumn::make('api_key_prefix')->visibleFrom('2xl')->label('Key')->fontFamily('mono')->placeholder('—')->toggleable(),
                IconColumn::make('ip_restriction')->label('IP lock')->boolean()->toggleable()->visibleFrom('2xl'),
                TextColumn::make('api_key_last_used_at')->label('Last API call')->since()->sortable()->placeholder('Never')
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
                ...Standard::filters(),
                SelectFilter::make('country')->options(CompanyForm::COUNTRIES)->multiple(),
                SelectFilter::make('city')->options(fn () => Company::query()->whereNotNull('city')->distinct()->orderBy('city')->pluck('city', 'city'))->multiple(),
                TernaryFilter::make('ip_restriction')->label('IP restriction'),
                SelectFilter::make('field_profile_id')->label('Field profile')->options(fn () => FieldProfile::query()->pluck('name', 'id'))->multiple(),
                TernaryFilter::make('has_sensitive')->label('Has sensitive fields enabled')
                    ->queries(
                        true: fn (Builder $query) => $query->whereIn('companies.id', self::sensitiveCompanyIds()),
                        false: fn (Builder $query) => $query->whereNotIn('companies.id', self::sensitiveCompanyIds()),
                    ),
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
            ->filtersFormColumns(3)
            ->headerActions([
                Standard::export(CompanyExporter::class, 'companies'),
                Standard::import(CompanyImporter::class),
            ])
            ->recordActions(Standard::recordActions())
            ->toolbarActions(Standard::bulkActions(CompanyExporter::class))
            ->defaultSort('company_name');
    }

    /** @return list<int> */
    private static function sensitiveCompanyIds(): array
    {
        $sensitive = FieldVisibility::sensitiveIds();

        return Company::query()->get(['id', 'field_profile_id', 'allowed_fields'])
            ->filter(fn (Company $c) => array_intersect(FieldVisibility::effectiveIds($c->field_profile_id, $c->allowed_fields), $sensitive))
            ->pluck('id')->all();
    }
}
