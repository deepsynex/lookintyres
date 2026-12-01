<?php

namespace App\Portal\Resources\Orders;

use App\Filament\Resources\Orders\OrderResource as AdminOrders;
use App\Models\Order;
use App\Portal\Portal;
use App\Portal\Resources\Orders\Pages\ListOrders;
use App\Portal\Resources\Orders\Pages\ViewOrder;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Customer portal → Sales orders: the company's orders (every user of the company sees them, like
 * the shared cart). Read-only; admin comments appear only when marked "Visible to customer".
 */
class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $slug = 'orders';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingBag;

    protected static ?string $navigationLabel = 'Sales orders';

    protected static ?string $modelLabel = 'order';

    protected static ?string $recordTitleAttribute = 'order_number';

    protected static ?int $navigationSort = 2;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('customer_id', Portal::companyId())->with('placedBy');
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
        return (int) $record->customer_id === Portal::companyId();
    }

    public static function table(Table $table): Table
    {
        $headline = fn (array $values) => array_combine($values, array_map([Str::class, 'headline'], $values));

        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('order_number')->label('Order #')->searchable()->sortable()->weight('bold')->fontFamily('mono'),
                TextColumn::make('order_date')->label('Order date')->dateTime('M j, Y, g:i A')->sortable(),
                TextColumn::make('placedBy.name')->label('Placed by')->placeholder('—')->sortable(),
                TextColumn::make('items_count')->label('Items')->counts('items')->sortable()->alignEnd(),
                TextColumn::make('grand_total')->label('Grand total')->sortable()->alignEnd()->weight('medium')
                    ->formatStateUsing(fn ($state) => AdminOrders::money($state)),
                TextColumn::make('order_status')->label('Status')->badge()->sortable()
                    ->formatStateUsing(fn ($state) => Str::headline($state))->color(fn ($state) => AdminOrders::statusColor($state)),
                TextColumn::make('payment_status')->label('Payment')->badge()->sortable()
                    ->formatStateUsing(fn ($state) => Str::headline($state))->color(fn ($state) => AdminOrders::paymentColor($state)),
            ])
            ->filters([
                SelectFilter::make('order_status')->label('Status')->multiple()->options($headline(array_values(array_diff(Order::STATUSES, ['cart'])))),
                SelectFilter::make('payment_status')->label('Payment')->options($headline(Order::PAYMENT_STATUSES)),
            ])
            ->recordActions([ViewAction::make()->iconButton()])
            ->recordUrl(fn (Order $r) => self::getUrl('view', ['record' => $r]))
            ->emptyStateHeading('No orders yet')
            ->emptyStateDescription('Orders you place from your cart appear here.')
            ->emptyStateIcon('heroicon-o-shopping-bag')
            ->striped();
    }

    public static function infolist(Schema $schema): Schema
    {
        $row = fn (string $name, string $label) => TextEntry::make($name)->label($label)->inlineLabel();

        return $schema->columns(1)->components([
            Section::make('Order information')->schema([
                Grid::make(['default' => 1, 'lg' => 2])->schema([
                    Section::make(fn (Order $r) => 'Order # '.$r->order_number)->compact()->schema([
                        $row('order_date', 'Order date')->dateTime('M j, Y, g:i A'),
                        $row('order_status', 'Order status')->badge()->formatStateUsing(fn ($state) => Str::headline($state))->color(fn ($state) => AdminOrders::statusColor($state)),
                        $row('payment_status', 'Payment status')->badge()->formatStateUsing(fn ($state) => Str::headline($state))->color(fn ($state) => AdminOrders::paymentColor($state)),
                    ]),
                    Section::make('Placed by')->compact()->schema([
                        $row('placedBy.name', 'Name')->placeholder('—'),
                        $row('placedBy.email', 'Email')->placeholder('—'),
                        $row('customer_notes', 'Your notes')->placeholder('—'),
                    ]),
                ]),
            ]),

            AdminOrders::itemsSection(),

            Section::make('Order total')->schema([
                Grid::make(['default' => 1, 'lg' => 2])->schema([
                    Section::make('Updates')->compact()->schema([
                        TextEntry::make('updates')->hiddenLabel()->html()
                            ->state(fn (Order $r) => AdminOrders::historyHtml($r, forCustomer: true)),
                    ]),
                    Section::make('Order totals')->compact()->schema(AdminOrders::totalsEntries()),
                ]),
            ]),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrders::route('/'),
            'view' => ViewOrder::route('/{record}'),
        ];
    }
}
