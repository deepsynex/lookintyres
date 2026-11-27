<?php

namespace App\Portal\Pages;

use App\Feed\FeedRepository;
use App\Feed\FieldSet;
use App\Filament\Support\BrowsesFeed;
use App\Models\Order;
use App\Portal\Portal;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Support\Facades\DB;

/**
 * Customer portal Product browser, shop style: Code, Description, Size, Unit Price, Origin, Brand,
 * Year, Offer, Order Qty and an Add-to-cart button per row. Values come straight from the product
 * JSON file (ITCODE, ITDESC, CPRICE1 as the unit price, ITORIGIN, ITBRND, ITSCAT, OFFER); the size is read from the
 * description, the brand name from config/brands.php. Quantities are limited to the stock at the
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

    /** Highest quantity offered in the Order Qty list. */
    private const MAX_QTY = 50;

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

    /** The company's "Locations" tab: only stock (and products stocked) at these locations. */
    protected function allowedLocations(): ?array
    {
        return Portal::company()?->locationList();
    }

    protected function jsonColumns(): array
    {
        return [
            TextColumn::make('ITCODE')->label('Code')->sortable()->formatStateUsing(fn ($state) => '#'.$state)->fontFamily('mono'),
            TextColumn::make('ITDESC')->label('Description')->sortable()->wrap()->weight('medium'),
            TextColumn::make('size')->label('Size')->sortable()->state(fn (array $record) => self::size($record['ITDESC'] ?? null))->placeholder('—'),
            TextColumn::make(self::PRICE_KEY)->label('Unit Price')->sortable()->badge()->color('success')
                ->formatStateUsing(fn ($state) => self::price($state))->placeholder('—'),
            TextColumn::make('ITORIGIN')->label('Origin')->sortable()->placeholder('—'),
            TextColumn::make('ITBRND')->label('Brand')->sortable()->formatStateUsing(fn ($state) => self::brand($state))->placeholder('—'),
            TextColumn::make('ITSCAT')->label('Year')->sortable()->formatStateUsing(fn ($state) => rtrim((string) $state, '.'))->placeholder('—'),
            TextColumn::make('OFFER')->label('Offer')->sortable()->placeholder('—'),
            SelectColumn::make('order_qty')->label('Order Qty')->sortable()
                ->options(fn (array $record) => self::qtyOptions($this->stockFor($record)))
                ->state(fn (array $record) => $this->qty[$record['ITCODE']] ?? 1)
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
            'order_qty' => fn (array $row) => $this->stockFor($raw($row)),
            default => null,
        };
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

    public static function brand(?string $code): ?string
    {
        return $code === null || $code === '' ? null : (config('brands.'.$code) ?? $code);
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

    private function canOrder(array $record): bool
    {
        return self::price($record[self::PRICE_KEY] ?? null) !== null && $this->stockFor($record) > 0;
    }

    /** Adds the item to the company's open cart (orders.order_status = cart). */
    public function addToCart(array $record): void
    {
        $company = Portal::company();
        $code = (string) ($record['ITCODE'] ?? '');
        $item = $this->feed()->product($code) ? $this->feed()->rawProduct($this->feed()->product($code)) : null;
        if (! $company || ! $item || ! $this->canOrder($item)) {
            Notification::make()->warning()->title('This item cannot be ordered right now.')->send();

            return;
        }
        $qty = min(max(1, (int) ($this->qty[$code] ?? 1)), $this->stockFor($item));

        DB::transaction(function () use ($company, $item, $code, $qty) {
            $order = Order::query()->firstOrCreate(
                ['customer_id' => $company->id, 'order_status' => 'cart'],
                ['order_number' => 'CART-'.$company->id.'-'.now()->format('YmdHis'), 'currency' => config('api.currency', 'AED')],
            );
            $line = $order->items()->firstOrNew(['sku' => $code]);
            $line->fill([
                'product_name' => $item['ITDESC'] ?? $code,
                'product_description' => $item['ITDESC'] ?? null,
                'quantity' => (float) ($line->quantity ?? 0) + $qty,
                'unit_price' => (float) $item[self::PRICE_KEY],
                'tax_percent' => (float) ($item['VATPER'] ?? 0),
                'item_status' => 'active',
            ]);
            $line->line_subtotal = round($line->quantity * $line->unit_price, 2);
            $line->tax_amount = round($line->line_subtotal * $line->tax_percent / 100, 2);
            $line->line_total = $line->line_subtotal + $line->tax_amount;
            $line->save();

            $items = $order->items()->get();
            $order->update([
                'subtotal' => $items->sum('line_subtotal'),
                'tax_amount' => $items->sum('tax_amount'),
                'grand_total' => $items->sum('line_total'),
            ]);
        });

        Notification::make()->success()->title("Added {$qty} × #{$code} to your cart")->body($item['ITDESC'] ?? null)->send();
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
