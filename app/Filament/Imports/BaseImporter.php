<?php

namespace App\Filament\Imports;

use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Number;

/**
 * CSV/XLSX import with downloadable template (example CSV), validation and a
 * failed-rows report (PLAN §8). Existing records are matched on their unique code/email.
 */
abstract class BaseImporter extends Importer
{
    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Import completed: '.Number::format($import->successful_rows).' '.str('row')->plural($import->successful_rows).' imported.';
        if ($failed = $import->getFailedRowsCount()) {
            $body .= ' '.Number::format($failed).' '.str('row')->plural($failed).' failed: download the failed-rows report for the reasons.';
        }

        return $body;
    }
}
