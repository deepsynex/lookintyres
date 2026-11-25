@extends('site.layout', ['active' => 'about'])

@section('title', 'About Us — Look In Tyres')
@section('description', 'Look in Tyres is a UAE tyre trading company. Driving Performance. Building Trust. Our mission, vision and values.')

@section('content')
{{-- ============================== HERO ============================== --}}
<section class="relative isolate overflow-hidden bg-navy">
    <div data-hero-bg class="absolute inset-0 -z-20">
        <img src="/images/about/hero.webp" alt="" class="size-full object-cover object-[72%_center] lg:object-center" width="2048" height="768">
    </div>
    <div class="absolute inset-0 -z-10 bg-linear-to-r from-navy/90 via-navy/70 to-navy/20 lg:from-navy/90 lg:from-15% lg:via-navy/45 lg:via-45% lg:to-navy/0 lg:to-65%"></div>

    <div class="mx-auto max-w-7xl px-4 pb-24 pt-16 sm:px-6 sm:pb-32 sm:pt-20 lg:px-8 lg:pb-36 lg:pt-24">
        <h1 data-hero-line class="font-heading text-5xl font-bold tracking-tight text-white sm:text-6xl lg:text-7xl">About <span class="text-orange">Us</span></h1>
        <div data-hero-bar class="mt-5 h-1 w-20 origin-left rounded-full bg-orange"></div>
        <p data-hero-line class="mt-5 text-lg text-white/90 sm:text-xl">Driving Performance. Building Trust.</p>
    </div>

    <svg class="absolute inset-x-0 bottom-0 h-16 w-full sm:h-24 lg:h-28" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0,26 C420,78 980,96 1440,30 L1440,120 L0,120 Z" fill="#fd6715"/>
        <path d="M0,54 C460,104 1000,106 1440,30 L1440,120 L0,120 Z" fill="#ffffff"/>
    </svg>
</section>

{{-- ============================== WHO WE ARE ============================== --}}
<section class="relative isolate overflow-x-clip bg-white">
    <div data-depth="-50" aria-hidden="true" class="absolute -left-40 top-10 -z-10 size-[440px] rounded-full bg-sky-200/45 blur-3xl"></div>
    <div data-depth="-70" aria-hidden="true" class="absolute -right-32 top-1/4 -z-10 size-96 rounded-full bg-orange/15 blur-3xl"></div>

    <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 pb-14 pt-6 sm:px-6 lg:grid-cols-[1.15fr_1fr] lg:px-8">
        <div>
            <div data-reveal class="flex items-center gap-5">
                <span class="flex gap-1.5" aria-hidden="true">
                    <span class="h-10 w-3.5 -skew-x-[24deg] rounded-sm bg-orange"></span>
                    <span class="h-10 w-3.5 -skew-x-[24deg] rounded-sm bg-orange"></span>
                </span>
                <h2 class="font-heading text-4xl font-bold text-ink sm:text-[44px]">Who We <span class="text-orange">Are</span></h2>
            </div>
            <div data-reveal="tilt" class="mt-6 rounded-3xl border border-white/80 bg-white/55 p-6 shadow-[0_24px_48px_-12px_rgb(1_36_73/0.12),0_4px_12px_rgb(1_36_73/0.05),inset_0_1px_0_rgb(255_255_255/0.9)] ring-1 ring-navy/5 backdrop-blur-xl sm:p-8">
                <div class="space-y-5 text-[15px] leading-[1.75] text-body sm:text-justify">
                    <p>Look in Tyres is a Tyre Trading Company, specializing across various areas of the UAE. Our products and services focus on meeting not only today’s business needs but also future expansions. Over the past years, Look in Tyres has made a great number of customer-driven improvements to its products and services. We believe that working as partners with customers is the best way to stay in tune with their specific needs, and it always works on further improvement of its products and services.</p>
                    <p>Look in Tyres is based in UAE and markets a variety of tire brands like Bridgestone, Michelin, Dunlop, Goodyear, Pirelli, Continental, Sumitomo, Nexen, Kumho, Hankook and other value tire.</p>
                    <p>Look in Tyres supplies all major brand tyres, original equipment tyres, and most private brand tyres. We specialize in unusual and hard to find tyres! Most sizes and brands in stock or available for immediate delivery! we have over 30,000 tires in stock!.</p>
                </div>
            </div>
        </div>

        {{-- team illustration in a layered frame: orange + navy plates behind (depth), the image itself is static --}}
        <div data-reveal class="relative mx-auto w-full max-w-[540px] py-6">
            <div aria-hidden="true" class="absolute -left-3 bottom-0 top-14 w-2/3 -skew-x-[10deg] rounded-[28px] bg-orange"></div>
            <div aria-hidden="true" class="absolute -right-3 top-0 h-2/3 w-1/2 rounded-[28px] bg-navy/90"></div>
            <div class="relative overflow-hidden rounded-[28px] bg-white p-4 shadow-[0_30px_60px_-20px_rgb(1_36_73/0.45)] ring-4 ring-white sm:p-6">
                <img src="/images/about/team.jpg" alt="Three colleagues standing together, arms around each other" class="w-full" width="1200" height="742">
            </div>
            <p class="relative mt-2 text-right text-[11px] text-body/60">Illustration: <a href="https://www.vecteezy.com" rel="noopener" target="_blank" class="underline-offset-2 hover:underline">Vecteezy.com</a></p>
        </div>
    </div>
</section>

{{-- ============================== MISSION / VISION ============================== --}}
<section class="relative isolate bg-white pb-16">
    <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
        @foreach ([
            ['Our', 'Mission', 'It is Our Mission to perceiving customer needs at utmost level by providing them flexibility in sourcing. Competitive prices, on-time deliveries and customized solutions for unique needs.', 'target'],
            ['Our', 'Vision', 'Our vision is to be recognized performance leader in the Auto Repair And Tyre Trading Industry and to be a major manufacturer in local and global markets through our special services that enhance our ability to distinguish our products and services.', 'eye'],
        ] as [$first, $second, $text, $icon])
            <div data-reveal="tilt">
                <article class="relative isolate flex h-full flex-col gap-5 sm:flex-row sm:gap-6 overflow-hidden rounded-3xl border border-white/80 bg-linear-to-br from-white via-white to-orange-50 p-7 shadow-[0_24px_48px_-16px_rgb(1_36_73/0.18),0_4px_12px_rgb(1_36_73/0.05)] ring-1 ring-orange/10 sm:p-8">
                    {{-- orange wave in the corner --}}
                    <svg aria-hidden="true" class="absolute -bottom-1 left-0 -z-10 h-16 w-full" viewBox="0 0 600 60" preserveAspectRatio="none"><path d="M0 40 C150 10 330 60 600 20 L600 60 L0 60 Z" fill="#fd6715" opacity=".12"/><path d="M0 52 C180 28 360 64 600 36" stroke="#fd6715" stroke-width="3" fill="none" opacity=".5"/></svg>

                    <span class="grid size-20 shrink-0 place-items-center rounded-full bg-orange/10 ring-8 ring-orange/5 sm:size-24">
                        @if ($icon === 'target')
                            <svg class="size-10 text-orange sm:size-12" fill="none" viewBox="0 0 48 48" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="22" cy="26" r="16"/><circle cx="22" cy="26" r="9"/><circle cx="22" cy="26" r="2.5" fill="currentColor"/><path d="M22 26 40 8M33 8h7v7"/></svg>
                        @else
                            <svg class="size-10 text-orange sm:size-12" fill="none" viewBox="0 0 48 48" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 24S11 10 24 10s21 14 21 14-8 14-21 14S3 24 3 24Z"/><circle cx="24" cy="24" r="7"/><circle cx="24" cy="24" r="2.5" fill="currentColor"/></svg>
                        @endif
                    </span>
                    <div class="border-t-2 border-orange/60 pt-5 sm:border-l-2 sm:border-t-0 sm:pl-6 sm:pt-0">
                        <h3 class="font-heading text-3xl font-bold text-ink sm:text-[34px]">{{ $first }} <span class="text-orange">{{ $second }}</span></h3>
                        <p class="mt-3 text-[15px] leading-relaxed text-body">{{ $text }}</p>
                    </div>
                </article>
            </div>
        @endforeach
    </div>
</section>

{{-- ============================== OUR VALUES ============================== --}}
<section class="relative isolate overflow-x-clip bg-white pb-20">
    <div data-depth="-40" aria-hidden="true" class="absolute -left-32 bottom-0 -z-10 size-96 rounded-full bg-orange/10 blur-3xl"></div>
    <div data-depth="-60" aria-hidden="true" class="absolute right-0 top-10 -z-10 size-[420px] rounded-full bg-sky-200/40 blur-3xl"></div>

    <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-[1fr_1.1fr] lg:px-8">
        <div>
            <div data-reveal class="flex items-center gap-5">
                <span class="flex gap-1.5" aria-hidden="true">
                    <span class="h-10 w-3.5 -skew-x-[24deg] rounded-sm bg-orange"></span>
                    <span class="h-10 w-3.5 -skew-x-[24deg] rounded-sm bg-orange"></span>
                </span>
                <h2 class="font-heading text-4xl font-bold text-ink sm:text-[44px]">Our <span class="text-orange">Values</span></h2>
            </div>
            <p data-reveal class="mt-6 max-w-xl text-[15px] leading-[1.75] text-body">Being a performance leader means we will achieve operational excellence. We sincerely believe in following a long-term commitment to staff development with support through opportunities from the top down.</p>

            <ul class="mt-7 space-y-3.5">
                @foreach ([
                    'Honesty' => 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
                    'Integrity' => 'M9 12.75 11.25 15 15 9.75m-3-7.04A11.96 11.96 0 0 1 3.6 6 12 12 0 0 0 3 9.75c0 5.6 3.82 10.3 9 11.62 5.18-1.33 9-6.03 9-11.62 0-1.31-.21-2.57-.6-3.75h-.15c-3.2 0-6.1-1.25-8.25-3.29Z',
                    'Reliability' => 'M6 3h12l4 6-10 12L2 9l4-6Zm-4 6h20M12 21 8 9l4-6 4 6-4 12',
                    'Transparency' => 'M15 19.13a9.38 9.38 0 0 0 2.63.37 9.34 9.34 0 0 0 4.12-.95 4.13 4.13 0 0 0-7.53-2.49M15 19.13v-.01c0-1.11-.29-2.16-.79-3.07M15 19.13v.1A12.32 12.32 0 0 1 8.62 21c-2.33 0-4.51-.65-6.37-1.77v-.1a6.38 6.38 0 0 1 11.96-3.07M12 6.38a3.38 3.38 0 1 1-6.75 0 3.38 3.38 0 0 1 6.75 0Zm8.25 2.25a2.63 2.63 0 1 1-5.25 0 2.63 2.63 0 0 1 5.25 0Z',
                    'Mutual Respect' => 'M11.48 3.5a.56.56 0 0 1 1.04 0l2.13 5.11a.56.56 0 0 0 .47.35l5.52.44c.5.04.7.66.32.99l-4.2 3.6a.56.56 0 0 0-.18.56l1.28 5.38a.56.56 0 0 1-.84.61l-4.72-2.88a.56.56 0 0 0-.59 0l-4.72 2.88a.56.56 0 0 1-.84-.6l1.28-5.4a.56.56 0 0 0-.18-.55l-4.2-3.6a.56.56 0 0 1 .32-.99l5.52-.44a.56.56 0 0 0 .47-.35l2.13-5.1Z',
                ] as $value => $path)
                    <li data-reveal class="flex items-center gap-4">
                        <span class="grid size-11 shrink-0 place-items-center rounded-full bg-orange/10 text-orange ring-1 ring-orange/20">
                            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $path }}"/></svg>
                        </span>
                        <span class="font-heading text-lg font-semibold text-ink">{{ $value }}</span>
                    </li>
                @endforeach
            </ul>

            <div data-reveal class="mt-9">
                <a href="mailto:{{ $contact['email'] }}?subject=Partner%20with%20Look%20In%20Tyres" class="inline-flex items-center gap-3 rounded-full bg-orange px-8 py-3.5 font-heading text-lg font-semibold text-white shadow-lg shadow-orange/30">
                    Partner With Us
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>
        </div>

        {{-- chess photo in a layered frame (static) --}}
        <div data-reveal class="relative mx-auto w-full max-w-[600px] py-6">
            <div aria-hidden="true" class="absolute -left-3 top-0 h-3/4 w-1/3 -skew-x-[12deg] rounded-[28px] bg-orange"></div>
            <div aria-hidden="true" class="absolute -right-3 bottom-0 h-2/3 w-2/3 rounded-[28px] bg-navy/90"></div>
            <div class="relative overflow-hidden rounded-[28px] shadow-[0_30px_60px_-20px_rgb(1_36_73/0.45)] ring-4 ring-white">
                <img src="/images/about/chess.jpg" alt="A blue chess king standing out among pawns" class="aspect-[5/3] w-full object-cover" width="886" height="528">
            </div>
        </div>
    </div>
</section>
@endsection
