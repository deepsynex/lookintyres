<?php

namespace App\Portal\Pages;

use App\Feed\FeedRepository;
use App\Feed\FieldSet;
use App\Feed\ShopFeed;
use App\Filament\Support\BrowsesFeed;
use App\Models\Brand;
use App\Models\CompanyUser;
use App\Models\Location;
use App\Models\Product;
use App\Portal\Livewire\CartButton;
use App\Portal\Portal;
use App\Support\Cart as CartService;
use App\Support\ReservedStock;
use App\Support\VisibleStock;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

/**
 * Customer portal Product browser, shop style: Code, Description, Size, Unit Price, Origin, Brand,
 * Year, Offer, Order Qty and an Add-to-cart button per row. Values come straight from the product
 * JSON file (ITCODE, ITDESC, the user's price as the unit price, ITORIGIN, ITBRND, ITSCAT, OFFER); the size is read from the
 * description; the brand code (ITBRND) is shown with its full name from the brands table. Quantities are limited to the stock at the
 * company's locations. Filters, search and the export work as before.
 */
class ProductBrowser extends Page implements HasTable
{
    use BrowsesFeed, InteractsWithTable {
        BrowsesFeed::table insteadof InteractsWithTable;
    }

    protected string $view = 'filament.pages.feed-browser';

    /** The item just added to the cart (shown in the "Added to cart" pop-up). */
    public ?string $addedName = null;

    /** No heading on the page: the banner slider is the first thing on it (the browser tab still says Shop). */
    public function getHeading(): string
    {
        return '';
    }

    /** @return list<string> views shown above the table: the brand banner slider */
    public function headerViews(): array
    {
        return ['portal.partials.shop-slider'];
    }

    /** @return list<string> views added to the page (inside its root) */
    public function extraViews(): array
    {
        return ['portal.partials.added-to-cart'];
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCube;

    protected static ?string $navigationLabel = 'Shop';

    protected static ?string $title = 'Shop';

    protected static ?int $navigationSort = 1; // sidebar: Dashboard, Shop, Sales orders, Profile, then the API pages

    /**
     * The dealer unit price of an item (full product row) for a user: the price the admin chose for
     * them (SPRICE, SPRICE1, CPRICE or CPRICE1; default SPRICE1), or SPRICE1 when that one is 0 / empty;
     * null when neither has a price.
     */
    public static function unitPrice(?array $item, ?CompanyUser $user = null): ?float
    {
        return self::priceSource($item, $user)['price'] ?? null;
    }

    /**
     * The price used and the product field it came from, e.g. ['field' => 'CPRICE1', 'price' => 210.0];
     * null when the item has no price for this user.
     *
     * @return array{field: string, price: float}|null
     */
    public static function priceSource(?array $item, ?CompanyUser $user = null): ?array
    {
        $field = $user?->priceField() ?? CompanyUser::DEFAULT_PRICE_FIELD;
        foreach (array_unique([$field, CompanyUser::DEFAULT_PRICE_FIELD]) as $key) {
            $v = $item[$key] ?? null;
            if (is_numeric($v) && (float) $v > 0) {
                return ['field' => $key, 'price' => (float) $v];
            }
        }

        return null;
    }

    /** @var array<string, float|null> unit price per item code (per request) */
    private array $prices = [];

    /** Unit price for a table row (looked up on the full product row: the price keys are not shown keys). */
    private function priceFor(array $record): ?float
    {
        $code = (string) ($record['ITCODE'] ?? '');
        if (! array_key_exists($code, $this->prices)) {
            $row = $this->feed()->product($code);
            $this->prices[$code] = self::unitPrice($row ? $this->feed()->rawProduct($row) : null, Portal::user());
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
        // price / cost keys stay hidden unless the admin ticked them for this company's Shop
        return array_values(array_diff(FieldSet::sensitiveJsonKeys(), Portal::company()->shopExtraKeys()));
    }

    /** Products and stock come from the database tables (App\Feed\ShopFeed), like the cart and checkout. */
    protected function feed(): FeedRepository
    {
        return $this->shopFeed ??= ShopFeed::repo();
    }

    private ?FeedRepository $shopFeed = null;

    /**
     * The signed-in user's locations: only stock (and products stocked) there; null = every location.
     * The Location filter narrows it to one store.
     */
    protected function allowedLocations(): ?array
    {
        $list = Portal::user()?->locationList();
        $picked = $this->tableFilters['location']['value'] ?? null;
        if (! filled($picked)) {
            return $list;
        }

        return $list === null || in_array((string) $picked, $list, true) ? [(string) $picked] : ['__none__'];
    }

    /**
     * Location filter: the stores this user may see (their own stores, else every store in the feed),
     * without disabled ones, shown with their names.
     *
     * @return array<string, string>
     */
    public function locationOptions(): array
    {
        $codes = Portal::user()?->locationList()
            ?? array_map('strval', array_keys($this->feed()->available() ? ($this->feed()->facets()['_warehouse'] ?? []) : []));
        $codes = array_values(array_diff($codes, ['__none__'], Location::disabledCodes()));
        natsort($codes);

        return collect($codes)->mapWithKeys(fn ($c) => [$c => Location::nameFor($c) ?? $c])->all(); // customers see the store's name, not its code (the code only when it has no name yet)
    }

    /** Brands switched off in Admin → Settings → Brands are not shown to customers. */
    /** Items whose stock at the user's stores is all held by open orders: not listed (nothing to order). */
    protected function hiddenCodes(): array
    {
        $out = [];
        foreach (array_keys(ReservedStock::map(ReservedStock::ALL_CARTS)) as $code) {
            if ($this->visibleStock(['ITCODE' => (string) $code])['total'] <= 0) {
                $out[] = (string) $code;
            }
        }

        return $out;
    }

    protected function hiddenBrands(): array
    {
        return Brand::disabledCodes();
    }

    /** The Shop columns, without those hidden for this company (admin → company → Field access → Customer); Order Qty always. */
    protected function jsonColumns(): array
    {
        $company = Portal::company();
        $shown = $company->shopColumnKeys();
        $columns = array_values(array_filter($this->shopColumns(), fn ($c) => $shown === null || $c->getName() === 'order_qty' || in_array($c->getName(), $shown, true)));
        // other product file keys ticked for this company: extra columns before Stock / Order Qty
        $labels = array_column(array_map(fn ($d) => [$d[0], $d[2]], FieldSet::DEFINITIONS), 1, 0) + [Product::PROPOSED_KEY => 'Proposed product name'];
        $extra = array_map(fn (string $key) => TextColumn::make($key)->label($labels[$key] ?? $key)->placeholder('—')
            ->formatStateUsing(fn ($state) => FeedRepository::jsonCell($state)), $company->shopExtraKeys());
        $at = count(array_filter($columns, fn ($c) => ! in_array($c->getName(), ['stock', 'order_qty'], true)));
        array_splice($columns, $at, 0, $extra);

        return $columns;
    }

    /** Every Shop column. */
    private function shopColumns(): array
    {
        return [
            TextColumn::make('ITCODE')->label('Code')->sortable()->formatStateUsing(fn ($state) => '#'.$state)->fontFamily('mono'),
            // the proposed product name (Products → Edit) when there is one, else the description
            TextColumn::make('ITDESC')->label('Description')->sortable()->wrap()->weight('medium')
                ->state(fn (array $record) => CartService::lineName($record)),
            TextColumn::make('size')->label('Size')->sortable()->state(fn (array $record) => self::size($record['ITDESC'] ?? null))->placeholder('—'),
            TextColumn::make('unit_price')->label('Unit Price')->sortable()->badge()->color('success')
                ->state(fn (array $record) => self::price($this->priceFor($record)))->placeholder('—'), // the user's price (default SPRICE1); none: "—"
            TextColumn::make('ITORIGIN')->extraHeaderAttributes(['class' => 'lg:max-xl:hidden'])->extraCellAttributes(['class' => 'lg:max-xl:hidden']) /* hidden on small laptops (1024-1279 px): no sideways scroll */->label('Origin')->sortable()->placeholder('—'),
            // full brand name from the brands table (the code as in the file when it is not in the list)
            TextColumn::make('ITBRND')->label('Brand')->sortable()->placeholder('—')->formatStateUsing(fn ($state) => Brand::label($state)),
            TextColumn::make('ITSCAT')->label('Year')->sortable()->formatStateUsing(fn ($state) => rtrim((string) $state, '.'))->placeholder('—'),
            TextColumn::make('OFFER')->label('Offer')->sortable()->placeholder('—'),
            ViewColumn::make('stock')->label('Stock')->sortable()
                ->state(fn (array $record) => $this->stockLabelFor($record)) // capped per store by the user's max qty, plain number
                ->view('portal.columns.stock') // eye badge; hover = stock per store table
                ->viewData(['details' => fn (array $record) => $this->stockDetails($record)])
                ->action($this->storeStockAction()),
            \App\Filament\Support\QuickSelectColumn::make('order_qty')->label('Order Qty')->sortable()
                ->options(fn (array $record) => self::qtyOptions($this->stockFor($record)))
                ->state(fn (array $record) => $this->qty[$record['ITCODE']] ?? $this->defaultQty($record)) // starts at 4 (or all that is available, if fewer)
                ->updateStateUsing(function ($state, array $record) {
                    $this->qty[$record['ITCODE']] = max(1, (int) $state);
                })
                ->selectablePlaceholder(false)->extraAttributes(['class' => 'w-24 min-w-24']) // narrow: a 1-3 digit number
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
            'unit_price' => fn (array $row) => self::unitPrice($raw($row), Portal::user()),
            // extra product file keys ticked for this company
            default => in_array($column, Portal::company()->shopExtraKeys(), true) ? fn (array $row) => $raw($row)[$column] ?? null : null,
        };
    }

    /** Dealers only see products they can order: stock > 0 at their locations. */
    protected function onlyInStock(): bool
    {
        return true;
    }

    /**
     * One filter bar above the table: keyword (applied on Tab / Enter / leaving the box),
     * With/Without Offer, Brand, Year, Origin. The lists only hold values of products this user can see.
     * Offer, Brand, Year and Origin show only when their column is ticked for the company (Field access).
     */
    protected function feedFilters(FieldSet $fields): array
    {
        $noLabel = fn (Select $field) => $field->hiddenLabel()->dynamicOptions(false); // list sent with the page: no "Loading…"
        $shown = Portal::company()->shopColumnKeys();
        $on = fn (string $column) => $shown === null || in_array($column, $shown, true);

        return array_values(array_filter([
            Filter::make('keyword')->label('Keyword')->columnSpan(['default' => 1, 'sm' => 2, 'xl' => 1])
                ->schema([
                    TextInput::make('keyword')->hiddenLabel()->placeholder('Enter your keyword and press Tab key')
                        ->prefixIcon('heroicon-m-magnifying-glass')->prefixIconColor('primary')
                        ->maxLength(100)->live(onBlur: true)
                        ->extraInputAttributes(['x-on:keydown.enter.prevent' => '$el.blur()']), // Enter applies it too
                ])
                ->query(fn ($query) => $query)
                ->indicateUsing(fn (array $data) => filled($data['keyword'] ?? null) ? 'Keyword: '.$data['keyword'] : null),
            $on('OFFER') ? TernaryFilter::make('has_offer')->label('Offer')->placeholder('With/Without Offer')
                ->trueLabel('With Offer')->falseLabel('Without Offer')->native(false)
                ->modifyFormFieldUsing($noLabel)->query(fn ($query) => $query) : null,
            SelectFilter::make('location')->label('Location')->placeholder('All Locations')->native(false)->searchable()
                ->options(fn () => $this->locationOptions())->modifyFormFieldUsing($noLabel)->query(fn ($query) => $query),
            $on('ITBRND') ? SelectFilter::make('brand')->label('Brand')->placeholder('All Brands')->native(false)->searchable()
                ->options(fn () => $this->brandOptions())->modifyFormFieldUsing($noLabel)->query(fn ($query) => $query) : null,
            $on('ITSCAT') ? SelectFilter::make('year')->label('Year')->placeholder('All Year')->native(false)
                ->options(fn () => $this->filterValues('ITSCAT'))->modifyFormFieldUsing($noLabel)->query(fn ($query) => $query) : null,
            $on('ITORIGIN') ? SelectFilter::make('origin')->label('Origin')->placeholder('All Origin')->native(false)->searchable()
                ->options(fn () => $this->filterValues('ITORIGIN'))->modifyFormFieldUsing($noLabel)->query(fn ($query) => $query) : null,
        ]));
    }

    protected function configureFeedTable(Table $table): Table
    {
        return $table->searchable(false) // the keyword box in the filter bar is the search
            ->filtersLayout(FiltersLayout::AboveContentCollapsible) // phones: a Filters button; tablet / desktop: always open
            ->filtersFormColumns(['default' => 1, 'sm' => 2, 'xl' => 6]); // one row on wide screens
    }

    /** @var array<string, array<string, string>>|null filter list values per JSON key (per request) */
    private ?array $filterValues = null;

    /**
     * Brand dropdown: one option per full brand name, A-Z. Codes sharing a name (CL and CON are both
     * CONTINENTAL) become one option whose value lists them all ("CL,CON" = any of them).
     *
     * @return array<string, string>
     */
    public function brandOptions(): array
    {
        $byName = [];
        foreach ($this->filterValues('ITBRND') as $code) {
            $byName[mb_strtoupper(Brand::label($code))][] = $code;
        }
        $options = [];
        foreach ($byName as $codes) {
            $options[implode(',', $codes)] = Brand::label($codes[0]);
        }
        natcasesort($options);

        return $options;
    }

    /**
     * Values of a product key (ITBRND, ITSCAT, ITORIGIN) over the products this user can see
     * (stock > 0 at their locations): brands and origins A-Z, years newest first.
     *
     * @return array<string, string>
     */
    public function filterValues(string $key): array
    {
        if ($this->filterValues === null) {
            $this->visibleStock([]); // builds the stock per item
            $this->filterValues = ['ITBRND' => [], 'ITSCAT' => [], 'ITORIGIN' => []];
            foreach ($this->available ?? [] as $code => $stock) {
                $row = $stock['total'] > 0 ? $this->feed()->product((string) $code) : null;
                if (! $row) {
                    continue;
                }
                $raw = $this->feed()->rawProduct($row);
                if (Brand::isDisabled($raw['ITBRND'] ?? null)) {
                    continue; // hidden brand: not in the lists either
                }
                foreach (['ITBRND', 'ITORIGIN'] as $k) {
                    $v = trim((string) ($raw[$k] ?? ''));
                    if ($v !== '') {
                        $this->filterValues[$k][$v] = $v;
                    }
                }
                $year = rtrim(trim((string) ($raw['ITSCAT'] ?? '')), '.');
                if (ctype_digit($year)) {
                    $this->filterValues['ITSCAT'][$year] = $year;
                }
            }
            uksort($this->filterValues['ITBRND'], 'strnatcasecmp');
            uksort($this->filterValues['ITORIGIN'], 'strnatcasecmp');
            krsort($this->filterValues['ITSCAT'], SORT_NUMERIC);
        }

        return $this->filterValues[$key] ?? [];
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
            if ((string) $r[FeedRepository::S_CODE] === $code && $store !== '') {
                $out[$store] = ($out[$store] ?? 0) + (int) ($r[FeedRepository::S_QTY] ?? 0);
            }
        }
        $out = ReservedStock::apply($code, $out, ReservedStock::ALL_CARTS); // minus open orders and carts (the user's own too)
        if ($allowed !== null) {
            $out = array_intersect_key($out, array_flip($allowed));
        }
        ksort($out, SORT_NATURAL);

        return $out;
    }

    /** Eye button on the Stock column: stock per store, capped like the column. */
    private function storeStockAction(): Action
    {
        return Action::make('storeStock')
            ->modalHeading(fn (array $record) => '#'.$record['ITCODE'].' · stock per store')
            ->modalDescription(fn (array $record) => CartService::lineName($record))
            ->modalContent(function (array $record) {
                $details = $this->stockDetails($record); // stores without stock are not listed

                return view('portal.partials.store-stock-table', ['stores' => $details['stores'], 'total' => $details['total']]);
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
     * Stock per store for the hover card and the eye pop-up (only stores with stock), e.g.
     * ["stores" => ["001" => "40", "002" => "6"], "total" => "46", "has" => true].
     *
     * @return array{stores: array<string, string>, total: string, has: bool}
     */
    public function stockDetails(array $record): array
    {
        $v = $this->visibleStock($record);
        $stores = array_map(fn ($s) => VisibleStock::label($s['qty']), array_filter($v['stores'], fn ($s) => $s['qty'] > 0));

        return ['stores' => $stores, 'total' => VisibleStock::label($v['total']), 'has' => $v['total'] > 0];
    }

    /** @return array{stores: array<string, array{qty: int, more: bool}>, total: int, more: bool} */
    private function visibleStock(array $record): array
    {
        if ($this->available === null) {
            $perStore = [];
            $allowed = $this->allowedLocations();
            foreach ($this->feed()->stock() as $r) {
                $store = (string) $r[FeedRepository::S_WAREHOUSE];
                $code = (string) $r[FeedRepository::S_CODE];
                $perStore[$code][$store] = ($perStore[$code][$store] ?? 0) + (int) ($r[FeedRepository::S_QTY] ?? 0);
            }
            // open orders and carts (the user's own too: 40 max, 39 in my cart → 1 left), taken off each store's max qty
            $held = ReservedStock::heldAll($perStore, ReservedStock::ALL_CARTS);
            $keep = $allowed === null ? null : array_flip($allowed);
            $user = Portal::user();
            $this->available = [];
            foreach ($perStore as $code => $stores) {
                $stores = $keep === null ? $stores : array_intersect_key($stores, $keep);
                ksort($stores, SORT_NATURAL);
                $this->available[$code] = VisibleStock::forStores($stores, $user, $held[$code] ?? []);
            }
        }

        return $this->available[(string) ($record['ITCODE'] ?? '')] ?? ['stores' => [], 'total' => 0, 'more' => false];
    }

    /** Order Qty the list starts at (a starting value only, not a limit: any quantity up to the available stock can be chosen). */
    public const DEFAULT_QTY = 4;

    /** Order Qty starts at 4, or at everything available when fewer than 4 can be ordered. */
    private function defaultQty(array $record): int
    {
        return max(1, min(self::DEFAULT_QTY, self::QTY_LIST_LIMIT, $this->stockFor($record)));
    }

    private function canOrder(array $record): bool
    {
        return $this->priceFor($record) !== null && $this->stockFor($record) > 0;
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

        $this->dispatch(CartButton::EVENT);
        // pop-up in the middle of the screen: Proceed to cart / Continue shopping
        $row = $this->feed()->product($code);
        $this->addedName = ($row ? CartService::lineName($this->feed()->rawProduct($row)) : null) ?? '#'.$code;
        $this->dispatch('open-modal', id: 'added-to-cart');
    }

    /** Export = the company's Shop fields (Company → Field access → Customer), no column picker. */
    protected function fixedExportColumns(): ?array
    {
        $out = [];
        foreach ($this->jsonColumns() as $column) {
            if ($column->getName() !== 'order_qty') {
                $out[$column->getName()] = (string) $column->getLabel();
            }
        }

        return $out;
    }

    /** Prices, stock and stores of the signed-in portal user. */
    protected function exportSpec(): array
    {
        return ['shop_user' => Portal::user()?->getKey(), 'shop_locations' => $this->allowedLocations(), 'headers' => $this->fixedExportColumns()];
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
