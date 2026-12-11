{{-- Look In Tyres website header (site layout + customer login page). $active = current menu item. --}}
@php
    // Look In Tyres public site: shared header + footer (home, about, services, products, contact). $active = current menu item.
    $contact ??= config('site.contact');
    $active ??= 'home';
    $nav = [
        'home' => ['Home', route('home')],
        'about' => ['About Us', route('about')],
        'services' => ['Services', route('services')],
        'products' => ['Products', route('products')],
        'contact' => ['Contact Us', route('contact')],
    ];
@endphp

{{-- ============================== HEADER ============================== --}}
<header class="sticky top-0 z-50 bg-white shadow-[0_2px_18px_rgb(0_0_0/0.08)]">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-3 sm:h-[84px] sm:gap-6 px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="shrink-0" aria-label="Look In Tyres — home">
            <img src="/images/logo.png" alt="Look In Tyres" class="h-10 w-auto sm:h-[75px] sm:pt-[3px]">
        </a>

        <nav class="hidden items-center gap-8 text-[15px] font-medium text-ink lg:flex" aria-label="Main">
            @foreach ($nav as $key => [$label, $href])
                @if ($key === $active)
                    <a href="{{ $href }}" aria-current="page" class="relative py-6 text-orange after:absolute after:inset-x-0 after:bottom-4 after:h-0.5 after:rounded-full after:bg-orange">{{ $label }}</a>
                @else
                    <a href="{{ $href }}" class="py-6 transition hover:text-orange">{{ $label }}</a>
                @endif
            @endforeach
        </nav>

        <div class="flex items-center gap-3">
            <a href="/product-browser" aria-label="Dealer Portal" class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg bg-black px-2.5 py-2.5 text-sm min-[360px]:px-3 min-[360px]:py-2 sm:py-2.5 font-semibold text-white shadow-lg shadow-black/25 transition hover:-translate-y-0.5 hover:bg-navy-light sm:px-5">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.12a7.5 7.5 0 0 1 15 0A17.93 17.93 0 0 1 12 21.75c-2.68 0-5.22-.58-7.5-1.63Z"/></svg>
                <span class="sr-only min-[360px]:not-sr-only">Dealer Portal</span>
            </a>
            <button type="button" data-menu-toggle aria-controls="mobile-menu" aria-expanded="false" class="rounded-lg p-2 text-ink ring-1 ring-slate-200 lg:hidden">
                <span class="sr-only">Open menu</span>
                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>
    </div>
    <nav id="mobile-menu" class="hidden border-t border-slate-100 bg-white px-4 pb-4 lg:hidden" aria-label="Mobile">
        @foreach ($nav as $key => [$label, $href])
            <a href="{{ $href }}" @if ($key === $active) aria-current="page" @endif class="block rounded-lg px-3 py-3 font-medium {{ $key === $active ? 'text-orange' : 'text-ink hover:bg-slate-50' }}">{{ $label }}</a>
        @endforeach
    </nav>
</header>
