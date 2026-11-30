{{-- Stock column (customer Product browser): the stock with an eye icon; hovering shows the stock per
     store (same table as the eye pop-up). The card is placed on the page (fixed) so the table's
     scrolling never cuts it off. --}}
@php($details = $details($getRecord()))
<div
    x-data="{ open: false, top: 0, left: 0 }"
    x-on:mouseenter="const r = $el.getBoundingClientRect(); top = r.bottom + 6; left = Math.max(8, Math.min(r.right - 224, window.innerWidth - 232)); open = true"
    x-on:mouseleave="open = false"
    class="fi-ta-text px-3 py-4"
>
    <x-filament::badge :color="$details['has'] ? 'success' : 'danger'" icon="heroicon-o-eye" icon-position="after">
        {{ $getState() }}
    </x-filament::badge>

    <template x-teleport="body">
        <div
            x-show="open"
            x-transition.opacity
            x-cloak
            x-bind:style="`top: ${top}px; left: ${left}px`"
            class="pointer-events-none fixed z-50 w-56 rounded-xl bg-white p-3 shadow-lg ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10"
        >
            @include('portal.partials.store-stock-table', ['stores' => $details['stores'], 'total' => $details['total']])
        </div>
    </template>
</div>
