<?php

namespace App\Filament\Pages;

use App\Feed\FeedRepository as R;
use App\Filament\Support\Standard;
use App\Support\UserTime;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Page;
use Filament\Support\ArrayRecord;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\File;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\CSV\Writer as CsvWriter;
use OpenSpout\Writer\XLSX\Writer as XlsxWriter;
use UnitEnum;

/**
 * Feed Browser: Stock rows exactly as in the stock file — the column headers are the file's JSON keys
 * (ITCODE, STKLOC, STOCK …) — plus orphans (no matching product) and the product's ITDESC (PLAN §8.2).
 */
class FeedStock extends Page implements HasTable
{
    use InteractsWithTable;

    /** Extra columns that are not in the stock file. */
    private const ORPHAN = '_orphan';

    private const DESC = '_ITDESC';

    /** Shown by default; every other key of the stock file can be switched on in the column picker. */
    private const DEFAULT_KEYS = ['ITCODE', 'STKLOC', 'STOCK'];

    /** Cost keys of the stock file: only a Super Admin sees them. */
    private const COST_KEYS = ['OPRATE', 'OPVAL', 'WTD_AVG'];

    protected string $view = 'filament.pages.feed-browser';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArchiveBox;

    protected static string|UnitEnum|null $navigationGroup = 'Feed';

    protected static ?string $navigationLabel = 'Stock';

    protected static ?string $title = 'Feed browser: stock';

    protected static ?int $navigationSort = 2;

    public function table(Table $table): Table
    {
        $feed = app(R::class);

        $columns = [];
        foreach ($this->stockKeys() as $key) {
            $col = TextColumn::make($key)->label($key)->sortable()->placeholder('—')
                ->formatStateUsing(fn ($state) => R::jsonCell($state))
                ->toggleable(isToggledHiddenByDefault: ! in_array($key, self::DEFAULT_KEYS, true));
            if ($key === 'ITCODE') {
                $col->fontFamily('mono');
            }
            if ($key === 'STKLOC') {
                $col->badge()->color('gray');
            }
            if ($key === 'STOCK') {
                $col->alignEnd()->color(fn ($state) => $state > 0 ? 'success' : ($state < 0 ? 'danger' : 'gray'));
            }
            $columns[] = $col;
        }
        $columns[] = IconColumn::make(self::ORPHAN)->label('Orphan')->boolean()->sortable()
            ->trueIcon('heroicon-o-exclamation-triangle')->trueColor('warning')
            ->falseIcon('heroicon-o-check-circle')->falseColor('gray')
            ->tooltip('Stock row with no matching product in the product file');
        $columns[] = TextColumn::make(self::DESC)->label('ITDESC (product)')->sortable()->placeholder('—')->wrap();

        return $table
            ->records(fn (?array $filters, ?string $search, ?string $sortColumn, ?string $sortDirection, int|string $page, int|string $recordsPerPage) => $this->paginate($this->rows($filters ?? [], $search, $sortColumn, $sortDirection), (int) $page, (int) $recordsPerPage))
            ->columns($columns)
            ->filters($feed->available() ? [
                SelectFilter::make('warehouse')->label('STKLOC (warehouse)')->multiple()->options(collect($feed->facets()['_warehouse'] ?? [])->mapWithKeys(fn ($n, $w) => [(string) $w => "$w ($n)"])->all())->query(fn ($query) => $query),
                Filter::make('qty')->label('STOCK')->schema([TextInput::make('min')->numeric()->label('STOCK from'), TextInput::make('max')->numeric()->label('STOCK to')])->columns(2)->query(fn ($query) => $query)
                    ->indicateUsing(fn (array $data) => filled($data['min'] ?? null) || filled($data['max'] ?? null) ? 'STOCK '.($data['min'] ?? '…').'–'.($data['max'] ?? '…') : null),
                Filter::make('negative')->label('Negative STOCK only')->toggle()->query(fn ($query) => $query),
                TernaryFilter::make('orphan')->label('Orphan (no product)')->query(fn ($query) => $query),
            ] : [])
            ->searchable()->searchPlaceholder('ITCODE…')
            ->striped()->deferFilters(false)
            ->headerActions([$this->exportAction()]);
    }

    /**
     * The keys of the stock file, in file order.
     *
     * @return list<string>
     */
    private function stockKeys(): array
    {
        $feed = app(R::class);
        if (! $feed->available()) {
            return ['ITCODE', 'STKLOC', 'STOCK'];
        }
        $keys = [];
        foreach (array_slice($feed->stock(), 0, 200) as $r) {
            foreach (array_keys(R::rawStock($r)) as $k) {
                $keys[(string) $k] = true;
            }
        }

        $hidden = Standard::isSuperAdmin() ? [] : self::COST_KEYS;

        return array_values(array_diff(array_keys($keys), $hidden)) ?: ['ITCODE', 'STKLOC', 'STOCK'];
    }

    private function rows(array $filters, ?string $search, ?string $sortColumn, ?string $sortDirection): array
    {
        $feed = app(R::class);
        if (! $feed->available()) {
            return [];
        }
        $wh = $filters['warehouse']['values'] ?? [];
        $min = $filters['qty']['min'] ?? null;
        $max = $filters['qty']['max'] ?? null;
        $neg = (bool) ($filters['negative']['isActive'] ?? false);
        $orphan = $filters['orphan']['value'] ?? null;
        $search = trim((string) $search);

        $rows = array_filter($feed->stock(), function ($r) use ($wh, $min, $max, $neg, $orphan, $search) {
            $q = $r[R::S_QTY];

            return (! $wh || in_array($r[R::S_WAREHOUSE], $wh, true))
                && (! filled($min) || ($q !== null && $q >= $min))
                && (! filled($max) || ($q !== null && $q <= $max))
                && (! $neg || ($q !== null && $q < 0))
                && ($orphan === null || $orphan === '' || (bool) $orphan === $r[R::S_ORPHAN])
                && ($search === '' || str_contains($r[R::S_CODE], $search));
        });

        if ($sortColumn) {
            $dir = $sortDirection === 'desc' ? -1 : 1;
            $descIdx = $feed->columns()['ITDESC'] ?? null;
            $value = match ($sortColumn) {
                self::DESC => fn ($r) => $descIdx !== null ? ($feed->product($r[R::S_CODE])[$descIdx] ?? null) : null,
                self::ORPHAN => fn ($r) => $r[R::S_ORPHAN],
                default => fn ($r) => R::rawStock($r)[$sortColumn] ?? null,
            };
            usort($rows, function ($a, $b) use ($value, $dir) {
                [$x, $y] = [$value($a), $value($b)];
                if ($x === null || $y === null) {
                    return ($x === null) <=> ($y === null); // empty values last
                }

                return $dir * (is_numeric($x) && is_numeric($y) ? ((float) $x <=> (float) $y) : strnatcasecmp((string) $x, (string) $y));
            });
        }

        return array_values($rows);
    }

    private function paginate(array $rows, int $page, int $perPage): LengthAwarePaginator
    {
        $feed = app(R::class);
        $descIdx = $feed->available() ? ($feed->columns()['ITDESC'] ?? null) : null;
        $keys = array_flip($this->stockKeys());
        $items = [];
        foreach (array_slice($rows, ($page - 1) * $perPage, $perPage) as $r) {
            $key = $r[R::S_CODE].'@'.$r[R::S_WAREHOUSE];
            $items[$key] = [ArrayRecord::getKeyName() => $key] + array_intersect_key(R::rawStock($r), $keys) + [
                self::ORPHAN => $r[R::S_ORPHAN],
                self::DESC => $descIdx !== null ? ($feed->product($r[R::S_CODE])[$descIdx] ?? null) : null,
            ];
        }

        return new LengthAwarePaginator($items, count($rows), $perPage, $page);
    }

    private function exportAction(): Action
    {
        return Action::make('export')->label('Export')->icon('heroicon-o-arrow-down-tray')->color('gray')
            ->modalDescription(function () {
                $n = number_format(count($this->rows($this->tableFilters ?? [], $this->getTableSearch(), null, null)));
                $labels = Standard::indicators($this);

                return $labels ? "Exporting $n records with filters: ".implode(', ', $labels).'.' : "No filter applied: exporting ALL $n records.";
            })
            ->schema([Radio::make('format')->options(['xlsx' => 'Excel (XLSX)', 'csv' => 'CSV (UTF-8)'])->default('xlsx')->inline()])
            ->action(function (array $data) {
                $rows = $this->rows($this->tableFilters ?? [], $this->getTableSearch(), $this->getTableSortColumn(), $this->getTableSortDirection());
                $labels = Standard::indicators($this);
                $keys = $this->stockKeys();
                $dir = storage_path('app/private/exports');
                File::ensureDirectoryExists($dir);
                $path = $dir.'/feed_stock_'.now()->format('Y-m-d_Hi').($labels ? '_filtered' : '').'.'.$data['format'];
                $w = $data['format'] === 'csv' ? new CsvWriter : new XlsxWriter;
                $w->openToFile($path);
                if ($w instanceof XlsxWriter) {
                    $w->getCurrentSheet()->setName('Filters applied');
                    $w->addRow(Row::fromValues(['Filters applied', implode('; ', $labels) ?: 'none']));
                    $w->addRow(Row::fromValues(['Exported by', auth()->user()?->email]));
                    $w->addRow(Row::fromValues(['Exported at', UserTime::format(now()).' '.UserTime::zone()]));
                    $w->addNewSheetAndMakeItCurrent()->setName('Data');
                } else {
                    $w->addRow(Row::fromValues(['# Filters applied: '.(implode('; ', $labels) ?: 'none').' | by '.auth()->user()?->email.' | '.UserTime::format(now()).' '.UserTime::zone()]));
                }
                // header = the stock file's JSON keys, then the orphan flag
                $w->addRow(Row::fromValues([...$keys, 'orphan']));
                foreach ($rows as $r) {
                    $raw = R::rawStock($r);
                    $w->addRow(Row::fromValues([...array_map(fn ($k) => R::jsonCell($raw[$k] ?? null), $keys), $r[R::S_ORPHAN] ? 'yes' : 'no']));
                }
                $w->close();
                activity('export')->causedBy(auth()->user())->event('exported')->withProperties(['module' => 'feed_stock', 'filters' => $labels, 'rows' => count($rows)])->log('Exported feed_stock');

                return response()->download($path)->deleteFileAfterSend();
            });
    }
}
