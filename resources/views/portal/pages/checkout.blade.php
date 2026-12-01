{{-- Customer checkout: delivery form (left), "Your order" + Place order (right). --}}
<x-filament-panels::page>
    @php($summary = $this->summary())
    <form wire:submit="placeOrder" class="grid items-start gap-8 lg:grid-cols-[minmax(0,1fr)_400px] xl:gap-14">
        <div class="lit-checkout min-w-0">
            {{ $this->form }}
        </div>

        <aside class="lg:sticky lg:top-24">
            <div class="rounded-2xl border border-gray-200 bg-white p-7 shadow-sm dark:border-white/10 dark:bg-white/5">
                <h2 class="text-xl font-medium text-gray-950 dark:text-white">Your order</h2>
                <div class="mt-5 flex justify-between border-b border-gray-200 pb-3 text-sm font-medium text-gray-950 dark:border-white/10 dark:text-white">
                    <span>Product</span><span>Subtotal</span>
                </div>
                <ul class="divide-y divide-gray-200 border-b border-gray-200 dark:divide-white/10 dark:border-white/10">
                    @foreach ($this->items() as $item)
                        <li class="flex justify-between gap-4 py-4 text-sm text-[#FF0000]">
                            <span>{{ $item->product_name ?: '#'.$item->sku }} <span class="whitespace-nowrap">x {{ (int) $item->quantity }}</span></span>
                            <span class="whitespace-nowrap">{{ $this::money($item->subtotal()) }}</span>
                        </li>
                    @endforeach
                </ul>
                <dl class="divide-y divide-gray-200 text-sm text-gray-950 dark:divide-white/10 dark:text-white">
                    <div class="flex justify-between py-4"><dt>Items Total (Excl. VAT)</dt><dd>{{ $this::money($summary['subtotal']) }}</dd></div>
                    <div class="flex justify-between py-4"><dt>{{ $summary['vat_label'] }}</dt><dd>{{ $this::money($summary['tax']) }}</dd></div>
                    <div class="flex justify-between pt-4 font-semibold"><dt>Total</dt><dd>{{ $this::money($summary['total']) }}</dd></div>
                </dl>
            </div>

            <button type="submit" wire:loading.attr="disabled" wire:target="placeOrder"
                    class="mt-3 flex w-full items-center justify-center gap-3 rounded-xl bg-[#C40000] px-6 py-4 text-lg font-medium text-white shadow-sm transition hover:bg-[#a80000] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#C40000]/50 disabled:opacity-60">
                <span wire:loading.remove wire:target="placeOrder">Place order</span>
                <span wire:loading wire:target="placeOrder">Placing order…</span>
                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M8 7h9v9"/></svg>
            </button>
            <a href="{{ \App\Portal\Pages\Cart::getUrl() }}" class="mt-3 block text-center text-sm text-gray-500 hover:text-primary-600 dark:text-gray-400">← Back to cart</a>
        </aside>
    </form>
</x-filament-panels::page>
