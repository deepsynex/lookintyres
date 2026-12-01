<?php

namespace App\Portal\Resources\Orders\Pages;

use App\Portal\Resources\Orders\OrderResource;
use Filament\Resources\Pages\ListRecords;

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

    protected static ?string $title = 'Sales orders';
}
