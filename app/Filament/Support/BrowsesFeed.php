<?php

namespace App\Filament\Support;

use App\Exceptions\ApiException;
use App\Feed\DatabaseFeed;
use App\Feed\FeedExport;
use App\Feed\FeedRepository;
use App\Feed\FieldSet;
use App\Feed\ProductQuery;
use App\Feed\SizeSearch;
use App\Feed\Transformer;
use App\Jobs\ExportFeedJob;
use Filament\Actions\Action;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\ArrayRecord;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Product Browser over the live feed snapshot (PLAN §8.3 Feed Browser, §8.4 portal Product Browser).
 * Uses the SAME filter engine + field whitelist as the API; the export follows the filters (§8.1).
 */
trait BrowsesFeed
{
    /** The fields this viewer may see. */
    abstract protected function feedFields(): FieldSet;

    abstract protected function exportModule(): string;

    /** true = columns, item view and export use the JSON keys exactly as in the product file (admin). */
    protected function usesJsonKeys(): bool
    {
        return false;
    }

    /** true = only products with stock (> 0 at the viewer's locations); the customer portal hides the rest. */
    protected function onlyInStock(): bool
    {
        return false;
    }

    /** Stock locations this viewer may see, or null = all (customer portal: the company's Locations tab). */
    protected function allowedLocations(): ?array
    {
        return null;
    }

    /** Item codes (ITCODE) this viewer must not see (customer portal: all its stock held by open orders). */
    protected function hiddenCodes(): array
    {
        return [];
    }

    /** Brand codes (ITBRND) this viewer must not see (customer portal: brands switched off in the admin). */
    protected function hiddenBrands(): array
    {
        return [];
    }

    /** JSON keys this viewer must not see (JSON-key mode). */
    protected function hiddenJsonKeys(): array
    {
        return [];
    }

    /**
     * The JSON keys of the product file this viewer may see, in file order.
     *
     * @return list<string>
     */
    protected function jsonKeys(): array
    {
        $feed = $this->feed();
        if (! $feed->available()) {
            return [];
        }
        $hidden = $this->hiddenJsonKeys();

        // every key of the file, from all rows
        return array_values(array_filter($feed->productKeys(), fn ($k) => ! in_array($k, $hidden, true)));
    }

    /**
     * Shown by default (when present in the file); every other key can be switched on in the column picker.
     *
     * @return list<string>
     */
    protected function defaultJsonKeys(): array
    {
        $keys = $this->jsonKeys();
        $visible = array_values(array_intersect($keys, ['ITCODE', 'ITDESC', 'ITBRND', 'ITCATE', 'ITGRP', 'ITSIZE', 'ITORIGIN', 'STOCK', 'WPRICE', 'WEBPRICE', 'SPRICE', 'FITTPRICE']));

        return count($visible) >= 3 ? $visible : array_slice($keys, 0, 8);
    }

    /** One product row exactly as in the file, limited to the keys this viewer may see. */
    protected function jsonItem(array $row): array
    {
        return array_intersect_key($this->feed()->rawProduct($row), array_flip($this->jsonKeys()));
    }

    protected function feed(): FeedRepository
    {
        return app(FeedRepository::class);
    }

    public function table(Table $table): Table
    {
        $fields = $this->feedFields();
        $feed = $this->feed();

        return $this->configureFeedTable($table
            ->records(fn (?array $filters, ?string $search, ?string $sortColumn, ?string $sortDirection, int|string $page, int|string $recordsPerPage) => $this->feedRecords($filters ?? [], $search, $sortColumn, $sortDirection, (int) $page, (int) $recordsPerPage))
            ->columns($this->usesJsonKeys() ? $this->jsonColumns() : $this->feedColumns($fields))
            ->filters($feed->available() ? $this->feedFilters($fields) : [])
            ->filtersFormColumns(3)
            ->searchable()
            ->searchPlaceholder('Search description, code, brand…')
            ->striped()
            ->deferFilters(false)
            ->emptyStateHeading($feed->available() ? 'No items match these filters' : 'The feed has not been built yet')
            ->headerActions($this->exportInToolbar() ? [] : [$this->feedExportAction()])
            ->toolbarActions($this->exportInToolbar() ? [$this->feedExportAction()] : [])
            ->recordActions($this->feedRecordActions()));
    }

    /** Last say on the table (the customer portal puts its filter bar above the table). */
    protected function configureFeedTable(Table $table): Table
    {
        return $table;
    }

    /** Translate table state into the API's filter array. */
    public function feedQueryInput(?array $filters = null, ?string $search = null): array
    {
        $filters ??= $this->tableFilters ?? [];
        $f = [];
        $pick = fn (string $name, string $key = 'values') => $filters[$name][$key] ?? ($filters[$name]['value'] ?? null);

        foreach (['brand', 'origin', 'origin_code', 'rim_size', 'width', 'ratio', 'diameter', 'offer', 'category', 'group', 'year'] as $name) {
            $v = $pick($name);
            if (filled($v)) {
                $f[$name] = is_array($v) ? implode(',', $v) : $v;
            }
        }
        if (filled($wh = $pick('warehouse'))) {
            $f['warehouse'] = is_array($wh) ? implode(',', $wh) : $wh;
        }
        if ($allowed = $this->allowedLocations()) {
            // company "Locations" tab: only stock (and products stocked) at these locations
            $asked = isset($f['warehouse']) ? explode(',', $f['warehouse']) : $allowed;
            $f['warehouse'] = implode(',', array_intersect($asked, $allowed) ?: ['__none__']);
        }
        foreach (['price', 'fitting_price', 'special_price', 'cost'] as $num) {
            $min = $filters[$num.'_range']['min'] ?? null;
            $max = $filters[$num.'_range']['max'] ?? null;
            if (filled($min)) {
                $f[$num]['gte'] = $min;
            }
            if (filled($max)) {
                $f[$num]['lte'] = $max;
            }
        }
        $smin = $filters['stock_range']['min'] ?? null;
        $smax = $filters['stock_range']['max'] ?? null;
        if (filled($smin)) {
            $f['stock']['gte'] = $smin;
        }
        if (filled($smax)) {
            $f['stock']['lte'] = $smax;
        }
        $inStock = $filters['in_stock']['value'] ?? null;
        if ($inStock !== null && $inStock !== '') {
            $f['in_stock'] = $inStock ? '1' : '0';
        }
        $hasOffer = $filters['has_offer']['value'] ?? null;
        if ($hasOffer !== null && $hasOffer !== '') {
            $f['offer'] = ['empty' => $hasOffer ? 'false' : 'true'];
        }
        if (filled($size = $filters['size']['size'] ?? null)) {
            $f['size'] = $size;
        }

        if ($this->onlyInStock()) {
            $f['in_stock'] = '1'; // stock > 0 (at the viewer's locations)
        }

        // the table search box and/or a "keyword" filter (customer portal filter bar): every word must match
        $search = trim(($search ?? $this->getTableSearch() ?? '').' '.($filters['keyword']['keyword'] ?? ''));
        // a tyre size typed any way (205/55R16, 205-, 205 5516, 2055516 ...) matches that exact size
        if ($search !== '' && ! isset($f['size'])) {
            [$size, $rest] = SizeSearch::split($search);
            if ($size !== null) {
                $f['size'] = $size;
                $search = $rest;
            }
        }

        return ['filters' => $f, 'search' => $search !== '' ? $search : null];
    }

    protected function feedRecords(array $filters, ?string $search, ?string $sortColumn, ?string $sortDirection, int $page, int $perPage): LengthAwarePaginator
    {
        $feed = $this->feed();
        if (! $feed->available()) {
            return new LengthAwarePaginator([], 0, $perPage, $page);
        }
        $fields = $this->feedFields();
        $input = $this->feedQueryInput($filters, $search);
        try {
            $custom = $sortColumn ? $this->rowSortValue($sortColumn) : null;
            $query = (new ProductQuery($fields, $feed->columns()))
                ->filter($input['filters'])
                ->search($input['search'])
                ->sort($sortColumn && ! $custom ? ($sortDirection === 'desc' ? '-' : '').$sortColumn : null);
            $rows = $query->run($feed->products());
            if (($hide = $this->hiddenBrands()) && ($bi = $feed->columns()['ITBRND'] ?? null) !== null) {
                $hide = array_flip($hide);
                $rows = array_filter($rows, fn (array $r) => ! isset($hide[trim((string) ($r[$bi] ?? ''))]));
            }
            if (($drop = $this->hiddenCodes()) && ($ci = $feed->columns()['ITCODE'] ?? null) !== null) {
                $drop = array_flip($drop);
                $rows = array_filter($rows, fn (array $r) => ! isset($drop[(string) ($r[$ci] ?? '')]));
            }
            if ($custom) {
                // a column the page sorts itself (e.g. a value computed from the row); empty values last
                $dir = $sortDirection === 'desc' ? -1 : 1;
                uasort($rows, function (array $a, array $b) use ($custom, $dir) {
                    [$x, $y] = [$custom($a), $custom($b)];

                    return ($x === null || $y === null) ? (($x === null) <=> ($y === null)) : $dir * ($x <=> $y);
                });
            }
        } catch (ApiException $e) {
            Notification::make()->warning()->title($e->getMessage())->send();

            return new LengthAwarePaginator([], 0, $perPage, $page);
        }

        $total = count($rows);
        $slice = array_slice($rows, ($page - 1) * $perPage, $perPage, true);
        $items = [];
        if ($this->usesJsonKeys()) {
            foreach ($slice as $code => $row) {
                $items[(string) $code] = [ArrayRecord::getKeyName() => (string) $code] + $this->jsonItem($row);
            }

            return new LengthAwarePaginator($items, $total, $perPage, $page);
        }
        $t = new Transformer($fields->without('stocks'), $feed->columns(), false, $query->warehouses());
        foreach ($slice as $code => $row) {
            $items[(string) $code] = [ArrayRecord::getKeyName() => (string) $code] + $t->product($row);
        }

        return new LengthAwarePaginator($items, $total, $perPage, $page);
    }

    /** One column per JSON key; the header is the key itself (ITCODE, ITDESC, WPRICE ...). */
    protected function jsonColumns(): array
    {
        $visible = $this->defaultJsonKeys();
        $cols = [];
        foreach ($this->jsonKeys() as $key) {
            $col = TextColumn::make($key)->label($key)->sortable()->placeholder('—')
                ->formatStateUsing(fn ($state) => FeedRepository::jsonCell($state))
                ->toggleable(isToggledHiddenByDefault: ! in_array($key, $visible, true));
            if ($key === 'ITCODE') {
                $col->fontFamily('mono');
            }
            if ($key === 'ITDESC') {
                $col->wrap()->weight('medium');
            }
            // keep the table inside the screen: secondary columns only from 1700 px up on desktop (no sideways scroll);
            // phones / tablets still list them under the row
            if (in_array($key, ['ITCATE', 'ITGRP', 'ITORIGIN', 'FITTPRICE'], true)) {
                $col->extraHeaderAttributes(['class' => 'lg:max-[1700px]:hidden'])->extraCellAttributes(['class' => 'lg:max-[1700px]:hidden']);
            }
            if ($key === 'STOCK') {
                $col->badge()->color(fn ($state) => $state > 0 ? 'success' : ($state < 0 ? 'danger' : 'gray'));
            }
            $cols[] = $col;
        }

        return $cols;
    }

    protected function feedColumns(FieldSet $fields): array
    {
        $cols = [];
        foreach ($fields->fields as $key => $f) {
            if ($key === 'stocks') {
                continue;
            }
            $col = TextColumn::make($key)->label($f['label'])->sortable($f['sortable'])->placeholder('—');
            if ($f['type'] === 'number') {
                $col->numeric(decimalPlaces: in_array($f['group'], ['Price', 'Cost'], true) ? 2 : null)->alignEnd();
            }
            if ($f['sensitive']) {
                $col->color('danger');
            }
            if ($key === 'total_stock') {
                $col->badge()->color(fn ($state) => $state > 0 ? 'success' : ($state < 0 ? 'danger' : 'gray'));
            }
            if (in_array($key, ['category', 'group', 'origin_code', 'width', 'ratio', 'diameter', 'fitting_price'], true) || $f['group'] === 'Cost') {
                $col->toggleable(isToggledHiddenByDefault: true);
            } else {
                $col->toggleable();
            }
            if ($key === 'description') {
                $col->wrap()->weight('medium');
            }
            // keep the table inside the screen: secondary columns only on wide screens (no sideways scroll)
            if (in_array($key, ['origin', 'offer', 'special_price', 'special_price_1'], true)) {
                $col->visibleFrom('2xl');
            }
            $cols[] = $col;
        }

        return $cols;
    }

    protected function feedFilters(FieldSet $fields): array
    {
        $facets = $this->feed()->facets();
        $opts = function (string $apiKey) use ($fields, $facets): array {
            $json = $fields->get($apiKey)['json_key'] ?? null;
            $values = $json ? ($facets[$json] ?? []) : [];
            $out = [];
            foreach ($values as $v => $n) {
                $out[(string) $v] = "$v ($n)";
            }

            return $out;
        };

        $filters = [];
        foreach (['brand' => 'Brand', 'origin' => 'Origin', 'rim_size' => 'Rim size', 'width' => 'Width', 'ratio' => 'Ratio', 'diameter' => 'Diameter', 'offer' => 'Offer value'] as $key => $label) {
            if ($fields->has($key)) {
                $filters[] = SelectFilter::make($key)->label($label)->options($opts($key))->multiple()->searchable()->query(fn ($query) => $query);
            }
        }
        foreach (['price' => 'Price (AED)', 'fitting_price' => 'Fitting price', 'special_price' => 'Special price', 'cost' => 'Cost'] as $key => $label) {
            if ($fields->has($key)) {
                $filters[] = $this->rangeFilter($key.'_range', $label);
            }
        }
        if ($fields->has('total_stock') || $fields->has('stocks')) {
            $filters[] = $this->rangeFilter('stock_range', 'Stock');
            if (! $this->onlyInStock()) {
                $filters[] = TernaryFilter::make('in_stock')->label('In stock')->query(fn ($query) => $query);
            }
            $filters[] = SelectFilter::make('warehouse')->label('Warehouse')->multiple()
                ->options(collect($facets['_warehouse'] ?? [])->filter(fn ($n, $w) => ! $this->allowedLocations() || in_array((string) $w, $this->allowedLocations(), true))->mapWithKeys(fn ($n, $w) => [(string) $w => "$w ($n)"])->all())->query(fn ($query) => $query);
        }
        if ($fields->has('offer')) {
            $filters[] = TernaryFilter::make('has_offer')->label('Has offer')->query(fn ($query) => $query);
        }
        if ($fields->has('description') || $fields->has('width')) {
            $filters[] = Filter::make('size')->schema([TextInput::make('size')->label('Size')->placeholder('205/55R16')])
                ->query(fn ($query) => $query)->indicateUsing(fn (array $data) => ($data['size'] ?? null) ? 'Size '.$data['size'] : null);
        }

        return $filters;
    }

    protected function rangeFilter(string $name, string $label): Filter
    {
        return Filter::make($name)->label($label)
            ->schema([TextInput::make('min')->numeric()->label("$label from"), TextInput::make('max')->numeric()->label("$label to")])
            ->columns(2)
            ->query(fn ($query) => $query)
            ->indicateUsing(fn (array $data) => filled($data['min'] ?? null) || filled($data['max'] ?? null) ? "$label ".($data['min'] ?? '…').'–'.($data['max'] ?? '…') : null);
    }

    /** The "Feed updated … products … warehouses" line above the table. */
    public function showsFeedSummary(): bool
    {
        return true;
    }

    /** true = Export sits in the search row (left) instead of its own bar above the table. */
    protected function exportInToolbar(): bool
    {
        return false;
    }

    /** A column this page sorts itself: returns the sort value for a packed row, or null = sort through the API engine. */
    protected function rowSortValue(string $column): ?\Closure
    {
        return null;
    }

    /** Row actions (the customer portal replaces View with Add to cart). */
    protected function feedRecordActions(): array
    {
        return [$this->viewItemAction()];
    }

    protected function viewItemAction(): Action
    {
        return Action::make('viewItem')->label('View')->icon('heroicon-o-eye')->color('gray')
            ->modalHeading(fn (array $record) => 'Item '.$record[ArrayRecord::getKeyName()])
            ->modalWidth('6xl')->modalSubmitAction(false)->modalCancelActionLabel('Close') // wide: 3 columns of fields, no long scroll
            ->modalContent(function (array $record) {
                $feed = $this->feed();
                $row = $feed->product($record[ArrayRecord::getKeyName()]);
                if ($this->usesJsonKeys()) {
                    $code = $record[ArrayRecord::getKeyName()];
                    $stock = array_values(array_map([FeedRepository::class, 'rawStock'], array_filter($feed->stock(), fn ($s) => $s[FeedRepository::S_CODE] === $code)));

                    return view('filament.components.feed-item-json', ['item' => $row ? $this->jsonItem($row) : [], 'stock' => $stock]);
                }
                $fields = $this->feedFields();
                $item = $row ? (new Transformer($fields, $feed->columns(), includeStocks: $fields->has('stocks')))->product($row) : [];

                return view('filament.components.feed-item', ['item' => $item, 'fields' => $fields]);
            });
    }

    protected function feedFilterLabels(): array
    {
        return Standard::indicators($this);
    }

    /**
     * Export columns fixed by the page (no column picker), key => header; null = the user picks them.
     *
     * @return array<string, string>|null
     */
    protected function fixedExportColumns(): ?array
    {
        return null;
    }

    /** Extra export settings from the page (e.g. the portal user whose prices and stock are exported). */
    protected function exportSpec(): array
    {
        return [];
    }

    protected function feedExportAction(): Action
    {
        return Action::make('exportFeed')->label('Export')->icon('heroicon-o-arrow-down-tray')->color('gray')
            ->modalHeading('Export products')
            ->modalDescription(function () {
                $in = $this->feedQueryInput();
                $n = number_format(FeedExport::count($this->feedFields(), $in['filters'], $in['search'], $this->feedSource()));
                $labels = $this->feedFilterLabels();

                $text = $labels ? "Exporting $n records with filters: ".implode(', ', $labels).'.' : "No filter applied: exporting ALL $n records.";
                $fixed = $this->fixedExportColumns();

                return $fixed === null ? $text : $text.' Columns: '.implode(', ', $fixed).'.';
            })
            ->schema(fn () => [
                Radio::make('format')->options(['xlsx' => 'Excel (XLSX)', 'csv' => 'CSV (UTF-8)'])->default('xlsx')->inline()->required(),
                CheckboxList::make('columns')->label('Columns')->columns(3)->bulkToggleable()
                    ->visible(fn () => $this->fixedExportColumns() === null)
                    ->options(fn () => $this->usesJsonKeys()
                        ? array_combine($this->jsonKeys(), $this->jsonKeys())
                        : collect($this->feedFields()->without('stocks')->fields)->mapWithKeys(fn ($f, $k) => [$k => $f['label']])->all())
                    ->default(fn () => array_values(array_diff(
                        $this->usesJsonKeys() ? $this->defaultJsonKeys() : $this->feedFields()->without('stocks')->keys(),
                        array_keys(array_filter($this->toggledTableColumns ?? [], fn ($on) => $on === false)),
                    )))
                    ->required(),
            ])
            ->action(function (array $data) {
                $in = $this->feedQueryInput();
                $spec = [
                    'filters' => $in['filters'], 'search' => $in['search'],
                    'sort' => $this->getTableSortColumn() ? ($this->getTableSortDirection() === 'desc' ? '-' : '').$this->getTableSortColumn() : null,
                    'columns' => ($fixed = $this->fixedExportColumns()) === null ? $data['columns'] : array_keys($fixed),
                    'format' => $data['format'], 'module' => $this->exportModule(),
                    'user' => $this->exportUser()?->email ?? '', 'filter_labels' => $this->feedFilterLabels(),
                    'raw' => $this->usesJsonKeys(),
                    'source' => $this->feedSource(),
                ] + $this->exportSpec();
                $fields = $this->feedFields();
                $n = FeedExport::count($fields, $in['filters'], $in['search'], $this->feedSource());
                $this->logFeedExport($spec, $n);

                if ($n > FeedExport::SYNC_LIMIT) {
                    ExportFeedJob::dispatch($fields->fields, $spec, $this->exportUser(), $this->exportGuard());
                    Notification::make()->info()->title('Export started')->body(number_format($n).' rows: you will get a notification with the download link when it is ready.')->send();

                    return null;
                }

                return response()->download(FeedExport::write($fields, $spec))->deleteFileAfterSend();
            });
    }

    /** "database" when this page reads the database tables (DatabaseFeed), for the export. */
    protected function feedSource(): ?string
    {
        return $this->feed() instanceof DatabaseFeed ? 'database' : null;
    }

    protected function exportUser(): ?Model
    {
        return auth($this->exportGuard())->user();
    }

    protected function exportGuard(): string
    {
        return 'web';
    }

    protected function logFeedExport(array $spec, int $rows): void
    {
        activity('export')->causedBy($this->exportUser())->event('exported')
            ->withProperties(['module' => $spec['module'], 'filters' => $spec['filter_labels'], 'rows' => $rows, 'format' => $spec['format']])
            ->log('Exported '.$spec['module']);
    }
}
