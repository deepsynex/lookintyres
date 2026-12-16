<?php

namespace App\Filament\Resources\ShopSlides\Pages;

use App\Filament\Resources\ShopSlides\ShopSlideResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Filament\Support\Enums\Width;

class ManageShopSlides extends ManageRecords
{
    protected static string $resource = ShopSlideResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('New slide')->modalWidth(Width::FiveExtraLarge)];
    }
}
