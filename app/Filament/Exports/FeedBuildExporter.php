<?php

namespace App\Filament\Exports;

use App\Models\FeedBuild;
use Filament\Actions\Exports\ExportColumn;

class FeedBuildExporter extends BaseExporter
{
    protected static ?string $model = FeedBuild::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')->label('ID'),
            ExportColumn::make('created_at')->label('Time'),
            ExportColumn::make('status'),
            ExportColumn::make('snapshot_id'),
            ExportColumn::make('product_file'),
            ExportColumn::make('product_size'),
            ExportColumn::make('product_mtime'),
            ExportColumn::make('stock_file'),
            ExportColumn::make('stock_size'),
            ExportColumn::make('stock_mtime'),
            ExportColumn::make('product_rows'),
            ExportColumn::make('stock_rows'),
            ExportColumn::make('skipped_rows'),
            ExportColumn::make('orphan_stock'),
            ExportColumn::make('build_ms'),
            ExportColumn::make('message'),
            ExportColumn::make('triggeredBy.name')->label('Triggered by'),
        ];
    }
}
