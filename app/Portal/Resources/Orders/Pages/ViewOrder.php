<?php

namespace App\Portal\Resources\Orders\Pages;

use App\Portal\Resources\Orders\OrderResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Contracts\Support\Htmlable;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    public function getTitle(): string|Htmlable
    {
        return 'Order #'.$this->getRecord()->order_number;
    }

    protected function getHeaderActions(): array
    {
        return [
            OrderResource::cancelAction(),
            Action::make('back')->label('Back to my orders')->icon('heroicon-o-arrow-left')->color('gray')
                ->url(OrderResource::getUrl('index')),
        ];
    }
}
