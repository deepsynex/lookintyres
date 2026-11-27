<?php

namespace App\Portal\Pages;

use App\Feed\FieldSet;
use App\Filament\Support\BrowsesFeed;
use App\Portal\Portal;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;

/**
 * Product Browser with Excel export (PLAN decision #27): only the company's allowed fields,
 * the same filters as the API, and an export that follows the filters (§8.1).
 */
class ProductBrowser extends Page implements HasTable
{
    use BrowsesFeed, InteractsWithTable {
        BrowsesFeed::table insteadof InteractsWithTable;
    }

    protected string $view = 'filament.pages.feed-browser';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCube;

    protected static ?string $navigationLabel = 'Product browser';

    protected static ?string $title = 'Product browser';

    protected static ?int $navigationSort = 5;

    protected function feedFields(): FieldSet
    {
        return FieldSet::all(includeSensitive: false);
    }

    /** The company's "Locations" tab: only stock (and products stocked) at these locations. */
    protected function allowedLocations(): ?array
    {
        return Portal::company()?->locationList();
    }

    protected function exportModule(): string
    {
        return 'products_'.Portal::company()->company_code;
    }

    protected function exportGuard(): string
    {
        return 'company';
    }

    protected function logFeedExport(array $spec, int $rows): void
    {
        activity('Portal')->causedBy(Portal::actor())->performedOn(Portal::company())->event('exported')
            ->withProperties(['module' => 'product_browser', 'filters' => $spec['filter_labels'], 'rows' => $rows, 'format' => $spec['format'], 'company_id' => Portal::companyId()])
            ->log('Exported products (portal)');
    }
}
