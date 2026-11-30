<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Look In Tyres — Multi-brand tyre wholesaler in the MEA')</title>
    <meta name="description" content="@yield('description', 'Look in Tyres is a UAE tyre trading company and a leading multi-brand tyre wholesaler in the MEA, offering a wide range of premium and budget tyres.')">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="/images/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@500;600;700;800&family=Outfit:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/landing.css', 'resources/js/landing.js'])
</head>
<body class="bg-white font-sans text-body antialiased">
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
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-6 px-4 sm:px-6 lg:h-[72px] lg:px-8">
        <a href="{{ route('home') }}" class="shrink-0" aria-label="Look In Tyres — home">
            <img src="/images/logo.png" alt="Look In Tyres" class="h-11 w-auto lg:h-12">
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
            <a href="/product-browser" class="inline-flex items-center gap-2 rounded-lg bg-black px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-black/25 transition hover:-translate-y-0.5 hover:bg-navy-light sm:px-5">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.12a7.5 7.5 0 0 1 15 0A17.93 17.93 0 0 1 12 21.75c-2.68 0-5.22-.58-7.5-1.63Z"/></svg>
                Dealer Portal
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

<main>
@yield('content')
</main>
{{-- ============================== FOOTER ============================== --}}
<footer id="contact" class="relative scroll-mt-20 bg-white">
    <svg class="block h-12 w-full sm:h-16 lg:h-20" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0,40 C420,14 900,2 1440,8 L1440,100 L0,100 Z" fill="#DF0024"/>
        <path d="M0,74 C460,34 960,10 1440,8 L1440,100 L0,100 Z" fill="#1A1A1A"/>
    </svg>
    <div class="relative isolate overflow-hidden bg-footer text-white">
        <div class="absolute -bottom-10 right-0 -z-10 h-48 w-[480px] -skew-x-[24deg] bg-[linear-gradient(135deg,rgb(205_205_205/0.1)_25%,transparent_25%),linear-gradient(225deg,rgb(205_205_205/0.1)_25%,transparent_25%)] bg-size-[22px_22px] [mask-image:linear-gradient(to_left,black,transparent)]"></div>

        <div class="mx-auto grid max-w-7xl gap-10 px-4 pb-12 pt-6 sm:grid-cols-2 sm:px-6 lg:grid-cols-[1fr_1.2fr_2fr_auto] lg:px-8">
            <div data-reveal>
                <h4 class="font-heading text-xl font-semibold">Connect</h4>
                <div class="mt-5 flex items-center gap-5">
                    <a href="#" aria-label="Facebook" class="transition hover:text-orange"><svg class="size-7" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 8V6.2c0-.9.2-1.4 1.6-1.4H18V1.2C17.6 1.1 16.2 1 14.6 1 11.2 1 9.6 3 9.6 6v2H6.5v3.8h3.1V23H14V11.8h3.3l.5-3.8H14Z"/></svg></a>
                    <a href="#" aria-label="Twitter" class="transition hover:text-orange"><svg class="size-7" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23 4.6a9.4 9.4 0 0 1-2.7.7 4.7 4.7 0 0 0 2-2.6 9.4 9.4 0 0 1-2.9 1.1 4.7 4.7 0 0 0-8 4.3A13.3 13.3 0 0 1 1.7 3.2a4.7 4.7 0 0 0 1.4 6.3 4.7 4.7 0 0 1-2.1-.6v.1a4.7 4.7 0 0 0 3.8 4.6 4.7 4.7 0 0 1-2.1.1 4.7 4.7 0 0 0 4.4 3.3A9.4 9.4 0 0 1 0 18.9a13.3 13.3 0 0 0 7.2 2.1c8.6 0 13.4-7.2 13.4-13.4v-.6A9.6 9.6 0 0 0 23 4.6Z"/></svg></a>
                    <a href="#" aria-label="Instagram" class="transition hover:text-orange"><svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2.5" y="2.5" width="19" height="19" rx="5.5"/><circle cx="12" cy="12" r="4.3"/><circle cx="17.6" cy="6.4" r="1.1" fill="currentColor" stroke="none"/></svg></a>
                </div>
            </div>

            <div data-reveal>
                <h4 class="font-heading text-xl font-semibold">Quick Links</h4>
                <ul class="mt-5 space-y-2.5 text-[15px]">
                    @foreach (['About Us' => route('about'), 'Services' => route('services'), 'Products' => route('products'), 'Contact Us' => route('contact')] as $label => $href)
                        <li><a href="{{ $href }}" class="group inline-flex items-center gap-3 transition hover:text-orange">
                            <svg class="size-4 text-orange transition group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>{{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div data-reveal>
                <h4 class="font-heading text-xl font-semibold">Contact Us</h4>
                <ul class="mt-5 space-y-4 text-[15px]">
                    <li class="flex items-center gap-4">
                        <svg class="size-6 shrink-0 text-orange" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M12 1.5a7.5 7.5 0 0 0-7.5 7.5c0 5.6 6.4 12.3 6.7 12.6a1.1 1.1 0 0 0 1.6 0c.3-.3 6.7-7 6.7-12.6A7.5 7.5 0 0 0 12 1.5Zm0 10.2A2.7 2.7 0 1 1 12 6.3a2.7 2.7 0 0 1 0 5.4Z" clip-rule="evenodd"/></svg>
                        <span>{{ $contact['address'] }}</span>
                    </li>
                    <li class="flex items-center gap-4">
                        <svg class="size-6 shrink-0 text-orange" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M2.3 3.6A2 2 0 0 1 4.2 2h3a1.5 1.5 0 0 1 1.5 1.2l.8 3.6a1.5 1.5 0 0 1-.6 1.5L7.2 9.4a14.7 14.7 0 0 0 7.4 7.4l1.1-1.7a1.5 1.5 0 0 1 1.5-.6l3.6.8a1.5 1.5 0 0 1 1.2 1.5v3a2 2 0 0 1-1.6 1.9C10.6 22.7 1.3 13.4 2.3 3.6Z"/></svg>
                        <a href="tel:{{ preg_replace('/\s+/', '', $contact['phone']) }}" class="transition hover:text-orange">{{ $contact['phone'] }}</a>
                    </li>
                    <li class="flex items-center gap-4">
                        <svg class="size-6 shrink-0 text-orange" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2.5" y="4.5" width="19" height="15" rx="2.5"/><path stroke-linecap="round" stroke-linejoin="round" d="m3 6.5 9 6.5 9-6.5"/></svg>
                        <a href="mailto:{{ $contact['email'] }}" class="transition hover:text-orange">{{ $contact['email'] }}</a>
                    </li>
                </ul>
            </div>

            <div data-reveal class="lg:justify-self-end">
                <a href="/product-browser" class="group inline-flex items-center gap-3 rounded-xl bg-black px-6 py-3 font-heading text-lg font-medium text-white ring-1 ring-white/25 transition hover:bg-navy-light">
                    Dealer Portal
                    <svg class="size-4 text-yellow" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M8 7h9v9"/></svg>
                </a>
            </div>
        </div>

        <div class="border-t border-white/10 bg-abyss py-5 text-center text-[15px] text-white/90">
            © 2025 Look in Tyre. All rights reserved.
            <span class="mt-1 block text-xs text-white/50">Uicons by <a href="https://www.flaticon.com/uicons" target="_blank" rel="noopener" class="underline hover:text-white">Flaticon</a></span>
        </div>
    </div>
    <div class="h-10 bg-orange"></div>
</footer>

</body>
</html>
