<?php

namespace App\Filament\Support;

use Filament\Actions\BulkAction;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Illuminate\Support\Collection;

/**
 * Enable / disable switch (is_active) for Brands and Locations: form toggle, list switch,
 * Enabled / Disabled filter and bulk Enable / Disable. Disabled = hidden from customers.
 */
final class EnableSwitch
{
    public static function field(string $hiddenWhat): Toggle
    {
        return Toggle::make('is_active')->label('Enabled')->default(true)->inline(false)
            ->helperText("Off = $hiddenWhat hidden from customers in the Shop and the cart (the API is not affected).");
    }

    public static function column(): ToggleColumn
    {
        return ToggleColumn::make('is_active')->label('Enabled')->sortable();
    }

    public static function filter(): TernaryFilter
    {
        return TernaryFilter::make('is_active')->label('Status')
            ->placeholder('All')->trueLabel('Enabled')->falseLabel('Disabled');
    }

    /** @return list<BulkAction> */
    public static function bulkActions(): array
    {
        return [
            BulkAction::make('enable')->label('Enable')->icon('heroicon-o-check-circle')->color('success')
                ->deselectRecordsAfterCompletion()->action(fn (Collection $records) => self::set($records, true)),
            BulkAction::make('disable')->label('Disable')->icon('heroicon-o-x-circle')->color('warning')
                ->requiresConfirmation()->deselectRecordsAfterCompletion()->action(fn (Collection $records) => self::set($records, false)),
        ];
    }

    private static function set(Collection $records, bool $on): void
    {
        $n = 0;
        foreach ($records as $r) {
            if ((bool) $r->is_active !== $on) {
                $r->update(['is_active' => $on]); // model events: updated_by, cached lists refreshed
                $n++;
            }
        }
        Notification::make()->success()->title(($on ? 'Enabled ' : 'Disabled ').$n.' record(s)')->send();
    }
}
