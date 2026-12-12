<?php

namespace App\Portal\Resources\UsageLogs;

use App\Filament\Resources\ApiRequestLogs\Tables\ApiRequestLogsTable;
use App\Models\ApiRequestLog;
use App\Portal\Portal;
use App\Portal\Resources\UsageLogs\Pages\ListUsageLogs;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

/** API Usage / Logs (PLAN §8.4): the company's own calls only — forced by company_id. */
class UsageLogResource extends Resource
{
    protected static ?string $model = ApiRequestLog::class;

    protected static ?string $slug = 'usage';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static ?string $navigationLabel = 'API usage & logs';

    protected static string|UnitEnum|null $navigationGroup = 'API'; // one "API" dropdown in the header bar

    protected static ?string $modelLabel = 'API call';

    protected static ?int $navigationSort = 7;

    /** Only for companies with API access (admin → company → API access). */
    public static function canAccess(): bool
    {
        return Portal::apiEnabled();
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('company_id', Portal::companyId());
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

    public static function canView(Model $record): bool
    {
        return (int) $record->company_id === Portal::companyId();
    }

    public static function table(Table $table): Table
    {
        return ApiRequestLogsTable::configure($table, withCompany: false, admin: false, companyId: Portal::companyId());
    }

    public static function getPages(): array
    {
        return ['index' => ListUsageLogs::route('/')];
    }
}
