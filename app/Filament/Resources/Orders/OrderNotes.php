<?php

namespace App\Filament\Resources\Orders;

use App\Models\Order;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * "Notes for this order" on the admin order page: status, payment status, comment and
 * "Visible to customer", saved with Update; the comments history is listed below the form.
 */
class OrderNotes extends Component implements HasSchemas
{
    use InteractsWithSchemas;

    public const EVENT = 'order-updated';

    public Order $order;

    /** @var array<string, mixed> */
    public ?array $data = [];

    public function mount(Order $order): void
    {
        $this->order = $order;
        $this->form->fill(['order_status' => $order->order_status, 'payment_status' => $order->payment_status, 'visible_to_customer' => false]);
    }

    public function form(Schema $schema): Schema
    {
        $headline = fn (array $values) => array_combine($values, array_map([Str::class, 'headline'], $values));

        return $schema->statePath('data')->columns(2)->components([
            Select::make('order_status')->label('Status')->required()->native(false)->options($headline(Order::STATUSES)),
            Select::make('payment_status')->label('Payment status')->required()->native(false)->options($headline(Order::PAYMENT_STATUSES)),
            Textarea::make('comment')->label('Comment')->rows(5)->maxLength(2000)->columnSpanFull(),
            Checkbox::make('visible_to_customer')->label('Visible to customer')->columnSpanFull()
                ->helperText('Show this comment on the customer\'s "My orders" page. Unticked = internal note.'),
        ]);
    }

    /** The order was changed elsewhere on the page (Edit order information): reload status fields + history. */
    #[On(self::EVENT)]
    public function reload(): void
    {
        $this->order->refresh();
        $this->form->fill(['order_status' => $this->order->order_status, 'payment_status' => $this->order->payment_status, 'comment' => $this->data['comment'] ?? null, 'visible_to_customer' => $this->data['visible_to_customer'] ?? false]);
    }

    public function update(): void
    {
        $data = $this->form->getState();
        $order = $this->order->refresh();

        $changes = [];
        foreach (['order_status' => 'Status', 'payment_status' => 'Payment'] as $field => $label) {
            if ($order->{$field} !== $data[$field]) {
                $changes[] = $label.': '.Str::headline($order->{$field}).' → '.Str::headline($data[$field]);
            }
        }
        $comment = trim((string) ($data['comment'] ?? ''));
        if (! $changes && $comment === '') {
            Notification::make()->warning()->title('Nothing changed')->body('Change the status or write a comment.')->send();

            return;
        }

        $order->update(['order_status' => $data['order_status'], 'payment_status' => $data['payment_status']]);
        activity('orders')->performedOn($order)->causedBy(auth('web')->user())->event('updated')
            ->withProperties(['status' => $data['order_status'], 'payment_status' => $data['payment_status'], 'changes' => $changes, 'comment' => $comment, 'visible_to_customer' => (bool) ($data['visible_to_customer'] ?? false)])
            ->log(implode("\n", array_filter([implode(' · ', $changes), $comment])));

        $this->form->fill(['order_status' => $order->order_status, 'payment_status' => $order->payment_status, 'comment' => null, 'visible_to_customer' => false]);
        $this->dispatch(self::EVENT); // the order page refreshes its status badges
        Notification::make()->success()->title('Order updated')->send();
    }

    public function render(): View
    {
        return view('filament.orders.order-notes', ['history' => OrderResource::historyHtml($this->order->refresh())]);
    }
}
