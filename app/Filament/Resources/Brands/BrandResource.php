<?php

namespace App\Filament\Resources\Brands;

use App\Filament\Resources\Brands\Pages\ManageBrands;
use App\Filament\Support\EnableSwitch;
use App\Filament\Support\Standard;
use App\Models\Brand;
use App\Support\AdminAccess;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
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
 * Brands: feed brand code (ITBRND, e.g. "BR") → full name ("BRIDGESTONE"), shown in the Shop's
 * Brand column and Brand filter. Add, edit and delete here; a code not in the list shows as the code.
 */
class BrandResource extends Resource
{
    protected static ?string $model = Brand::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'name';

    /** Hidden until the database update has created the table. */
    public static function canViewAny(): bool
    {
        return AdminAccess::allows(static::class) && DbSchema::hasTable('brands'); // role section (System → Roles)
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            TextInput::make('code')->label('Brand code (ITBRND)')->required()->maxLength(20)
                ->unique(ignoreRecord: true)
                ->helperText('Exactly as in the product file, e.g. BR.')
                ->dehydrateStateUsing(fn (?string $state) => $state === null ? null : mb_strtoupper(trim($state))),
            TextInput::make('name')->label('Full name')->required()->maxLength(100)
                ->helperText('Shown to customers in the Shop, e.g. BRIDGESTONE.')
                ->dehydrateStateUsing(fn (?string $state) => $state === null ? null : trim($state)),
            EnableSwitch::field("this brand's products are"),
        ]);
    }

    public static function table(Table $table): Table
    {
        return Standard::table($table)
            ->defaultSort('code')
            ->columns([
                TextColumn::make('code')->label('Code')->fontFamily('mono')->searchable()->sortable(),
                TextColumn::make('name')->label('Full name')->searchable()->sortable(),
                EnableSwitch::column(),
                TextColumn::make('updated_at')->label('Updated')->dateTime()->sortable()->toggleable(),
                ...Standard::actorColumns(),
            ])
            ->recordActions([
                EditAction::make()->iconButton()->tooltip('Edit'),
                DeleteAction::make()->iconButton()->tooltip('Delete')
                    ->modalDescription('Products with this code will show the code instead of a brand name.'),
            ])
            ->filters([EnableSwitch::filter()])
            ->toolbarActions([BulkActionGroup::make([...EnableSwitch::bulkActions(), DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageBrands::route('/')];
    }
}
