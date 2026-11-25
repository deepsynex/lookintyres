@php
    $fmt = fn (int $n) => number_format($n);
    $ago = $updatedAt?->diffForHumans();
@endphp
<!doctype html>
<html lang="en" class="scroll-smooth bg-abyss motion-reduce:scroll-auto">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Klever Item API · Tyre catalogue, prices & stock for your systems</title>
    <meta name="description" content="The Klever Item API delivers tyre products, prices and per-warehouse stock as clean JSON, refreshed about every 30 minutes.">
    <link rel="icon" href="/images/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@500;600;700;800&family=Work+Sans:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/landing.css', 'resources/js/landing.js'])
</head>
<body class="overflow-x-hidden bg-abyss font-sans text-tint antialiased selection:bg-orange/35">

{{-- ===================================================================== NAV --}}
<header data-nav class="fixed inset-x-0 top-0 z-50 border-b border-transparent transition-colors duration-300">
    <nav class="mx-auto flex h-16 max-w-7xl items-center gap-6 px-5 lg:px-8" aria-label="Main">
        <a href="{{ route('home') }}" class="flex items-center gap-2">
            <img src="/images/logo.png" alt="Look In Tyres" class="h-10 w-auto [filter:drop-shadow(0_0_1px_#fff)_drop-shadow(0_0_1px_#fff)]">
        </a>
        <div class="hidden items-center gap-1 text-sm font-medium md:flex">
            <a href="#how" class="rounded-lg px-3 py-2 text-tint transition hover:bg-white/5 hover:text-white">How it works</a>
            <a href="#features" class="rounded-lg px-3 py-2 text-tint transition hover:bg-white/5 hover:text-white">Features</a>
            <a href="#code" class="rounded-lg px-3 py-2 text-tint transition hover:bg-white/5 hover:text-white">Developers</a>
            <a href="#portal" class="rounded-lg px-3 py-2 text-tint transition hover:bg-white/5 hover:text-white">Portal</a>
        </div>
        <div class="ml-auto flex items-center gap-2 text-sm font-semibold">
            <a href="/docs" class="hidden rounded-lg px-3.5 py-2 text-white ring-1 ring-white/15 transition hover:bg-white/10 sm:block">API docs</a>
            <a href="/login" class="rounded-lg bg-orange px-3.5 py-2 text-white shadow-lg shadow-orange/25 transition hover:bg-orange/90">Customer login</a>
        </div>
    </nav>
</header>

<main>
{{-- ==================================================================== HERO --}}
<section data-hero class="relative isolate overflow-hidden pt-28 pb-20 sm:pt-36 lg:min-h-[100svh] lg:pb-28">
    {{-- depth: background layers move slower than the foreground (parallax) --}}
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
        <div class="absolute inset-0 bg-gradient-to-b from-ink via-abyss to-abyss"></div>
        <div data-parallax="0.15" class="bg-[linear-gradient(rgb(194_209_226/0.09)_1px,transparent_1px),linear-gradient(90deg,rgb(194_209_226/0.09)_1px,transparent_1px)] bg-size-[56px_56px] [mask-image:radial-gradient(ellipse_70%_60%_at_50%_40%,#000_30%,transparent_75%)] absolute inset-x-0 top-24 h-[720px]"></div>
        <div data-parallax="0.35" class="rounded-full blur-[80px] absolute -top-24 left-[8%] size-[420px] bg-blue/45"></div>
        <div data-parallax="0.55" class="rounded-full blur-[80px] absolute top-40 right-[4%] size-[360px] bg-orange/25"></div>
        <div data-parallax="0.25" class="rounded-full blur-[80px] absolute bottom-0 left-1/3 size-[300px] bg-navy/60"></div>
    </div>

    <div class="mx-auto grid max-w-7xl items-center gap-16 px-5 lg:grid-cols-[1.05fr_1fr] lg:px-8">
        <div>
            <p data-hero-kicker class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs font-medium text-tint backdrop-blur">
                <span class="relative flex size-2"><span class="absolute inline-flex size-full animate-ping rounded-full bg-emerald-400 opacity-60 motion-reduce:animate-none"></span><span class="relative inline-flex size-2 rounded-full bg-emerald-400"></span></span>
                @if($account)
                    Welcome back, {{ $account['name'] }} · {{ $account['company'] }}
                @else
                    Live feed @if($ago)· updated {{ $ago }}@endif · API v{{ $apiVersion }}
                @endif
            </p>
            <h1 data-hero-title class="mt-6 font-heading text-5xl font-bold leading-[1.02] tracking-tight text-white sm:text-6xl xl:text-7xl">
                <span class="block">Your tyre catalogue,</span>
                <span class="block bg-gradient-to-r from-orange via-[#ff8a4c] to-orange bg-clip-text text-transparent">live in your systems.</span>
            </h1>
            <p data-hero-sub class="mt-6 max-w-xl text-lg leading-relaxed text-tint">
                The Klever Item API delivers products, prices and per-warehouse stock as clean JSON —
                refreshed about every 30 minutes and filtered exactly the way your customers search.
            </p>
            <div data-hero-cta class="mt-9 flex flex-wrap gap-3">
                <span data-cta-item class="inline-flex"><a href="/docs" class="group inline-flex items-center gap-2 rounded-xl bg-orange px-5 py-3 font-semibold text-white shadow-xl shadow-orange/30 transition hover:-translate-y-0.5 hover:bg-orange/90">
                    Read the API docs
                    <svg class="size-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.64l-3.22-3.22a.75.75 0 1 1 1.06-1.06l4.5 4.5a.75.75 0 0 1 0 1.06l-4.5 4.5a.75.75 0 1 1-1.06-1.06l3.22-3.22H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd"/></svg>
                </a></span>
                <span data-cta-item class="inline-flex"><a href="/dashboard" class="inline-flex items-center gap-2 rounded-xl px-5 py-3 font-semibold text-white ring-1 ring-white/20 backdrop-blur transition hover:-translate-y-0.5 hover:bg-white/10">Customer portal</a></span>
            </div>
            <dl data-hero-points class="mt-10 grid max-w-lg grid-cols-3 gap-4 text-sm">
                <div><dt class="text-tint/70">Format</dt><dd class="mt-0.5 font-semibold text-white">JSON · gzip</dd></div>
                <div><dt class="text-tint/70">Access</dt><dd class="mt-0.5 font-semibold text-white">API key + IP lock</dd></div>
                <div><dt class="text-tint/70">Currency</dt><dd class="mt-0.5 font-semibold text-white">AED</dd></div>
            </dl>
        </div>

        {{-- floating isometric stack — real data only (feed facts; the visitor's own account when logged in) --}}
        @php
            $p = $account['product'] ?? null;
            $size = $feedFacts['topSize'];
        @endphp
        <div class="perspective-[1600px] perspective-origin-[50%_30%] relative mx-auto h-[420px] w-full max-w-[560px] sm:h-[500px]" aria-hidden="true">
            <div data-iso class="transform-3d rotate-x-[54deg] rotate-z-[-38deg] *:transform-3d absolute left-1/2 top-1/2 h-[300px] w-[300px] -translate-x-1/2 -translate-y-1/2 sm:h-[340px] sm:w-[340px]">

                {{-- layer 1: a real request (most common size in the catalogue) --}}
                <div data-layer data-depth="0" class="border border-white/15 bg-linear-140 from-white/12 to-white/4 backdrop-blur-md backdrop-saturate-150 shadow-[inset_0_1px_0_rgb(255_255_255/0.12),0_24px_48px_-12px_rgb(2_8_23/0.55),0_8px_16px_-8px_rgb(2_8_23/0.4)] absolute inset-0 rounded-3xl p-5">
                    <p class="font-mono text-[11px] uppercase tracking-widest text-tint/70">Request</p>
                    <p class="mt-3 font-mono text-[13px] leading-relaxed text-white"><span class="rounded bg-emerald-400/15 px-1.5 py-0.5 text-emerald-300">GET</span> /api/v1/products</p>
                    <p class="mt-2 font-mono text-[12px] leading-relaxed text-tint">@if($size)?filter[size]={{ $size }}<br>&amp;@else?@endif filter[in_stock]=1<br>&amp;sort=price</p>
                    <div class="mt-5 flex gap-2">
                        <span class="rounded-md bg-white/10 px-2 py-1 font-mono text-[10px] text-tint">X-API-Key: {{ $account['keyPrefix'] ?? 'kl_' }}••••</span>
                        <span class="rounded-md bg-sky-400/15 px-2 py-1 font-mono text-[10px] text-sky-300">ETag</span>
                    </div>
                </div>

                {{-- layer 2: logged in => a real product exactly as in the file; visitors => the real key list --}}
                <div data-layer data-depth="70" class="border border-white/15 bg-linear-140 from-white/12 to-white/4 backdrop-blur-md backdrop-saturate-150 shadow-[inset_0_1px_0_rgb(255_255_255/0.12),0_24px_48px_-12px_rgb(2_8_23/0.55),0_8px_16px_-8px_rgb(2_8_23/0.4)] absolute inset-0 overflow-hidden rounded-3xl p-5 translate-z-[70px]">
                    @if($p)
                        <div class="flex items-center justify-between">
                            <p class="font-mono text-[11px] uppercase tracking-widest text-tint/70">200 OK · live item</p>
                            @isset($p['STOCK'])<span class="rounded-full bg-emerald-400/15 px-2 py-0.5 text-[10px] font-semibold text-emerald-300">{{ $p['STOCK'] }} in stock</span>@endisset
                        </div>
                        <p class="mt-4 line-clamp-2 font-heading text-xl font-bold leading-tight text-white">{{ $p['ITDESC'] ?? $p['ITCODE'] ?? '' }}</p>
                        <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
                            @foreach (array_slice(array_filter($p, fn ($v, $k) => ! in_array($k, ['ITDESC', 'STOCK'], true) && $v !== null && $v !== '', ARRAY_FILTER_USE_BOTH), 0, 4, true) as $k => $v)
                                <div class="min-w-0 rounded-xl bg-white/5 p-2.5"><p class="text-[11px] text-tint/70">{{ $k }}</p><p class="truncate font-semibold text-white">{{ is_float($v) ? number_format($v, 2) : $v }}@if(str_contains($k, 'PRICE')) <span class="text-xs text-tint">AED</span>@endif</p></div>
                            @endforeach
                        </div>
                    @else
                        <p class="font-mono text-[11px] uppercase tracking-widest text-tint/70">200 OK · keys in the file</p>
                        <div class="mt-4 flex flex-wrap gap-1.5">
                            @foreach ($standardFields as $f)
                                <span class="rounded-md px-1.5 py-0.5 font-mono text-[10px] {{ $f->group === 'Price' ? 'bg-orange/15 text-orange' : ($f->group === 'Stock' ? 'bg-emerald-400/15 text-emerald-300' : 'bg-white/10 text-white') }}">{{ $f->api_key }}</span>
                            @endforeach
                        </div>
                        <p class="mt-3 text-[11px] text-tint/70">Every item exactly as in the product file.</p>
                    @endif
                </div>

                {{-- layer 3: the real warehouses (share of stock rows per location) --}}
                <div data-layer data-depth="140" class="border border-white/15 bg-linear-140 from-white/12 to-white/4 backdrop-blur-md backdrop-saturate-150 shadow-[inset_0_1px_0_rgb(255_255_255/0.12),0_24px_48px_-12px_rgb(2_8_23/0.55),0_8px_16px_-8px_rgb(2_8_23/0.4)] absolute inset-0 rounded-3xl p-5 translate-z-[140px]">
                    <p class="font-mono text-[11px] uppercase tracking-widest text-tint/70">stocks[] · {{ count($feedFacts['warehouses']) }} warehouses</p>
                    <div class="mt-5 flex h-40 items-end justify-between gap-2">
                        @forelse ($feedFacts['warehouses'] as $wh)
                            <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                                <div data-bar class="w-full rounded-t-md bg-gradient-to-t from-blue to-sky-300" style="height: {{ $wh['pct'] }}%"></div>
                                <span class="font-mono text-[10px] text-tint/80">{{ $wh['code'] }}</span>
                            </div>
                        @empty
                            <p class="self-center text-xs text-tint/70">Waiting for the first feed…</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- floating chips (counter-rotated so they face the viewer) --}}
            <div data-chip data-depth="0.6" class="border border-white/15 bg-linear-140 from-white/12 to-white/4 backdrop-blur-md backdrop-saturate-150 shadow-[inset_0_1px_0_rgb(255_255_255/0.12),0_24px_48px_-12px_rgb(2_8_23/0.55),0_8px_16px_-8px_rgb(2_8_23/0.4)] absolute left-0 top-8 rounded-2xl px-4 py-3 sm:left-2">
                <p class="text-[11px] text-tint/70">Feed refresh</p>
                <p class="font-heading text-lg font-bold text-white">~30 min</p>
            </div>
            <div data-chip data-depth="0.9" class="border border-white/15 bg-linear-140 from-white/12 to-white/4 backdrop-blur-md backdrop-saturate-150 shadow-[inset_0_1px_0_rgb(255_255_255/0.12),0_24px_48px_-12px_rgb(2_8_23/0.55),0_8px_16px_-8px_rgb(2_8_23/0.4)] absolute bottom-10 right-0 rounded-2xl px-4 py-3">
                <p class="font-mono text-[11px] text-sky-300">304 Not Modified</p>
                <p class="text-[11px] text-tint/70">nothing changed, nothing re-sent</p>
            </div>
            <div data-chip data-depth="0.4" class="border border-white/15 bg-linear-140 from-white/12 to-white/4 backdrop-blur-md backdrop-saturate-150 shadow-[inset_0_1px_0_rgb(255_255_255/0.12),0_24px_48px_-12px_rgb(2_8_23/0.55),0_8px_16px_-8px_rgb(2_8_23/0.4)] absolute bottom-24 left-4 hidden rounded-2xl px-4 py-3 sm:block">
                <p class="font-mono text-[11px] text-orange">filter[brand]={{ implode(',', $feedFacts['brands']) ?: '…' }}</p>
                <p class="text-[11px] text-tint/70">{{ $feedFacts['brandCount'] }} brand codes in the feed</p>
            </div>
        </div>
    </div>

    <a href="#stats" data-scroll-cue class="absolute bottom-6 left-1/2 hidden -translate-x-1/2 flex-col items-center gap-2 text-xs text-tint/70 lg:flex">
        Scroll
        <span class="flex h-9 w-5 justify-center rounded-full border border-white/20 pt-1.5"><span data-scroll-dot class="size-1.5 rounded-full bg-white/70"></span></span>
    </a>
</section>

{{-- =================================================================== STATS --}}
<section id="stats" class="relative border-y border-white/5 bg-ink/60 py-14">
    <div class="mx-auto grid max-w-7xl grid-cols-2 gap-8 px-5 text-center lg:grid-cols-4 lg:px-8" data-stagger>
        <div data-card>
            <p class="font-heading text-4xl font-bold text-white sm:text-5xl"><span data-count="{{ $stats['products'] }}">{{ $fmt($stats['products']) }}</span>+</p>
            <p class="mt-2 text-sm text-tint/80">products in the catalogue</p>
        </div>
        <div data-card>
            <p class="font-heading text-4xl font-bold text-white sm:text-5xl"><span data-count="{{ $stats['inStock'] }}">{{ $fmt($stats['inStock']) }}</span>+</p>
            <p class="mt-2 text-sm text-tint/80">items in stock right now</p>
        </div>
        <div data-card>
            <p class="font-heading text-4xl font-bold text-white sm:text-5xl"><span data-count="{{ $stats['warehouses'] }}">{{ $stats['warehouses'] }}</span></p>
            <p class="mt-2 text-sm text-tint/80">warehouses, stock per location</p>
        </div>
        <div data-card>
            <p class="font-heading text-4xl font-bold text-white sm:text-5xl">~<span data-count="30">30</span><span class="text-2xl"> min</span></p>
            <p class="mt-2 text-sm text-tint/80">between feed updates</p>
        </div>
    </div>
</section>

{{-- ============================================================ HOW IT WORKS --}}
<section id="how" data-flow class="relative py-24 lg:py-0">
    <div class="mx-auto max-w-7xl px-5 lg:flex lg:min-h-screen lg:items-center lg:px-8">
        <div class="grid w-full gap-14 lg:grid-cols-[0.9fr_1.1fr] lg:items-center">
            <div data-reveal>
                <p class="text-sm font-semibold uppercase tracking-widest text-orange">How it works</p>
                <h2 class="mt-3 font-heading text-4xl font-bold tracking-tight text-white sm:text-5xl">From our warehouse system to yours — checked every time.</h2>
                <p class="mt-5 max-w-md text-lg text-tint">
                    Every update passes three gates before you see it. If anything looks wrong, you keep getting the last good data. No half-uploaded files, ever.
                </p>
            </div>

            <ol class="relative space-y-6 pl-10" data-steps>
                <span aria-hidden="true" class="absolute left-[15px] top-3 bottom-3 w-px bg-white/10"></span>
                <span aria-hidden="true" data-flow-line class="origin-top absolute left-[15px] top-3 bottom-3 w-px bg-gradient-to-b from-orange via-orange to-blue"></span>

                @foreach ([
                    ['01', 'The feed arrives', 'The catalogue and stock files land by FTP about every 30 minutes. We wait until an upload has been stable for a full minute before touching it.', 'M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3'],
                    ['02', 'Checked, then switched', 'Each file is validated. If the row count suddenly drops, it is rejected and an alert goes out. Good data is published in one atomic switch, and the previous version is kept for rollback.', 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z'],
                    ['03', 'Your systems read it', 'Filter, sort and page through a ready-made snapshot in milliseconds, or download the entire catalogue as one gzip file and skip it when nothing changed.', 'M17.25 6.75 22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3-4.5 16.5'],
                ] as [$n, $title, $text, $icon])
                    <li data-step class="border border-white/15 bg-linear-140 from-white/12 to-white/4 backdrop-blur-md backdrop-saturate-150 shadow-[inset_0_1px_0_rgb(255_255_255/0.12),0_24px_48px_-12px_rgb(2_8_23/0.55),0_8px_16px_-8px_rgb(2_8_23/0.4)] relative rounded-2xl p-6">
                        <span class="absolute -left-10 top-6 flex size-8 items-center justify-center rounded-full border border-white/15 bg-ink font-mono text-xs font-semibold text-white" data-step-dot>{{ $n }}</span>
                        <div class="flex items-start gap-4">
                            <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-blue to-navy text-white shadow-lg shadow-blue/30">
                                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                            </span>
                            <div>
                                <h3 class="font-heading text-xl font-semibold text-white">{{ $title }}</h3>
                                <p class="mt-1.5 leading-relaxed text-tint">{{ $text }}</p>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>

{{-- ================================================================ FEATURES --}}
<section id="features" class="relative bg-paper py-24 text-body sm:py-32">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <div class="mx-auto max-w-2xl text-center" data-reveal>
            <p class="text-sm font-semibold uppercase tracking-widest text-orange">Built for integrators</p>
            <h2 class="mt-3 font-heading text-4xl font-bold tracking-tight text-navy sm:text-5xl">Everything your shop, ERP or tyre finder needs.</h2>
            <p class="mt-4 text-lg text-slate-600">One read-only API, designed so you can sync safely and search precisely.</p>
        </div>

        <div class="mt-16 grid gap-6 sm:grid-cols-2 lg:grid-cols-3" data-stagger>
            @foreach ([
                ['Filter anything', 'Combine any field: brand, size, price range, offer, warehouse, in-stock. Size shortcuts like 205/55R16 just work.', 'M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75', 'from-blue to-navy'],
                ['Data as it is', 'Every item comes back exactly as in the product file: the same keys, names and values. Filter and sort on any key.', 'M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88', 'from-orange to-[#c2410c]'],
                ['Whole catalogue, one call', 'Download everything as a single pre-built gzip. Send your last ETag and get “304 Not Modified” when nothing changed.', 'M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0-3-3m3 3 3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z', 'from-sky-500 to-blue'],
                ['Locked to your IPs', 'Keep your key safe: allow single IPs, ranges or IPv6, and manage the list yourself in the customer portal.', 'M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z', 'from-navy to-ink'],
                ['Usage you can see', 'Every call is logged with its status and response time. Check your own usage and errors any time, or export them to Excel.', 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z', 'from-emerald-500 to-teal-700'],
                ['Versioned & stable', 'The version is in the URL. Breaking changes only ship as a new version, and the old one keeps running for at least six months.', 'M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z', 'from-violet-500 to-indigo-700'],
            ] as [$title, $text, $icon, $grad])
                <div data-card>
                <article class="border border-white bg-linear-140 from-white/90 to-white/70 backdrop-blur-md shadow-[0_20px_40px_-16px_rgb(14_41_74/0.18),0_2px_6px_rgb(14_41_74/0.06)] group relative h-full rounded-3xl p-7 transition duration-300 hover:-translate-y-1.5">
                    <span class="flex size-12 items-center justify-center rounded-2xl bg-gradient-to-br {{ $grad }} text-white shadow-lg">
                        <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                    </span>
                    <h3 class="mt-6 font-heading text-xl font-semibold text-navy">{{ $title }}</h3>
                    <p class="mt-2 leading-relaxed text-slate-600">{{ $text }}</p>
                </article>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================================ CODE / DEVS --}}
<section id="code" class="relative overflow-hidden py-24 sm:py-32">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
        <div data-parallax="0.3" class="rounded-full blur-[80px] absolute top-10 right-[10%] size-[380px] bg-blue/30"></div>
    </div>
    <div class="mx-auto grid max-w-7xl items-center gap-14 px-5 lg:grid-cols-2 lg:px-8">
        <div data-reveal>
            <p class="text-sm font-semibold uppercase tracking-widest text-orange">For developers</p>
            <h2 class="mt-3 font-heading text-4xl font-bold tracking-tight text-white sm:text-5xl">One header. Plain JSON. Done.</h2>
            <p class="mt-5 text-lg text-tint">Send your key in <code class="rounded bg-white/10 px-1.5 py-0.5 font-mono text-sm text-white">X-API-Key</code> and ask for exactly what you need. Every error has a clear code and a request id, so support can find your call in seconds.</p>
            <ul class="mt-8 space-y-3 text-tint">
                @foreach (['Examples in cURL, JavaScript, PHP and Python', '“Try it out” right inside the docs', 'Postman collection and OpenAPI 3 spec', 'Responses compressed and cached with ETags'] as $point)
                    <li class="flex items-center gap-3"><span class="flex size-5 items-center justify-center rounded-full bg-orange/15 text-orange"><svg class="size-3" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd"/></svg></span>{{ $point }}</li>
                @endforeach
            </ul>
            <a href="/docs" class="mt-9 inline-flex items-center gap-2 font-semibold text-orange hover:text-white">Open the full API reference →</a>
        </div>

        <div data-terminal class="border border-white/15 bg-linear-140 from-white/12 to-white/4 backdrop-blur-md backdrop-saturate-150 shadow-[inset_0_1px_0_rgb(255_255_255/0.12),0_24px_48px_-12px_rgb(2_8_23/0.55),0_8px_16px_-8px_rgb(2_8_23/0.4)] overflow-hidden rounded-3xl">
            <div class="flex items-center gap-2 border-b border-white/10 px-5 py-3">
                <span class="size-3 rounded-full bg-rose-400/80"></span><span class="size-3 rounded-full bg-amber-400/80"></span><span class="size-3 rounded-full bg-emerald-400/80"></span>
                <span class="ml-3 font-mono text-xs text-tint/70">terminal</span>
            </div>
            <div class="space-y-1 p-5 font-mono text-[13px] leading-relaxed sm:p-6">
                <p data-type class="after:ml-0.5 after:inline-block after:h-[1.1em] after:w-[0.55ch] after:bg-orange after:align-[-0.15em] after:content-[''] after:animate-pulse motion-reduce:after:animate-none text-white"><span class="text-orange">$</span> curl -H "X-API-Key: $KEY" \</p>
                <p data-type class="pl-6 text-sky-300">"{{ $baseUrl }}/products?@if($feedFacts['topSize'])filter[size]={{ $feedFacts['topSize'] }}&amp;@endif filter[in_stock]=1&amp;per_page=1"</p>
                @php
                    // logged in: a REAL product exactly as in the file; visitors: the real key list (types, no values)
                    $jsonRows = $p
                        ? collect($p)->map(fn ($v, $k) => [$k, is_string($v) ? 's' : (is_null($v) ? 'z' : 'n'), is_string($v) ? $v : (is_null($v) ? 'null' : (is_float($v) ? number_format($v, 2, '.', '') : (string) $v))])->values()->all()
                        : collect($standardFields)->take(7)->map(fn ($f) => [$f->api_key, 't', $f->type])->values()->all();
                @endphp
                <div class="pt-4">
                    <p data-json class="whitespace-pre text-tint">{</p>
                    <p data-json class="whitespace-pre text-tint">  "data": [{</p>
                    @foreach ($jsonRows as $i => [$k, $kind, $v])
                        <p data-json class="whitespace-pre text-tint">    "{{ $k }}": @switch($kind)
                            @case('s')<span class="text-emerald-300">"{{ \Illuminate\Support\Str::limit($v, 34) }}"</span>@break
                            @case('n')<span class="text-orange">{{ $v }}</span>@break
                            @case('z')<span class="text-tint/60">null</span>@break
                            @default<span class="text-tint/60">&lt;{{ $v }}&gt;</span>
                        @endswitch{{ $i < count($jsonRows) - 1 ? ',' : '' }}</p>
                    @endforeach
                    <p data-json class="whitespace-pre text-tint">  }],</p>
                    <p data-json class="whitespace-pre text-tint">  "meta": { "feed_updated_at": "<span class="text-emerald-300">{{ $updatedAt?->toIso8601String() ?? '…' }}</span>" }</p>
                    <p data-json class="whitespace-pre text-tint">}</p>
                </div>
                <p class="pt-3 text-xs text-tint/60">
                    @if($p) Live response: {{ $account['fieldCount'] }} keys, exactly as in the product file. @else Response shape — log in to the portal to see your own live data. @endif
                </p>
            </div>
        </div>
    </div>
</section>

{{-- ================================================================== PORTAL --}}
<section id="portal" class="relative overflow-hidden bg-gradient-to-b from-abyss via-ink to-abyss py-24 sm:py-32">
    <div class="mx-auto grid max-w-7xl items-center gap-16 px-5 lg:grid-cols-[1.1fr_0.9fr] lg:px-8">
        <div class="perspective-[1600px] perspective-origin-[50%_30%] order-2 lg:order-1" aria-hidden="true">
            <div data-tilt class="transform-3d rotate-x-[18deg] rotate-y-[-14deg] rotate-z-[2deg] border border-white/15 bg-linear-140 from-white/12 to-white/4 backdrop-blur-md backdrop-saturate-150 shadow-[inset_0_1px_0_rgb(255_255_255/0.12),0_24px_48px_-12px_rgb(2_8_23/0.55),0_8px_16px_-8px_rgb(2_8_23/0.4)] mx-auto max-w-xl rounded-3xl p-5 sm:p-6">
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                    <div class="flex items-center gap-2">
                        <img src="/images/logo.png" alt="" class="h-8 w-auto [filter:drop-shadow(0_0_1px_#fff)_drop-shadow(0_0_1px_#fff)]">
                        <span class="rounded-md bg-orange/15 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-orange">Customer portal</span>
                    </div>
                    <span class="size-7 rounded-full bg-gradient-to-br from-blue to-navy"></span>
                </div>
                @if($account)
                    {{-- the logged-in user's own live numbers --}}
                    <div class="mt-5 grid grid-cols-3 gap-3" data-stagger>
                        @foreach ([
                            ['Calls today', number_format($account['callsToday'])],
                            ['Error rate (30 d)', $account['errorRate'].'%'],
                            ['Last call', $account['lastCall']?->diffForHumans(short: true) ?? 'Never'],
                        ] as [$k, $v])
                            <div data-card class="rounded-2xl bg-white/5 p-3"><p class="text-[11px] text-tint/70">{{ $k }}</p><p class="font-heading text-lg font-bold text-white">{{ $v }}</p></div>
                        @endforeach
                    </div>
                    <div class="mt-4 rounded-2xl bg-white/5 p-4">
                        <p class="text-[11px] text-tint/70">API key</p>
                        <div class="mt-1 flex items-center justify-between gap-3"><code class="truncate font-mono text-sm text-white">{{ $account['keyPrefix'] ? $account['keyPrefix'].'••••••••••••' : 'No key yet' }}</code>@if($account['isOwner'])<a href="/api-key" class="rounded-md bg-orange px-2 py-1 text-[11px] font-semibold text-white hover:bg-orange/90">Manage</a>@endif</div>
                    </div>
                    <div class="mt-4 rounded-2xl bg-white/5 p-4">
                        <p class="text-[11px] text-tint/70">IP whitelist · {{ $account['ipRestriction'] ? 'on' : 'off' }}</p>
                        <div class="mt-2 flex flex-wrap gap-2 font-mono text-[11px]">
                            @forelse ($account['ips'] as $ip)
                                <span class="rounded-md bg-white/10 px-2 py-1 text-white">{{ $ip }}</span>
                            @empty
                                <span class="text-tint">{{ $account['ipRestriction'] ? 'No IPs yet' : 'Calls allowed from any IP' }}</span>
                            @endforelse
                        </div>
                    </div>
                    <div class="mt-4 rounded-2xl bg-white/5 p-3">
                        <p class="px-1 text-[11px] text-tint/70">Your calls · last 12 days · {{ number_format($account['calls30']) }} in 30 days</p>
                        <div class="mt-2 flex h-16 items-end gap-1.5">
                            @foreach ($account['perDay'] as $d)
                                <span data-bar title="{{ $d['n'] }} calls" class="flex-1 rounded-sm bg-gradient-to-t from-blue to-sky-300" style="height: {{ $d['pct'] }}%"></span>
                            @endforeach
                        </div>
                    </div>
                @else
                    {{-- visitors: empty placeholders, never invented numbers --}}
                    <div class="mt-5 grid grid-cols-3 gap-3" data-stagger>
                        @foreach (['Calls today', 'Error rate', 'Last call'] as $k)
                            <div data-card class="rounded-2xl bg-white/5 p-3"><p class="text-[11px] text-tint/70">{{ $k }}</p><p class="mt-2 h-4 w-12 rounded bg-white/10"></p></div>
                        @endforeach
                    </div>
                    <div class="mt-4 rounded-2xl bg-white/5 p-4">
                        <p class="text-[11px] text-tint/70">API key</p>
                        <div class="mt-2 h-4 w-48 rounded bg-white/10"></div>
                    </div>
                    <div class="mt-4 rounded-2xl bg-white/5 p-4">
                        <p class="text-[11px] text-tint/70">IP whitelist</p>
                        <div class="mt-2 flex gap-2"><span class="h-5 w-24 rounded bg-white/10"></span><span class="h-5 w-28 rounded bg-white/10"></span></div>
                    </div>
                    <a href="/dashboard" class="mt-4 flex h-20 items-center justify-center rounded-2xl border border-dashed border-white/20 text-sm font-semibold text-white hover:bg-white/5">Log in to see your live numbers →</a>
                @endif
            </div>
        </div>

        <div class="order-1 lg:order-2" data-reveal>
            <p class="text-sm font-semibold uppercase tracking-widest text-orange">Customer portal</p>
            <h2 class="mt-3 font-heading text-4xl font-bold tracking-tight text-white sm:text-5xl">You stay in control of your access.</h2>
            <p class="mt-5 text-lg text-tint">Each account gets its own portal. No emails with keys, no waiting for support.</p>
            <dl class="mt-8 space-y-5">
                @foreach ([
                    ['View, copy or regenerate your key', 'A new key works immediately. Your owners and Klever are notified automatically.'],
                    ['Manage your IP whitelist', 'Add the IP you are on with one click. The portal itself is never IP-locked, so you can always fix it.'],
                    ['Browse and export the catalogue', 'The same filters as the API, with one-click Excel export of exactly what you see.'],
                    ['Invite your team', 'Owners invite colleagues by email. Each person sets their own password.'],
                ] as [$t, $d])
                    <div class="flex gap-4">
                        <span class="mt-1 flex size-6 shrink-0 items-center justify-center rounded-full bg-orange text-white"><svg class="size-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd"/></svg></span>
                        <div><dt class="font-semibold text-white">{{ $t }}</dt><dd class="mt-0.5 text-tint">{{ $d }}</dd></div>
                    </div>
                @endforeach
            </dl>
        </div>
    </div>
</section>

{{-- ===================================================================== CTA --}}
<section class="relative px-5 pb-24 lg:px-8">
    <div data-reveal class="relative mx-auto max-w-5xl overflow-hidden rounded-[2rem] bg-gradient-to-br from-orange via-[#ff7a36] to-[#e14a07] px-8 py-14 text-center shadow-2xl shadow-orange/20 sm:px-16">
        <div aria-hidden="true" class="bg-[linear-gradient(rgb(194_209_226/0.09)_1px,transparent_1px),linear-gradient(90deg,rgb(194_209_226/0.09)_1px,transparent_1px)] bg-size-[56px_56px] [mask-image:radial-gradient(ellipse_70%_60%_at_50%_40%,#000_30%,transparent_75%)] absolute inset-0 opacity-60"></div>
        <h2 class="relative font-heading text-4xl font-bold tracking-tight text-white sm:text-5xl">Ready to connect your systems?</h2>
        <p class="relative mx-auto mt-4 max-w-xl text-lg text-white/90">Existing customers: log in to the portal to get your key. New to Klever? Talk to us and we’ll set up your account.</p>
        <div class="relative mt-9 flex flex-wrap justify-center gap-3 font-semibold">
            <a href="/dashboard" class="rounded-xl bg-white px-5 py-3 text-orange shadow-lg transition hover:-translate-y-0.5">Customer login</a>
            <a href="mailto:{{ $supportEmail }}?subject=Klever%20Item%20API%20access" class="rounded-xl px-5 py-3 text-white ring-1 ring-white/50 transition hover:-translate-y-0.5 hover:bg-white/10">Contact {{ $supportEmail }}</a>
        </div>
    </div>
</section>
</main>

<footer class="border-t border-white/5 py-10">
    <div class="mx-auto flex max-w-7xl flex-col gap-6 px-5 text-sm sm:flex-row sm:items-center sm:justify-between lg:px-8">
        <div class="flex items-center gap-3">
            <img src="/images/logo.png" alt="Look In Tyres" class="h-10 w-auto [filter:drop-shadow(0_0_1px_#fff)_drop-shadow(0_0_1px_#fff)]">
            <span class="text-tint/70">© {{ now()->year }} Klever Tech Solutions</span>
        </div>
        <nav class="flex flex-wrap gap-x-6 gap-y-2 text-tint/80" aria-label="Footer">
            <a href="/docs" class="hover:text-white">API docs</a>
            <a href="/docs.openapi" class="hover:text-white">OpenAPI</a>
            <a href="/docs.postman" class="hover:text-white">Postman</a>
            <a href="/api/v1/health" class="hover:text-white">Status</a>
            <a href="/dashboard" class="hover:text-white">Customer portal</a>
            <a href="https://www.klever.ae" class="hover:text-white" rel="noopener">klever.ae</a>
        </nav>
    </div>
</footer>
</body>
</html>
