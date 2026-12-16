<?php

namespace App\Filament\Resources\ProductPriceLogs\Pages;

use App\Filament\Resources\ProductPriceLogs\ProductPriceLogResource;
use Filament\Resources\Pages\ListRecords;

class ListProductPriceLogs extends ListRecords
{
    protected static string $resource = ProductPriceLogResource::class;
}
