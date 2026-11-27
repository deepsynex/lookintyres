<x-filament-panels::page>
    {{ $this->table }}

    @php($cart = $this->cart())
    @if ($cart && $cart->items()->exists())
        <div class="flex justify-end">
            <dl class="w-full max-w-sm space-y-2 rounded-xl border border-gray-200 bg-white p-5 text-sm shadow-sm dark:border-white/10 dark:bg-white/5">
                <div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">Subtotal</dt><dd>{{ \App\Portal\Pages\ProductBrowser::price($cart->subtotal) ?? '—' }}</dd></div>
                @if ((float) $cart->discount_amount > 0)
                    <div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">Discount</dt><dd>− {{ \App\Portal\Pages\ProductBrowser::price($cart->discount_amount) }}</dd></div>
                @endif
                <div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">VAT</dt><dd>{{ \App\Portal\Pages\ProductBrowser::price($cart->tax_amount) ?? '—' }}</dd></div>
                <div class="flex justify-between border-t border-gray-200 pt-2 text-base font-semibold dark:border-white/10"><dt>Grand total</dt><dd>{{ \App\Portal\Pages\ProductBrowser::price($cart->grand_total) ?? '—' }}</dd></div>
                <div class="pt-2">{{ $this->placeOrderAction }}</div>
            </dl>
        </div>
    @endif
</x-filament-panels::page>
