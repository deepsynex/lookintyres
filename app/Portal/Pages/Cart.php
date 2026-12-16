<?php

namespace App\Portal\Pages;

use App\Feed\FeedRepository;
use App\Feed\ShopFeed;
use App\Models\Brand;
use App\Models\CartItem;
use App\Portal\Livewire\CartButton;
use App\Portal\Portal;
use App\Support\Cart as CartService;
use App\Support\ReservedStock;
use App\Support\VisibleStock;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

/**
 * Customer cart: one row per line (name, location, unit price, − qty + stepper, line price, remove),
 * a quantity change saves itself (no Update button), and the Cart Totals card leads to the Checkout page.
 */
class Cart extends Page
{
    /** Tailwind's xl container (1280px), centred: the page does not stretch across a wide screen. */
    protected \Filament\Support\Enums\Width|string|null $maxContentWidth = \Filament\Support\Enums\Width::ScreenExtraLarge;

    protected string $view = 'portal.pages.cart';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingCart;

    protected static ?string $navigationLabel = 'Cart';

    protected static ?string $title = 'My Cart';

    protected static ?int $navigationSort = 6;

    /** Opened from the cart icon in the top bar (App\Portal\Livewire\CartButton), not the sidebar. */
    protected static bool $shouldRegisterNavigation = false;

    /** Quantities in the steppers, by cart line id; each change is saved by updateCart() half a second later. */
    public array $qty = [];

    public function mount(): void
    {
        $this->resetQuantities();
    }

    private function resetQuantities(): void
    {
        $company = Portal::company();
        $this->qty = $company ? app(CartService::class)->items($company)->mapWithKeys(fn (CartItem $i) => [$i->id => (int) $i->quantity])->all() : [];
    }

    /**
     * The cart lines for the view, with the most the user may order and the stores holding stock.
     *
     * @return list<array{id: int, name: string, sku: string, location: string, unit: float, max: int, saved: int}>
     */
    public function lines(): array
    {
        $company = Portal::company();
        if (! $company) {
            return [];
        }
        $items = app(CartService::class)->items($company);
        $stock = $this->stockFor($items->pluck('sku')->map(fn ($s) => (string) $s)->all());

        return $items->map(function (CartItem $i) use ($stock) {
            $v = $stock[(string) $i->sku] ?? ['stores' => [], 'total' => 0];

            return [
                'id' => (int) $i->id,
                'name' => (string) ($i->product_name ?: '#'.$i->sku),
                'sku' => (string) $i->sku,
                'location' => implode(', ', array_keys(array_filter($v['stores'], fn ($s) => $s['qty'] > 0))),
                'unit' => (float) $i->unit_price,
                'max' => max(1, $v['total'], (int) $i->quantity),
                'saved' => (int) $i->quantity,
            ];
        })->values()->all();
    }

    /**
     * Stock per store for the cart's items at the user's locations, each store capped by their
     * max qty (one pass over the stock file).
     *
     * @param  list<string>  $codes
     * @return array<string, array{stores: array<string, array{qty: int, more: bool}>, total: int, more: bool}>
     */
    private function stockFor(array $codes): array
    {
        if ($codes === []) {
            return [];
        }
        $user = Portal::user();
        $allowed = $user?->locationList();
        $feed = ShopFeed::repo(); // database tables, like the Shop
        // brands switched off in the admin: no stock (the line shows as unavailable)
        $codes = array_values(array_filter($codes, fn ($c) => ! (($row = $feed->product((string) $c)) && Brand::isDisabled($feed->rawProduct($row)['ITBRND'] ?? null))));
        $wanted = array_flip($codes);
        $perStore = [];
        foreach ($feed->stock() as $r) {
            $code = (string) $r[FeedRepository::S_CODE];
            $store = (string) $r[FeedRepository::S_WAREHOUSE];
            if (isset($wanted[$code]) && $store !== '') {
                $perStore[$code][$store] = ($perStore[$code][$store] ?? 0) + (int) ($r[FeedRepository::S_QTY] ?? 0);
            }
        }
        $held = ReservedStock::heldAll($perStore); // open orders and other customers' carts (not this one), taken off each store's max qty
        $keep = $allowed === null ? null : array_flip($allowed);
        $out = [];
        foreach ($perStore as $code => $stores) {
            $stores = $keep === null ? $stores : array_intersect_key($stores, $keep);
            ksort($stores, SORT_NATURAL);
            $out[$code] = VisibleStock::forStores($stores, $user, $held[$code] ?? []);
        }

        return $out;
    }

    /** @return array{subtotal: float, tax: float, total: float, vat_label: string} */
    public function totals(): array
    {
        $company = Portal::company();
        if (! $company) {
            return ['subtotal' => 0, 'tax' => 0, 'total' => 0, 'vat_label' => 'VAT'];
        }

        return app(CartService::class)->totals($company) + ['vat_label' => app(CartService::class)->vatLabel($company)];
    }

    public function hasItems(): bool
    {
        $company = Portal::company();

        return $company && app(CartService::class)->count($company) > 0;
    }

    /** Called by the page when a quantity changes: saves it (1 … the most the user may order), no pop-up. */
    public function updateCart(): void
    {
        $this->saveQuantities();
    }

    /** Proceed to Checkout: unsaved quantities are saved first. */
    public function proceedToCheckout(): void
    {
        if ($this->saveQuantities(quiet: true)) {
            $this->redirect(Checkout::getUrl());
        }
    }

    private function saveQuantities(bool $quiet = false): bool
    {
        $company = Portal::company();
        if (! $company) {
            return false;
        }
        $lines = collect($this->lines())->keyBy('id');
        $cart = app(CartService::class);
        $changed = false;
        foreach ($cart->items($company) as $item) {
            $line = $lines[$item->id] ?? null;
            $want = (int) ($this->qty[$item->id] ?? $item->quantity);
            $max = $line['max'] ?? 1;
            if ($want < 1 || $want > $max) {
                Notification::make()->danger()->title('Quantity not saved')
                    ->body(($line['name'] ?? '#'.$item->sku).': choose 1 to '.$max.'.')->send();
                $this->qty[$item->id] = min(max(1, $want), $max);

                return false;
            }
            if ($want !== (int) $item->quantity) {
                $cart->setQuantity($item, $want, Portal::user());
                $changed = true;
            }
        }
        $this->resetQuantities();
        if ($changed) {
            $this->dispatch(CartButton::EVENT);
        }

        return true;
    }

    public function removeLine(int $id): void
    {
        $company = Portal::company();
        $line = $company ? CartItem::query()->where('customer_id', $company->id)->find($id) : null;
        if (! $line) {
            return;
        }
        app(CartService::class)->remove($line);
        unset($this->qty[$id]);
        Notification::make()->success()->title('Item removed')->send();
        $this->dispatch(CartButton::EVENT);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('clear')->label('Empty cart')->color('gray')->icon('heroicon-o-trash')
                ->requiresConfirmation()->modalHeading('Remove every item from the cart?')
                ->visible(fn () => $this->hasItems())
                ->action(function () {
                    app(CartService::class)->clear(Portal::company());
                    $this->qty = [];
                    Notification::make()->success()->title('Cart emptied')->send();
                    $this->dispatch(CartButton::EVENT);
                }),
        ];
    }
}
