<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Look In Tyres — Multi-brand tyre wholesaler in the MEA</title>
    <meta name="description" content="Look in Tyres is a UAE tyre trading company and a leading multi-brand tyre wholesaler in the MEA, offering a wide range of premium and budget tyres.">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="/images/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@500;600;700;800&family=Outfit:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/landing.css', 'resources/js/landing.js'])
</head>
<body class="bg-white font-sans text-body antialiased">

{{-- ============================== HEADER ============================== --}}
<header class="sticky top-0 z-50 bg-white shadow-[0_2px_18px_rgb(1_36_73/0.08)]">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-6 px-4 sm:px-6 lg:h-[72px] lg:px-8">
        <a href="{{ route('home') }}" class="shrink-0" aria-label="Look In Tyres — home">
            <img src="/images/logo.png" alt="Look In Tyres" class="h-11 w-auto lg:h-12">
        </a>

        <nav class="hidden items-center gap-8 text-[15px] font-medium text-ink lg:flex" aria-label="Main">
            <a href="{{ route('home') }}" aria-current="page" class="relative py-6 text-orange after:absolute after:inset-x-0 after:bottom-4 after:h-0.5 after:rounded-full after:bg-orange">Home</a>
            <a href="#about" class="py-6 transition hover:text-orange">About Us</a>
            <a href="#services" class="py-6 transition hover:text-orange">Services</a>
            <a href="/product-browser" class="py-6 transition hover:text-orange">Products</a>
            <a href="#contact" class="py-6 transition hover:text-orange">Contact Us</a>
        </nav>

        <div class="flex items-center gap-3">
            <a href="/login" class="inline-flex items-center gap-2 rounded-lg bg-orange px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-orange/30 transition hover:-translate-y-0.5 hover:bg-orange-dark sm:px-5">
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
        <a href="{{ route('home') }}" class="block rounded-lg px-3 py-3 font-medium text-orange">Home</a>
        <a href="#about" class="block rounded-lg px-3 py-3 font-medium text-ink hover:bg-slate-50">About Us</a>
        <a href="#services" class="block rounded-lg px-3 py-3 font-medium text-ink hover:bg-slate-50">Services</a>
        <a href="/product-browser" class="block rounded-lg px-3 py-3 font-medium text-ink hover:bg-slate-50">Products</a>
        <a href="#contact" class="block rounded-lg px-3 py-3 font-medium text-ink hover:bg-slate-50">Contact Us</a>
    </nav>
</header>

<main>
{{-- ============================== HERO ============================== --}}
<section class="relative isolate overflow-hidden bg-navy">
    <div data-hero-bg class="absolute inset-y-0 right-0 -z-20 w-full lg:w-[68%]">
        <img src="/images/home/hero-racks.jpg" alt="" class="size-full object-cover">
    </div>
    <div class="absolute inset-0 -z-10 bg-linear-to-r from-navy/95 via-navy/85 to-navy/45 lg:from-navy lg:from-25% lg:via-navy/75 lg:via-50% lg:to-navy/0 lg:to-80%"></div>

    <div class="mx-auto max-w-7xl px-4 pb-24 pt-14 sm:px-6 sm:pb-32 sm:pt-20 lg:px-8 lg:pb-36 lg:pt-24">
        <h1 class="max-w-3xl font-heading text-[30px] font-semibold leading-[1.12] tracking-tight text-white sm:text-[40px] lg:text-[46px] lg:*:whitespace-nowrap">
            <span data-hero-line class="inline lg:block">A leading <span class="text-orange">multi-brand</span> tyre wholesaler</span>
            <span data-hero-line class="inline lg:block">in the MEA, offering a wide range of</span>
            <span data-hero-line class="inline lg:block"><span class="text-orange">premium and budget</span> tyre.</span>
        </h1>
        <div data-hero-bar class="mt-7 h-1 w-20 origin-left rounded-full bg-orange"></div>
    </div>

    {{-- orange + white wave --}}
    <svg class="absolute inset-x-0 bottom-0 h-16 w-full sm:h-24 lg:h-28" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0,26 C420,78 980,96 1440,30 L1440,120 L0,120 Z" fill="#fd6715"/>
        <path d="M0,54 C460,104 1000,106 1440,30 L1440,120 L0,120 Z" fill="#ffffff"/>
    </svg>
</section>

{{-- ============================== WHO WE ARE ============================== --}}
{{-- Antigravity: soft glows deep in the back, a frosted glass card for the text, the phone tilted in 3D
     (static) with glass badges floating in front of it. Only the glows and badges drift on scroll. --}}
<section id="about" class="relative isolate scroll-mt-20 overflow-x-clip bg-white">
    <div data-depth="-50" aria-hidden="true" class="absolute -left-40 top-16 -z-10 size-[460px] rounded-full bg-sky-200/45 blur-3xl"></div>
    <div data-depth="-30" aria-hidden="true" class="absolute bottom-0 left-1/3 -z-10 size-72 rounded-full bg-orange/15 blur-3xl"></div>
    <div data-depth="-70" aria-hidden="true" class="absolute -right-24 top-1/3 -z-10 size-96 rounded-full bg-indigo-200/35 blur-3xl"></div>

    <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 pb-12 pt-6 sm:px-6 lg:grid-cols-[1.25fr_1fr] lg:gap-10 lg:px-8 lg:pb-8">
        <div>
            <div data-about-item class="flex items-center gap-5">
                <span class="flex gap-1.5" aria-hidden="true">
                    <span class="h-10 w-3.5 -skew-x-[24deg] rounded-sm bg-orange"></span>
                    <span class="h-10 w-3.5 -skew-x-[24deg] rounded-sm bg-orange"></span>
                </span>
                <h2 class="font-heading text-4xl font-bold text-ink sm:text-[44px]">Who We Are</h2>
            </div>

            <div data-glass class="mt-6 rounded-3xl border border-white/80 bg-white/55 p-6 shadow-[0_24px_48px_-12px_rgb(1_36_73/0.12),0_4px_12px_rgb(1_36_73/0.05),inset_0_1px_0_rgb(255_255_255/0.9)] ring-1 ring-navy/5 backdrop-blur-xl sm:p-8">
                <div class="space-y-5 text-[15px] leading-[1.75] text-body sm:text-justify">
                    <p data-about-item>Look in Tyres is a Tyre Trading Company, specializing across various areas of the UAE. Our products and services focus on meeting not only today’s business needs but also future expansions. Over the past years, Look in Tyres has made a great number of customer-driven improvements to its products and services. We believe that working as partners with customers is the best way to stay in tune with their specific needs, and it always works on further improvement of its products and services.</p>
                    <p data-about-item>Look in Tyres is based in UAE and markets a variety of tire brands like Bridgestone, Michelin, Dunlop, Goodyear, Pirelli, Continental, Sumitomo, Nexen, Kumho, Hankook and other value tire.</p>
                    <p data-about-item>Look in Tyres supplies all major brand tyres, original equipment tyres, and most private brand tyres. We specialize in unusual and hard to find tyres! Most sizes and brands in stock or available for immediate delivery! we have over 30,000 tires in stock!.</p>
                </div>
                <ul class="mt-6 flex flex-wrap gap-2" aria-label="Brands">
                    @foreach (['Bridgestone', 'Michelin', 'Dunlop', 'Goodyear', 'Pirelli', 'Continental', 'Sumitomo', 'Nexen', 'Kumho', 'Hankook'] as $brand)
                        <li data-brand class="rounded-full border border-navy/10 bg-white/80 px-3.5 py-1.5 font-heading text-sm font-semibold text-navy shadow-[0_6px_14px_-6px_rgb(1_36_73/0.25)]">{{ $brand }}</li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- phone in 3D (static) on the blue / orange swoosh, glass badges in front --}}
        <div class="perspective-[1400px] relative mx-auto h-[440px] w-full max-w-[460px] sm:h-[480px] lg:-mt-16 lg:h-[540px]">
            <svg class="absolute -right-24 top-6 h-[90%] w-[150%] max-w-none" viewBox="0 0 640 440" fill="none" aria-hidden="true">
                <ellipse cx="380" cy="230" rx="300" ry="170" transform="rotate(-14 380 230)" fill="#e6eef8"/>
                <ellipse cx="400" cy="235" rx="230" ry="125" transform="rotate(-14 400 235)" fill="#f3f7fc"/>
                <path d="M70 360 C150 190 360 90 640 96" stroke="url(#swoosh-orange)" stroke-width="26" stroke-linecap="round"/>
                <path d="M150 330 C250 205 430 140 640 150" stroke="#ffb27f" stroke-width="10" stroke-linecap="round" opacity=".8"/>
                <defs>
                    <linearGradient id="swoosh-orange" x1="70" y1="0" x2="640" y2="0" gradientUnits="userSpaceOnUse">
                        <stop offset="0" stop-color="#fd6715" stop-opacity="0"/>
                        <stop offset=".35" stop-color="#fd6715"/>
                        <stop offset="1" stop-color="#fd6715"/>
                    </linearGradient>
                </defs>
            </svg>

            {{-- soft contact shadow under the phone (separate layer, so the phone image keeps no box) --}}
            <div aria-hidden="true" class="absolute bottom-6 left-1/2 h-10 w-52 -translate-x-1/2 rounded-full bg-navy/25 blur-2xl"></div>

            <div class="transform-3d absolute left-1/2 top-0 w-[230px] -translate-x-1/2 rotate-x-[6deg] rotate-y-[-14deg] [mask-image:linear-gradient(to_bottom,black_84%,transparent)] sm:w-[260px] lg:w-[280px]">
                <img src="/images/home/phone.png" alt="Look In Tyres shop on a phone: Yokohama 275/65R17 110H AT22, AED 399" class="w-full" width="306" height="464">
            </div>

            {{-- floating glass badges (facts from the text) --}}
            <div data-depth="40" class="absolute left-0 top-[38%] sm:-left-8 lg:-left-14">
                <div data-badge class="flex items-center gap-3 rounded-2xl border border-white/70 bg-white/65 px-4 py-3 shadow-[0_20px_40px_-12px_rgb(1_36_73/0.25)] backdrop-blur-xl">
                    <span class="grid size-10 place-items-center rounded-xl bg-orange text-white shadow-lg shadow-orange/30">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3.5"/><path d="M12 3v5.5M12 15.5V21M3 12h5.5M15.5 12H21"/></svg>
                    </span>
                    <span><span class="block font-heading text-xl font-bold leading-none text-ink">30,000+</span><span class="text-xs text-body/80">tyres in stock</span></span>
                </div>
            </div>
            <div data-depth="70" class="absolute right-0 top-[8%] sm:-right-4 lg:-right-10">
                <div data-badge class="rounded-2xl border border-white/70 bg-white/65 px-4 py-3 shadow-[0_20px_40px_-12px_rgb(1_36_73/0.25)] backdrop-blur-xl">
                    <span class="block font-heading text-xl font-bold leading-none text-navy">10+ <span class="text-orange">brands</span></span>
                    <span class="text-xs text-body/80">premium &amp; budget</span>
                </div>
            </div>
            <div data-depth="25" class="absolute bottom-[14%] right-0 sm:-right-4">
                <div data-badge class="flex items-center gap-2.5 rounded-full border border-white/70 bg-white/70 py-2 pl-2.5 pr-4 shadow-[0_20px_40px_-12px_rgb(1_36_73/0.25)] backdrop-blur-xl">
                    <span class="relative flex size-3"><span class="absolute inline-flex size-full rounded-full bg-emerald-400/60"></span><span class="relative inline-flex size-3 rounded-full bg-emerald-500"></span></span>
                    <span class="text-sm font-medium text-ink">Ready for immediate delivery</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================== FIND A DEALER / REGISTER ============================== --}}
<section id="services" class="relative scroll-mt-20 bg-white pb-16">
    <div class="mx-auto grid max-w-7xl gap-5 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
        @foreach ([
            ['Find A', 'Dealer', 'Look in hosts a broad range of products of tyres, batteries and lubricants. Use our dealer locator to find authorised Look in near you.', 'Find A Dealer', '#contact', 'dealer'],
            ['Register', 'Now', 'We are committed to providing our customers with exceptional service.', 'Register Now', 'mailto:'.$contact['email'].'?subject=Dealer%20registration', 'register'],
        ] as [$white, $orange, $text, $button, $href, $icon])
            <div data-card>
                <article class="relative isolate flex h-full min-h-[230px] overflow-hidden rounded-2xl bg-linear-to-br from-navy-light via-navy to-navy-deep shadow-[0_24px_48px_-16px_rgb(1_36_73/0.45)]">
                    {{-- tyre tread band + orange stripe --}}
                    <div class="absolute -left-20 inset-y-0 -z-10 w-32 -skew-x-[18deg] sm:-left-16 bg-[#06386b] bg-[linear-gradient(135deg,rgb(80_140_215/0.45)_25%,transparent_25%),linear-gradient(225deg,rgb(80_140_215/0.45)_25%,transparent_25%)] bg-size-[20px_20px] sm:w-44"></div>
                    <div class="absolute inset-y-0 left-[44px] -z-10 w-2.5 -skew-x-[18deg] bg-orange sm:left-[100px] sm:w-3"></div>
                    {{-- dotted map --}}
                    <div class="absolute inset-y-0 right-0 -z-10 w-2/3 bg-[radial-gradient(rgb(130_180_240/0.22)_1.2px,transparent_1.6px)] bg-size-[9px_9px] [mask-image:radial-gradient(ellipse_at_70%_30%,black,transparent_70%)]"></div>

                    <div class="relative flex w-full flex-col justify-center gap-4 py-8 pl-20 pr-5 sm:pl-36 sm:pr-8">
                        <h3 class="font-heading text-[30px] font-bold leading-none text-white sm:text-[38px]">{{ $white }} <span class="text-orange">{{ $orange }}</span></h3>
                        <p class="max-w-[19rem] text-[15px] leading-relaxed text-white/90">{{ $text }}</p>
                        <div class="flex items-end justify-between gap-4">
                            <a href="{{ $href }}" class="mt-1 inline-flex items-center gap-3 whitespace-nowrap rounded-full bg-orange px-7 py-3 font-heading text-lg font-semibold text-white shadow-lg shadow-orange/30 sm:px-9">
                                {{ $button }}
                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M8 7h9v9"/></svg>
                            </a>
                            @if ($icon === 'dealer')
                                <svg class="hidden size-20 shrink-0 text-white sm:block" fill="none" viewBox="0 0 64 64" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M32 3c-5.8 0-10.5 4.6-10.5 10.3C21.5 20.5 32 30 32 30s10.5-9.5 10.5-16.7C42.5 7.6 37.8 3 32 3Z"/><circle cx="32" cy="13.5" r="4"/>
                                    <path d="M8 46l4.5-9.5A5 5 0 0 1 17 33.5h6M41 33.5h6a5 5 0 0 1 4.5 3L56 46"/>
                                    <rect x="4" y="46" width="56" height="10" rx="4"/><circle cx="16" cy="58" r="3.5"/><circle cx="48" cy="58" r="3.5"/><path d="M12 51h6M46 51h6M26 51h12"/>
                                </svg>
                            @else
                                <svg class="hidden size-20 shrink-0 text-white sm:block" fill="none" viewBox="0 0 64 64" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="26" cy="20" r="11"/><path d="M5 58c0-11.6 9.4-21 21-21 5 0 9.6 1.8 13.2 4.7"/><path d="M50 36v20M40 46h20"/>
                                </svg>
                            @endif
                        </div>
                    </div>
                </article>
            </div>
        @endforeach
    </div>
</section>
</main>

{{-- ============================== FOOTER ============================== --}}
<footer id="contact" class="relative scroll-mt-20 bg-white">
    <svg class="block h-12 w-full sm:h-16 lg:h-20" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0,40 C420,14 900,2 1440,8 L1440,100 L0,100 Z" fill="#fd6715"/>
        <path d="M0,74 C460,34 960,10 1440,8 L1440,100 L0,100 Z" fill="#021a34"/>
    </svg>
    <div class="relative isolate overflow-hidden bg-footer text-white">
        <div class="absolute -bottom-10 right-0 -z-10 h-48 w-[480px] -skew-x-[24deg] bg-[linear-gradient(135deg,rgb(60_120_200/0.22)_25%,transparent_25%),linear-gradient(225deg,rgb(60_120_200/0.22)_25%,transparent_25%)] bg-size-[22px_22px] [mask-image:linear-gradient(to_left,black,transparent)]"></div>

        <div class="mx-auto grid max-w-7xl gap-10 px-4 pb-12 pt-6 sm:grid-cols-2 sm:px-6 lg:grid-cols-[1fr_1.2fr_2fr_auto] lg:px-8">
            <div data-footer-col>
                <h4 class="font-heading text-xl font-semibold">Connect</h4>
                <div class="mt-5 flex items-center gap-5">
                    <a href="#" aria-label="Facebook" class="transition hover:text-orange"><svg class="size-7" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 8V6.2c0-.9.2-1.4 1.6-1.4H18V1.2C17.6 1.1 16.2 1 14.6 1 11.2 1 9.6 3 9.6 6v2H6.5v3.8h3.1V23H14V11.8h3.3l.5-3.8H14Z"/></svg></a>
                    <a href="#" aria-label="Twitter" class="transition hover:text-orange"><svg class="size-7" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23 4.6a9.4 9.4 0 0 1-2.7.7 4.7 4.7 0 0 0 2-2.6 9.4 9.4 0 0 1-2.9 1.1 4.7 4.7 0 0 0-8 4.3A13.3 13.3 0 0 1 1.7 3.2a4.7 4.7 0 0 0 1.4 6.3 4.7 4.7 0 0 1-2.1-.6v.1a4.7 4.7 0 0 0 3.8 4.6 4.7 4.7 0 0 1-2.1.1 4.7 4.7 0 0 0 4.4 3.3A9.4 9.4 0 0 1 0 18.9a13.3 13.3 0 0 0 7.2 2.1c8.6 0 13.4-7.2 13.4-13.4v-.6A9.6 9.6 0 0 0 23 4.6Z"/></svg></a>
                    <a href="#" aria-label="Instagram" class="transition hover:text-orange"><svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2.5" y="2.5" width="19" height="19" rx="5.5"/><circle cx="12" cy="12" r="4.3"/><circle cx="17.6" cy="6.4" r="1.1" fill="currentColor" stroke="none"/></svg></a>
                </div>
            </div>

            <div data-footer-col>
                <h4 class="font-heading text-xl font-semibold">Quick Links</h4>
                <ul class="mt-5 space-y-2.5 text-[15px]">
                    @foreach (['About Us' => '#about', 'Services' => '#services', 'Products' => '/product-browser', 'Contact Us' => '#contact'] as $label => $href)
                        <li><a href="{{ $href }}" class="group inline-flex items-center gap-3 transition hover:text-orange">
                            <svg class="size-4 text-orange transition group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>{{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div data-footer-col>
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

            <div data-footer-col class="lg:justify-self-end">
                <a href="/login" class="group inline-flex items-center gap-3 rounded-xl px-6 py-3 font-heading text-lg font-medium text-white ring-2 ring-orange transition hover:bg-orange">
                    Dealer Portal
                    <svg class="size-4 text-orange transition group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M8 7h9v9"/></svg>
                </a>
            </div>
        </div>

        <div class="border-t border-white/10 bg-abyss py-5 text-center text-[15px] text-white/90">© 2025 Look in Tyre. All rights reserved.</div>
    </div>
    <div class="h-10 bg-orange"></div>
</footer>

</body>
</html>
