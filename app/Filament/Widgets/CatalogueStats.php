<?php

namespace App\Filament\Widgets;

use App\Feed\FeedRepository;
use App\Filament\Pages\FeedProducts;
use App\Filament\Resources\Brands\BrandResource;
use App\Filament\Resources\Locations\LocationResource;
use App\Models\Brand;
use App\Models\Location;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/**
 * Dashboard: products, brands and locations; each number only for admin users with its section
 * ticked (Feed → Products / Brands / Locations).
 */
class CatalogueStats extends StatsOverviewWidget
{
    public static function canView(): bool
    {
        return FeedProducts::canAccess() || BrandResource::canViewAny() || LocationResource::canViewAny(); // section ticked and table there
    }

    protected static ?bool $isLazyLoaded = false;

    protected static ?int $sort = -1;

    protected ?string $heading = 'Catalogue';

    protected function getStats(): array
    {
        $out = [];
        if (FeedProducts::canAccess()) {
            $meta = app(FeedRepository::class)->meta();
            $out[] = Stat::make('Products', number_format($meta['product_rows'] ?? 0))
                ->description(number_format($meta['in_stock_products'] ?? 0).' in stock')
                ->icon('heroicon-o-cube')->url(FeedProducts::getUrl());
        }
        if (BrandResource::canViewAny()) {
            $off = Brand::query()->where('is_active', false)->count();
            $out[] = Stat::make('Brands', number_format(Brand::query()->count()))
                ->description($off ? number_format($off).' switched off' : 'All shown to customers')
                ->color($off ? 'warning' : 'gray')->icon('heroicon-o-tag')->url(BrandResource::getUrl('index'));
        }
        if (LocationResource::canViewAny()) {
            $off = Location::query()->where('is_active', false)->count();
            $out[] = Stat::make('Locations', number_format(Location::query()->count()))
                ->description($off ? number_format($off).' switched off' : 'All shown to customers')
                ->color($off ? 'warning' : 'gray')->icon('heroicon-o-map-pin')->url(LocationResource::getUrl('index'));
        }

        return $out;
    }
}
