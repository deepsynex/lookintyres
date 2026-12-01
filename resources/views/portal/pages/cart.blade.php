<x-filament-panels::page>
    {{ $this->table }}

    @if ($this->hasItems())
        @php($t = $this->totals())
        <div class="flex justify-end">
            <dl class="w-full max-w-sm space-y-2 rounded-xl border border-gray-200 bg-white p-5 text-sm shadow-sm dark:border-white/10 dark:bg-white/5">
                <div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">Subtotal</dt><dd>{{ \App\Portal\Pages\ProductBrowser::price($t['subtotal']) ?? '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">VAT</dt><dd>{{ \App\Portal\Pages\ProductBrowser::price($t['tax']) ?? '—' }}</dd></div>
                <div class="flex justify-between border-t border-gray-200 pt-2 text-base font-semibold dark:border-white/10"><dt>Grand total</dt><dd>{{ \App\Portal\Pages\ProductBrowser::price($t['total']) ?? '—' }}</dd></div>
                <div class="pt-2">
                    <x-filament::button tag="a" :href="\App\Portal\Pages\Checkout::getUrl()" size="lg" class="w-full" icon="heroicon-o-arrow-up-right" icon-position="after">Proceed to checkout</x-filament::button>
                </div>
            </dl>
        </div>
    @endif
</x-filament-panels::page>
