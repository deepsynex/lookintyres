<?php

namespace App\Filament\Support;

use Filament\Tables\Columns\SelectColumn;

/**
 * A dropdown inside a table row whose options differ per row (a closure), without the "Loading…"
 * request each time it is opened: the options are sent with the page, as for a fixed list.
 */
class QuickSelectColumn extends SelectColumn
{
    public function hasDynamicOptions(): bool
    {
        return false;
    }
}
