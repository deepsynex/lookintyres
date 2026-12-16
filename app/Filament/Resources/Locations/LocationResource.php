<?php

namespace App\Filament\Resources\Locations;

use App\Filament\Resources\Locations\Pages\ManageLocations;
use App\Filament\Support\EnableSwitch;
use App\Filament\Support\Standard;
use App\Models\Location;
use App\Support\AdminAccess;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Schema as DbSchema;
use UnitEnum;

/**
 * Stores: stock location code from the feed (STKLOC, e.g. "001") and the store's name. Codes in the
 * stock file are added by the feed copy; set the names here. stocks.location_id links each stock row.
 */
class LocationResource extends Resource
{
    protected static ?string $model = Location::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingStorefront;

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Locations';

    protected static ?int $navigationSort = 5;

    protected static ?string $recordTitleAttribute = 'name';

    /** Hidden until the database update has created the table. */
    public static function canViewAny(): bool
    {
        return AdminAccess::allows(static::class) && DbSchema::hasTable('locations'); // role section (System → Roles)
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            TextInput::make('code')->label('Location code (STKLOC)')->required()->maxLength(20)
                ->unique(ignoreRecord: true)
                ->disabledOn('edit') // must match the stock file; stock rows are linked by it
                ->helperText('Exactly as in the stock file, e.g. 001.')
                ->dehydrateStateUsing(fn (?string $state) => $state === null ? null : trim($state)),
            TextInput::make('name')->label('Store name')->required()->maxLength(100)
                ->dehydrateStateUsing(fn (?string $state) => $state === null ? null : trim($state)),
            EnableSwitch::field("this store's stock is"),
        ]);
    }

    public static function table(Table $table): Table
    {
        return Standard::table($table)
            ->defaultSort('code')
            ->modifyQueryUsing(fn ($query) => $query->withCount('stocks')->withSum('stocks', 'quantity'))
            ->columns([
                TextColumn::make('code')->label('Code')->fontFamily('mono')->searchable()->sortable(),
                TextColumn::make('name')->label('Store name')->searchable()->sortable()
                    ->placeholder('No name yet')->color(fn ($state) => $state ? null : 'warning'),
                EnableSwitch::column(),
                TextColumn::make('stocks_count')->label('Stock rows')->numeric()->sortable(),
                TextColumn::make('stocks_sum_quantity')->label('Total stock')->numeric(decimalPlaces: 0)->sortable()->placeholder('0'),
                TextColumn::make('updated_at')->label('Updated')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
                ...Standard::actorColumns(),
            ])
            ->filters([EnableSwitch::filter()])
            ->toolbarActions([BulkActionGroup::make(EnableSwitch::bulkActions())])
            ->recordActions([
                EditAction::make()->iconButton()->tooltip('Edit'),
                DeleteAction::make()->iconButton()->tooltip('Delete')
                    ->modalDescription('Its stock rows are unlinked. If the code is still in the stock file, the next feed build adds it again without a name.'),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageLocations::route('/')];
    }
}
