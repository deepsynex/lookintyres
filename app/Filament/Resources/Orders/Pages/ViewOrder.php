<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use App\Support\CompanyEvents;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

/** Admin order page: order & account information, items ordered, totals, status / comments. */
class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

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

            Action::make('updateStatus')->label('Update status')->icon('heroicon-o-pencil-square')->color('primary')
                ->modalHeading('Notes for this order')->modalSubmitActionLabel('Update')
                ->fillForm(fn (Order $record) => ['order_status' => $record->order_status, 'payment_status' => $record->payment_status])
                ->schema([
                    Select::make('order_status')->label('Status')->required()->native(false)
                        ->options(array_combine(Order::STATUSES, array_map([Str::class, 'headline'], Order::STATUSES))),
                    Select::make('payment_status')->label('Payment status')->required()->native(false)
                        ->options(array_combine(Order::PAYMENT_STATUSES, array_map([Str::class, 'headline'], Order::PAYMENT_STATUSES))),
                    Textarea::make('comment')->label('Comment')->rows(4)->maxLength(2000),
                    Toggle::make('visible_to_customer')->label('Visible to customer')->default(false)
                        ->helperText('Show this update on the customer\x27s "My orders" page. Off = internal note.'),
                ])
                ->action(function (Order $record, array $data) {
                    $changes = [];
                    foreach (['order_status' => 'Status', 'payment_status' => 'Payment'] as $field => $label) {
                        if ($record->{$field} !== $data[$field]) {
                            $changes[] = $label.': '.Str::headline($record->{$field}).' → '.Str::headline($data[$field]);
                        }
                    }
                    $comment = trim((string) ($data['comment'] ?? ''));
                    if (! $changes && $comment === '') {
                        Notification::make()->warning()->title('Nothing changed')->send();

                        return;
                    }

                    $record->update(['order_status' => $data['order_status'], 'payment_status' => $data['payment_status']]);
                    activity('orders')->performedOn($record)->causedBy(auth('web')->user())->event('updated')
                        ->withProperties(['status' => $data['order_status'], 'payment_status' => $data['payment_status'], 'changes' => $changes, 'comment' => $comment, 'visible_to_customer' => (bool) ($data['visible_to_customer'] ?? false)])
                        ->log(implode("\n", array_filter([implode(' · ', $changes), $comment])));

                    Notification::make()->success()->title('Order updated')->send();
                }),
        ];
    }
}
