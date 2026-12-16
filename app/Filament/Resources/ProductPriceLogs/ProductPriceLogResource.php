<?php

namespace App\Filament\Resources\ProductPriceLogs;

use App\Filament\Resources\ProductPriceLogs\Pages\ListProductPriceLogs;
use App\Filament\Support\Standard;
use App\Models\ProductPriceLog;
use App\Support\AdminAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use UnitEnum;

/**
 * Price log (System): the history of each product's stock and prices. The feed build adds a row
 * (the values after the change) when a product's stock or a price changes, or the product is new
 * (App\Feed\FeedDatabaseSync). Read-only.
 */
class ProductPriceLogResource extends Resource
{
    protected static ?string $model = ProductPriceLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCurrencyDollar;

    protected static string|UnitEnum|null $navigationGroup = 'System';

    protected static ?string $navigationLabel = 'Price log';

    protected static ?string $modelLabel = 'price log entry';

    protected static ?string $pluralModelLabel = 'Price log';

    protected static ?string $slug = 'price-log';

    protected static ?int $navigationSort = 6; // after Feed Builds, before Settings

    /** Hidden until the database update has created the table. */
    public static function canViewAny(): bool
    {
        return AdminAccess::allows(static::class) && Schema::hasTable('product_price_log');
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
        $price = fn (string $column, string $label) => TextColumn::make($column)->label($label)
            ->numeric(decimalPlaces: 2)->alignEnd()->placeholder('—')->sortable();

        return Standard::table($table)
            ->defaultSort('id', 'desc')
            ->modifyQueryUsing(fn ($query) => $query->with('product:id,description'))
            ->columns([
                TextColumn::make('created_at')->label('Date')->dateTime()->sortable(),
                TextColumn::make('code')->label('Item code')->fontFamily('mono')->weight('bold')->searchable()->sortable(),
                TextColumn::make('product.description')->label('Description')->wrap()->placeholder('—')->searchable(),
                TextColumn::make('stock')->label('Stock')->numeric(decimalPlaces: 0)->alignEnd()->sortable()->weight('bold'),
                $price('wprice', 'WPRICE'),
                $price('sprice', 'SPRICE'),
                $price('sprice1', 'SPRICE1'),
                $price('cprice', 'CPRICE'),
                $price('cprice1', 'CPRICE1'),
            ])
            ->filters([Standard::dateRange('created_at', 'Date')])
            ->emptyStateHeading('No price log entries')
            ->emptyStateDescription('A row is added here when a feed build changes a product\'s stock or one of its prices.');
    }

    public static function getPages(): array
    {
        return ['index' => ListProductPriceLogs::route('/')];
    }
}
