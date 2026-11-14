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

/** Feed Browser: Stock rows, incl. orphans (no matching product) and negative stock (PLAN §8.2). */
class FeedStock extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'filament.pages.feed-browser';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArchiveBox;

    protected static string|UnitEnum|null $navigationGroup = 'Feed';

    protected static ?string $navigationLabel = 'Stock';

    protected static ?string $title = 'Feed browser: stock';

    protected static ?int $navigationSort = 2;

    public function table(Table $table): Table
    {
        $feed = app(R::class);

        return $table
            ->records(fn (?array $filters, ?string $search, ?string $sortColumn, ?string $sortDirection, int|string $page, int|string $recordsPerPage) => $this->paginate($this->rows($filters ?? [], $search, $sortColumn, $sortDirection), (int) $page, (int) $recordsPerPage))
            ->columns([
                TextColumn::make('item_code')->label('Item code')->sortable()->fontFamily('mono'),
                TextColumn::make('warehouse')->sortable()->badge()->color('gray'),
                TextColumn::make('quantity')->numeric()->sortable()->alignEnd()
                    ->color(fn ($state) => $state > 0 ? 'success' : ($state < 0 ? 'danger' : 'gray')),
                IconColumn::make('orphan')->label('Orphan')->boolean()
                    ->trueIcon('heroicon-o-exclamation-triangle')->trueColor('warning')
                    ->falseIcon('heroicon-o-check-circle')->falseColor('gray')
                    ->tooltip('Stock row with no matching product (not shown under /products)'),
                TextColumn::make('description')->placeholder('—')->wrap(),
            ])
            ->filters($feed->available() ? [
                SelectFilter::make('warehouse')->multiple()->options(collect($feed->facets()['_warehouse'] ?? [])->mapWithKeys(fn ($n, $w) => [(string) $w => "$w ($n)"])->all())->query(fn ($query) => $query),
                Filter::make('qty')->label('Quantity')->schema([TextInput::make('min')->numeric()->label('Quantity from'), TextInput::make('max')->numeric()->label('Quantity to')])->columns(2)->query(fn ($query) => $query)
                    ->indicateUsing(fn (array $data) => filled($data['min'] ?? null) || filled($data['max'] ?? null) ? 'Quantity '.($data['min'] ?? '…').'–'.($data['max'] ?? '…') : null),
                Filter::make('negative')->label('Negative stock only')->toggle()->query(fn ($query) => $query),
                TernaryFilter::make('orphan')->label('Orphan (no product)')->query(fn ($query) => $query),
            ] : [])
            ->searchable()->searchPlaceholder('Item code…')
            ->striped()->deferFilters(false)
            ->headerActions([$this->exportAction()]);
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
            if ($sortColumn === 'description') {
                // description lives in the product snapshot; orphans (no product) sort last
                $descIdx = $feed->columns()['ITDESC'] ?? null;
                $desc = fn ($r) => $descIdx !== null ? ($feed->product($r[R::S_CODE])[$descIdx] ?? null) : null;
                usort($rows, function ($a, $b) use ($desc, $dir) {
                    [$x, $y] = [$desc($a), $desc($b)];
                    if ($x === null || $y === null) {
                        return ($x === null) <=> ($y === null);
                    }

                    return $dir * strnatcasecmp($x, $y);
                });
            } else {
                $idx = ['item_code' => R::S_CODE, 'warehouse' => R::S_WAREHOUSE, 'quantity' => R::S_QTY, 'orphan' => R::S_ORPHAN][$sortColumn] ?? R::S_CODE;
                usort($rows, fn ($a, $b) => $dir * ($a[$idx] <=> $b[$idx]));
            }
        }

        return array_values($rows);
    }

    private function paginate(array $rows, int $page, int $perPage): LengthAwarePaginator
    {
        $feed = app(R::class);
        $descIdx = $feed->available() ? ($feed->columns()['ITDESC'] ?? null) : null;
        $items = [];
        foreach (array_slice($rows, ($page - 1) * $perPage, $perPage) as $i => $r) {
            $key = $r[R::S_CODE].'@'.$r[R::S_WAREHOUSE];
            $items[$key] = [
                ArrayRecord::getKeyName() => $key,
                'item_code' => $r[R::S_CODE], 'warehouse' => $r[R::S_WAREHOUSE], 'quantity' => $r[R::S_QTY], 'orphan' => $r[R::S_ORPHAN],
                'description' => $descIdx !== null ? ($feed->product($r[R::S_CODE])[$descIdx] ?? null) : null,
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
                $w->addRow(Row::fromValues(['item_code', 'warehouse', 'quantity', 'orphan']));
                foreach ($rows as $r) {
                    $w->addRow(Row::fromValues([$r[R::S_CODE], $r[R::S_WAREHOUSE], $r[R::S_QTY], $r[R::S_ORPHAN] ? 'yes' : 'no']));
                }
                $w->close();
                activity('export')->causedBy(auth()->user())->event('exported')->withProperties(['module' => 'feed_stock', 'filters' => $labels, 'rows' => count($rows)])->log('Exported feed_stock');

                return response()->download($path)->deleteFileAfterSend();
            });
    }
}
