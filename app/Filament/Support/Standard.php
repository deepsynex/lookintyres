<?php

namespace App\Filament\Support;

use App\Models\User;
use App\Support\Actor;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ExportAction;
use Filament\Actions\ExportBulkAction;
use Filament\Actions\Exports\Enums\ExportFormat;
use Filament\Actions\Exports\Models\Export;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\ImportAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

/**
 * Shared building blocks so EVERY admin module gets the same standard features (PLAN §8):
 * active toggle + bulk (de)activate, soft delete / trash / restore, force delete (Super Admin),
 * standard filters (§8.2), import, and export that follows the filters (§8.1).
 */
class Standard
{
    public static function isSuperAdmin(): bool
    {
        $u = auth('web')->user();

        return $u instanceof User && $u->isSuperAdmin();
    }

    /** Active switch in the list (inline toggle). */
    public static function activeColumn(?\Closure $disabled = null): ToggleColumn
    {
        return ToggleColumn::make('is_active')->label('Active')->sortable()
            ->disabled($disabled ?? fn ($record) => $record?->trashed());
    }

    /** Audit columns (hidden by default, can be toggled on). */
    public static function auditColumns(): array
    {
        return [
            TextColumn::make('creator.name')->label('Created by')->toggleable(isToggledHiddenByDefault: true),
            TextColumn::make('created_at')->label('Created')->dateTime('Y-m-d H:i')->sortable()->toggleable(isToggledHiddenByDefault: true),
            TextColumn::make('updater.name')->label('Updated by')->toggleable(isToggledHiddenByDefault: true),
            TextColumn::make('updated_at')->label('Updated')->dateTime('Y-m-d H:i')->sortable()->toggleable(isToggledHiddenByDefault: true),
            TextColumn::make('deleted_at')->label('Deleted')->dateTime('Y-m-d H:i')->sortable()->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * Created by / Updated by for tables with App\Models\Concerns\TracksActor: the admin's name,
     * "Automatic" (-1: feed build, scheduler) or "—" (customer / website). Hidden by default.
     */
    public static function actorColumns(): array
    {
        return [
            TextColumn::make('created_by')->label('Created by')->placeholder('—')
                ->formatStateUsing(fn ($state) => Actor::label($state))
                ->toggleable(isToggledHiddenByDefault: true),
            TextColumn::make('updated_by')->label('Updated by')->placeholder('—')
                ->formatStateUsing(fn ($state) => Actor::label($state))
                ->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /** §8.2 standard filters: Active/Inactive, Trash, Created/Updated date range, Created/Updated by. */
    public static function filters(bool $audit = true): array
    {
        $filters = [
            TernaryFilter::make('is_active')->label('Status')->trueLabel('Active')->falseLabel('Inactive')->placeholder('All'),
            TrashedFilter::make(),
            self::dateRange('created_at', 'Created'),
            self::dateRange('updated_at', 'Updated'),
        ];
        if ($audit) {
            $filters[] = SelectFilter::make('created_by')->label('Created by')->relationship('creator', 'name')->searchable()->preload();
            $filters[] = SelectFilter::make('updated_by')->label('Updated by')->relationship('updater', 'name')->searchable()->preload();
        }

        return $filters;
    }

    public static function dateRange(string $column, string $label): Filter
    {
        return Filter::make($column)
            ->label($label)
            ->schema([
                DatePicker::make('from')->label("$label from"),
                DatePicker::make('until')->label("$label until"),
            ])
            ->columns(2)
            ->query(fn (Builder $query, array $data) => $query
                ->when($data['from'] ?? null, fn ($query, $d) => $query->whereDate($query->getModel()->getTable().'.'.$column, '>=', $d))
                ->when($data['until'] ?? null, fn ($query, $d) => $query->whereDate($query->getModel()->getTable().'.'.$column, '<=', $d)))
            ->indicateUsing(function (array $data) use ($label) {
                $parts = array_filter([
                    ($data['from'] ?? null) ? 'from '.$data['from'] : null,
                    ($data['until'] ?? null) ? 'until '.$data['until'] : null,
                ]);

                return $parts ? "$label ".implode(' ', $parts) : null;
            });
    }

    public static function recordActions(bool $view = true, bool $edit = true): array
    {
        // compact icon buttons (label shown as tooltip) so tables fit the screen without sideways scroll
        $compact = fn ($action) => $action->iconButton()->tooltip(fn ($action) => $action->getLabel());

        return array_values(array_filter([
            $view ? $compact(ViewAction::make()) : null,
            $edit ? $compact(EditAction::make()) : null,
            $compact(DeleteAction::make()),
            $compact(RestoreAction::make()),
            $compact(ForceDeleteAction::make()->visible(fn ($record) => $record?->trashed() && self::isSuperAdmin())),
        ]));
    }

    /** Bulk: activate, deactivate, export selected, delete, restore, force delete (Super Admin). */
    public static function bulkActions(?string $exporter = null, ?\Closure $canDeactivate = null): array
    {
        return [BulkActionGroup::make(array_values(array_filter([
            BulkAction::make('activate')->label('Activate')->icon('heroicon-o-check-circle')->color('success')
                ->requiresConfirmation()->deselectRecordsAfterCompletion()
                ->action(fn (Collection $records) => self::setActive($records, true)),
            BulkAction::make('deactivate')->label('Deactivate')->icon('heroicon-o-x-circle')->color('warning')
                ->requiresConfirmation()->deselectRecordsAfterCompletion()
                ->action(fn (Collection $records) => self::setActive($canDeactivate ? $records->filter($canDeactivate) : $records, false)),
            $exporter ? self::exportBulk($exporter) : null,
            DeleteBulkAction::make(),
            RestoreBulkAction::make(),
            ForceDeleteBulkAction::make()->visible(fn () => self::isSuperAdmin()),
        ])))];
    }

    private static function setActive(Collection $records, bool $active): void
    {
        $n = 0;
        foreach ($records as $r) {
            if ($r->is_active !== $active) {
                $r->update(['is_active' => $active]);
                $n++;
            }
        }
        Notification::make()->success()->title(($active ? 'Activated ' : 'Deactivated ').$n.' record(s)')->send();
    }

    /**
     * §8.1 "What you see is what you export": the export uses the table's own filtered,
     * searched, sorted query (incl. trash filter); visible columns are pre-ticked; the dialog
     * states the record count and the active filters; the file name carries a filter flag.
     */
    public static function export(string $exporter, string $module): ExportAction
    {
        return ExportAction::make()
            ->exporter($exporter)
            ->formats([ExportFormat::Xlsx, ExportFormat::Csv])
            ->enableVisibleTableColumnsByDefault()
            ->modalDescription(fn ($livewire) => self::exportSummary($livewire))
            ->fileName(fn (Export $export, $livewire) => self::fileName($module, $livewire, $export))
            ->after(fn ($livewire) => activity('export')->causedBy(auth('web')->user())
                ->withProperties(['module' => $module, 'filters' => self::indicators($livewire), 'rows' => self::count($livewire)])
                ->event('exported')->log("Exported $module"));
    }

    public static function exportBulk(string $exporter): ExportBulkAction
    {
        return ExportBulkAction::make()->label('Export selected')
            ->exporter($exporter)
            ->formats([ExportFormat::Xlsx, ExportFormat::Csv])
            ->enableVisibleTableColumnsByDefault();
    }

    public static function import(string $importer): ImportAction
    {
        return ImportAction::make()->importer($importer)->color('gray');
    }

    public static function indicators($livewire): array
    {
        try {
            $labels = [];
            foreach ($livewire->getTable()->getFilterIndicators() as $i) {
                $labels[] = is_object($i) && method_exists($i, 'getLabel') ? (string) $i->getLabel() : (string) $i;
            }
            if ($search = $livewire->getTableSearch()) {
                $labels[] = "Search = $search";
            }

            return $labels;
        } catch (\Throwable) {
            return [];
        }
    }

    public static function count($livewire): int
    {
        try {
            return (int) $livewire->getFilteredTableQuery()->count();
        } catch (\Throwable) {
            return 0;
        }
    }

    public static function exportSummary($livewire): string
    {
        $filters = self::indicators($livewire);
        $n = number_format(self::count($livewire));

        return $filters
            ? "Exporting $n records with filters: ".implode(', ', $filters).'.'
            : "No filter applied: exporting ALL $n records.";
    }

    public static function fileName(string $module, $livewire, Export $export): string
    {
        return Str::slug($module, '_').'_'.now()->format('Y-m-d_Hi').(self::indicators($livewire) ? '_filtered' : '').'_'.$export->getKey();
    }

    /** Standard list table defaults. */
    public static function table(Table $table): Table
    {
        return $table
            ->striped()
            ->deferFilters(false)
            ->persistSortInSession();
    }

    public static function viewOnly(): array
    {
        return [ViewAction::make()];
    }

    public static function action(string $name): Action
    {
        return Action::make($name);
    }
}
