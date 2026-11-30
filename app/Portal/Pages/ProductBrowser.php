<?php

namespace App\Portal\Pages;

use App\Feed\FeedRepository;
use App\Feed\FieldSet;
use App\Filament\Support\BrowsesFeed;
use App\Portal\Portal;
use App\Support\Cart as CartService;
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

    /**
     * Most a customer can order of one item: the Order Qty list goes up to the stock at their
     * locations, but never past this (stock above it is not revealed). Also the cart's limit.
     */
    public const MAX_QTY = 100;

    /** Chosen quantity per item code (Order Qty column). */
    public array $qty = [];

    /** @var array<string, int>|null stock per item at the company's locations (per request) */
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
                ->state(fn (array $record) => self::stockLabel($this->stockFor($record))) // real number under 100, else "100+"
                ->color(fn (array $record) => $this->stockFor($record) > 0 ? 'success' : 'danger')
                ->icon('heroicon-o-eye')->iconPosition('after')->tooltip('Stock per store')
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
            'order_qty', 'stock' => fn (array $row) => min(self::MAX_QTY, $this->stockFor($raw($row))),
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

    /** Stock as customers see it: the real number under 100, otherwise "100+" (never more revealed). */
    public static function stockLabel(int $stock): string
    {
        return $stock >= self::MAX_QTY ? self::MAX_QTY.'+' : (string) max(0, $stock);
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
                $stores = $this->storeStock((string) $record['ITCODE']);
                $rows = '';
                foreach ($stores as $store => $qty) {
                    $rows .= '<tr class="border-b border-gray-100 dark:border-white/10"><td class="py-2 font-mono">'.e($store).'</td>'
                        .'<td class="py-2 text-end font-medium '.($qty > 0 ? 'text-success-600 dark:text-success-400' : 'text-gray-400').'">'
                        .e($qty > 0 ? self::stockLabel($qty) : 'Out of stock').'</td></tr>';
                }
                $total = self::stockLabel(array_sum(array_map(fn ($q) => max(0, $q), $stores)));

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
        $max = max(1, min(self::MAX_QTY, $stock));

        return array_combine(range(1, $max), range(1, $max));
    }

    /** Stock of an item at the company's locations (stock file). */
    private function stockFor(array $record): int
    {
        if ($this->available === null) {
            $this->available = [];
            $allowed = $this->allowedLocations();
            foreach ($this->feed()->stock() as $r) {
                if ($allowed === null || in_array($r[FeedRepository::S_WAREHOUSE], $allowed, true)) {
                    $code = (string) $r[FeedRepository::S_CODE];
                    $this->available[$code] = ($this->available[$code] ?? 0) + (int) ($r[FeedRepository::S_QTY] ?? 0);
                }
            }
        }

        return max(0, $this->available[(string) ($record['ITCODE'] ?? '')] ?? 0);
    }

    /** Order Qty starts at the highest quantity in the list (the stock at the user's locations, at most 100). */
    private function defaultQty(array $record): int
    {
        return max(1, min(self::MAX_QTY, $this->stockFor($record)));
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
