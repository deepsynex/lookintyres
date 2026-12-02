<?php

namespace App\Portal\Pages;

use App\Portal\Portal;
use App\Portal\Widgets\OrderCards;
use Filament\Forms\Components\DatePicker;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

/**
 * Portal dashboard: the order cards (Order value, Order qty, Sales order, Sales enquiry, You saved) at the
 * very top, then the date range and the API usage widgets (calls today / 7 / 30 days, errors, last call,
 * feed last updated, PLAN §8.4).
 */
class Dashboard extends BaseDashboard
{
    protected static string $routePath = 'dashboard'; // "/" is the landing page

    use HasFiltersForm;

    public function filtersForm(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columnSpanFull()->columns(['default' => 1, 'sm' => 2])->schema([
                DatePicker::make('from')->default(now()->subDays(29)->toDateString())->maxDate(now()),
                DatePicker::make('to')->default(now()->toDateString())->maxDate(now()),
            ]),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(1)->schema(fn (): array => $this->getWidgetsSchemaComponents([OrderCards::class])),
            // the date range belongs to the API usage widgets: only with API access
            $this->getFiltersFormContentComponent()->visible(fn () => Portal::apiEnabled()),
            $this->getWidgetsContentComponent(),
        ]);
    }

    /** The usage widgets below the date range (the order cards sit above it). */
    public function getWidgets(): array
    {
        return array_values(array_filter(parent::getWidgets(), fn ($w) => $w !== OrderCards::class));
    }
}
