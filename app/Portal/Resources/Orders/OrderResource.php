<?php

namespace App\Portal\Resources\Orders;

use App\Filament\Resources\Orders\OrderResource as AdminOrders;
use App\Models\Order;
use App\Portal\Portal;
use App\Portal\Resources\Orders\Pages\ListOrders;
use App\Portal\Resources\Orders\Pages\ViewOrder;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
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
            // Order No, Order Date, Location, Total (AED), Status, Action (the eye opens the order)
            ->columns([
                TextColumn::make('order_number')->label('Order No')->sortable()->weight('bold')->fontFamily('mono'),
                TextColumn::make('order_date')->label('Order Date')->dateTime()->sortable(),
                TextColumn::make('shipping_city')->label('Location')->placeholder('—')->sortable(),
                TextColumn::make('grand_total')->label('Total ('.config('api.currency', 'AED').')')->sortable()->weight('medium')
                    ->formatStateUsing(fn ($state) => number_format((float) $state, 2)),
                TextColumn::make('order_status')->label('Status')->badge()->sortable()
                    ->formatStateUsing(fn ($state) => Str::headline($state))->color(fn ($state) => AdminOrders::statusColor($state)),
            ])
            ->recordActionsColumnLabel('Action')
            // one bar above the table: invoice (order) number, Location (delivery city), Status
            ->filters([
                Filter::make('invoice')->label('Invoice')->columnSpan(['default' => 1, 'sm' => 2])
                    ->schema([
                        TextInput::make('invoice')->hiddenLabel()->placeholder('Enter Invoice Number')
                            ->prefixIcon('heroicon-m-magnifying-glass')->prefixIconColor('primary')
                            ->maxLength(50)->live(onBlur: true)
                            ->extraInputAttributes(['x-on:keydown.enter.prevent' => '$el.blur()']), // Enter applies it too
                    ])
                    ->query(fn (Builder $query, array $data) => $query->when(trim((string) ($data['invoice'] ?? '')), fn (Builder $q, string $v) => $q->where('order_number', 'like', '%'.addcslashes($v, '%_\\').'%')))
                    ->indicateUsing(fn (array $data) => filled($data['invoice'] ?? null) ? 'Invoice: '.$data['invoice'] : null),
                SelectFilter::make('shipping_city')->label('Location')->placeholder('Location')->native(false)
                    ->options(fn () => Order::query()->where('customer_id', Portal::companyId())->whereNotNull('shipping_city')->where('shipping_city', '!=', '')
                        ->distinct()->orderBy('shipping_city')->pluck('shipping_city', 'shipping_city')->all())
                    ->modifyFormFieldUsing(fn ($field) => $field->hiddenLabel()->dynamicOptions(false)),
                SelectFilter::make('order_status')->label('Status')->placeholder('Status')->native(false)
                    ->options($headline(array_values(array_diff(Order::STATUSES, ['cart']))))
                    ->modifyFormFieldUsing(fn ($field) => $field->hiddenLabel()->dynamicOptions(false)),
            ])
            ->filtersLayout(FiltersLayout::AboveContentCollapsible) // phones: a Filters button; tablet / desktop: always open
            ->filtersFormColumns(['default' => 1, 'sm' => 2, 'xl' => 6])
            ->deferFilters(false)
            ->recordActions([ViewAction::make()->iconButton()->tooltip('View order'), self::cancelAction()->iconButton()->tooltip('Cancel order')])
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
            Section::make('Order information')->contained(false)->schema([ // no outer card: the heading sits on the page
                Grid::make(['default' => 1, 'lg' => 2])->schema([
                    Section::make(fn (Order $r) => 'Order # '.$r->order_number)->compact()->schema([
                        $row('order_date', 'Order date')->dateTime(),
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

            AdminOrders::itemsSection(forCustomer: true), // with the store each item comes from

            Section::make('Order total')->contained(false)->schema([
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

    /** Reasons offered when the customer cancels; "Other" asks for their own words. */
    public const CANCEL_REASONS = [
        'Ordered by mistake',
        'Wrong item or size',
        'Wrong quantity',
        'Found a better price',
        'Delivery takes too long',
        'No longer needed',
        'Other',
    ];

    /**
     * "Cancel order" (order page and the list): only while the order is still pending, i.e. before
     * Klever confirms it. Asks for the reason, which goes into the order's comments history (the
     * admin sees it on the order page; the customer sees it under Updates). The stock the order
     * held is free again at once (App\Support\ReservedStock).
     */
    public static function cancelAction(): Action
    {
        return Action::make('cancelOrder')->label('Cancel order')->icon('heroicon-o-x-circle')->color('danger')
            ->visible(fn (Order $record) => $record->order_status === 'pending' && self::canView($record))
            ->modalIcon('heroicon-o-x-circle')->modalIconColor('danger')
            ->modalHeading(fn (Order $record) => 'Cancel order # '.$record->order_number.'?')
            ->modalDescription('Please tell us why. Once cancelled, the order cannot be reopened; place a new order if you need the items again.')
            ->modalSubmitActionLabel('Yes, cancel the order')->modalCancelActionLabel('Keep the order')
            ->schema([
                Select::make('reason')->label('Reason')->required()->native(false)->live()
                    ->options(array_combine(self::CANCEL_REASONS, self::CANCEL_REASONS)),
                Textarea::make('details')->label(fn ($get) => $get('reason') === 'Other' ? 'Please explain' : 'More details (optional)')
                    ->rows(3)->maxLength(500)->required(fn ($get) => $get('reason') === 'Other'),
            ])
            ->action(function (Order $record, array $data) {
                $record->refresh();
                if ($record->order_status !== 'pending' || ! self::canView($record)) {
                    Notification::make()->warning()->title('This order can no longer be cancelled')
                        ->body('It is already '.Str::headline($record->order_status).'. Please contact us.')->send();

                    return;
                }
                $reason = trim((string) $data['reason']).(filled($data['details'] ?? null) ? ': '.trim((string) $data['details']) : '');
                $record->update(['order_status' => 'cancelled']);
                activity('orders')->performedOn($record)->causedBy(Portal::user())->event('cancelled')
                    ->withProperties(['status' => 'cancelled', 'reason' => $reason, 'visible_to_customer' => true, 'by_customer' => true])
                    ->log('Cancelled by the customer. Reason: '.$reason);
                \App\Mail\OrderCancelledMail::dispatchFor($record, $reason, Portal::user()); // the admins hear about it by email

                Notification::make()->success()->title('Order # '.$record->order_number.' cancelled')->send();
            });
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrders::route('/'),
            'view' => ViewOrder::route('/{record}'),
        ];
    }
}
