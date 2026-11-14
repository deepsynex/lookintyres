<?php

namespace App\Filament\Resources\FeedBuilds\Pages;

use App\Filament\Resources\FeedBuilds\FeedBuildResource;
use App\Filament\Widgets\FeedHealth;
use Filament\Resources\Pages\ListRecords;

class ListFeedBuilds extends ListRecords
{
    protected static string $resource = FeedBuildResource::class;

    protected function getHeaderWidgets(): array
    {
        return [FeedHealth::class];
    }
}
