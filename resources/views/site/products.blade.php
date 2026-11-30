@extends('site.layout', ['active' => 'products'])

@section('title', 'Our Products — Look In Tyres')
@section('description', 'Tyres from Matrax, Tracmax, Bridgestone, Windforce, Laufenn, Dunlop, Pirelli, Yokohama, Continental, Hankook and more. Brakes and batteries coming soon.')

@php
    // Content: lookintyre.com/all-brands (same content, new design). Logos: public/images/brands/<file>.png
    $brands = [
        'matrax' => 'Matrax', 'tracmax' => 'Tracmax', 'bridgestone' => 'Bridgestone', 'windforce' => 'Windforce',
        'laufenn' => 'Laufenn', 'dunlop' => 'Dunlop', 'pirelli' => 'Pirelli', 'yokohama' => 'Yokohama',
        'continental' => 'Continental', 'hankook' => 'Hankook', 'kumho' => 'Kumho Tire', 'goodyear' => 'Goodyear',
        'nexen' => 'Nexen Tire', 'bfgoodrich' => 'BFGoodrich', 'cooper' => 'Cooper Tires', 'general-tire' => 'General Tire',
        'mastercraft' => 'Mastercraft Tires', 'maxxis' => 'Maxxis', 'roadstone' => 'Roadstone', 'falken' => 'Falken Tires',
    ];
    // [tab id, label, icon paths (24px, stroke), coming soon?]
    $tabs = [
        ['tyres', 'Tyres', '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3.5"/><path d="M12 3v5.5M12 15.5V21M3 12h5.5M15.5 12H21"/>', false],
        ['brakes', 'Brakes', '<circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="2"/><path d="M12 6.5v1M17.5 12h-1M12 17.5v-1M6.5 12h1"/><path d="M19.5 6.5a10 10 0 0 1 0 11"/>', true],
        ['battery', 'Battery', '<rect x="3" y="7" width="18" height="12" rx="2"/><path d="M7 7V5h3v2M14 7V5h3v2M7.5 13h3M9 11.5v3M14 13h3"/>', true],
    ];
@endphp

@section('content')
{{-- ============================== HERO ============================== --}}
<section class="relative isolate overflow-hidden bg-navy">
    <div aria-hidden="true" class="absolute inset-0 -z-30 bg-linear-to-br from-navy-deep via-navy to-navy-light"></div>
    <div data-hero-bg aria-hidden="true" class="absolute inset-0 -z-20">
        <div class="absolute -right-24 inset-y-0 w-44 -skew-x-[18deg] bg-[#2a2a2a] bg-[linear-gradient(135deg,rgb(205_205_205/0.16)_25%,transparent_25%),linear-gradient(225deg,rgb(205_205_205/0.16)_25%,transparent_25%)] bg-size-[22px_22px] sm:-right-10"></div>
        <div class="absolute inset-y-0 right-[60px] w-3 -skew-x-[18deg] bg-orange sm:right-[130px]"></div>
        <div class="absolute inset-y-0 left-0 w-2/3 bg-[radial-gradient(rgb(205_205_205/0.12)_1.2px,transparent_1.6px)] bg-size-[10px_10px] [mask-image:radial-gradient(ellipse_at_30%_40%,black,transparent_70%)]"></div>
        {{-- large tyre outline, half off the right edge --}}
        <svg class="absolute -right-40 top-1/2 hidden size-[560px] -translate-y-1/2 text-white/[0.06] lg:block" viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="3">
            <circle cx="100" cy="100" r="94"/><circle cx="100" cy="100" r="70"/><circle cx="100" cy="100" r="30"/>
            <path stroke-dasharray="6 8" stroke-width="14" d="M100 13a87 87 0 1 1 0 174 87 87 0 1 1 0-174"/>
        </svg>
    </div>
    <div data-depth="-60" aria-hidden="true" class="absolute -right-24 top-10 -z-10 size-[420px] rounded-full bg-orange/30 blur-3xl"></div>

    <div class="mx-auto max-w-7xl px-4 pb-36 pt-16 sm:px-6 sm:pb-44 sm:pt-20 lg:px-8 lg:pb-48 lg:pt-24">
        <h1 data-hero-line class="font-heading text-5xl font-bold tracking-tight text-white sm:text-6xl lg:text-7xl">Our <span class="text-yellow">Products</span></h1>
        <div data-hero-bar class="mt-5 h-1 w-20 origin-left rounded-full bg-orange"></div>
    </div>

    <svg class="absolute inset-x-0 bottom-0 h-16 w-full sm:h-24 lg:h-28" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0,26 C420,78 980,96 1440,30 L1440,120 L0,120 Z" fill="#DF0024"/>
        <path d="M0,54 C460,104 1000,106 1440,30 L1440,120 L0,120 Z" fill="#f6f6f7"/>
    </svg>
</section>

{{-- ============================== CATEGORIES + BRANDS ============================== --}}
<section data-tabs class="relative isolate flow-root overflow-x-clip bg-[#f6f6f7] pb-20">
    <div data-depth="-50" aria-hidden="true" class="absolute -left-40 top-40 -z-10 size-[460px] rounded-full bg-orange/15 blur-3xl"></div>
    <div data-depth="-30" aria-hidden="true" class="absolute -right-32 top-2/3 -z-10 size-[420px] rounded-full bg-mist/70 blur-3xl"></div>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- glass category bar, lifted over the hero's edge --}}
        <div role="tablist" aria-label="Product categories" class="relative z-10 -mt-24 grid grid-cols-3 gap-2 rounded-3xl border border-white/80 bg-white/70 p-2 shadow-[0_30px_60px_-20px_rgb(0_0_0/0.35),inset_0_1px_0_rgb(255_255_255/0.9)] ring-1 ring-black/5 backdrop-blur-xl sm:-mt-28 sm:gap-3 sm:p-3">
            @foreach ($tabs as $i => [$id, $label, $paths, $soon])
                <button type="button" role="tab" id="tab-{{ $id }}" aria-controls="panel-{{ $id }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}" tabindex="{{ $i === 0 ? '0' : '-1' }}"
                    class="group flex flex-col items-center gap-2 rounded-2xl px-2 py-4 text-ink transition hover:bg-white sm:flex-row sm:justify-center sm:gap-4 sm:px-5 sm:py-5 aria-selected:bg-orange aria-selected:text-white aria-selected:shadow-lg aria-selected:shadow-orange/30">
                    <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-orange/10 text-orange transition group-aria-selected:bg-white/20 group-aria-selected:text-white sm:size-12">
                        <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $paths !!}</svg>
                    </span>
                    <span class="flex flex-col items-center sm:items-start">
                        <span class="font-heading text-base font-bold uppercase tracking-[0.14em] sm:text-xl">{{ $label }}</span>
                        @if ($soon)
                            <span class="mt-0.5 text-xs font-medium text-body/70 group-aria-selected:text-white/85">Coming soon</span>
                        @endif
                    </span>
                </button>
            @endforeach
        </div>

        {{-- TYRES: brand logos on glass tiles --}}
        <div role="tabpanel" id="panel-tyres" aria-labelledby="tab-tyres" tabindex="0" class="mt-12 focus:outline-none">
            <ul class="grid grid-cols-2 gap-4 sm:grid-cols-3 sm:gap-5 lg:grid-cols-4 xl:grid-cols-5">
                @foreach ($brands as $file => $name)
                    <li data-reveal="tilt">
                        <div class="group flex h-32 items-center justify-center rounded-3xl bg-white p-6 shadow-[0_20px_40px_-16px_rgb(0_0_0/0.14)] ring-1 ring-black/5 transition duration-300 hover:-translate-y-1.5 hover:shadow-[0_32px_56px_-18px_rgb(223_0_36/0.35)] hover:ring-orange/30 sm:h-36">
                            <img src="/images/brands/{{ $file }}.png" alt="{{ $name }}" title="{{ $name }}" loading="lazy" class="max-h-14 w-auto max-w-full object-contain transition duration-300 group-hover:scale-105 sm:max-h-16">
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- BRAKES / BATTERY: coming soon --}}
        @foreach (array_slice($tabs, 1) as [$id, $label, $paths])
            <div role="tabpanel" id="panel-{{ $id }}" aria-labelledby="tab-{{ $id }}" tabindex="0" class="mt-12 focus:outline-none">
                <div class="relative isolate mx-auto flex max-w-2xl flex-col items-center overflow-hidden rounded-3xl bg-linear-to-br from-navy-light via-navy to-navy-deep px-6 py-14 text-center text-white shadow-[0_30px_60px_-20px_rgb(0_0_0/0.5)]">
                    <div aria-hidden="true" class="absolute -right-16 -top-16 -z-10 size-64 rounded-full bg-orange/30 blur-3xl"></div>
                    <div aria-hidden="true" class="absolute inset-0 -z-10 bg-[radial-gradient(rgb(205_205_205/0.12)_1.2px,transparent_1.6px)] bg-size-[9px_9px] [mask-image:radial-gradient(ellipse_at_50%_30%,black,transparent_70%)]"></div>
                    <span class="grid size-16 place-items-center rounded-2xl bg-orange shadow-lg shadow-orange/40">
                        <svg class="size-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $paths !!}</svg>
                    </span>
                    <h2 class="mt-6 font-heading text-3xl font-bold uppercase tracking-[0.14em]">{{ $label }}</h2>
                    <p class="mt-3 font-heading text-xl font-semibold text-yellow">Coming soon</p>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
