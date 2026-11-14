<?php

namespace App\Portal\Pages;

use App\Feed\FieldSet;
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

/** My Fields (PLAN §8.4): the fields this account receives, read-only, with export. */
class MyFields extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'filament.pages.simple-table';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedListBullet;

    protected static ?string $navigationLabel = 'My fields';

    protected static ?string $title = 'My fields';

    protected static ?int $navigationSort = 4;

    /** Filtered + sorted rows (the export uses the same list, so it follows the table). */
    private function rows(?array $filters = null, ?string $sortColumn = null, ?string $sortDirection = null): array
    {
        $group = $filters['group']['value'] ?? null;
        $out = [];
        foreach (FieldSet::forCompany(Portal::company())->fields as $key => $f) {
            if ($group && $f['group'] !== $group) {
                continue;
            }
            $out[$key] = [ArrayRecord::getKeyName() => $key, 'key' => $key, 'label' => $f['label'], 'type' => $f['type'], 'group' => $f['group'], 'description' => $f['description']];
        }

        if ($sortColumn && in_array($sortColumn, ['key', 'label', 'group', 'type', 'description'], true)) {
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
                TextColumn::make('key')->label('Field')->fontFamily('mono')->weight('medium')->copyable(),
                TextColumn::make('label'),
                TextColumn::make('group')->badge()->color('gray'),
                TextColumn::make('type'),
                TextColumn::make('description')->wrap(),
            ])
            ->filters([SelectFilter::make('group')->options(['Basic' => 'Basic', 'Size' => 'Size', 'Price' => 'Price', 'Cost' => 'Cost', 'Stock' => 'Stock'])->query(fn ($query) => $query)])
            ->headerActions([
                Action::make('export')->label('Export')->icon('heroicon-o-arrow-down-tray')->color('gray')
                    ->action(function () {
                        $path = storage_path('app/private/exports/my_fields_'.Portal::company()->company_code.'_'.now()->format('Y-m-d_Hi').'.xlsx');
                        File::ensureDirectoryExists(dirname($path));
                        $w = new Writer;
                        $w->openToFile($path);
                        $w->addRow(Row::fromValues(['field', 'label', 'group', 'type', 'description']));
                        foreach ($this->rows($this->tableFilters, $this->getTableSortColumn(), $this->getTableSortDirection()) as $r) {
                            $w->addRow(Row::fromValues([$r['key'], $r['label'], $r['group'], $r['type'], $r['description']]));
                        }
                        $w->close();

                        return response()->download($path)->deleteFileAfterSend();
                    }),
            ]);
    }
}
