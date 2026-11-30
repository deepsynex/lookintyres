@extends('site.layout', ['active' => 'services'])

@section('title', 'Services — Look In Tyres')
@section('description', 'Bulk tyre supply, wholesale pricing, fast delivery across the Emirates, a B2B ordering portal, a wide brand selection, marketing, warranty support and custom imports.')

@php
    // Content: lookintyre.com/services (same text, new design). [number, title, icon, bullets|null, paragraph|null]
    $services = [
        ['01', 'Bulk Tyre Supply', 'tyre', ['Passenger cars, SUVs, 4x4s, trucks', 'Industrial, agricultural, and OTR vehicles', 'Wide range of sizes, patterns & brands'], null],
        ['02', 'Competitive Wholesale Pricing', 'tag', null, 'Enjoy exclusive dealer rates with tier-based discounts. Custom quotes for large or recurring orders.'],
        ['03', 'Fast & Reliable Delivery', 'truck', ['Same-day delivery across Emirates', 'Scheduled delivery for partners', 'Track your delivery via our portal or team'], null],
        ['04', 'B2B Ordering Portal', 'portal', ['Real-time stock and pricing', 'Bulk order placement', 'Order history, invoices & quotations'], null],
        ['05', 'Wide Brand Selection', 'brands', null, null],
        ['06', 'Marketing & Retail Support', 'megaphone', ['Posters, banners, social media content', 'Seasonal offers and bundle promotions', 'Co-branded marketing support'], null],
        ['07', 'Warranty & Product Support', 'shield', ['Tyre warranty assistance', 'Fitment & usage advice', 'Training & catalogues'], null],
        ['08', 'Custom Import & Special Orders', 'globe', null, 'We arrange special import or container shipments for specific brands or large volumes. Contact us for lead times and pricing.'],
    ];
    $brands = [
        'Premium' => ['Continental', 'Bridgestone', 'Pirelli', 'Dunlop', 'Goodyear'],
        'Mid-range' => ['Hankook', 'Kumho', 'Yokohama', 'Nexen', 'Laufenn'],
        'Budget' => ['Matrax', 'Tracmax', 'Windforce'],
    ];
    $register = 'mailto:'.$contact['email'].'?subject=Dealer%20portal%20access';
    $slug = fn (string $title) => \Illuminate\Support\Str::slug($title);

    // glass card: translucent white, soft layered shadow, light top edge
    $glass = 'rounded-3xl border border-white/80 bg-white/60 shadow-[0_24px_48px_-12px_rgb(0_0_0/0.12),0_4px_12px_rgb(0_0_0/0.05),inset_0_1px_0_rgb(255_255_255/0.9)] ring-1 ring-black/5 backdrop-blur-xl';
@endphp

{{-- One line icon per service (24px grid, stroke = currentColor). --}}
@php
    $icons = [
        'tyre' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3.5"/><path d="M12 3v5.5M12 15.5V21M3 12h5.5M15.5 12H21"/>',
        'tag' => '<path d="M3 11.2V4.5A1.5 1.5 0 0 1 4.5 3h6.7a1.5 1.5 0 0 1 1 .4l8.4 8.4a1.5 1.5 0 0 1 0 2.1l-6.7 6.7a1.5 1.5 0 0 1-2.1 0L3.4 12.2a1.5 1.5 0 0 1-.4-1Z"/><circle cx="7.5" cy="7.5" r="1.5"/>',
        'truck' => '<path d="M2 6.5A1.5 1.5 0 0 1 3.5 5H14v10H2Z"/><path d="M14 9h4l3 3.5V15h-7Z"/><circle cx="6.5" cy="17" r="2"/><circle cx="17.5" cy="17" r="2"/>',
        'portal' => '<rect x="2.5" y="4" width="19" height="13" rx="2"/><path d="M8 21h8M12 17v4M7 9h4M7 12.5h7"/>',
        'brands' => '<path d="m12 3 2.6 5.3 5.9.9-4.3 4.1 1 5.8L12 16.4 6.8 19.1l1-5.8L3.5 9.2l5.9-.9Z"/>',
        'megaphone' => '<path d="M4 10v4a1 1 0 0 0 1 1h2l6 4V5L7 9H5a1 1 0 0 0-1 1Z"/><path d="M16.5 8.5a5 5 0 0 1 0 7M19 6a8.5 8.5 0 0 1 0 12"/>',
        'shield' => '<path d="M12 3 4.5 6v5.5c0 4.6 3.2 8.4 7.5 9.5 4.3-1.1 7.5-4.9 7.5-9.5V6Z"/><path d="m8.8 12 2.3 2.3 4.2-4.6"/>',
        'globe' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.6 3.8 5.6 3.8 9s-1.3 6.4-3.8 9c-2.5-2.6-3.8-5.6-3.8-9S9.5 5.6 12 3Z"/>',
    ];
    $icon = fn (string $name, string $class = 'size-6') => '<svg class="'.$class.'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$icons[$name].'</svg>';
    $check = '<svg class="mt-0.5 size-5 shrink-0 text-orange" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.86-9.86a.75.75 0 0 0-1.22-.88l-3.24 4.5-1.6-1.6a.75.75 0 1 0-1.06 1.06l2.22 2.22a.75.75 0 0 0 1.14-.09l3.76-5.21Z" clip-rule="evenodd"/></svg>';
@endphp

@section('content')
{{-- ============================== HERO ============================== --}}
<section class="relative isolate overflow-hidden bg-navy">
    {{-- designed background (no photo): deep gradient, tyre-tread band, dotted map, red glows at different depths --}}
    <div aria-hidden="true" class="absolute inset-0 -z-30 bg-linear-to-br from-navy-deep via-navy to-navy-light"></div>
    <div data-hero-bg aria-hidden="true" class="absolute inset-0 -z-20">
        {{-- tread band + red stripe on the right edge, behind the floating tiles (never behind the headline) --}}
        <div class="absolute -right-24 inset-y-0 w-44 -skew-x-[18deg] bg-[#2a2a2a] bg-[linear-gradient(135deg,rgb(205_205_205/0.16)_25%,transparent_25%),linear-gradient(225deg,rgb(205_205_205/0.16)_25%,transparent_25%)] bg-size-[22px_22px] sm:-right-10"></div>
        <div class="absolute inset-y-0 right-[60px] w-3 -skew-x-[18deg] bg-orange sm:right-[130px]"></div>
        <div class="absolute inset-y-0 left-0 w-2/3 bg-[radial-gradient(rgb(205_205_205/0.12)_1.2px,transparent_1.6px)] bg-size-[10px_10px] [mask-image:radial-gradient(ellipse_at_30%_40%,black,transparent_70%)]"></div>
    </div>
    <div data-depth="-60" aria-hidden="true" class="absolute -right-24 top-10 -z-10 size-[420px] rounded-full bg-orange/30 blur-3xl"></div>
    <div data-depth="-30" aria-hidden="true" class="absolute bottom-0 left-1/3 -z-10 size-72 rounded-full bg-orange/15 blur-3xl"></div>

    <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 pb-28 pt-16 sm:px-6 sm:pb-36 sm:pt-20 lg:grid-cols-[1.1fr_1fr] lg:px-8 lg:pb-40 lg:pt-24">
        <div>
            <h1 data-hero-line class="font-heading text-5xl font-bold tracking-tight text-white sm:text-6xl lg:text-7xl">Serv<span class="text-yellow">ices</span></h1>
            <div data-hero-bar class="mt-5 h-1 w-20 origin-left rounded-full bg-orange"></div>
            <p data-hero-line class="mt-5 font-heading text-xl font-semibold uppercase tracking-[0.12em] text-white/90 sm:text-2xl">Which service do you need?</p>

            {{-- jump links: one glass pill per service --}}
            <nav data-hero-line aria-label="Services on this page" class="mt-9 flex flex-wrap gap-2.5">
                @foreach ($services as [$no, $title])
                    <a href="#{{ $slug($title) }}" class="group inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-sm font-medium text-white backdrop-blur-md transition hover:-translate-y-0.5 hover:border-orange hover:bg-orange">
                        <span class="font-heading text-xs font-bold text-yellow group-hover:text-white">{{ $no }}</span>{{ $title }}
                    </a>
                @endforeach
            </nav>
        </div>

        {{-- floating glass stack (decorative): three service tiles hovering at different depths --}}
        <div aria-hidden="true" class="relative mx-auto hidden h-[340px] w-full max-w-[420px] [perspective:1200px] lg:block">
            @foreach ([['tyre', 'Bulk Tyre Supply', 'left-0 top-6', '0s'], ['truck', 'Fast & Reliable Delivery', 'right-0 top-28', '-2s'], ['portal', 'B2B Ordering Portal', 'left-10 bottom-0', '-4s']] as [$name, $label, $pos, $delay])
                <div class="absolute {{ $pos }} motion-safe:animate-float" style="animation-delay: {{ $delay }}">
                    <div class="flex w-64 items-center gap-4 rounded-2xl border border-white/25 bg-white/10 p-4 text-white shadow-[0_30px_60px_-20px_rgb(0_0_0/0.6)] backdrop-blur-xl [transform:rotateY(-14deg)_rotateX(8deg)]">
                        <span class="grid size-12 shrink-0 place-items-center rounded-xl bg-orange shadow-lg shadow-orange/40">{!! $icon($name) !!}</span>
                        <span class="font-heading text-lg font-semibold leading-tight">{{ $label }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <svg class="absolute inset-x-0 bottom-0 h-16 w-full sm:h-24 lg:h-28" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0,26 C420,78 980,96 1440,30 L1440,120 L0,120 Z" fill="#DF0024"/>
        <path d="M0,54 C460,104 1000,106 1440,30 L1440,120 L0,120 Z" fill="#f6f6f7"/>
    </svg>
</section>

{{-- ============================== SERVICES (bento of glass cards) ============================== --}}
<section class="relative isolate overflow-x-clip bg-[#f6f6f7] pb-20 pt-4">
    {{-- depth layers behind the glass --}}
    <div data-depth="-60" aria-hidden="true" class="absolute -left-40 top-20 -z-10 size-[460px] rounded-full bg-orange/15 blur-3xl"></div>
    <div data-depth="-40" aria-hidden="true" class="absolute -right-32 top-1/3 -z-10 size-[420px] rounded-full bg-mist/70 blur-3xl"></div>
    <div data-depth="-80" aria-hidden="true" class="absolute bottom-10 left-1/3 -z-10 size-96 rounded-full bg-orange/10 blur-3xl"></div>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-flow-row-dense gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($services as [$no, $title, $iconName, $bullets, $text])
                @php
                    $id = $slug($title);
                    $span = match ($no) {
                        '04', '08' => 'md:col-span-2',
                        '05' => 'md:col-span-2 lg:col-span-1 lg:row-span-2',
                        default => '',
                    };
                    $span = $no === '08' ? 'md:col-span-2 lg:col-span-3' : $span;
                @endphp

                <div data-reveal="tilt" id="{{ $id }}" class="scroll-mt-24 {{ $span }}">
                    @if ($no === '04')
                        {{-- B2B Ordering Portal: the dark feature card with the phone --}}
                        <article class="group relative isolate flex h-full overflow-hidden rounded-3xl bg-linear-to-br from-navy-light via-navy to-navy-deep p-7 text-white shadow-[0_30px_60px_-20px_rgb(0_0_0/0.5)] transition duration-300 hover:-translate-y-1 sm:p-9">
                            <div aria-hidden="true" class="absolute inset-y-0 right-0 -z-10 w-2/3 bg-[radial-gradient(rgb(205_205_205/0.16)_1.2px,transparent_1.6px)] bg-size-[9px_9px] [mask-image:radial-gradient(ellipse_at_70%_40%,black,transparent_70%)]"></div>
                            <div aria-hidden="true" class="absolute -right-16 -top-16 -z-10 size-64 rounded-full bg-orange/30 blur-3xl"></div>
                            <div class="flex max-w-md flex-col">
                                <div class="flex items-center gap-4">
                                    <span class="grid size-12 place-items-center rounded-2xl bg-orange shadow-lg shadow-orange/40">{!! $icon($iconName) !!}</span>
                                    <span class="font-heading text-sm font-bold tracking-[0.2em] text-yellow">{{ $no }}</span>
                                </div>
                                <h2 class="mt-5 font-heading text-3xl font-bold leading-tight sm:text-4xl">{{ $title }}</h2>
                                <ul class="mt-5 space-y-3 text-[15px] text-white/90">
                                    @foreach ($bullets as $b)
                                        <li class="flex gap-3">{!! $check !!}<span>{{ $b }}</span></li>
                                    @endforeach
                                </ul>
                                <a href="{{ $register }}" class="mt-8 inline-flex items-center gap-3 self-start rounded-full bg-orange px-7 py-3 font-heading text-lg font-semibold text-white shadow-lg shadow-orange/30 transition hover:bg-orange-dark">
                                    Register Now for Access
                                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M8 7h9v9"/></svg>
                                </a>
                            </div>
                            <img src="/images/home/phone.png" alt="" class="pointer-events-none absolute -bottom-10 right-4 hidden w-44 drop-shadow-[0_30px_40px_rgb(0_0_0/0.55)] sm:block lg:w-52" width="306" height="464">
                        </article>

                    @elseif ($no === '08')
                        {{-- Custom Import & Special Orders: closing call to action --}}
                        <article class="relative isolate overflow-hidden rounded-3xl bg-orange p-7 text-white shadow-[0_30px_60px_-20px_rgb(223_0_36/0.55)] sm:p-10">
                            <div aria-hidden="true" class="absolute -left-10 inset-y-0 -z-10 w-40 -skew-x-[18deg] bg-[linear-gradient(135deg,rgb(255_255_255/0.14)_25%,transparent_25%),linear-gradient(225deg,rgb(255_255_255/0.14)_25%,transparent_25%)] bg-size-[20px_20px]"></div>
                            <div aria-hidden="true" class="absolute -bottom-24 -right-10 -z-10 size-72 rounded-full bg-black/20 blur-3xl"></div>
                            <div class="grid items-center gap-8 lg:grid-cols-[1.4fr_1fr]">
                                <div class="sm:pl-16">
                                    <div class="flex items-center gap-4">
                                        <span class="grid size-12 place-items-center rounded-2xl bg-white/15 ring-1 ring-white/30 backdrop-blur">{!! $icon($iconName) !!}</span>
                                        <span class="font-heading text-sm font-bold tracking-[0.2em] text-yellow">{{ $no }}</span>
                                    </div>
                                    <h2 class="mt-5 font-heading text-3xl font-bold leading-tight sm:text-4xl">{{ $title }}</h2>
                                    <p class="mt-4 max-w-2xl text-[15px] leading-relaxed text-white/95 sm:text-base">{{ $text }}</p>
                                </div>
                                <div class="flex flex-col gap-3 sm:flex-row lg:flex-col lg:items-end">
                                    <a href="tel:{{ preg_replace('/\s+/', '', $contact['phone']) }}" class="inline-flex items-center justify-center gap-3 rounded-full bg-black px-7 py-3.5 font-heading text-lg font-semibold text-white shadow-lg shadow-black/30 transition hover:-translate-y-0.5 hover:bg-navy-light">
                                        <svg class="size-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M2.3 3.6A2 2 0 0 1 4.2 2h3a1.5 1.5 0 0 1 1.5 1.2l.8 3.6a1.5 1.5 0 0 1-.6 1.5L7.2 9.4a14.7 14.7 0 0 0 7.4 7.4l1.1-1.7a1.5 1.5 0 0 1 1.5-.6l3.6.8a1.5 1.5 0 0 1 1.2 1.5v3a2 2 0 0 1-1.6 1.9C10.6 22.7 1.3 13.4 2.3 3.6Z"/></svg>
                                        {{ $contact['phone'] }}
                                    </a>
                                    <a href="mailto:{{ $contact['email'] }}?subject=Custom%20import%20%2F%20special%20order" class="inline-flex items-center justify-center gap-3 rounded-full bg-white px-7 py-3.5 font-heading text-lg font-semibold text-ink shadow-lg shadow-black/15 transition hover:-translate-y-0.5">
                                        <svg class="size-5 text-orange" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2.5" y="4.5" width="19" height="15" rx="2.5"/><path stroke-linecap="round" stroke-linejoin="round" d="m3 6.5 9 6.5 9-6.5"/></svg>
                                        {{ $contact['email'] }}
                                    </a>
                                </div>
                            </div>
                        </article>

                    @else
                        {{-- glass service card --}}
                        <article class="group relative h-full p-7 transition duration-300 hover:-translate-y-1 hover:shadow-[0_32px_56px_-16px_rgb(0_0_0/0.2)] sm:p-8 {{ $glass }}">
                            <span aria-hidden="true" class="pointer-events-none absolute right-6 top-4 font-heading text-6xl font-extrabold text-ink/5 transition group-hover:text-orange/10">{{ $no }}</span>
                            <span class="grid size-12 place-items-center rounded-2xl bg-orange text-white shadow-lg shadow-orange/30 transition group-hover:-rotate-6 group-hover:scale-105">{!! $icon($iconName) !!}</span>
                            <h2 class="mt-5 font-heading text-2xl font-bold leading-tight text-ink">{{ $title }}</h2>

                            @if ($no === '05')
                                <div class="mt-6 space-y-5">
                                    @foreach ($brands as $tier => $names)
                                        <div>
                                            <p class="font-heading text-sm font-bold uppercase tracking-[0.14em] text-orange">{{ $tier }}:</p>
                                            <ul class="mt-2.5 flex flex-wrap gap-2">
                                                @foreach ($names as $brand)
                                                    <li class="rounded-full border border-black/5 bg-white/80 px-3.5 py-1.5 text-sm font-medium text-ink shadow-sm">{{ $brand }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endforeach
                                </div>
                            @elseif ($bullets)
                                <ul class="mt-5 space-y-3 text-[15px] text-body">
                                    @foreach ($bullets as $b)
                                        <li class="flex gap-3">{!! $check !!}<span>{{ $b }}</span></li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="mt-4 text-[15px] leading-relaxed text-body">{{ $text }}</p>
                            @endif
                        </article>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
