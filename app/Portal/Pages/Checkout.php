<?php

namespace App\Portal\Pages;

use App\Filament\Support\PhoneField;
use App\Models\CartItem;
use App\Mail\OrderPlacedMail;
use App\Portal\Auth\EditMyProfile;
use App\Portal\Livewire\CartButton;
use App\Portal\Portal;
use App\Portal\Resources\Orders\OrderResource;
use App\Support\Cart as CartService;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Collection;
use RuntimeException;

/**
 * Customer checkout (Cart → Proceed to checkout): Delivery Details + Additional information on the left,
 * "Your order" (lines, items total excl. VAT, VAT, total) and Place order on the right.
 */
class Checkout extends Page
{
    /** Every form page: 1024px wide (Tailwind's lg), centred. */
    protected \Filament\Support\Enums\Width|string|null $maxContentWidth = \Filament\Support\Enums\Width::ScreenLarge;

    protected string $view = 'portal.pages.checkout';

    protected static ?string $title = 'Checkout';

    protected static bool $shouldRegisterNavigation = false;

    public ?array $data = [];

    public function mount(): void
    {
        if (! $this->items()->count()) {
            $this->redirect(Cart::getUrl());

            return;
        }

        $user = Portal::user();
        $company = Portal::company();
        [$first, $last] = [$user?->first_name, $user?->last_name];
        if (! $first && $user?->name) {
            [$first, $last] = array_pad(explode(' ', trim($user->name), 2), 2, null);
        }

        $this->form->fill([
            'delivery_first_name' => $first,
            'delivery_last_name' => $last,
            'delivery_company' => $company?->company_name,
            'delivery_mobile' => $user?->whatsapp ?: ($user?->phone ?: $company?->contact_person_phone),
            'shipping_city' => array_key_exists((string) $company?->emirate, EditMyProfile::EMIRATES) ? $company->emirate : null,
            'delivery_email' => $user?->email,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            Section::make('Delivery Details')->schema([
                // name and mobile side by side on one row; company next to the city
                Grid::make(['default' => 1, 'md' => 6])->schema([
                    TextInput::make('delivery_first_name')->label('First Name')->required()->maxLength(60)->columnSpan(['md' => 2]),
                    TextInput::make('delivery_last_name')->label('Last Name')->required()->maxLength(60)->columnSpan(['md' => 2]),
                    PhoneField::make('delivery_mobile')->label('Mobile')->placeholder('Mobile Number eg. +971501234567')->required()->columnSpan(['md' => 2]),
                    TextInput::make('delivery_company')->label('Company Name')->maxLength(150)->columnSpan(['md' => 3]),
                    Select::make('shipping_city')->label('City')->options(EditMyProfile::EMIRATES)->required()->native(false)->columnSpan(['md' => 3]),
                    TextInput::make('delivery_email')->label('Email')->email()->required()->maxLength(120)->columnSpanFull(),
                    TextInput::make('shipping_address')->label('Location')->placeholder('Location')->required()->maxLength(255)->columnSpanFull(),
                    TextInput::make('shipping_complete_address')->label('Complete Delivery Address')->placeholder('Apartment, Suit unit etc')->maxLength(500)->columnSpanFull(),
                ]),
            ])->compact()->contained(false),
            Section::make('Additional information')->schema([
                Grid::make(1)->schema([
                    Textarea::make('customer_notes')->label('Order Notes (optional)')->placeholder('Delivery Instructions')->rows(5)->maxLength(2000),
                ]),
            ])->compact()->contained(false),
        ]);
    }

    /** @return Collection<int, CartItem> */
    public function items(): Collection
    {
        $company = Portal::company();

        return $company ? app(CartService::class)->items($company) : collect();
    }

    /** @return array{subtotal: float, tax: float, total: float, vat_label: string} */
    public function summary(): array
    {
        $company = Portal::company();
        if (! $company) {
            return ['subtotal' => 0, 'tax' => 0, 'total' => 0, 'vat_label' => 'VAT'];
        }

        return app(CartService::class)->totals($company) + ['vat_label' => app(CartService::class)->vatLabel($company)];
    }

    public static function money(float|int|string|null $amount): string
    {
        return ProductBrowser::price($amount) ?? config('api.currency', 'AED').' 0';
    }

    public function placeOrder(): void
    {
        $data = $this->form->getState();
        $company = Portal::company();

        try {
            $order = app(CartService::class)->placeOrder($company, $data, Portal::user());
        } catch (RuntimeException $e) {
            Notification::make()->danger()->title('Order not placed')->body($e->getMessage())->send();

            return;
        }

        $this->dispatch(CartButton::EVENT);
        OrderPlacedMail::dispatchFor($order); // "order placed" email to the customer, admins on BCC
        activity('Portal')->causedBy(Portal::actor())->performedOn($company)->event('order_placed')
            ->withProperties(['order_number' => $order->order_number, 'total' => $order->grand_total])->log('Placed order '.$order->order_number);
        Notification::make()->success()->title('Order '.$order->order_number.' placed')
            ->body('Total '.self::money($order->grand_total).'. We will contact you to confirm the order.')->persistent()
            ->actions([Action::make('viewOrder')->label('View order')->button()->url(OrderResource::getUrl('view', ['record' => $order]))])
            ->send();

        $this->redirect(OrderResource::getUrl('view', ['record' => $order]));
    }
}
