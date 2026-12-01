<?php

namespace App\Filament\Resources\Companies\RelationManagers;

use App\Filament\Resources\ApiRequestLogs\Tables\ApiRequestLogsTable;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;

/** Company page → Usage tab: this company's API calls (read-only). */
class RequestLogsRelationManager extends RelationManager
{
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
