<?php

namespace App\Filament\Pages;

use App\Feed\FeedRepository;
use App\Feed\FieldSet;
use App\Feed\FieldCatalogue;
use App\Filament\Exports\ProductExporter;
use App\Filament\Support\Standard;
use App\Models\Brand;
use App\Models\Location;
use App\Models\Product;
use App\Support\AdminAccess;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\HtmlString;
use UnitEnum;

/**
 * Feed Browser: Products, read from the database (products / stocks / locations tables, filled by
 * every feed build). Read-only: the FTP files are the only source (PLAN §8.3). The headers are the
 * product file's JSON keys; after STOCK there is one stock column per store (stocks table), headed
 * with the store's name (Admin → Settings → Locations). Staff never see cost / special-price keys.
 */
class FeedProducts extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'filament.pages.feed-browser';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCube;

    protected static string|UnitEnum|null $navigationGroup = 'Products'; // its own link in the header, between Customers and API (topbar.blade.php)

    protected static ?string $navigationLabel = 'Products';

    protected static ?string $title = 'Feed browser: products';

    protected static ?int $navigationSort = 1;

    /** Shown by default; every other key can be switched on in the column picker. */
    private const DEFAULT_KEYS = ['ITCODE', 'ITDESC', 'ITBRND', 'ITCATE', 'ITGRP', 'ITSIZE', 'ITORIGIN', 'STOCK', 'WPRICE', 'WEBPRICE', 'SPRICE', 'FITTPRICE'];

    /** File keys without a column of their own that the search box also looks in. */
    private const JSON_SEARCH = ['ITCATE', 'ITORIGIN'];

    /** Indexed columns used for search / sort instead of the JSON text. */
    private const REAL_COLUMNS = ['ITCODE' => 'code', 'ITDESC' => 'description', 'ITBRND' => 'brand_code', 'ITGRP' => 'item_group'];

    public static function canAccess(): bool
    {
        return AdminAccess::allows(static::class) && parent::canAccess() && Schema::hasTable('products'); // role section (System → Roles)
    }

    /** The feed summary line above the table is for the snapshot pages; this page has its own count. */
    public function showsFeedSummary(): bool
    {
        return false;
    }

    /** Product-file keys this viewer may see, in file order. */
    public static function visibleKeys(): array
    {
        $hidden = Standard::isSuperAdmin() || ! auth('web')->check() ? [] : FieldSet::sensitiveJsonKeys();

        return array_values(array_filter(Product::dataKeys(), fn ($k) => ! in_array($k, $hidden, true)));
    }

    /** New key: column choices saved before the store columns became unticked by default are not reused. */
    public function getTableColumnsSessionKey(): string
    {
        return $this->getTableSessionKey('columns_v2');
    }

    public function table(Table $table): Table
    {
        $stores = Product::storeCodes();

        return Standard::table($table)
            ->query(fn () => Product::query()->withStoreStock($stores))
            ->defaultSort('code')
            ->columns($this->columns($stores))
            ->searchable()
            ->searchPlaceholder('Search code, size code, brand, description, proposed name, origin…')
            ->filters([
                SelectFilter::make('brand')->label('Brand')->multiple()->attribute('brand_code')
                    ->options(fn () => Product::query()->whereNotNull('brand_code')->distinct()->orderBy('brand_code')->pluck('brand_code')
                        ->mapWithKeys(fn ($c) => [$c => Brand::label($c).($c !== Brand::label($c) ? " ($c)" : '')])->all()),
                SelectFilter::make('item_group')->label('Group')->multiple()
                    ->options(fn () => Product::query()->whereNotNull('item_group')->distinct()->orderBy('item_group')->pluck('item_group', 'item_group')->all()),
                SelectFilter::make('store')->label('Stock at store')->multiple()
                    ->options(fn () => collect($stores)->mapWithKeys(fn ($c) => [$c => Location::label($c)])->all())
                    ->query(fn (Builder $query, array $data) => $query->when($data['values'] ?? [], fn ($q, $codes) => $q->whereHas('stocks', fn ($s) => $s->whereIn('location', $codes)->where('quantity', '>', 0)))),
                TernaryFilter::make('in_stock')->label('In stock')
                    ->queries(true: fn ($query) => $query->where('stock_total', '>', 0), false: fn ($query) => $query->where('stock_total', '<=', 0)),
            ])
            ->deferFilters(false)
            ->emptyStateHeading('No products in the database yet')
            ->emptyStateDescription('They are copied in by every feed build (Admin → Feed builds → Rebuild now).')
            ->headerActions([Standard::export(ProductExporter::class, 'feed_products')])
            ->recordActions([$this->editNameAction(), $this->resetEditsAction(), $this->viewAction()]);
    }

    /** @param  list<string>  $stores */
    private function columns(array $stores): array
    {
        $cols = [];
        foreach (self::visibleKeys() as $key) {
            $col = TextColumn::make($key)->label($key)->placeholder('—')
                ->getStateUsing(fn (Product $r) => $r->data[$key] ?? null)
                ->formatStateUsing(fn ($state) => FeedRepository::jsonCell($state))
                ->toggleable(isToggledHiddenByDefault: ! in_array($key, self::DEFAULT_KEYS, true));
            if (isset(self::REAL_COLUMNS[$key])) {
                $real = self::REAL_COLUMNS[$key];
                $col->sortable(query: fn (Builder $query, string $direction) => $query->orderBy($real, $direction));
                if ($key === 'ITBRND') {
                    // the brand code ("BR") or its full name ("BRIDGESTONE")
                    $col->searchable(query: fn (Builder $query, string $search) => $query->orWhere($real, 'like', '%'.$search.'%')
                        ->orWhereIn($real, array_keys(array_filter(Brand::map(), fn ($name) => stripos((string) $name, $search) !== false))));
                } elseif ($key !== 'ITGRP') {
                    $col->searchable(query: fn (Builder $query, string $search) => $query->orWhere($real, 'like', '%'.$search.'%'));
                }
            } elseif (in_array($key, self::JSON_SEARCH, true)) {
                // size code (2756517 = 275/65R17) and origin have no column of their own: searched and sorted in the JSON
                $col->searchable(query: fn (Builder $query, string $search) => $query->orWhere('data->'.$key, 'like', '%'.$search.'%'))
                    ->sortable(query: fn (Builder $query, string $direction) => $query->orderByRaw("JSON_EXTRACT(data, '$.$key') ".($direction === 'desc' ? 'desc' : 'asc')));
            } elseif (preg_match('/^[A-Za-z0-9_]+$/', $key)) {
                // any other key: sorted by its JSON value (numbers as numbers)
                $col->sortable(query: fn (Builder $query, string $direction) => $query->orderByRaw("JSON_EXTRACT(data, '$.$key') ".($direction === 'desc' ? 'desc' : 'asc')));
            }
            match ($key) {
                'ITCODE' => $col->fontFamily('mono'),
                'ITDESC' => $col->wrap()->weight('medium'),
                'ITBRND' => $col->formatStateUsing(fn ($state) => Brand::label($state))->description(fn (Product $r) => Brand::nameFor($r->brand_code) ? $r->brand_code : null),
                'STOCK' => $col->badge()->color(fn ($state) => $state > 0 ? 'success' : ($state < 0 ? 'danger' : 'gray'))
                    ->tooltip(fn (Product $r) => self::stockTooltip($r, $stores)), // opens above the badge
                default => null,
            };
            // keep the table inside the screen: secondary columns only from 1700 px up on desktop (no sideways scroll);
            // phones / tablets still list them under the row
            if (in_array($key, ['ITCATE', 'ITGRP', 'ITORIGIN', 'FITTPRICE'], true)) {
                $col->extraHeaderAttributes(['class' => 'lg:max-[1700px]:hidden'])->extraCellAttributes(['class' => 'lg:max-[1700px]:hidden']);
            }
            $cols[] = $col;
            if ($key === 'ITDESC') {
                $cols[] = self::proposedNameColumn();
                $cols[] = self::editedColumn();
            }
            if ($key === 'STOCK') {
                array_push($cols, ...$this->storeColumns($stores));
            }
        }
        if (! in_array('STOCK', self::visibleKeys(), true)) {
            array_push($cols, ...$this->storeColumns($stores));
        }

        return $cols;
    }

    /**
     * One column per store with stock rows: the item's stock there ("—" = no stock row).
     *
     * @param  list<string>  $stores
     */
    /**
     * Hover text for STOCK: each store that has stock for the item (name and quantity), from the
     * store columns already loaded with the row.
     *
     * @param  list<string>  $stores
     */
    public static function stockTooltip(Product $r, array $stores): HtmlString
    {
        $lines = [];
        foreach ($stores as $code) {
            $qty = $r->getAttribute(Product::storeColumn($code));
            if ($qty !== null && (float) $qty != 0) {
                $lines[] = '<div class="flex justify-between gap-4"><span>'.e((string) Location::label($code)).'</span><span class="font-semibold">'.e((string) ((float) $qty + 0)).'</span></div>';
            }
        }

        return new HtmlString($lines === []
            ? 'No stock at any store'
            : '<div class="space-y-0.5 text-start"><div class="mb-1 text-xs opacity-70">Stock per store</div>'.implode('', $lines).'</div>');
    }

    private function storeColumns(array $stores): array
    {
        $off = Location::disabledCodes();

        return array_map(fn (string $code) => TextColumn::make(Product::storeColumn($code))
            ->label(Location::label($code).(in_array($code, $off, true) ? ' (disabled)' : ''))
            ->sortable()->placeholder('—')->alignEnd()->toggleable(isToggledHiddenByDefault: true) // per-store stock: ticked in the column picker when wanted
            ->formatStateUsing(fn ($state) => $state === null ? null : (float) $state + 0)
            ->badge()->color(fn ($state) => $state > 0 ? 'success' : ($state < 0 ? 'danger' : 'gray')), $stores);
    }

    /** "3 edited": fields changed in Edit (the feed copy keeps them); hover for which. */
    private static function editedColumn(): TextColumn
    {
        return TextColumn::make('overrides')->label('Edited')->extraHeaderAttributes(['class' => 'lg:max-xl:hidden'])->extraCellAttributes(['class' => 'lg:max-xl:hidden'])->badge()->color('warning')->placeholder('—')->toggleable()
            ->state(fn (Product $r) => ($n = count($r->overrideList())) ? "$n edited" : null)
            ->tooltip(fn (Product $r) => implode(', ', array_keys($r->overrideList())) ?: null);
    }

    /** Typed by an admin (Edit); the feed sync keeps it. */
    private static function proposedNameColumn(): TextColumn
    {
        return TextColumn::make('proposed_name')->label('Proposed product name')->placeholder('—')->wrap()->extraHeaderAttributes(['class' => 'lg:max-xl:hidden'])->extraCellAttributes(['class' => 'lg:max-xl:hidden'])
            ->searchable()->sortable()->color('primary');
    }

    /**
     * Edit: the proposed product name and every product field except the item code, the description
     * and the stock. A field that differs from the feed file is kept as an override (products.overrides):
     * the feed copy lays it over the file row every time, so the Shop, cart, orders and API show it.
     */
    private function editNameAction(): Action
    {
        return Action::make('editName')->label('Edit')->icon('heroicon-o-pencil-square')
            ->modalHeading(fn (Product $r) => 'Edit item '.$r->code)
            ->modalDescription('Changes stay when the feed updates. A field that differs from the feed shows the feed value under it; type the feed value again (or use Reset edits) to follow the feed.')
            ->modalWidth('6xl')
            ->fillForm(function (Product $r) {
                $data = (array) $r->data;
                $out = ['ITCODE' => $r->code, 'ITDESC' => $data['ITDESC'] ?? $r->description, 'proposed_name' => $r->proposed_name];
                foreach (Product::editableKeys() as $key) {
                    $v = $data[$key] ?? null;
                    $out['f'][$key] = is_scalar($v) || $v === null ? $v : json_encode($v);
                }

                return $out;
            })
            ->schema(function (Product $r) {
                $file = $r->fileRow() ?? [];
                $over = $r->overrideList();
                $labels = array_map(fn ($f) => $f['label'] ?? null, FieldCatalogue::rows(withShortNamesNotInFile: false));
                $fields = [];
                foreach (Product::editableKeys() as $key) {
                    $value = ((array) $r->data)[$key] ?? null;
                    if (is_array($value)) {
                        continue; // lists / objects: not a single value to type
                    }
                    $input = TextInput::make("f.$key")->label($key.(($labels[$key] ?? null) ? ' · '.$labels[$key] : ''))->validationAttribute($key);
                    // numbers in the file stay numbers (maxLength on a number box would mean "at most 500")
                    is_int($file[$key] ?? null) || is_float($file[$key] ?? null) ? $input->numeric() : $input->maxLength(500);
                    if (array_key_exists($key, $over)) {
                        $feedValue = $file[$key] ?? null;
                        $input->helperText('Edited · feed: '.($feedValue === null || $feedValue === '' ? 'empty' : (is_scalar($feedValue) ? (string) $feedValue : json_encode($feedValue))))
                            ->extraFieldWrapperAttributes(['class' => 'fi-product-edited']);
                    }
                    $fields[] = $input;
                }

                return [
                    Grid::make(['default' => 1, 'md' => 3])->schema([
                        TextInput::make('ITCODE')->label('Item code (ITCODE)')->disabled()->dehydrated(false),
                        TextInput::make('ITDESC')->label('Description (ITDESC)')->disabled()->dehydrated(false)->columnSpan(['md' => 2]),
                        TextInput::make('proposed_name')->label('Proposed product name')->maxLength(255)->columnSpanFull()
                            ->helperText('Shown in the Shop Description column and the API, and used as the product name on new orders. Empty = the description.'),
                    ]),
                    Section::make('Product fields')->compact()->schema([
                        Grid::make(['default' => 1, 'sm' => 2, 'lg' => 4])->schema($fields),
                    ]),
                ];
            })
            ->action(function (Product $record, array $data) {
                $record->proposed_name = trim((string) ($data['proposed_name'] ?? '')) ?: null;
                $record->saveEdits((array) ($data['f'] ?? []));
                $n = count($record->refresh()->overrideList());
                Notification::make()->success()->title('Saved')->body($n ? "$n field(s) differ from the feed." : 'Every field follows the feed.')->send();
            });
    }

    /** Reset edits: every field follows the feed file again (the proposed name stays). */
    private function resetEditsAction(): Action
    {
        return Action::make('resetEdits')->label('Reset edits')->icon('heroicon-o-arrow-uturn-left')->color('gray')
            ->visible(fn (Product $r) => $r->overrideList() !== [])
            ->requiresConfirmation()->modalHeading(fn (Product $r) => 'Use the feed values for item '.$r->code.'?')
            ->modalDescription(fn (Product $r) => 'Edited: '.implode(', ', array_keys($r->overrideList())).'. The proposed product name stays.')
            ->action(function (Product $record) {
                $record->saveEdits([]); // nothing differs: the file row again
                Notification::make()->success()->title('Feed values restored')->send();
            });
    }

    private function viewAction(): Action
    {
        return Action::make('viewItem')->label('View')->icon('heroicon-o-eye')->color('gray')
            ->modalHeading(fn (Product $r) => 'Item '.$r->code)
            ->modalWidth('6xl')->modalSubmitAction(false)->modalCancelActionLabel('Close') // wide: 3 columns of fields, no long scroll
            ->modalContent(fn (Product $r) => view('filament.components.feed-item-json', [
                'item' => array_intersect_key($r->data ?? [], array_flip(self::visibleKeys())),
                'stock' => $r->stocks()->orderBy('location')->get()->map(fn ($s) => $s->data ?? [])->all(),
            ]));
    }
}
