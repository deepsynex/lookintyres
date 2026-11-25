<?php

namespace App\Portal\Pages;

use Filament\Forms\Components\DatePicker;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

/** Portal dashboard: calls today / 7 / 30 days, errors, last call, feed last updated (PLAN §8.4). */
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
}
