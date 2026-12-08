<?php

namespace App\Filament\Pages;

use App\Feed\FeedRepository;
use App\Feed\FieldSet;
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
 * with the store's name (Admin → Feed → Locations). Staff never see cost / special-price keys.
 */
class FeedProducts extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'filament.pages.feed-browser';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCube;

    protected static string|UnitEnum|null $navigationGroup = 'Feed';

    protected static ?string $navigationLabel = 'Products';

    protected static ?string $title = 'Feed browser: products';

    protected static ?int $navigationSort = 1;

    /** Shown by default; every other key can be switched on in the column picker. */
    private const DEFAULT_KEYS = ['ITCODE', 'ITDESC', 'ITBRND', 'ITCATE', 'ITGRP', 'ITSIZE', 'ITORIGIN', 'STOCK', 'WPRICE', 'WEBPRICE', 'SPRICE', 'FITTPRICE'];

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

    public function table(Table $table): Table
    {
        $stores = Product::storeCodes();

        return Standard::table($table)
            ->query(fn () => Product::query()->withStoreStock($stores))
            ->defaultSort('code')
            ->columns($this->columns($stores))
            ->searchable()
            ->searchPlaceholder('Search code, description, brand…')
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
            ->recordActions([$this->editNameAction(), $this->viewAction()]);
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
                if ($key !== 'ITGRP') {
                    $col->searchable(query: fn (Builder $query, string $search) => $query->orWhere($real, 'like', '%'.$search.'%'));
                }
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
            $cols[] = $col;
            if ($key === 'ITDESC') {
                $cols[] = self::proposedNameColumn();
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
                $name = Location::nameFor($code);
                $lines[] = '<div class="flex justify-between gap-4"><span><span class="font-mono font-semibold">'.e($code).'</span>'
                    .($name ? ' '.e($name) : '').'</span><span class="font-semibold">'.e((string) ((float) $qty + 0)).'</span></div>';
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
            ->sortable()->placeholder('—')->alignEnd()->toggleable()
            ->formatStateUsing(fn ($state) => $state === null ? null : (float) $state + 0)
            ->badge()->color(fn ($state) => $state > 0 ? 'success' : ($state < 0 ? 'danger' : 'gray')), $stores);
    }

    /** Typed by an admin (Edit); the feed sync keeps it. */
    private static function proposedNameColumn(): TextColumn
    {
        return TextColumn::make('proposed_name')->label('Proposed product name')->placeholder('—')->wrap()
            ->searchable()->sortable()->color('primary');
    }

    /** Edit: the proposed product name (shown in the Shop and API, and the name on new orders). */
    private function editNameAction(): Action
    {
        return Action::make('editName')->label('Edit')->icon('heroicon-o-pencil-square')
            ->modalHeading(fn (Product $r) => 'Edit item '.$r->code)
            ->modalDescription(fn (Product $r) => $r->description)
            ->fillForm(fn (Product $r) => ['proposed_name' => $r->proposed_name])
            ->schema([
                TextInput::make('proposed_name')->label('Proposed product name')->maxLength(255)
                    ->helperText('Shown in the Shop and the API (when ticked in the Field access of the company) and used as the product name on new orders. Empty = the description. Kept when the feed updates.'),
            ])
            ->action(function (Product $record, array $data) {
                $record->update(['proposed_name' => trim((string) ($data['proposed_name'] ?? '')) ?: null]);
                Notification::make()->success()->title('Saved')->send();
            });
    }

    private function viewAction(): Action
    {
        return Action::make('viewItem')->label('View')->icon('heroicon-o-eye')->color('gray')
            ->modalHeading(fn (Product $r) => 'Item '.$r->code)
            ->modalWidth('3xl')->modalSubmitAction(false)->modalCancelActionLabel('Close')
            ->modalContent(fn (Product $r) => view('filament.components.feed-item-json', [
                'item' => array_intersect_key($r->data ?? [], array_flip(self::visibleKeys())),
                'stock' => $r->stocks()->orderBy('location')->get()->map(fn ($s) => $s->data ?? [])->all(),
            ]));
    }
}
