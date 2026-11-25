<?php

namespace App\Filament\Pages;

use App\Feed\FeedRepository;
use App\Feed\FieldSet;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\ArrayRecord;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Pagination\LengthAwarePaginator;
use UnitEnum;

/**
 * API fields (read-only, NOT stored in the database): every key of the product JSON file, plus the
 * short filter / sort names from App\Feed\FieldSet and the JSON key each one points to.
 * Any JSON key can be used by its own name in the API (filter[WPRICE][gte]=500, sort=-WPRICE).
 */
class ApiFields extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'filament.pages.simple-table';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedListBullet;

    protected static string|UnitEnum|null $navigationGroup = 'API';

    protected static ?string $navigationLabel = 'API fields';

    protected static ?string $title = 'API fields';

    protected static ?string $slug = 'api-fields';

    protected static ?int $navigationSort = 1;

    public function getSubheading(): ?string
    {
        return 'Every key of the product file, as the API returns it. Filter or sort on any key by its own name (filter[WPRICE][gte]=500, sort=-WPRICE); a short name works too. Nothing here is stored in the database.';
    }

    /**
     * One row per JSON key: the keys of the current product file first (file order), then short names
     * whose key is not in the file.
     *
     * @return array<string, array<string, mixed>>
     */
    private function catalogue(): array
    {
        $byJson = [];
        foreach (FieldSet::DEFINITIONS as [$json, $api, $label, $type, $group, $sensitive, $desc]) {
            $byJson[$json] = compact('api', 'label', 'type', 'group', 'sensitive', 'desc');
        }
        $extraSensitive = FieldSet::EXTRA_SENSITIVE_JSON_KEYS;

        $feed = app(FeedRepository::class);
        $sample = [];
        if ($feed->available()) {
            foreach (array_slice($feed->products(), 0, 200, true) as $row) {
                foreach ($feed->rawProduct($row) as $k => $v) {
                    if (! array_key_exists($k, $sample) || $sample[$k] === null || $sample[$k] === '') {
                        $sample[(string) $k] = $v;
                    }
                }
            }
        }

        $rows = [];
        foreach ($sample as $key => $value) {
            $def = $byJson[$key] ?? null;
            $rows[$key] = [
                'json_key' => $key,
                'api_key' => $def['api'] ?? null,
                'label' => $def['label'] ?? null,
                'group' => $def['group'] ?? 'Other',
                'type' => match (true) {
                    is_int($value), is_float($value) => 'number',
                    is_bool($value) => 'boolean',
                    default => $def['type'] ?? 'string',
                },
                'sensitive' => (bool) ($def['sensitive'] ?? in_array($key, $extraSensitive, true)),
                'in_file' => true,
            ];
        }
        foreach ($byJson as $key => $def) {
            if (isset($rows[$key])) {
                continue;
            }
            $computed = str_starts_with($key, '_');
            $rows[$key] = [
                'json_key' => $computed ? '(from the stock file)' : $key,
                'api_key' => $def['api'],
                'label' => $def['label'],
                'group' => $def['group'],
                'type' => $def['type'],
                'sensitive' => $def['sensitive'],
                'in_file' => $computed,
            ];
        }

        return $rows;
    }

    private function rows(?array $filters, ?string $search, ?string $sortColumn, ?string $sortDirection): array
    {
        $group = $filters['group']['value'] ?? null;
        $sensitive = $filters['sensitive']['value'] ?? null;
        $inFile = $filters['in_file']['value'] ?? null;
        $search = mb_strtolower(trim((string) $search));

        $rows = array_filter($this->catalogue(), fn (array $r) => (! $group || $r['group'] === $group)
            && ($sensitive === null || $sensitive === '' || (bool) $sensitive === $r['sensitive'])
            && ($inFile === null || $inFile === '' || (bool) $inFile === $r['in_file'])
            && ($search === '' || str_contains(mb_strtolower($r['json_key'].' '.$r['api_key'].' '.$r['label']), $search)));

        if ($sortColumn && in_array($sortColumn, ['json_key', 'api_key', 'label', 'group', 'type'], true)) {
            $dir = $sortDirection === 'desc' ? -1 : 1;
            uasort($rows, fn ($a, $b) => $dir * strnatcasecmp((string) $a[$sortColumn], (string) $b[$sortColumn]));
        }

        foreach ($rows as $key => $r) {
            $rows[$key] = [ArrayRecord::getKeyName() => $key] + $r;
        }

        return $rows;
    }

    public function table(Table $table): Table
    {
        return $table
            ->records(fn (?array $filters, ?string $search, ?string $sortColumn, ?string $sortDirection, int|string $page, int|string $recordsPerPage) => new LengthAwarePaginator(
                array_slice($rows = $this->rows($filters, $search, $sortColumn, $sortDirection), ((int) $page - 1) * (int) $recordsPerPage, (int) $recordsPerPage, true),
                count($rows),
                (int) $recordsPerPage,
                (int) $page,
            ))
            ->columns([
                TextColumn::make('json_key')->label('JSON key')->fontFamily('mono')->weight('medium')->sortable()->copyable(),
                TextColumn::make('api_key')->label('Short name')->fontFamily('mono')->sortable()->placeholder('— (use the JSON key)')->copyable(),
                TextColumn::make('label')->sortable()->placeholder('—'),
                TextColumn::make('group')->badge()->sortable()->color(fn ($state) => match ($state) {
                    'Cost' => 'danger', 'Price' => 'warning', 'Stock' => 'success', default => 'gray',
                }),
                TextColumn::make('type')->color('gray')->sortable(),
                IconColumn::make('sensitive')->label('Sensitive')->boolean()->trueColor('danger')
                    ->tooltip('Cost / special price: hidden from Staff in the Feed browser'),
                IconColumn::make('in_file')->label('In the file')->boolean()
                    ->tooltip('Whether this key is in the current product file'),
            ])
            ->filters([
                SelectFilter::make('group')->options(['Basic' => 'Basic', 'Size' => 'Size', 'Price' => 'Price', 'Cost' => 'Cost', 'Stock' => 'Stock', 'Other' => 'Other'])->query(fn ($query) => $query),
                TernaryFilter::make('sensitive')->label('Sensitive')->query(fn ($query) => $query),
                TernaryFilter::make('in_file')->label('In the file')->query(fn ($query) => $query),
            ])
            ->searchable()->searchPlaceholder('JSON key or short name…')
            ->striped()->deferFilters(false)
            ->paginated([25, 50, 100, 'all'])->defaultPaginationPageOption(100);
    }
}
