<?php

namespace App\Portal\Livewire;

use App\Portal\Pages\Cart;
use App\Portal\Portal;
use App\Support\Cart as CartService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * Cart icon in the portal top bar (next to the user menu) with the number of lines in the cart.
 * Refreshes when a page dispatches "cart-updated" (add to cart, change qty, remove, empty, order).
 */
class CartButton extends Component
{
    public const EVENT = 'cart-updated';

    #[On(self::EVENT)]
    public function refreshCount(): void
    {
        // re-render only
    }

    public function render(): View
    {
        $company = Portal::user()?->company;

        return view('portal.livewire.cart-button', [
            'count' => $company ? app(CartService::class)->count($company) : 0,
            'url' => Cart::getUrl(),
            'active' => request()->routeIs(Cart::getRouteName()),
        ]);
    }
}
