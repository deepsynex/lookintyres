<?php

namespace App\Filament\Resources\ApiRequestLogs\Tables;

use App\Filament\Exports\ApiRequestLogExporter;
use App\Filament\Exports\ClientApiRequestLogExporter;
use App\Filament\Resources\ApiRequestLogs\ApiRequestLogResource;
use App\Filament\Support\Standard;
use App\Logging\ApiRequestLogger;
use App\Models\ApiRequestLog;
use App\Models\Company;
use App\Support\DisplayDate;
use Filament\Actions\ExportBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;

/**
 * API log viewer with a filter on every column (PLAN §8.2 "API Logs") — shared by
 * Admin → API Logs and the Company page Usage tab. The portal has its own scoped copy.
 */
class ApiRequestLogsTable
{
    /** @param int|null $companyId portal: scope filter option lists to this company so no other customer data leaks */
    public static function configure(Table $table, bool $withCompany = true, bool $admin = true, ?int $companyId = null): Table
    {
        $distinct = fn (string $col) => fn () => ApiRequestLog::query()->when($companyId, fn ($qq) => $qq->where('company_id', $companyId))->whereNotNull($col)->distinct()->orderBy($col)->limit(200)->pluck($col, $col)->all();

        return Standard::table($table)
            ->columns(array_values(array_filter([
                TextColumn::make('created_at')->label('Time')->dateTime(DisplayDate::DATETIME_SECONDS)->dateTimeTooltip(DisplayDate::DATETIME_SECONDS)->sortable(),
                $withCompany ? TextColumn::make('company.company_name')->label('Company')->searchable()->placeholder('— (no key)') : null,
                TextColumn::make('method')->badge()->color('gray')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('endpoint')->searchable()->toggleable(),
                TextColumn::make('path')->limit(40)->tooltip(fn (ApiRequestLog $r) => $r->path)->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('status_code')->label('Status')->badge()->sortable()->description(fn (ApiRequestLog $r) => $r->error_code)
                    ->color(fn ($state) => $state >= 500 ? 'danger' : ($state >= 400 ? 'warning' : 'success')),
                TextColumn::make('error_code')->label('Error')->placeholder('—')->toggleable(isToggledHiddenByDefault: true), // also shown under the status
                TextColumn::make('response_time_ms')->label('ms')->numeric()->sortable(),
                TextColumn::make('rows_returned')->label('Rows')->numeric()->sortable()->visibleFrom('2xl'),
                // Network & location
                // (region, city, ISP, browser and OS: on desktop only from 1700 px up, so the table needs no sideways scroll;
                // phones / tablets still list them under the row)
                // (IP allowed, client tool and user agent: hidden on small laptops, 1024-1279 px)
                TextColumn::make('ip')->label('IP')->searchable()->sortable()->fontFamily('mono')->copyable()->visible($admin),
                IconColumn::make('ip_allowed')->extraHeaderAttributes(['class' => 'lg:max-xl:hidden'])->extraCellAttributes(['class' => 'lg:max-xl:hidden'])->label('IP allowed')->boolean()->sortable()->toggleable()->visible($admin),
                TextColumn::make('x_forwarded_for')->label('X-Forwarded-For')->fontFamily('mono')->placeholder('—')->limit(30)
                    ->tooltip(fn (ApiRequestLog $r) => $r->x_forwarded_for)->searchable()->toggleable(isToggledHiddenByDefault: true)->visible($admin),
                TextColumn::make('host')->placeholder('—')->sortable()->toggleable(isToggledHiddenByDefault: true)->visible($admin),
                TextColumn::make('country')->label('Country')->placeholder('—')->sortable()->toggleable()
                    ->formatStateUsing(fn ($state, ApiRequestLog $r) => $r->country_code ? "$state ({$r->country_code})" : $state)->visible($admin),
                TextColumn::make('region')->extraHeaderAttributes(['class' => 'lg:max-[1700px]:hidden'])->extraCellAttributes(['class' => 'lg:max-[1700px]:hidden'])->placeholder('—')->sortable()->toggleable()->visible($admin),
                TextColumn::make('city')->extraHeaderAttributes(['class' => 'lg:max-[1700px]:hidden'])->extraCellAttributes(['class' => 'lg:max-[1700px]:hidden'])->placeholder('—')->sortable()->toggleable()->visible($admin),
                TextColumn::make('isp')->extraHeaderAttributes(['class' => 'lg:max-[1700px]:hidden'])->extraCellAttributes(['class' => 'lg:max-[1700px]:hidden'])->label('ISP / ASN')->placeholder('—')->limit(30)->sortable()->toggleable()
                    ->tooltip(fn (ApiRequestLog $r) => $r->isp)
                    ->description(fn (ApiRequestLog $r) => $r->asn ? 'AS'.$r->asn : null)->visible($admin),

                // Client
                TextColumn::make('client_tool')->extraHeaderAttributes(['class' => 'lg:max-xl:hidden'])->extraCellAttributes(['class' => 'lg:max-xl:hidden'])->label('Client tool')->placeholder('—')->sortable()->toggleable()->visible($admin),
                TextColumn::make('browser')->extraHeaderAttributes(['class' => 'lg:max-[1700px]:hidden'])->extraCellAttributes(['class' => 'lg:max-[1700px]:hidden'])->placeholder('—')->sortable()->toggleable()
                    ->formatStateUsing(fn ($state, ApiRequestLog $r) => trim($state.' '.$r->browser_version))->visible($admin),
                TextColumn::make('os')->extraHeaderAttributes(['class' => 'lg:max-[1700px]:hidden'])->extraCellAttributes(['class' => 'lg:max-[1700px]:hidden'])->label('OS')->placeholder('—')->sortable()->toggleable()
                    ->formatStateUsing(fn ($state, ApiRequestLog $r) => trim($state.' '.$r->os_version))->visible($admin),
                TextColumn::make('device_type')->label('Device type')->placeholder('—')->sortable()->toggleable(isToggledHiddenByDefault: true)->visible($admin),
                IconColumn::make('is_bot')->label('Is bot')->boolean()->sortable()->toggleable(isToggledHiddenByDefault: true)->visible($admin),
                TextColumn::make('accept_language')->label('Accept-Language')->placeholder('—')->limit(25)
                    ->tooltip(fn (ApiRequestLog $r) => $r->accept_language)->toggleable(isToggledHiddenByDefault: true)->visible($admin),
                TextColumn::make('referer')->label('Referer')->placeholder('—')->limit(30)
                    ->tooltip(fn (ApiRequestLog $r) => $r->referer)->toggleable(isToggledHiddenByDefault: true)->visible($admin),
                TextColumn::make('origin')->label('Origin')->placeholder('—')->limit(30)->toggleable(isToggledHiddenByDefault: true)->visible($admin),
                TextColumn::make('user_agent')->extraHeaderAttributes(['class' => 'lg:max-xl:hidden'])->extraCellAttributes(['class' => 'lg:max-xl:hidden'])->label('User agent')->placeholder('Not sent')->limit(40)
                    ->tooltip(fn (ApiRequestLog $r) => $r->user_agent ?? 'The caller sent no User-Agent header.')->searchable()->toggleable()->visible($admin),
                TextColumn::make('api_key_prefix')->label('Key')->fontFamily('mono')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('request_id')->label('Request id')->fontFamily('mono')->searchable()->copyable()->toggleable(isToggledHiddenByDefault: true),
            ])))
            ->filters(array_values(array_filter([
                $withCompany ? SelectFilter::make('company_id')->label('Company')->options(fn () => Company::withTrashed()->orderBy('company_name')->pluck('company_name', 'id'))->searchable()->multiple() : null,
                Filter::make('time')->label('Date / time')->schema([DateTimePicker::make('from'), DateTimePicker::make('until')])->columns(2)
                    ->query(fn (Builder $query, array $data) => $query
                        ->when($data['from'] ?? null, fn ($query, $v) => $query->where('created_at', '>=', $v))
                        ->when($data['until'] ?? null, fn ($query, $v) => $query->where('created_at', '<=', $v)))
                    ->indicateUsing(fn (array $data) => ($data['from'] ?? null) || ($data['until'] ?? null) ? 'Time '.($data['from'] ?? '…').' → '.($data['until'] ?? '…') : null),
                SelectFilter::make('endpoint')->options($distinct('endpoint'))->multiple(),
                SelectFilter::make('method')->options(['GET' => 'GET', 'HEAD' => 'HEAD', 'POST' => 'POST', 'PUT' => 'PUT', 'DELETE' => 'DELETE']),
                SelectFilter::make('status_class')->label('Status class')->options(['2' => '2xx', '3' => '3xx', '4' => '4xx', '5' => '5xx'])
                    ->query(fn (Builder $query, array $data) => $data['value'] ? $query->whereBetween('status_code', [(int) $data['value'] * 100, (int) $data['value'] * 100 + 99]) : $query),
                SelectFilter::make('status_code')->label('Status code')->options($distinct('status_code'))->multiple(),
                SelectFilter::make('error_code')->label('Error code')->options($distinct('error_code'))->multiple(),
                ! $admin ? null : Filter::make('ip')->schema([TextInput::make('ip')->label('IP contains')])
                    ->query(fn (Builder $query, array $data) => $query->when($data['ip'] ?? null, fn ($query, $v) => $query->where('ip', 'like', "%$v%")))
                    ->indicateUsing(fn (array $data) => ($data['ip'] ?? null) ? 'IP ~ '.$data['ip'] : null),
                ! $admin ? null : SelectFilter::make('country_code')->label('Country')->options($distinct('country_code'))->multiple(),
                ! $admin ? null : SelectFilter::make('region')->options($distinct('region'))->multiple(),
                ! $admin ? null : SelectFilter::make('city')->options($distinct('city'))->multiple(),
                ! $admin ? null : SelectFilter::make('isp')->label('ISP')->options($distinct('isp'))->multiple()->searchable(),
                ! $admin ? null : TernaryFilter::make('user_agent')->label('User agent')->trueLabel('Sent')->falseLabel('Not sent')
                    ->queries(true: fn ($q) => $q->whereNotNull('user_agent'), false: fn ($q) => $q->whereNull('user_agent')),
                ! $admin ? null : SelectFilter::make('browser')->options($distinct('browser'))->multiple(),
                ! $admin ? null : SelectFilter::make('os')->label('OS')->options($distinct('os'))->multiple(),
                ! $admin ? null : SelectFilter::make('device_type')->label('Device type')->options($distinct('device_type'))->multiple(),
                ! $admin ? null : SelectFilter::make('client_tool')->label('Client tool')->options($distinct('client_tool'))->multiple(),
                ! $admin ? null : TernaryFilter::make('is_bot')->label('Bot'),
                ! $admin ? null : TernaryFilter::make('ip_allowed')->label('IP allowed')->trueLabel('Allowed')->falseLabel('Blocked'),
                self::range('response_time_ms', 'Response time (ms)'),
                self::range('rows_returned', 'Rows returned'),
            ])))
            ->filtersFormColumns(3)
            // DB-IP Lite licence (CC BY 4.0): credit where its location data is shown
            ->description(fn () => $admin && ApiRequestLogger::geoSource() === 'DB-IP'
                ? new HtmlString('<span class="text-xs">IP geolocation by <a href="https://db-ip.com" target="_blank" rel="noopener" class="underline">DB-IP</a></span>')
                : null)
            ->headerActions([Standard::export($admin ? ApiRequestLogExporter::class : ClientApiRequestLogExporter::class, $admin ? 'api_logs' : 'my_api_logs')])
            ->recordActions([ViewAction::make()->schema(fn () => ApiRequestLogResource::detail($admin))])
            ->toolbarActions([ExportBulkAction::make()->exporter($admin ? ApiRequestLogExporter::class : ClientApiRequestLogExporter::class)->label('Export selected')])
            ->defaultSort('created_at', 'desc');
    }

    public static function range(string $col, string $label): Filter
    {
        return Filter::make($col)->label($label)
            ->schema([TextInput::make('min')->numeric()->label("$label ≥"), TextInput::make('max')->numeric()->label("$label ≤")])
            ->columns(2)
            ->query(fn (Builder $query, array $data) => $query
                ->when(filled($data['min'] ?? null), fn ($query) => $query->where($col, '>=', (int) $data['min']))
                ->when(filled($data['max'] ?? null), fn ($query) => $query->where($col, '<=', (int) $data['max'])))
            ->indicateUsing(fn (array $data) => filled($data['min'] ?? null) || filled($data['max'] ?? null) ? "$label ".($data['min'] ?? '…').'–'.($data['max'] ?? '…') : null);
    }
}
