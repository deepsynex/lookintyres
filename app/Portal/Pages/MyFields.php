<?php

namespace App\Portal\Pages;

use App\Feed\FieldCatalogue;
use App\Portal\Portal;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Support\ArrayRecord;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\File;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;
use UnitEnum;

/**
 * My Fields (PLAN §8.4): every key of the product JSON file, exactly as the API returns it, with the
 * short filter / sort name when there is one. Read-only, with export. Not stored in the database.
 */
class MyFields extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'filament.pages.simple-table';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedListBullet;

    protected static ?string $navigationLabel = 'My fields';

    protected static string|UnitEnum|null $navigationGroup = 'API'; // one "API" dropdown in the header bar

    public function getSubheading(): ?string
    {
        return 'Every key of the product file, exactly as the API returns it. Filter or sort on any key by its own name, e.g. filter[WPRICE][gte]=500 or sort=-WPRICE; a short name works too.';
    }

    protected static ?string $title = 'My fields';

    protected static ?int $navigationSort = 6;

    /** Only for companies with API access (admin → company → API access). */
    public static function canAccess(): bool
    {
        return Portal::apiEnabled();
    }

    /** Filtered + sorted rows (the export uses the same list, so it follows the table). */
    private function rows(?array $filters = null, ?string $sortColumn = null, ?string $sortDirection = null): array
    {
        $group = $filters['group']['value'] ?? null;
        // every key of the product file, exactly as the API returns it (file order)
        $out = [];
        $allowed = Portal::company()->apiFieldKeys(); // admin → company → Field access → API; null = all
        foreach (FieldCatalogue::rows(withShortNamesNotInFile: false) as $key => $f) {
            if (($group && $f['group'] !== $group) || ($allowed !== null && ! in_array((string) $key, $allowed, true))) {
                continue;
            }
            $out[$key] = [ArrayRecord::getKeyName() => $key, 'key' => $key, 'short' => $f['api_key'], 'label' => $f['label'], 'type' => $f['type'], 'group' => $f['group']];
        }

        if ($sortColumn && in_array($sortColumn, ['key', 'short', 'label', 'group', 'type'], true)) {
            $dir = $sortDirection === 'desc' ? -1 : 1;
            uasort($out, fn ($a, $b) => $dir * strnatcasecmp((string) $a[$sortColumn], (string) $b[$sortColumn]));
        }

        return $out;
    }

    public function table(Table $table): Table
    {
        return $table
            ->records(fn (?array $filters, ?string $sortColumn, ?string $sortDirection, int|string $page, int|string $recordsPerPage) => new LengthAwarePaginator(
                array_slice($rows = $this->rows($filters, $sortColumn, $sortDirection), ((int) $page - 1) * (int) $recordsPerPage, (int) $recordsPerPage, true),
                count($rows),
                (int) $recordsPerPage,
                (int) $page,
            ))
            ->columns([
                TextColumn::make('key')->label('JSON key')->fontFamily('mono')->weight('medium')->sortable()->copyable(),
                TextColumn::make('short')->label('Short name')->fontFamily('mono')->sortable()->placeholder('—')->copyable(),
                TextColumn::make('label')->sortable()->placeholder('—'),
                TextColumn::make('group')->badge()->color('gray')->sortable(),
                TextColumn::make('type')->sortable(),
            ])
            ->filters([SelectFilter::make('group')->options(['Basic' => 'Basic', 'Size' => 'Size', 'Price' => 'Price', 'Cost' => 'Cost', 'Stock' => 'Stock', 'Other' => 'Other'])->query(fn ($query) => $query)])
            ->headerActions([
                Action::make('export')->label('Export')->icon('heroicon-o-arrow-down-tray')->color('gray')
                    ->action(function () {
                        $path = storage_path('app/private/exports/my_fields_'.Portal::company()->company_code.'_'.now()->format('Y-m-d_Hi').'.xlsx');
                        File::ensureDirectoryExists(dirname($path));
                        $w = new Writer;
                        $w->openToFile($path);
                        $w->addRow(Row::fromValues(['json_key', 'short_name', 'label', 'group', 'type']));
                        foreach ($this->rows($this->tableFilters, $this->getTableSortColumn(), $this->getTableSortDirection()) as $r) {
                            $w->addRow(Row::fromValues([$r['key'], $r['short'], $r['label'], $r['group'], $r['type']]));
                        }
                        $w->close();

                        return response()->download($path)->deleteFileAfterSend();
                    }),
            ]);
    }
}
