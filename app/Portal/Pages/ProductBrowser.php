<?php

namespace App\Portal\Pages;

use App\Feed\FeedRepository;
use App\Feed\FieldSet;
use App\Filament\Support\BrowsesFeed;
use App\Portal\Portal;
use App\Support\Cart as CartService;
use App\Support\VisibleStock;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;

/**
 * Customer portal Product browser, shop style: Code, Description, Size, Unit Price, Origin, Brand,
 * Year, Offer, Order Qty and an Add-to-cart button per row. Values come straight from the product
 * JSON file (ITCODE, ITDESC, CPRICE1 as the unit price, ITORIGIN, ITBRND, ITSCAT, OFFER); the size is read from the
 * description; the brand is the file's code (ITBRND). Quantities are limited to the stock at the
 * company's locations. Filters, search and the export work as before.
 */
class ProductBrowser extends Page implements HasTable
{
    use BrowsesFeed, InteractsWithTable {
        BrowsesFeed::table insteadof InteractsWithTable;
    }

    protected string $view = 'filament.pages.feed-browser';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCube;

    protected static ?string $navigationLabel = 'Product browser';

    protected static ?string $title = 'Product browser';

    protected static ?int $navigationSort = 5;

    /** The product file key shown as Unit Price and used for the cart. */
    public const PRICE_KEY = 'CPRICE1';

    /** Used when PRICE_KEY is 0 or empty. */
    public const FALLBACK_PRICE_KEY = 'SPRICE1';

    /**
     * The dealer unit price of an item (full product row): CPRICE1, or SPRICE1 when CPRICE1 is 0 / empty;
     * null when neither has a price.
     */
    public static function unitPrice(?array $item): ?float
    {
        foreach ([self::PRICE_KEY, self::FALLBACK_PRICE_KEY] as $key) {
            $v = $item[$key] ?? null;
            if (is_numeric($v) && (float) $v > 0) {
                return (float) $v;
            }
        }

        return null;
    }

    /** @var array<string, float|null> unit price per item code (per request) */
    private array $prices = [];

    /** Unit price for a table row (looked up on the full product row: SPRICE1 is not one of the shown keys). */
    private function priceFor(array $record): ?float
    {
        $code = (string) ($record['ITCODE'] ?? '');
        if (! array_key_exists($code, $this->prices)) {
            $row = $this->feed()->product($code);
            $this->prices[$code] = self::unitPrice($row ? $this->feed()->rawProduct($row) : null);
        }

        return $this->prices[$code];
    }

    /** Longest Order Qty list (a safety limit; the user's max qty per store normally decides). */
    public const QTY_LIST_LIMIT = 1000;

    /** Chosen quantity per item code (Order Qty column). */
    public array $qty = [];

    /** @var array<string, array{stores: array<string, array{qty: int, more: bool}>, total: int, more: bool}>|null stock per item as this user sees it (per request) */
    private ?array $available = null;

    protected function feedFields(): FieldSet
    {
        return FieldSet::all(includeSensitive: false);
    }

    /** Rows are the product file's items (JSON keys); the columns below pick what to show. */
    protected function usesJsonKeys(): bool
    {
        return true;
    }

    protected function hiddenJsonKeys(): array
    {
        return FieldSet::sensitiveJsonKeys();
    }

    /** The signed-in user's locations: only stock (and products stocked) there; null = every location. */
    protected function allowedLocations(): ?array
    {
        return Portal::user()?->locationList();
    }

    protected function jsonColumns(): array
    {
        return [
            TextColumn::make('ITCODE')->label('Code')->sortable()->formatStateUsing(fn ($state) => '#'.$state)->fontFamily('mono'),
            TextColumn::make('ITDESC')->label('Description')->sortable()->wrap()->weight('medium'),
            TextColumn::make('size')->label('Size')->sortable()->state(fn (array $record) => self::size($record['ITDESC'] ?? null))->placeholder('—'),
            TextColumn::make('unit_price')->label('Unit Price')->sortable()->badge()->color('success')
                ->state(fn (array $record) => self::price($this->priceFor($record)))->placeholder('—'), // CPRICE1, else SPRICE1; none: "—"
            TextColumn::make('ITORIGIN')->label('Origin')->sortable()->placeholder('—'),
            TextColumn::make('ITBRND')->label('Brand')->sortable()->placeholder('—'), // brand code, as in the file
            TextColumn::make('ITSCAT')->label('Year')->sortable()->formatStateUsing(fn ($state) => rtrim((string) $state, '.'))->placeholder('—'),
            TextColumn::make('OFFER')->label('Offer')->sortable()->placeholder('—'),
            TextColumn::make('stock')->label('Stock')->sortable()->badge()
                ->state(fn (array $record) => $this->stockLabelFor($record)) // capped per store by the user's max qty, plain number
                ->color(fn (array $record) => $this->stockFor($record) > 0 ? 'success' : 'danger')
                ->icon('heroicon-o-eye')->iconPosition('after')->tooltip(fn (array $record) => $this->storeStockTooltip($record))
                ->action($this->storeStockAction()),
            SelectColumn::make('order_qty')->label('Order Qty')->sortable()
                ->options(fn (array $record) => self::qtyOptions($this->stockFor($record)))
                ->state(fn (array $record) => $this->qty[$record['ITCODE']] ?? $this->defaultQty($record)) // starts at the maximum available
                ->updateStateUsing(function ($state, array $record) {
                    $this->qty[$record['ITCODE']] = max(1, (int) $state);
                })
                ->selectablePlaceholder(false)
                ->disabled(fn (array $record) => ! $this->canOrder($record)),
        ];
    }

    /** Size (width, ratio, rim), Offer and Order Qty (= available stock) are sorted here, not by the API engine. */
    protected function rowSortValue(string $column): ?\Closure
    {
        $raw = fn (array $row) => $this->feed()->rawProduct($row);

        return match ($column) {
            'size' => function (array $row) use ($raw) {
                $size = self::size($raw($row)['ITDESC'] ?? null);

                return $size && preg_match('#(\d+)/(\d+)Z?R(\d+(?:\.\d)?)#', $size, $m) ? [(int) $m[1], (int) $m[2], (float) $m[3]] : null;
            },
            'OFFER' => fn (array $row) => $raw($row)['OFFER'] ?? null,
            'order_qty', 'stock' => fn (array $row) => $this->stockFor($raw($row)),
            'unit_price' => fn (array $row) => self::unitPrice($raw($row)),
            default => null,
        };
    }

    /** Dealers only see products they can order: stock > 0 at their locations. */
    protected function onlyInStock(): bool
    {
        return true;
    }

    public function showsFeedSummary(): bool
    {
        return false;
    }

    protected function exportInToolbar(): bool
    {
        return true;
    }

    protected function feedRecordActions(): array
    {
        return [
            Action::make('addToCart')->label('Add to cart')->hiddenLabel()->tooltip('Add to cart')
                ->icon('heroicon-s-shopping-cart')->button()->color('primary')
                ->disabled(fn (array $record) => ! $this->canOrder($record))
                ->action(fn (array $record) => $this->addToCart($record)),
        ];
    }

    /**
     * Stock of an item per store (STKLOC) at the user's locations, e.g. ["001" => 4, "002" => 6].
     *
     * @return array<string, int>
     */
    public function storeStock(string $code): array
    {
        $allowed = $this->allowedLocations();
        $out = [];
        foreach ($this->feed()->stock() as $r) {
            $store = (string) $r[FeedRepository::S_WAREHOUSE];
            if ((string) $r[FeedRepository::S_CODE] === $code && $store !== '' && ($allowed === null || in_array($store, $allowed, true))) {
                $out[$store] = ($out[$store] ?? 0) + (int) ($r[FeedRepository::S_QTY] ?? 0);
            }
        }
        ksort($out, SORT_NATURAL);

        return $out;
    }

    /** Eye button on the Stock column: stock per store, capped like the column. */
    private function storeStockAction(): Action
    {
        return Action::make('storeStock')
            ->modalHeading(fn (array $record) => '#'.$record['ITCODE'].' · stock per store')
            ->modalDescription(fn (array $record) => $record['ITDESC'] ?? null)
            ->modalContent(function (array $record) {
                $visible = VisibleStock::forStores($this->storeStock((string) $record['ITCODE']), Portal::user());
                $stores = array_filter($visible['stores'], fn ($s) => $s['qty'] > 0); // stores without stock are not listed
                $rows = '';
                foreach ($stores as $store => $s) {
                    $rows .= '<tr class="border-b border-gray-100 dark:border-white/10"><td class="py-2 font-mono">'.e($store).'</td>'
                        .'<td class="py-2 text-end font-medium text-success-600 dark:text-success-400">'.e(VisibleStock::label($s['qty'])).'</td></tr>';
                }
                $total = VisibleStock::label($visible['total']);

                return new \Illuminate\Support\HtmlString($stores === []
                    ? '<p class="text-sm text-gray-500">No stock at your stores.</p>'
                    : '<table class="w-full text-sm"><thead><tr class="text-left text-gray-500"><th class="pb-2">Store</th><th class="pb-2 text-end">Stock</th></tr></thead>'
                        .'<tbody>'.$rows.'</tbody><tfoot><tr><td class="pt-2 font-semibold">Total</td><td class="pt-2 text-end font-semibold">'.e($total).'</td></tr></tfoot></table>');
            })
            ->modalSubmitAction(false)->modalCancelActionLabel('Close')->modalWidth('sm');
    }

    /** "255/50R19" from "P 255/50R19 107W SC VERDE RFT * 2026". */
    public static function size(?string $description): ?string
    {
        return preg_match('#(\d{3}/\d{2}\s?Z?R\s?\d{2}(?:\.\d)?)#i', (string) $description, $m) ? strtoupper(str_replace(' ', '', $m[1])) : null;
    }

    public static function price(mixed $price): ?string
    {
        if (! is_numeric($price) || (float) $price <= 0) {
            return null;
        }

        return config('api.currency', 'AED').' '.number_format((float) $price, fmod((float) $price, 1.0) == 0.0 ? 0 : 2);
    }

    /** @return array<int, int> */
    public static function qtyOptions(int $stock): array
    {
        $max = max(1, min(self::QTY_LIST_LIMIT, $stock));

        // highest first: the list opens at the most the user can order (e.g. 58, 57 … 1)
        return array_combine(range($max, 1), range($max, 1));
    }

    /**
     * Stock of an item as this user sees it: per store at their locations, each store capped by
     * their max qty for it (default 100), summed. Also the most they can order.
     */
    private function stockFor(array $record): int
    {
        return $this->visibleStock($record)['total'];
    }

    /** "58": the stock as this user sees it (each store capped by their max qty). */
    private function stockLabelFor(array $record): string
    {
        $v = $this->visibleStock($record);

        return VisibleStock::label($v['total']);
    }

    /**
     * Hover text of the Stock column: stock per store with stock, e.g. "001: 40 · 002: 6".
     */
    private function storeStockTooltip(array $record): string
    {
        $stores = array_filter($this->visibleStock($record)['stores'], fn ($s) => $s['qty'] > 0);
        if ($stores === []) {
            return 'No stock at your stores';
        }

        return implode(' · ', array_map(fn ($store, $s) => $store.': '.VisibleStock::label($s['qty']), array_keys($stores), $stores));
    }

    /** @return array{stores: array<string, array{qty: int, more: bool}>, total: int, more: bool} */
    private function visibleStock(array $record): array
    {
        if ($this->available === null) {
            $perStore = [];
            $allowed = $this->allowedLocations();
            foreach ($this->feed()->stock() as $r) {
                $store = (string) $r[FeedRepository::S_WAREHOUSE];
                if ($allowed === null || in_array($store, $allowed, true)) {
                    $code = (string) $r[FeedRepository::S_CODE];
                    $perStore[$code][$store] = ($perStore[$code][$store] ?? 0) + (int) ($r[FeedRepository::S_QTY] ?? 0);
                }
            }
            $user = Portal::user();
            $this->available = array_map(function ($stores) use ($user) {
                ksort($stores, SORT_NATURAL);

                return VisibleStock::forStores($stores, $user);
            }, $perStore);
        }

        return $this->available[(string) ($record['ITCODE'] ?? '')] ?? ['stores' => [], 'total' => 0, 'more' => false];
    }

    /** Order Qty starts at the highest quantity in the list. */
    private function defaultQty(array $record): int
    {
        return max(1, min(self::QTY_LIST_LIMIT, $this->stockFor($record)));
    }

    private function canOrder(array $record): bool
    {
        return $this->priceFor($record) !== null && $this->stockFor($record) > 0;
    }

    /** "Cart" button at the top of the page, with the number of lines already in the cart. */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('cart')->label('Cart')->icon('heroicon-o-shopping-cart')->color('primary')
                ->badge(function () {
                    $company = Portal::user()?->company;
                    $n = $company ? app(CartService::class)->count($company) : 0;

                    return $n > 0 ? $n : null;
                })
                ->url(fn () => Cart::getUrl()),
        ];
    }

    /** Adds the chosen quantity to the company's cart (App\Support\Cart). */
    public function addToCart(array $record): void
    {
        $company = Portal::company();
        $code = (string) ($record['ITCODE'] ?? '');
        try {
            $inCart = app(CartService::class)->add($company, $code, max(1, (int) ($this->qty[$code] ?? $this->defaultQty($record))), Portal::user());
        } catch (\RuntimeException $e) {
            Notification::make()->warning()->title($e->getMessage())->send();

            return;
        }

        $this->dispatch(\App\Portal\Livewire\CartButton::EVENT);
        Notification::make()->success()->title("#{$code} is in your cart ({$inCart} pcs)")
            ->actions([Action::make('viewCart')->label('View cart')->url(Cart::getUrl())->button()])
            ->send();
    }

    protected function exportModule(): string
    {
        return 'products_'.Portal::company()->company_code;
    }

    protected function exportGuard(): string
    {
        return 'company';
    }

    protected function logFeedExport(array $spec, int $rows): void
    {
        activity('Portal')->causedBy(Portal::actor())->performedOn(Portal::company())->event('exported')
            ->withProperties(['module' => 'product_browser', 'filters' => $spec['filter_labels'], 'rows' => $rows, 'format' => $spec['format'], 'company_id' => Portal::companyId()])
            ->log('Exported products (portal)');
    }
}
