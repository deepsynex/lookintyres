{{-- "Added to cart" pop-up on the customer Shop (ProductBrowser::addToCart opens it). --}}
<x-filament::modal id="added-to-cart" width="lg" alignment="center" :close-button="false">
    <div class="px-2 py-3 text-center">
        <h2 class="text-base font-semibold uppercase tracking-wide text-gray-950 dark:text-white">Added to cart</h2>
        <p class="mt-5 text-lg font-bold uppercase text-gray-950 dark:text-white">{{ $this->addedName }}</p>

        <div class="mt-7 flex flex-col justify-center gap-3 sm:flex-row">
            <a href="{{ \App\Portal\Pages\Cart::getUrl() }}"
               class="inline-flex items-center justify-center whitespace-nowrap rounded-md bg-[#FF0000] px-6 py-3 text-sm font-semibold uppercase text-white shadow-sm transition hover:bg-[#d90000] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FF0000]/50">
                Proceed to cart
            </a>
            <button type="button" x-on:click="$dispatch('close-modal', { id: 'added-to-cart' })"
                    class="inline-flex items-center justify-center whitespace-nowrap rounded-md bg-black px-6 py-3 text-sm font-semibold uppercase text-white shadow-sm transition hover:bg-gray-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-black/40 dark:ring-1 dark:ring-white/20">
                Continue shopping
            </button>
        </div>
    </div>
</x-filament::modal>
