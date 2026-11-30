<?php

namespace App\Portal\Pages;

use App\Models\CartItem;
use App\Portal\Auth\EditMyProfile;
use App\Portal\Livewire\CartButton;
use App\Portal\Portal;
use App\Support\Cart as CartService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\TextInputColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use RuntimeException;

/** Customer cart: change quantities, remove lines, see the totals, place the order. */
class Cart extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'portal.pages.cart';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingCart;

    protected static ?string $navigationLabel = 'Cart';

    protected static ?string $title = 'My Cart';

    protected static ?int $navigationSort = 6;

    /** Opened from the cart icon in the top bar (App\Portal\Livewire\CartButton), not the sidebar. */
    protected static bool $shouldRegisterNavigation = false;

    /** @return array{subtotal: float, tax: float, total: float} */
    public function totals(): array
    {
        $company = Portal::company();

        return $company ? app(CartService::class)->totals($company) : ['subtotal' => 0, 'tax' => 0, 'total' => 0];
    }

    public function hasItems(): bool
    {
        $company = Portal::company();

        return $company && app(CartService::class)->count($company) > 0;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => CartItem::query()->where('customer_id', Portal::company()?->id ?? 0))
            ->columns([
                TextColumn::make('sku')->label('Code')->formatStateUsing(fn ($state) => '#'.$state)->fontFamily('mono')->sortable(),
                TextColumn::make('product_name')->label('Description')->wrap()->weight('medium')->sortable(),
                TextColumn::make('size')->label('Size')->state(fn (CartItem $r) => ProductBrowser::size($r->product_name))->placeholder('—'),
                TextColumn::make('unit_price')->label('Unit Price')->badge()->color('success')->sortable()
                    ->formatStateUsing(fn ($state) => ProductBrowser::price($state)),
                TextInputColumn::make('quantity')->label('Qty')->type('number')->sortable()
                    ->state(fn (CartItem $r) => (int) $r->quantity)
                    ->rules(fn (CartItem $r) => ['required', 'integer', 'min:1', 'max:'.max(1, min(ProductBrowser::MAX_QTY, $this->available($r->sku)))])
                    ->updateStateUsing(function ($state, CartItem $record) {
                        app(CartService::class)->setQuantity($record, (int) $state);
                        Notification::make()->success()->title('Quantity updated')->send();
                        $this->dispatch(CartButton::EVENT);
                    })
                    ->extraAttributes(['class' => 'max-w-24']),
                TextColumn::make('vat')->label('VAT')->placeholder('—')
                    ->state(fn (CartItem $r) => ProductBrowser::price($r->taxAmount()) ? ProductBrowser::price($r->taxAmount()).' ('.rtrim(rtrim(number_format((float) $r->tax_percent, 2), '0'), '.').'%)' : null)
                    ->sortable(query: fn (Builder $query, string $direction) => $query->orderByRaw('quantity * unit_price * tax_percent '.($direction === 'desc' ? 'desc' : 'asc'))),
                TextColumn::make('total')->label('Total')->weight('bold')
                    ->state(fn (CartItem $r) => ProductBrowser::price($r->total()))
                    ->sortable(query: fn (Builder $query, string $direction) => $query->orderByRaw('quantity * unit_price * (100 + tax_percent) '.($direction === 'desc' ? 'desc' : 'asc'))),
            ])
            ->recordActions([
                DeleteAction::make()->label('Remove')->iconButton()->tooltip('Remove')
                    ->modalHeading('Remove this item from the cart?')
                    ->using(fn (CartItem $record) => app(CartService::class)->remove($record) ?? true)
                    ->after(fn () => $this->dispatch(CartButton::EVENT)),
            ])
            ->paginated(false)
            ->emptyStateHeading('Your cart is empty')
            ->emptyStateDescription('Add products from the Product browser.')
            ->emptyStateIcon('heroicon-o-shopping-cart')
            ->emptyStateActions([
                Action::make('browse')->label('Go to Product browser')->url(ProductBrowser::getUrl())->icon('heroicon-o-cube'),
            ]);
    }

    private function available(string $code): int
    {
        $company = Portal::company();

        return $company ? app(CartService::class)->available($company, $code, Portal::user()) : 0;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('clear')->label('Empty cart')->color('gray')->icon('heroicon-o-trash')
                ->requiresConfirmation()->modalHeading('Remove every item from the cart?')
                ->visible(fn () => $this->hasItems())
                ->action(function () {
                    app(CartService::class)->clear(Portal::company());
                    Notification::make()->success()->title('Cart emptied')->send();
                    $this->dispatch(CartButton::EVENT);
                }),
        ];
    }

    public function placeOrderAction(): Action
    {
        $company = Portal::company();

        return Action::make('placeOrder')->label('Place order')->icon('heroicon-o-arrow-up-right')->iconPosition('after')
            ->color('primary')->size('lg')
            ->visible(fn () => $this->hasItems())
            ->modalHeading('Place order')->modalSubmitActionLabel('Place order')
            ->modalDescription(fn () => 'Total to pay: '.ProductBrowser::price($this->totals()['total']).' (incl. VAT).')
            ->fillForm(fn () => ['shipping_city' => $company?->emirate, 'payment_method' => 'bank_transfer'])
            ->schema([
                Select::make('shipping_city')->label('Delivery emirate')->options(EditMyProfile::EMIRATES)->required(),
                TextInput::make('shipping_address')->label('Delivery address')->required()->maxLength(255),
                Textarea::make('shipping_complete_address')->label('Complete address (building, area, landmark)')->rows(2),
                Select::make('payment_method')->label('Payment method')->required()
                    ->options(['bank_transfer' => 'Bank transfer', 'cash' => 'Cash on delivery']),
                Textarea::make('customer_notes')->label('Notes / instructions')->rows(2),
            ])
            ->action(function (array $data) use ($company) {
                try {
                    $order = app(CartService::class)->placeOrder($company, $data, Portal::user());
                } catch (RuntimeException $e) {
                    Notification::make()->danger()->title('Order not placed')->body($e->getMessage())->send();

                    return;
                }
                $this->dispatch(CartButton::EVENT);
                activity('Portal')->causedBy(Portal::actor())->performedOn($company)->event('order_placed')
                    ->withProperties(['order_number' => $order->order_number, 'total' => $order->grand_total])->log('Placed order '.$order->order_number);
                Notification::make()->success()->title('Order '.$order->order_number.' placed')
                    ->body('Total '.ProductBrowser::price($order->grand_total).'. We will contact you to confirm the order.')->persistent()
                    ->actions([Action::make('viewOrder')->label('View order')->button()->url(\App\Portal\Resources\Orders\OrderResource::getUrl('view', ['record' => $order]))])
                    ->send();
            });
    }
}
