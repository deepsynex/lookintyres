{{-- Customer cart: lines (name, location, unit price, − qty + stepper, line price, remove) + Update Cart (left),
     Cart Totals + Proceed to Checkout (right). The steppers change the page only; Update Cart saves. --}}
<x-filament-panels::page>
    @php($lines = $this->lines())
    @php($money = fn ($v) => \App\Portal\Pages\Checkout::money($v))

    @if ($lines === [])
        <div class="flex flex-col items-center gap-3 rounded-2xl border border-gray-200 bg-white px-6 py-16 text-center dark:border-white/10 dark:bg-white/5">
            <x-filament::icon icon="heroicon-o-shopping-cart" class="size-10 text-gray-400" />
            <h2 class="text-lg font-semibold text-gray-950 dark:text-white">Your cart is empty</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400">Add products from the Shop.</p>
            <x-filament::button tag="a" :href="\App\Portal\Pages\ProductBrowser::getUrl()" icon="heroicon-o-cube" class="mt-2">Go to Shop</x-filament::button>
        </div>
    @else
        @php($t = $this->totals())
        <div class="grid items-start gap-8 lg:grid-cols-[minmax(0,1fr)_330px] xl:gap-16">
            <div class="min-w-0">
                <ul class="divide-y divide-gray-200 border-b border-gray-200 dark:divide-white/10 dark:border-white/10">
                    @foreach ($lines as $line)
                        <li wire:key="cart-line-{{ $line['id'] }}"
                            x-data="{ q: $wire.entangle('qty.{{ $line['id'] }}'), max: {{ $line['max'] }}, unit: {{ $line['unit'] }} }"
                            class="flex flex-wrap items-center gap-x-6 gap-y-4 py-6 sm:grid sm:grid-cols-[minmax(0,1fr)_auto_minmax(9rem,auto)_auto] sm:gap-x-10">
                            <div class="w-full min-w-0 space-y-1 text-[15px] text-gray-950 sm:w-auto dark:text-white">
                                <p class="font-medium">{{ $line['name'] }}</p>
                                <p>Location : <span class="text-gray-600 dark:text-gray-300">{{ $line['location'] }}</span></p>
                                <p>Price : {{ $money($line['unit']) }}</p>
                            </div>

                            <div class="flex w-full items-center gap-3 sm:contents">
                            <div class="flex shrink-0 items-center rounded-xl border border-gray-200 bg-white shadow-sm dark:border-white/10 dark:bg-white/5" role="group" aria-label="Quantity">
                                <button type="button" x-on:click="q = Math.max(1, (parseInt(q) || 1) - 1)" x-bind:disabled="q <= 1"
                                        class="grid size-12 place-items-center text-lg font-semibold text-gray-950 disabled:opacity-30 dark:text-white" aria-label="Less">−</button>
                                <input type="number" min="1" x-bind:max="max" x-model.number="q" aria-label="Quantity"
                                       class="w-10 border-0 bg-transparent p-0 text-center text-base text-gray-950 [appearance:textfield] focus:ring-0 dark:text-white [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none">
                                <button type="button" x-on:click="q = Math.min(max, (parseInt(q) || 0) + 1)" x-bind:disabled="q >= max"
                                        class="grid size-12 place-items-center text-lg font-semibold text-gray-950 disabled:opacity-30 dark:text-white" aria-label="More">+</button>
                            </div>

                            <p class="whitespace-nowrap text-sm font-semibold text-gray-950 sm:text-base dark:text-white">
                                Price : <span x-text="'{{ config('api.currency', 'AED') }} ' + (unit * (parseInt(q) || 0)).toLocaleString('en-US', { minimumFractionDigits: (unit * (parseInt(q) || 0)) % 1 ? 2 : 0, maximumFractionDigits: 2 })">{{ $money($line['unit'] * $line['saved']) }}</span>
                            </p>

                            <button type="button" wire:click="removeLine({{ $line['id'] }})" wire:confirm="Remove this item from the cart?"
                                    class="ms-auto grid size-10 shrink-0 place-items-center justify-self-end rounded-full border border-gray-200 bg-white text-gray-700 shadow-sm transition hover:border-[#FF0000] hover:text-[#FF0000] dark:border-white/10 dark:bg-white/5 dark:text-gray-300"
                                    aria-label="Remove {{ $line['name'] }}" title="Remove">
                                <x-filament::icon icon="heroicon-o-trash" class="size-5" />
                            </button>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <button type="button" wire:click="updateCart" wire:loading.attr="disabled" wire:target="updateCart"
                        class="mt-5 inline-flex items-center gap-3 rounded-xl bg-[#FF0000] px-6 py-3.5 text-base font-medium text-white shadow-sm transition hover:bg-[#d90000] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FF0000]/50 disabled:opacity-60">
                    Update Cart
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M8 7h9v9"/></svg>
                </button>
            </div>

            <aside class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm lg:sticky lg:top-24 dark:border-white/10 dark:bg-white/5">
                <h2 class="text-xl font-medium text-gray-950 dark:text-white">Cart Totals</h2>
                <dl class="mt-5 divide-y divide-gray-200 text-[15px] text-gray-950 dark:divide-white/10 dark:text-white">
                    <div class="flex justify-between gap-4 py-3.5"><dt>Items Total (Excl. VAT)</dt><dd class="whitespace-nowrap">{{ $money($t['subtotal']) }}</dd></div>
                    <div class="flex justify-between gap-4 py-3.5"><dt>{{ $t['vat_label'] }}</dt><dd class="whitespace-nowrap">{{ $money($t['tax']) }}</dd></div>
                    <div class="flex justify-between gap-4 py-3.5"><dt>Grand Total (Incl.Tax)</dt><dd class="whitespace-nowrap">{{ $money($t['total']) }}</dd></div>
                </dl>
                <button type="button" wire:click="proceedToCheckout" wire:loading.attr="disabled" wire:target="proceedToCheckout"
                        class="mt-4 flex w-full items-center justify-center gap-3 rounded-xl bg-[#FF0000] px-6 py-4 text-base font-medium text-white shadow-sm transition hover:bg-[#d90000] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FF0000]/50 disabled:opacity-60">
                    Proceed to Checkout
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M8 7h9v9"/></svg>
                </button>
            </aside>
        </div>
    @endif
</x-filament-panels::page>
