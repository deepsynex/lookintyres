<?php

namespace App\Filament\Resources\ApiRequestLogs;

use App\Filament\Resources\ApiRequestLogs\Pages\ListApiRequestLogs;
use App\Filament\Resources\ApiRequestLogs\Tables\ApiRequestLogsTable;
use App\Models\ApiRequestLog;
use App\Support\AdminAccess;
use App\Support\DisplayDate;
use BackedEnum;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Number;
use UnitEnum;

/** Read-only API log viewer with full-request detail (PLAN §7, §8.3). Logs are kept forever. */
class ApiRequestLogResource extends Resource
{
    protected static ?string $model = ApiRequestLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentMagnifyingGlass;

    protected static string|UnitEnum|null $navigationGroup = 'System';

    protected static ?string $navigationLabel = 'API logs';

    protected static ?int $navigationSort = 4; // after Activity log

    /** Only for admin users whose role has this section (System → Roles); the Super Admin sees all. */
    public static function canViewAny(): bool
    {
        return AdminAccess::allows(static::class) && parent::canViewAny();
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return ApiRequestLogsTable::configure($table);
    }

    /** Full-request detail view. */
    /** @param  bool  $admin  false = customer portal: no Network & location / Client sections */
    public static function detail(bool $admin = true): array
    {
        $json = fn ($state) => is_array($state) ? json_encode($state, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : $state;

        return [
            Section::make('Request')->columns(3)->schema([
                TextEntry::make('created_at')->label('Time')->dateTime(DisplayDate::DATETIME_SECONDS),
                TextEntry::make('request_id')->copyable()->fontFamily('mono'),
                TextEntry::make('company.company_name')->label('Company')->placeholder('—'),
                TextEntry::make('method'),
                TextEntry::make('endpoint'),
                TextEntry::make('path')->columnSpan(1),
                KeyValueEntry::make('query_params')->label('Query')->columnSpanFull()->placeholder('—'),
                TextEntry::make('filters_used')->label('Filters')->formatStateUsing($json)->columnSpanFull()->fontFamily('mono')->placeholder('—'),
                TextEntry::make('fields_returned')->label('Fields returned')->badge()->columnSpanFull()->placeholder('—'),
            ]),
            Section::make('Result')->columns(4)->schema([
                TextEntry::make('status_code')->badge(),
                TextEntry::make('error_code')->placeholder('—'),
                TextEntry::make('response_time_ms')->suffix(' ms'),
                TextEntry::make('rows_returned'),
                TextEntry::make('response_bytes')->formatStateUsing(fn ($state) => Number::fileSize((int) $state)),
                TextEntry::make('snapshot_hash')->label('Snapshot')->fontFamily('mono')->placeholder('—'),
                TextEntry::make('api_key_prefix')->label('Key prefix')->fontFamily('mono')->placeholder('—'),
            ]),
            Section::make('Network & location')->columns(4)->visible($admin)->schema([
                TextEntry::make('ip')->fontFamily('mono'),
                IconEntry::make('ip_allowed')->boolean(),
                TextEntry::make('x_forwarded_for')->placeholder('—'),
                TextEntry::make('host'),
                TextEntry::make('country')->placeholder('—')->state(fn (ApiRequestLog $record) => trim($record->country_code.' '.$record->country) ?: null),
                TextEntry::make('region')->placeholder('—'),
                TextEntry::make('city')->placeholder('—'),
                TextEntry::make('isp')->label('ISP / ASN')->placeholder('—')->state(fn (ApiRequestLog $record) => trim($record->isp.($record->asn ? ' (AS'.$record->asn.')' : '')) ?: null),
            ]),
            Section::make('Client')->columns(4)->visible($admin)->schema([
                TextEntry::make('client_tool')->placeholder('—'),
                TextEntry::make('browser')->placeholder('—')->state(fn (ApiRequestLog $record) => trim($record->browser.' '.$record->browser_version) ?: null),
                TextEntry::make('os')->label('OS')->placeholder('—')->state(fn (ApiRequestLog $record) => trim($record->os.' '.$record->os_version) ?: null),
                TextEntry::make('device_type')->placeholder('—'),
                IconEntry::make('is_bot')->boolean(),
                TextEntry::make('accept_language')->placeholder('—'),
                TextEntry::make('referer')->placeholder('—'),
                TextEntry::make('origin')->placeholder('—'),
                TextEntry::make('user_agent')->columnSpanFull()->fontFamily('mono')->placeholder('—'),
            ]),
        ];
    }

    public static function getPages(): array
    {
        return ['index' => ListApiRequestLogs::route('/')];
    }
}
