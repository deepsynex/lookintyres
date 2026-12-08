<?php

namespace App\Filament\Resources\Activities;

use App\Filament\Exports\ActivityExporter;
use App\Filament\Resources\Activities\Pages\ListActivities;
use App\Filament\Support\Standard;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Models\User;
use App\Support\AdminAccess;
use App\Support\DisplayDate;
use BackedEnum;
use Filament\Actions\ExportBulkAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Models\Activity;
use UnitEnum;

/** Read-only change history (PLAN §8.2 "Activity Log"): who changed what, exports, key/IP actions. */
class ActivityResource extends Resource
{
    protected static ?string $model = Activity::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static string|UnitEnum|null $navigationGroup = 'System';

    protected static ?string $navigationLabel = 'Activity log';

    protected static ?int $navigationSort = 3;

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
        $json = fn ($state) => is_array($state) ? json_encode($state, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) : $state;

        return Standard::table($table)
            ->modifyQueryUsing(fn (Builder $query) => $query->with('causer'))
            ->columns([
                TextColumn::make('created_at')->label('Time')->dateTime(DisplayDate::DATETIME_SECONDS)->dateTimeTooltip(DisplayDate::DATETIME_SECONDS)->sortable(),
                TextColumn::make('causer.name')->label('User')->placeholder('System')
                    ->description(fn (Activity $r) => $r->causer_type ? class_basename($r->causer_type) : null)
                    // polymorphic causer (admin or portal user): sort by whichever name applies
                    ->sortable(query: fn (Builder $query, string $direction) => $query->orderByRaw(
                        '(CASE WHEN activity_log.causer_type = ? THEN (SELECT name FROM users WHERE users.id = activity_log.causer_id)'
                        .' WHEN activity_log.causer_type = ? THEN (SELECT name FROM company_users WHERE company_users.id = activity_log.causer_id) END) '
                        .($direction === 'desc' ? 'desc' : 'asc'),
                        [User::class, CompanyUser::class],
                    )),
                TextColumn::make('log_name')->label('Module')->badge()->color('gray'),
                TextColumn::make('event')->label('Action')->badge()->color(fn ($state) => match ($state) {
                    'created' => 'success', 'deleted' => 'danger', 'restored' => 'info', 'exported', 'imported' => 'warning', default => 'gray',
                }),
                TextColumn::make('description')->searchable()->limit(60),
                TextColumn::make('subject_id')->visibleFrom('2xl')->label('Record')->formatStateUsing(fn ($state, Activity $r) => $r->subject_type ? class_basename($r->subject_type).' #'.$state : null)->placeholder('—'),
            ])
            ->filters([
                SelectFilter::make('causer_id')->label('User')->options(fn () => User::query()->pluck('name', 'id'))->searchable()
                    ->query(fn (Builder $query, array $data) => $data['value'] ? $query->where('causer_type', User::class)->where('causer_id', $data['value']) : $query),
                SelectFilter::make('log_name')->label('Module')->options(fn () => Activity::query()->distinct()->whereNotNull('log_name')->pluck('log_name', 'log_name'))->multiple(),
                SelectFilter::make('event')->label('Action')->options([
                    'created' => 'Created', 'updated' => 'Updated', 'deleted' => 'Deleted', 'restored' => 'Restored',
                    'exported' => 'Exported', 'imported' => 'Imported', 'api_key_regenerated' => 'Key regenerated',
                    'api_key_viewed' => 'Key viewed', 'ip_whitelist_changed' => 'IP list changed', 'impersonated' => 'Login as',
                    'portal_login' => 'Portal login',
                ])->multiple(),
                SelectFilter::make('company')->label('Company')->options(fn () => Company::withTrashed()->pluck('company_name', 'id'))->searchable()
                    ->query(fn (Builder $query, array $data) => $data['value'] ? $query->where(fn ($query) => $query
                        ->where(fn ($query) => $query->where('subject_type', Company::class)->where('subject_id', $data['value']))
                        ->orWhere('properties->company_id', (int) $data['value'])) : $query),
                Standard::dateRange('created_at', 'Date'),
            ])
            ->headerActions([Standard::export(ActivityExporter::class, 'activity_log')])
            ->recordActions([ViewAction::make()->schema([
                TextEntry::make('description'),
                TextEntry::make('causer.name')->label('User')->placeholder('System'),
                TextEntry::make('created_at')->dateTime(DisplayDate::DATETIME_SECONDS),
                TextEntry::make('attribute_changes')->label('Changes')->formatStateUsing($json)->fontFamily('mono')->placeholder('—')->columnSpanFull(),
                TextEntry::make('properties')->formatStateUsing($json)->fontFamily('mono')->placeholder('—')->columnSpanFull(),
            ])])
            ->toolbarActions([ExportBulkAction::make()->exporter(ActivityExporter::class)->label('Export selected')])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => ListActivities::route('/')];
    }
}
