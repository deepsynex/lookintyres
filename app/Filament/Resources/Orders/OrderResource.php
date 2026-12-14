<?php

namespace App\Filament\Resources\Orders;

use App\Filament\Resources\Companies\CompanyResource;
use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Filament\Resources\Orders\Pages\ViewOrder;
use App\Filament\Support\Standard;
use App\Models\CompanyUser;
use App\Models\Location;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\StockReservation;
use App\Portal\Pages\ProductBrowser;
use App\Support\AdminAccess;
use App\Support\DisplayDate;
use App\Support\ReservedStock;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\RepeatableEntry\TableColumn;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Livewire;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\Activitylog\Models\Activity;
use UnitEnum;

/**
 * Admin → Customers → Orders: orders placed in the customer portal, who placed them and what they
 * ordered. Read-only except the status / comment update on the order page. The delivery address,
 * delivery and payment / shipping details are deliberately not shown.
 */
class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingBag;

    protected static string|UnitEnum|null $navigationGroup = 'Customers';

    protected static ?string $navigationLabel = 'Orders';

    protected static ?string $recordTitleAttribute = 'order_number';

    protected static ?int $navigationSort = 2;

    /** Only for admin users whose role has this section (System → Roles); the Super Admin sees all. */
    public static function canViewAny(): bool
    {
        return AdminAccess::allows(static::class) && parent::canViewAny();
    }

    public static function canCreate(): bool
    {
        return false; // orders come from the customer portal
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
        $n = Order::query()->where('order_status', 'pending')->count();

        return $n > 0 ? (string) $n : null;
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Pending orders';
    }

    public static function statusColor(?string $status): string
    {
        return match ($status) {
            'pending' => 'warning',
            'confirmed', 'processing' => 'info',
            'completed' => 'success',
            'cancelled' => 'danger',
            default => 'gray',
        };
    }

    public static function paymentColor(?string $status): string
    {
        return match ($status) {
            'paid' => 'success',
            'refunded' => 'danger',
            'pending' => 'warning',
            default => 'gray',
        };
    }

    public static function money(mixed $amount): string
    {
        return config('api.currency', 'AED').' '.number_format((float) $amount, 2);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['company', 'placedBy']);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('order_number')->label('Order #')->searchable()->sortable()->weight('bold')->fontFamily('mono')->copyable(),
                TextColumn::make('order_date')->label('Order date')->dateTime()->sortable(),
                TextColumn::make('company.company_name')->label('Company')->searchable()->sortable()
                    ->url(fn (Order $r) => $r->company ? CompanyResource::getUrl('view', ['record' => $r->company]) : null),
                TextColumn::make('placedBy.name')->label('Placed by')->searchable()->sortable()->placeholder('—')
                    ->description(fn (Order $r) => $r->placedBy?->email),
                TextColumn::make('items_count')->label('Items')->counts('items')->sortable()->alignEnd(),
                TextColumn::make('grand_total')->label('Grand total')->sortable()->alignEnd()->weight('medium')
                    ->formatStateUsing(fn ($state) => self::money($state)),
                TextColumn::make('order_status')->label('Status')->badge()->sortable()
                    ->formatStateUsing(fn ($state) => Str::headline($state))->color(fn ($state) => self::statusColor($state)),
                TextColumn::make('payment_status')->label('Payment')->badge()->sortable()->toggleable()
                    ->formatStateUsing(fn ($state) => Str::headline($state))->color(fn ($state) => self::paymentColor($state)),
                ...Standard::actorColumns(),
            ])
            ->filters([
                SelectFilter::make('order_status')->label('Status')->multiple()
                    ->options(array_combine(Order::STATUSES, array_map([Str::class, 'headline'], Order::STATUSES))),
                SelectFilter::make('payment_status')->label('Payment')
                    ->options(array_combine(Order::PAYMENT_STATUSES, array_map([Str::class, 'headline'], Order::PAYMENT_STATUSES))),
                SelectFilter::make('customer_id')->label('Company')->relationship('company', 'company_name')->searchable()->preload(),
                Filter::make('order_date')->schema([DatePicker::make('from'), DatePicker::make('until')])->columns(2)
                    ->query(fn (Builder $q, array $data) => $q
                        ->when($data['from'] ?? null, fn ($q, $d) => $q->whereDate('order_date', '>=', $d))
                        ->when($data['until'] ?? null, fn ($q, $d) => $q->whereDate('order_date', '<=', $d)))
                    ->indicateUsing(fn (array $data) => ($data['from'] ?? null) || ($data['until'] ?? null) ? 'Order date '.($data['from'] ?? '…').' – '.($data['until'] ?? '…') : null),
            ])
            ->recordActions([ViewAction::make()->iconButton()])
            ->recordUrl(fn (Order $r) => self::getUrl('view', ['record' => $r]))
            ->striped();
    }

    public static function infolist(Schema $schema): Schema
    {
        $row = fn (string $name, string $label) => TextEntry::make($name)->label($label)->inlineLabel();

        return $schema->columns(1)->components([
            Section::make('Order & account information')->contained(false)->schema([
                Grid::make(['default' => 1, 'lg' => 2])->schema([
                    Section::make(fn (Order $r) => 'Order # '.$r->order_number)->key('orderInfo')->compact()->dense()
                        ->headerActions([self::editOrderInfoAction()])->schema([
                            $row('order_date', 'Order date')->dateTime(DisplayDate::DATETIME_SECONDS),
                            $row('order_status', 'Order status')->badge()->formatStateUsing(fn ($state) => Str::headline($state))->color(fn ($state) => self::statusColor($state)),
                            $row('payment_status', 'Payment status')->badge()->formatStateUsing(fn ($state) => Str::headline($state))->color(fn ($state) => self::paymentColor($state)),
                            $row('placed_from', 'Placed from')->state('Customer portal'),
                            $row('currency', 'Currency'),
                            $row('customer_notes', 'Customer notes')->placeholder('—'),
                            $row('internal_notes', 'Internal notes')->placeholder('—')->helperText('Only admins see this.'),
                        ]),
                    Section::make('Account information')->compact()->dense()->schema([
                        $row('placedBy.name', 'Customer name')->placeholder('—'),
                        $row('placedBy.email', 'Email')->placeholder('—')->copyable()
                            ->url(fn (Order $r) => $r->placedBy ? 'mailto:'.$r->placedBy->email : null),
                        $row('placedBy.phone', 'Phone')->placeholder('—'),
                        $row('placedBy.role', 'Role')->placeholder('—')->formatStateUsing(fn ($state) => Str::headline($state)),
                        $row('company.company_name', 'Company')->color('primary')
                            ->url(fn (Order $r) => $r->company ? CompanyResource::getUrl('view', ['record' => $r->company]) : null),
                        $row('company.company_code', 'Company code')->placeholder('—'),
                    ]),
                ]),
            ]),

            self::itemsSection(),

            Section::make('Order total')->contained(false)->schema([
                Grid::make(['default' => 1, 'lg' => 2])->schema([
                    Section::make('Notes for this order')->compact()->schema([
                        Livewire::make(OrderNotes::class, fn (Order $r) => ['order' => $r])->key('order-notes'),
                    ]),
                    Section::make('Order totals')->compact()->schema(self::totalsEntries()),
                ]),
            ]),
        ]);
    }

    /**
     * Status changes / comments (newest first), ending with "Order placed by …". The customer
     * sees only comments the admin marked "Visible to customer", signed "Klever".
     */
    public static function historyHtml(Order $order, bool $forCustomer = false): string
    {
        $out = [];
        foreach ($order->history()->with('causer')->get() as $a) {
            /** @var Activity $a */
            $p = $a->properties;
            if ($forCustomer && ! ($p['visible_to_customer'] ?? false)) {
                continue;
            }
            $status = $p['status'] ?? null;
            $by = match (true) {
                $a->causer instanceof CompanyUser => $a->causer->name.' (customer)', // e.g. cancelled from the portal
                $forCustomer => 'Look In Tyres',
                default => ($a->causer?->name ?? 'System').(($p['visible_to_customer'] ?? false) ? ' · visible to customer' : ''),
            };
            $out[] = '<div class="py-2 border-b border-gray-100 dark:border-white/10">'
                .'<div class="text-xs text-gray-500">'.e(DisplayDate::dateTime($a->created_at))
                .($status ? ' · <span class="font-medium">'.e(Str::headline($status)).'</span>' : '')
                .' · by '.e($by).'</div>'
                .'<div class="text-sm">'.nl2br(e($a->description)).'</div></div>';
        }
        $who = $order->placedBy ? $order->placedBy->name.' ('.$order->placedBy->email.')' : 'the customer';
        $out[] = '<div class="py-2"><div class="text-xs text-gray-500">'.e(DisplayDate::dateTime($order->order_date)).' · <span class="font-medium">Pending</span></div>'
            .'<div class="text-sm">Order placed by '.e($who).' in the customer portal</div></div>';

        return implode('', $out);
    }

    /**
     * "Edit" on the Order information box: order date, status, payment status, customer notes and
     * internal notes. Every change goes into the comments history (internal, not shown to the customer).
     */
    public static function editOrderInfoAction(): Action
    {
        $labels = ['order_date' => 'Order date', 'order_status' => 'Status', 'payment_status' => 'Payment', 'customer_notes' => 'Customer notes', 'internal_notes' => 'Internal notes'];
        $show = fn (string $field, mixed $value) => match ($field) {
            'order_status', 'payment_status' => Str::headline((string) $value),
            'order_date' => $value ? DisplayDate::dateTime($value) : '—',
            default => filled($value) ? '"'.Str::limit((string) $value, 60).'"' : '—',
        };

        return Action::make('editOrderInfo')->label('Edit')->icon('heroicon-o-pencil-square')->link()
            ->modalHeading(fn (Order $record) => 'Edit order # '.$record->order_number)->modalSubmitActionLabel('Save')
            ->fillForm(fn (Order $record) => $record->only(array_keys($labels)))
            ->schema([
                DateTimePicker::make('order_date')->label('Order date')->required()->seconds(false),
                Select::make('order_status')->label('Order status')->required()->native(false)
                    ->options(array_combine(Order::STATUSES, array_map([Str::class, 'headline'], Order::STATUSES))),
                Select::make('payment_status')->label('Payment status')->required()->native(false)
                    ->options(array_combine(Order::PAYMENT_STATUSES, array_map([Str::class, 'headline'], Order::PAYMENT_STATUSES))),
                Textarea::make('customer_notes')->label('Customer notes')->rows(2)->maxLength(2000)
                    ->helperText('The customer sees these notes on their order.'),
                Textarea::make('internal_notes')->label('Internal notes')->rows(3)->maxLength(5000)
                    ->helperText('Only admins see these notes.'),
            ])
            ->action(function (Order $record, array $data, $livewire) use ($labels, $show) {
                $record->fill(array_intersect_key($data, $labels));
                $changes = [];
                foreach (array_keys($record->getDirty()) as $field) {
                    $changes[] = $labels[$field].': '.$show($field, $record->getOriginal($field)).' → '.$show($field, $record->{$field});
                }
                if (! $changes) {
                    Notification::make()->warning()->title('Nothing changed')->send();

                    return;
                }
                $was = $record->getOriginal('order_status');
                $record->save();
                \App\Mail\OrderStatusMail::dispatchFor($record, $was); // email to the customer when the status changed
                activity('orders')->performedOn($record)->causedBy(auth('web')->user())->event('edited')
                    ->withProperties(['status' => $record->order_status, 'changes' => $changes, 'visible_to_customer' => false])
                    ->log('Order information edited: '.implode(' · ', $changes));

                $livewire->dispatch(OrderNotes::EVENT); // refresh the notes form + history
                Notification::make()->success()->title('Order information saved')->send();
            });
    }

    /** "Items ordered" table (admin and customer order pages). */
    public static function itemsSection(bool $showStores = true, bool $forCustomer = false): Section
    {
        return Section::make('Items ordered')->contained(false)->schema([
            RepeatableEntry::make('items')->hiddenLabel()->contained(false)
                // 10-12 columns: Filament turns the stacked cards into a table from a 576 px wide box, where these columns
                // do not fit (cut off on tablets). Cards (two fields per line) stay until the box is 1024 px wide. Inside the cards the label stays above the value on phones too (two cards per line leave no room beside it).
                ->extraAttributes(['class' => 'max-md:[&>table>tbody>tr>td_.fi-in-entry]:grid @max-5xl:[&>table]:block @max-5xl:[&>table>thead]:hidden @max-5xl:[&>table>tbody]:block @max-5xl:[&>table>tbody>tr]:grid @max-5xl:[&>table>tbody>tr]:grid-cols-2 @max-5xl:[&>table>tbody>tr]:gap-4 @max-5xl:[&>table>tbody>tr]:p-4 @max-5xl:[&>table>tbody>tr>td]:block @max-5xl:[&>table>tbody>tr>td]:p-0 @max-5xl:[&>table>tbody>tr>td:first-child]:col-span-2 @max-5xl:[&>table>tbody>tr>td_.fi-in-entry-label]:block @max-5xl:[&>table>tbody>tr>td_.fi-in-entry]:gap-y-1'])
                ->table(fn (Order $record) => array_values(array_filter([
                    TableColumn::make('Product'),
                    TableColumn::make('SKU'),
                    $showStores ? TableColumn::make($forCustomer ? 'Store' : 'Store (stock hold)') : null,
                    TableColumn::make('Item status'),
                    TableColumn::make('Price')->alignment('end'),
                    $forCustomer ? null : TableColumn::make('Price field'),
                    TableColumn::make('Qty')->alignment('end'),
                    TableColumn::make('Subtotal')->alignment('end'),
                    TableColumn::make('Tax amount')->alignment('end'),
                    TableColumn::make('Tax %')->alignment('end'),
                    $record->hasDiscount() ? TableColumn::make('Discount')->alignment('end') : null, // only when the order has a discount
                    TableColumn::make('Row total')->alignment('end'),
                ])))
                ->schema(fn (Order $record) => array_values(array_filter([
                    TextEntry::make('product_name')->weight('medium')
                        ->belowContent(fn ($record) => ProductBrowser::size($record->product_name) ? 'Size: '.ProductBrowser::size($record->product_name) : null),
                    TextEntry::make('sku')->fontFamily('mono')->formatStateUsing(fn ($state) => '#'.$state),
                    $showStores ? TextEntry::make('reserved_stores')->html()
                        ->state(fn (OrderItem $record) => self::storesHtml($record, $forCustomer)) : null,
                    TextEntry::make('item_status')->badge()->color('gray')->formatStateUsing(fn ($state) => Str::headline($state)),
                    TextEntry::make('unit_price')->formatStateUsing(fn ($state) => self::money($state))->alignEnd(),
                    // the product price the line was charged at (the customer's chosen price, or SPRICE1 when it was empty)
                    $forCustomer ? null : TextEntry::make('price_field')->badge()->color('info')->placeholder('—'),
                    TextEntry::make('quantity')->formatStateUsing(fn ($state) => rtrim(rtrim((string) $state, '0'), '.'))->alignEnd(),
                    TextEntry::make('line_subtotal')->formatStateUsing(fn ($state) => self::money($state))->alignEnd(),
                    TextEntry::make('tax_amount')->formatStateUsing(fn ($state) => self::money($state))->alignEnd(),
                    TextEntry::make('tax_percent')->formatStateUsing(fn ($state) => rtrim(rtrim((string) $state, '0'), '.').'%')->alignEnd(),
                    // only with the Discount column: a hidden entry still takes a cell and pushes Row total out
                    $record->hasDiscount() ? TextEntry::make('discount_amount')->formatStateUsing(fn ($state) => self::money($state))->alignEnd() : null,
                    TextEntry::make('line_total')->formatStateUsing(fn ($state) => self::money($state))->weight('bold')->alignEnd(),
                ]))),
        ]);
    }

    /**
     * The stores an order line's quantity was taken from (stock_reservations), e.g.
     * "001 · MAIN WAREHOUSE IND#10 × 4", and whether that stock is still held: yes while the order is
     * pending / confirmed / processing and the line is active (App\Support\ReservedStock).
     */
    public static function storesHtml(OrderItem $item, bool $forCustomer = false): string
    {
        // the line's rows in stock_reservations, summed per store
        $alloc = [];
        $rows = ReservedStock::recordsStores()
            ? StockReservation::query()->where('order_item_id', $item->id)->orderBy('location')->get(['location', 'quantity', 'status', 'release_reason'])
            : collect();
        foreach ($rows as $r) {
            $alloc[$r->location] = ($alloc[$r->location] ?? 0) + (float) $r->quantity + 0;
        }
        $held = $rows->isNotEmpty()
            ? $rows->contains('status', StockReservation::HELD)
            : in_array($item->order?->order_status, ReservedStock::OPEN, true) && $item->item_status === 'active';
        $expired = ! $held && $rows->contains('release_reason', ReservedStock::EXPIRED);
        $lines = [];
        foreach ($alloc as $store => $qty) {
            $lines[] = '<div class="whitespace-nowrap"><span class="font-mono font-semibold">'.e((string) $store).'</span>'
                .(($name = Location::nameFor((string) $store)) ? ' '.e($name) : '').' × <span class="font-semibold">'.e((string) $qty).'</span></div>';
        }
        if ($forCustomer) {
            // the customer: the stores, and "Reserved for you" while the order is open
            return ($lines === [] ? '<span class="text-gray-500">—</span>' : implode('', $lines))
                .($held && $lines !== [] ? '<span class="text-xs font-medium text-success-600 dark:text-success-400">Reserved for you</span>' : '');
        }
        $note = $held
            ? '<span class="text-xs font-medium text-warning-600 dark:text-warning-400">Hold until completed or cancelled</span>'
            : '<span class="text-xs text-gray-500">'.($expired ? 'Released automatically (pending too long)' : 'Released').'</span>';

        return ($lines === [] ? '<div class="text-xs text-gray-500">Not recorded (taken from the first stores: 001, 002 …)</div>' : implode('', $lines)).$note;
    }

    /** Order totals: subtotal … grand total (admin and customer order pages; no paid / refunded / due). */
    public static function totalsEntries(): array
    {
        return [
            self::row('subtotal', 'Subtotal')->formatStateUsing(fn ($state) => self::money($state))->alignEnd(),
            self::row('discount_amount', 'Discount')->formatStateUsing(fn ($state) => self::money($state))->alignEnd()
                ->visible(fn (Order $r) => $r->hasDiscount()), // only when the order has a discount
            self::row('tax_amount', 'Tax (VAT)')->formatStateUsing(fn ($state) => self::money($state))->alignEnd(),
            self::row('grand_total', 'Grand total')->formatStateUsing(fn ($state) => self::money($state))->alignEnd()->weight('bold')->size('lg'),
        ];
    }

    private static function row(string $name, string $label): TextEntry
    {
        return TextEntry::make($name)->label($label)->inlineLabel();
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrders::route('/'),
            'view' => ViewOrder::route('/{record}'),
        ];
    }
}
