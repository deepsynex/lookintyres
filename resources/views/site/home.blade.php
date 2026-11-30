@extends('site.layout', ['active' => 'home'])

@section('content')
{{-- ============================== HERO ============================== --}}
<section class="relative isolate overflow-hidden bg-navy">
    {{-- background video: muted (browsers only autoplay muted video), looping, inline on iPhone; the
         photo shows while it loads, and stays (video paused) for "reduce motion" visitors --}}
    <div data-hero-bg class="absolute inset-0 -z-20">
        <video data-hero-video autoplay muted loop playsinline preload="auto" poster="/images/home/hero-racks.jpg"
               class="size-full object-cover" aria-hidden="true" tabindex="-1" disablepictureinpicture>
            <source src="/videos/lookintyre.mp4" type="video/mp4">
        </video>
    </div>
    <div class="absolute inset-0 -z-10 bg-black/40"></div>

    <div class="mx-auto max-w-7xl px-4 pb-24 pt-14 sm:px-6 sm:pb-32 sm:pt-20 lg:px-8 lg:pb-36 lg:pt-24">
        <h1 class="max-w-3xl font-heading text-[30px] font-semibold leading-[1.12] tracking-tight text-white sm:text-[40px] lg:text-[46px] lg:*:whitespace-nowrap">
            <span data-hero-line class="inline lg:block">A leading <span class="text-yellow">multi-brand</span> tyre wholesaler</span>
            <span data-hero-line class="inline lg:block">in the MEA, offering a wide range of</span>
            <span data-hero-line class="inline lg:block"><span class="text-yellow">premium and budget</span> tyre.</span>
        </h1>
        <div data-hero-bar class="mt-7 h-1 w-20 origin-left rounded-full bg-orange"></div>
    </div>

    {{-- orange + white wave --}}
    <svg class="absolute inset-x-0 bottom-0 h-16 w-full sm:h-24 lg:h-28" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0,26 C420,78 980,96 1440,30 L1440,120 L0,120 Z" fill="#DF0024"/>
        <path d="M0,54 C460,104 1000,106 1440,30 L1440,120 L0,120 Z" fill="#ffffff"/>
    </svg>
</section>

{{-- ============================== WHO WE ARE ============================== --}}
{{-- Antigravity: soft glows deep in the back, a frosted glass card for the text, the phone tilted in 3D
     (static). Only the glows drift on scroll. --}}
<section id="about" class="relative isolate scroll-mt-20 overflow-x-clip bg-white">
    <div data-depth="-50" aria-hidden="true" class="absolute -left-40 top-16 -z-10 size-[460px] rounded-full bg-mist/50 blur-3xl"></div>
    <div data-depth="-30" aria-hidden="true" class="absolute bottom-0 left-1/3 -z-10 size-72 rounded-full bg-orange/15 blur-3xl"></div>
    <div data-depth="-70" aria-hidden="true" class="absolute -right-24 top-1/3 -z-10 size-96 rounded-full bg-mist/40 blur-3xl"></div>

    <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 pb-12 pt-6 sm:px-6 lg:grid-cols-[1.25fr_1fr] lg:gap-10 lg:px-8 lg:pb-8">
        <div>
            <div data-reveal class="flex items-center gap-5">
                <span class="flex gap-1.5" aria-hidden="true">
                    <span class="h-10 w-3.5 -skew-x-[24deg] rounded-sm bg-orange"></span>
                    <span class="h-10 w-3.5 -skew-x-[24deg] rounded-sm bg-orange"></span>
                </span>
                <h2 class="font-heading text-4xl font-bold text-ink sm:text-[44px]">Who We Are</h2>
            </div>

            <div data-reveal="tilt" class="mt-6 rounded-3xl border border-white/80 bg-white/55 p-6 shadow-[0_24px_48px_-12px_rgb(0_0_0/0.12),0_4px_12px_rgb(0_0_0/0.05),inset_0_1px_0_rgb(255_255_255/0.9)] ring-1 ring-black/5 backdrop-blur-xl sm:p-8">
                <div class="space-y-5 text-[15px] leading-[1.75] text-body sm:text-justify">
                    <p data-reveal>Look in Tyres is a Tyre Trading Company, specializing across various areas of the UAE. Our products and services focus on meeting not only today’s business needs but also future expansions. Over the past years, Look in Tyres has made a great number of customer-driven improvements to its products and services. We believe that working as partners with customers is the best way to stay in tune with their specific needs, and it always works on further improvement of its products and services.</p>
                    <p data-reveal>Look in Tyres is based in UAE and markets a variety of tire brands like Bridgestone, Michelin, Dunlop, Goodyear, Pirelli, Continental, Sumitomo, Nexen, Kumho, Hankook and other value tire.</p>
                    <p data-reveal>Look in Tyres supplies all major brand tyres, original equipment tyres, and most private brand tyres. We specialize in unusual and hard to find tyres! Most sizes and brands in stock or available for immediate delivery! we have over 30,000 tires in stock!.</p>
                </div>
            </div>
        </div>

        {{-- phone in 3D (static) on the blue / orange swoosh --}}
        <div class="perspective-[1400px] relative mx-auto h-[440px] w-full max-w-[460px] sm:h-[480px] lg:-mt-16 lg:h-[540px]">
            <svg class="absolute -right-24 top-6 h-[90%] w-[150%] max-w-none" viewBox="0 0 640 440" fill="none" aria-hidden="true">
                <ellipse cx="380" cy="230" rx="300" ry="170" transform="rotate(-14 380 230)" fill="#CDCDCD" fill-opacity=".45"/>
                <ellipse cx="400" cy="235" rx="230" ry="125" transform="rotate(-14 400 235)" fill="#CDCDCD" fill-opacity=".2"/>
                <path d="M70 360 C150 190 360 90 640 96" stroke="url(#swoosh-orange)" stroke-width="26" stroke-linecap="round"/>
                <path d="M150 330 C250 205 430 140 640 150" stroke="#FFFF00" stroke-width="10" stroke-linecap="round" opacity=".8"/>
                <defs>
                    <linearGradient id="swoosh-orange" x1="70" y1="0" x2="640" y2="0" gradientUnits="userSpaceOnUse">
                        <stop offset="0" stop-color="#DF0024" stop-opacity="0"/>
                        <stop offset=".35" stop-color="#DF0024"/>
                        <stop offset="1" stop-color="#DF0024"/>
                    </linearGradient>
                </defs>
            </svg>

            {{-- soft contact shadow under the phone (separate layer, so the phone image keeps no box) --}}
            <div aria-hidden="true" class="absolute bottom-6 left-1/2 h-10 w-52 -translate-x-1/2 rounded-full bg-navy/25 blur-2xl"></div>

            <div class="transform-3d absolute left-1/2 top-0 w-[230px] -translate-x-1/2 rotate-x-[6deg] rotate-y-[-14deg] [mask-image:linear-gradient(to_bottom,black_84%,transparent)] sm:w-[260px] lg:w-[280px]">
                <img src="/images/home/phone.png" alt="Look In Tyres shop on a phone: Yokohama 275/65R17 110H AT22, AED 399" class="w-full" width="306" height="464">
            </div>

        </div>
    </div>
</section>

{{-- ============================== FIND A DEALER / REGISTER ============================== --}}
<section id="services" class="relative scroll-mt-20 bg-white pb-16">
    <div class="mx-auto grid max-w-7xl gap-5 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
        @foreach ([
            ['Find A', 'Dealer', 'Look in hosts a broad range of products of tyres, batteries and lubricants. Use our dealer locator to find authorised Look in near you.', 'Find A Dealer', route('products'), 'dealer'],
            ['Register', 'Now', 'We are committed to providing our customers with exceptional service.', 'Register Now', 'mailto:'.$contact['email'].'?subject=Dealer%20registration', 'register'],
        ] as [$white, $orange, $text, $button, $href, $icon])
            <div data-reveal="tilt">
                <article class="relative isolate flex h-full min-h-[230px] overflow-hidden rounded-2xl bg-linear-to-br from-navy-light via-navy to-navy-deep shadow-[0_24px_48px_-16px_rgb(0_0_0/0.45)]">
                    {{-- tyre tread band + orange stripe --}}
                    <div class="absolute -left-20 inset-y-0 -z-10 w-32 -skew-x-[18deg] sm:-left-16 bg-[#3B3B3B] bg-[linear-gradient(135deg,rgb(205_205_205/0.22)_25%,transparent_25%),linear-gradient(225deg,rgb(205_205_205/0.22)_25%,transparent_25%)] bg-size-[20px_20px] sm:w-44"></div>
                    <div class="absolute inset-y-0 left-[44px] -z-10 w-2.5 -skew-x-[18deg] bg-orange sm:left-[100px] sm:w-3"></div>
                    {{-- dotted map --}}
                    <div class="absolute inset-y-0 right-0 -z-10 w-2/3 bg-[radial-gradient(rgb(205_205_205/0.18)_1.2px,transparent_1.6px)] bg-size-[9px_9px] [mask-image:radial-gradient(ellipse_at_70%_30%,black,transparent_70%)]"></div>

                    <div class="relative flex w-full flex-col justify-center gap-4 py-8 pl-20 pr-5 sm:pl-36 sm:pr-8">
                        <h3 class="font-heading text-[30px] font-bold leading-none text-white sm:text-[38px]">{{ $white }} <span class="text-yellow">{{ $orange }}</span></h3>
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
@endsection
