<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderNotes;
use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use App\Support\CompanyEvents;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\URL;
use Livewire\Attributes\On;

/** Admin order page: order & account information, items ordered, totals, status / comments. */
class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    /** "Notes for this order" saved: show the new status badges. */
    #[On(OrderNotes::EVENT)]
    public function refreshOrder(): void
    {
        $this->getRecord()->refresh();
    }

    public function getTitle(): string|Htmlable
    {
        return '#'.$this->getRecord()->order_number;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')->label('Back')->icon('heroicon-o-arrow-left')->color('gray')
                ->url(OrderResource::getUrl('index')),

            Action::make('loginAsCustomer')->label('Login as customer')->icon('heroicon-o-user-circle')->color('gray')
                ->visible(fn (Order $record) => $record->placedBy && $record->placedBy->is_active && ! $record->placedBy->trashed())
                ->requiresConfirmation()->modalDescription(fn (Order $record) => "Open the customer portal as {$record->placedBy?->email}?")
                ->action(function (Order $record) {
                    $user = $record->placedBy;
                    if ($record->company) {
                        CompanyEvents::log($record->company, auth('web')->user(), 'impersonated', "Admin logged in to the portal as {$user->email} (order {$record->order_number})");
                    }

                    return redirect()->away(URL::temporarySignedRoute(
                        'portal.impersonate', now()->addMinute(), ['user' => $user->id, 'admin' => auth('web')->id()]
                    ));
                }),

        ];
    }
}
