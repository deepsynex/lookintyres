<?php

namespace App\Filament\Pages;

use App\Feed\FieldSet;
use App\Filament\Support\BrowsesFeed;
use App\Filament\Support\Standard;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use UnitEnum;

/**
 * Feed Browser: Products (read-only, from the JSON). Products can't be imported, edited or
 * deactivated in admin by design; the FTP files are the only source (PLAN §8.3).
 * Staff never see cost / special-price fields.
 */
class FeedProducts extends Page implements HasTable
{
    use BrowsesFeed, InteractsWithTable {
        BrowsesFeed::table insteadof InteractsWithTable;
    }

    protected string $view = 'filament.pages.feed-browser';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCube;

    protected static string|UnitEnum|null $navigationGroup = 'Feed';

    protected static ?string $navigationLabel = 'Products';

    protected static ?string $title = 'Feed browser: products';

    protected static ?int $navigationSort = 1;

    protected function feedFields(): FieldSet
    {
        return FieldSet::all(includeSensitive: Standard::isSuperAdmin());
    }

    /** The admin sees the JSON keys exactly as in the product file (ITCODE, ITDESC, WPRICE ...). */
    protected function usesJsonKeys(): bool
    {
        return true;
    }

    /** Staff never see cost / special-price keys; a Super Admin sees every key. */
    protected function hiddenJsonKeys(): array
    {
        return Standard::isSuperAdmin() ? [] : FieldSet::sensitiveJsonKeys();
    }

    protected function exportModule(): string
    {
        return 'feed_products';
    }
}
