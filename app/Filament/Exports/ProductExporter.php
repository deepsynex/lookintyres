<?php

namespace App\Filament\Exports;

use App\Filament\Pages\FeedProducts;
use App\Models\Location;
use App\Models\Product;
use Filament\Actions\Exports\ExportColumn;
use Illuminate\Database\Eloquent\Builder;

/** Admin → Feed → Products export: the product-file keys and the stock per store (database copy). */
class ProductExporter extends BaseExporter
{
    protected static ?string $model = Product::class;

    public static function getColumns(): array
    {
        $cols = [];
        foreach (FeedProducts::visibleKeys() as $key) {
            $cols[] = ExportColumn::make($key)->label($key)->state(fn (Product $r) => $r->data[$key] ?? null);
            if ($key === 'ITDESC') {
                $cols[] = ExportColumn::make('proposed_name')->label(Product::PROPOSED_KEY); // typed in Feed → Products → Edit
            }
        }
        foreach (Product::storeCodes() as $code) {
            $cols[] = ExportColumn::make(Product::storeColumn($code))->label('Stock '.Location::label($code));
        }

        return $cols;
    }

    public static function modifyQuery(Builder $query): Builder
    {
        return $query->withStoreStock(Product::storeCodes());
    }
}
