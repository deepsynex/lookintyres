<?php

namespace App\Filament\Resources\Companies\RelationManagers;

use App\Filament\Resources\ApiRequestLogs\Tables\ApiRequestLogsTable;
use App\Support\AdminAccess;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

/** Company page → Usage tab: this company's API calls (read-only). */
class RequestLogsRelationManager extends RelationManager
{
    /** Only for admin users with "API access & API calls" ticked (System → Admin users). */
    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        return AdminAccess::can('company_api');
    }

    protected static ?bool $isLazyLoaded = false; // load with the page, no placeholder

    protected static string $relationship = 'requestLogs';

    protected static ?string $title = 'API usage';

    public function isReadOnly(): bool
    {
        return true;
    }

    public function table(Table $table): Table
    {
        return ApiRequestLogsTable::configure($table, withCompany: false);
    }
}
