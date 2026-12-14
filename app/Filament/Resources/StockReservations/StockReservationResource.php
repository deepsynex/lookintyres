<?php

namespace App\Filament\Resources\StockReservations;

use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\StockReservations\Pages\ListStockReservations;
use App\Filament\Support\Standard;
use App\Models\Location;
use App\Models\Order;
use App\Models\StockReservation;
use App\Support\AdminAccess;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use UnitEnum;

/**
 * Stock reservations: the stock each order holds, per item and store. "Held" while the order is
 * pending / confirmed / processing; "Released" when it is completed or cancelled. Read-only: the
 * rows follow the orders (App\Support\ReservedStock).
 */
class StockReservationResource extends Resource
{
    protected static ?string $model = StockReservation::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLockClosed;

    protected static string|UnitEnum|null $navigationGroup = 'Customers';

    protected static ?string $navigationLabel = 'Stock reservations';

    protected static ?int $navigationSort = 3;

    /** Hidden until the database update has created the table. */
    public static function canViewAny(): bool
    {
        return AdminAccess::allows(static::class) && Schema::hasTable('stock_reservations'); // role section (System → Roles)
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

    public static function getNavigationBadge(): ?string
    {
        return static::canViewAny() ? (string) StockReservation::query()->where('status', StockReservation::HELD)->count() ?: null : null;
    }

    public static function table(Table $table): Table
    {
        return Standard::table($table)
            ->defaultSort('id', 'desc')
            ->modifyQueryUsing(fn ($query) => $query->with(['order', 'item']))
            ->columns([
                TextColumn::make('order.order_number')->label('Order')->fontFamily('mono')->weight('bold')->searchable()
                    ->url(fn (StockReservation $r) => $r->order ? OrderResource::getUrl('view', ['record' => $r->order]) : null),
                TextColumn::make('order.order_status')->label('Order status')->badge()
                    ->formatStateUsing(fn ($state) => Str::headline((string) $state))->color(fn ($state) => OrderResource::statusColor((string) $state)),
                TextColumn::make('product_code')->label('Item code')->fontFamily('mono')->searchable()->sortable(),
                TextColumn::make('item.product_name')->label('Description')->wrap()->searchable(),
                TextColumn::make('location')->label('Store')->sortable()
                    ->formatStateUsing(fn ($state) => Location::label((string) $state)),
                TextColumn::make('quantity')->label('Qty')->numeric(decimalPlaces: 0)->alignEnd()->sortable()->weight('bold'),
                TextColumn::make('status')->label('Status')->badge()->sortable()
                    ->formatStateUsing(fn ($state) => $state === StockReservation::HELD ? 'Hold' : Str::headline((string) $state))
                    ->color(fn ($state) => $state === StockReservation::HELD ? 'warning' : 'gray'),
                TextColumn::make('release_reason')->extraHeaderAttributes(['class' => 'lg:max-xl:hidden'])->extraCellAttributes(['class' => 'lg:max-xl:hidden']) /* hidden on small laptops (1024-1279 px): no sideways scroll */->label('Released because')->placeholder('—')
                    ->formatStateUsing(fn ($state) => Str::ucfirst((string) $state)),
                TextColumn::make('created_at')->label('Hold since')->dateTime()->sortable(),
                TextColumn::make('released_at')->label('Released at')->dateTime()->placeholder('—')->sortable(),
                ...Standard::actorColumns(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')
                    ->options([StockReservation::HELD => 'Hold', StockReservation::RELEASED => 'Released'])->default(StockReservation::HELD),
                SelectFilter::make('location')->label('Store')->multiple()
                    ->options(fn () => StockReservation::query()->distinct()->orderBy('location')->pluck('location')
                        ->mapWithKeys(fn ($c) => [$c => Location::label((string) $c)])->all()),
                SelectFilter::make('order_status')->label('Order status')
                    ->options(array_combine(Order::STATUSES, array_map([Str::class, 'headline'], Order::STATUSES)))
                    ->query(fn ($query, array $data) => $query->when($data['value'] ?? null, fn ($q, $v) => $q->whereHas('order', fn ($o) => $o->where('order_status', $v)))),
            ])
            ->emptyStateHeading('No stock reservations')
            ->emptyStateDescription('Orders placed in the customer portal hold their stock here until they are completed or cancelled.');
    }

    public static function getPages(): array
    {
        return ['index' => ListStockReservations::route('/')];
    }
}
