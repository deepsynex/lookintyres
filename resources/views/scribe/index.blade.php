<!doctype html>
<html lang="en" class="[--font-family:Work_Sans] [--font-family-mono:JetBrains_Mono] h-full scroll-smooth scroll-pt-20 motion-reduce:scroll-auto">
<head>
    <meta charset="utf-8">
    <script>document.documentElement.classList.toggle('dark', matchMedia('(prefers-color-scheme: dark)').matches)</script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Look In Tyres API · Documentation</title>
    <meta name="description" content="Look In Tyres API: tyre catalogue, prices and stock.">
    <link rel="icon" href="/images/favicon.ico" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@500;600;700&family=Work+Sans:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/docs.js'])

    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js" defer></script>
    <script>
        // "Try it out" calls the API of the site showing these docs (the key filled in belongs to it);
        // the code samples keep showing the public address.
        var tryItOutBaseUrl = @json(rtrim(request()->getSchemeAndHttpHost(), '/'));
        var useCsrf = Boolean();
        var csrfUrl = "/sanctum/csrf-cookie";
    </script>
    <script src="{{ asset("/vendor/scribe/js/tryitout-5.11.0.js") }}" defer></script>
</head>

<body class="h-full bg-paper font-sans text-body antialiased dark:bg-slate-950 dark:text-slate-300 [&_.hljs]:bg-transparent [&_.hljs]:text-slate-100 [&_.hljs-string]:text-emerald-300 [&_.hljs-number]:text-orange [&_.hljs-literal]:text-orange [&_.hljs-attr]:text-sky-300 [&_.hljs-property]:text-sky-300 [&_.hljs-keyword]:text-violet-300 [&_.hljs-built\_in]:text-violet-300 [&_.hljs-meta]:text-violet-300 [&_.hljs-comment]:text-slate-500 [&_.hljs-comment]:italic [&_.hljs-variable]:text-amber-200 [&_.hljs-params]:text-amber-200 [&_button:not(:disabled)]:cursor-pointer [&_summary]:cursor-pointer [&_label[for]]:cursor-pointer [&_input[type=radio]:not(:disabled)]:cursor-pointer [&_button:disabled]:cursor-not-allowed"
      data-languages="[&quot;bash&quot;,&quot;javascript&quot;,&quot;php&quot;,&quot;python&quot;]">


<header class="sticky top-0 z-40 border-b border-slate-200 bg-white/90 backdrop-blur dark:border-white/10 dark:bg-slate-900/90">
    <div class="flex h-16 items-center gap-4 px-4 lg:pl-80 lg:pr-8">
        <button id="docs-menu" type="button" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden dark:text-slate-300 dark:hover:bg-white/10" aria-label="Open menu">
            <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
        </button>
        <a href="#" class="flex items-center gap-2 lg:hidden">
            <img src="/images/logo.png" alt="Look In Tyres" class="h-9 w-auto dark:[filter:drop-shadow(0_0_1px_#fff)_drop-shadow(0_0_1px_#fff)]">
        </a>

        <div class="relative hidden max-w-md flex-1 sm:block">
            <svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 10.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0Z"/></svg>
            <input id="docs-search" type="search" placeholder="Search endpoints…  ( / )"
                   class="w-full rounded-lg border-0 bg-slate-100 py-2 pl-9 pr-3 text-sm text-slate-900 ring-1 ring-transparent placeholder:text-slate-400 focus:bg-white focus:ring-blue dark:bg-white/10 dark:text-white dark:focus:bg-white/15">
        </div>

        <nav class="ml-auto flex items-center gap-1 text-sm font-medium">
            <span class="hidden rounded-full bg-klever-navy/10 px-2.5 py-1 font-mono text-xs font-semibold text-klever-navy md:inline dark:bg-white/10 dark:text-sky-200">v{{ config('api.contract_version') }}</span>
                            <a href="{{ route("scribe.postman") }}" class="hidden rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-100 hover:text-klever-navy md:block dark:text-slate-300 dark:hover:bg-white/10">Postman</a>
                                        <a href="{{ route("scribe.openapi") }}" class="hidden rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-100 hover:text-klever-navy md:block dark:text-slate-300 dark:hover:bg-white/10">OpenAPI</a>
                        <a href="#api-changelog" class="hidden rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-100 hover:text-klever-navy md:block dark:text-slate-300 dark:hover:bg-white/10">Changelog</a>
            <a href="/" class="rounded-lg bg-orange px-3.5 py-2 text-white shadow-sm hover:bg-orange/90">Customer portal</a>
        </nav>
    </div>
</header>

<div id="docs-backdrop" class="fixed inset-0 z-40 bg-slate-950/50 lg:hidden" hidden></div>

<aside id="docs-sidebar"
       class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col bg-klever-dark text-tint transition-transform duration-200 lg:translate-x-0">
    <div class="flex h-16 shrink-0 items-center gap-2 border-b border-white/10 px-5">
        <img src="/images/logo.png" alt="Look In Tyres" class="h-9 w-auto [filter:drop-shadow(0_0_1px_#fff)_drop-shadow(0_0_1px_#fff)]">
        <span class="rounded-md bg-orange/15 px-2 py-0.5 text-[11px] font-semibold uppercase tracking-wider text-orange">API docs</span>
    </div>

    <nav class="flex-1 overflow-y-auto px-3 py-5 text-sm" aria-label="Documentation">
                    <div class="mb-5" data-nav-group>
                <a href="#introduction" data-nav-title
                   class="block rounded-md px-2 py-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400 hover:text-white aria-[current=true]:text-orange">Introduction</a>
                                    <ul class="mt-1 space-y-0.5">
                                                    <li data-nav-item>
                                <a href="#api-versions-v1-and-v2"
                                   class="block rounded-md px-2 py-1.5 text-tint transition hover:bg-white/10 hover:text-white aria-[current=true]:bg-white/15 aria-[current=true]:font-medium aria-[current=true]:text-white">API versions: v1 and v2</a>
                                                            </li>
                                                    <li data-nav-item>
                                <a href="#authentication"
                                   class="block rounded-md px-2 py-1.5 text-tint transition hover:bg-white/10 hover:text-white aria-[current=true]:bg-white/15 aria-[current=true]:font-medium aria-[current=true]:text-white">Authentication</a>
                                                            </li>
                                                    <li data-nav-item>
                                <a href="#ip-whitelisting"
                                   class="block rounded-md px-2 py-1.5 text-tint transition hover:bg-white/10 hover:text-white aria-[current=true]:bg-white/15 aria-[current=true]:font-medium aria-[current=true]:text-white">IP whitelisting</a>
                                                            </li>
                                                    <li data-nav-item>
                                <a href="#recommended-sync-full-catalogue-download"
                                   class="block rounded-md px-2 py-1.5 text-tint transition hover:bg-white/10 hover:text-white aria-[current=true]:bg-white/15 aria-[current=true]:font-medium aria-[current=true]:text-white">Recommended sync: full catalogue download</a>
                                                            </li>
                                                    <li data-nav-item>
                                <a href="#data-exactly-as-in-the-feed-files"
                                   class="block rounded-md px-2 py-1.5 text-tint transition hover:bg-white/10 hover:text-white aria-[current=true]:bg-white/15 aria-[current=true]:font-medium aria-[current=true]:text-white">Data: exactly as in the feed files</a>
                                                            </li>
                                                    <li data-nav-item>
                                <a href="#filtering"
                                   class="block rounded-md px-2 py-1.5 text-tint transition hover:bg-white/10 hover:text-white aria-[current=true]:bg-white/15 aria-[current=true]:font-medium aria-[current=true]:text-white">Filtering</a>
                                                            </li>
                                                    <li data-nav-item>
                                <a href="#recipes"
                                   class="block rounded-md px-2 py-1.5 text-tint transition hover:bg-white/10 hover:text-white aria-[current=true]:bg-white/15 aria-[current=true]:font-medium aria-[current=true]:text-white">Recipes</a>
                                                            </li>
                                                    <li data-nav-item>
                                <a href="#errors"
                                   class="block rounded-md px-2 py-1.5 text-tint transition hover:bg-white/10 hover:text-white aria-[current=true]:bg-white/15 aria-[current=true]:font-medium aria-[current=true]:text-white">Errors</a>
                                                            </li>
                                                    <li data-nav-item>
                                <a href="#versioning"
                                   class="block rounded-md px-2 py-1.5 text-tint transition hover:bg-white/10 hover:text-white aria-[current=true]:bg-white/15 aria-[current=true]:font-medium aria-[current=true]:text-white">Versioning</a>
                                                            </li>
                                            </ul>
                            </div>
                    <div class="mb-5" data-nav-group>
                <a href="#authenticating-requests" data-nav-title
                   class="block rounded-md px-2 py-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400 hover:text-white aria-[current=true]:text-orange">Authenticating requests</a>
                            </div>
                    <div class="mb-5" data-nav-group>
                <a href="#products" data-nav-title
                   class="block rounded-md px-2 py-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400 hover:text-white aria-[current=true]:text-orange">Products</a>
                                    <ul class="mt-1 space-y-0.5">
                                                    <li data-nav-item>
                                <a href="#products-GETapi-v1-products"
                                   class="block rounded-md px-2 py-1.5 text-tint transition hover:bg-white/10 hover:text-white aria-[current=true]:bg-white/15 aria-[current=true]:font-medium aria-[current=true]:text-white">List products</a>
                                                            </li>
                                                    <li data-nav-item>
                                <a href="#products-GETapi-v1-products-download"
                                   class="block rounded-md px-2 py-1.5 text-tint transition hover:bg-white/10 hover:text-white aria-[current=true]:bg-white/15 aria-[current=true]:font-medium aria-[current=true]:text-white">GET api/v1/products/download</a>
                                                            </li>
                                                    <li data-nav-item>
                                <a href="#products-GETapi-v1-products--itemCode-"
                                   class="block rounded-md px-2 py-1.5 text-tint transition hover:bg-white/10 hover:text-white aria-[current=true]:bg-white/15 aria-[current=true]:font-medium aria-[current=true]:text-white">Get one product</a>
                                                            </li>
                                            </ul>
                            </div>
                    <div class="mb-5" data-nav-group>
                <a href="#stock" data-nav-title
                   class="block rounded-md px-2 py-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400 hover:text-white aria-[current=true]:text-orange">Stock</a>
                                    <ul class="mt-1 space-y-0.5">
                                                    <li data-nav-item>
                                <a href="#stock-GETapi-v1-stock"
                                   class="block rounded-md px-2 py-1.5 text-tint transition hover:bg-white/10 hover:text-white aria-[current=true]:bg-white/15 aria-[current=true]:font-medium aria-[current=true]:text-white">List stock rows</a>
                                                            </li>
                                                    <li data-nav-item>
                                <a href="#stock-GETapi-v1-stock--itemCode-"
                                   class="block rounded-md px-2 py-1.5 text-tint transition hover:bg-white/10 hover:text-white aria-[current=true]:bg-white/15 aria-[current=true]:font-medium aria-[current=true]:text-white">Stock for one item</a>
                                                            </li>
                                            </ul>
                            </div>
                    <div class="mb-5" data-nav-group>
                <a href="#filters" data-nav-title
                   class="block rounded-md px-2 py-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400 hover:text-white aria-[current=true]:text-orange">Filters</a>
                                    <ul class="mt-1 space-y-0.5">
                                                    <li data-nav-item>
                                <a href="#filters-GETapi-v1-filters"
                                   class="block rounded-md px-2 py-1.5 text-tint transition hover:bg-white/10 hover:text-white aria-[current=true]:bg-white/15 aria-[current=true]:font-medium aria-[current=true]:text-white">List filter options</a>
                                                            </li>
                                            </ul>
                            </div>
                    <div class="mb-5" data-nav-group>
                <a href="#account" data-nav-title
                   class="block rounded-md px-2 py-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400 hover:text-white aria-[current=true]:text-orange">Account</a>
                                    <ul class="mt-1 space-y-0.5">
                                                    <li data-nav-item>
                                <a href="#account-GETapi-v1-me"
                                   class="block rounded-md px-2 py-1.5 text-tint transition hover:bg-white/10 hover:text-white aria-[current=true]:bg-white/15 aria-[current=true]:font-medium aria-[current=true]:text-white">Account info</a>
                                                            </li>
                                                    <li data-nav-item>
                                <a href="#account-GETapi-v1-me-usage"
                                   class="block rounded-md px-2 py-1.5 text-tint transition hover:bg-white/10 hover:text-white aria-[current=true]:bg-white/15 aria-[current=true]:font-medium aria-[current=true]:text-white">Your usage</a>
                                                            </li>
                                                    <li data-nav-item>
                                <a href="#account-GETapi-v1-feed-status"
                                   class="block rounded-md px-2 py-1.5 text-tint transition hover:bg-white/10 hover:text-white aria-[current=true]:bg-white/15 aria-[current=true]:font-medium aria-[current=true]:text-white">Feed status</a>
                                                            </li>
                                                    <li data-nav-item>
                                <a href="#account-GETapi-v1-changelog"
                                   class="block rounded-md px-2 py-1.5 text-tint transition hover:bg-white/10 hover:text-white aria-[current=true]:bg-white/15 aria-[current=true]:font-medium aria-[current=true]:text-white">API changelog</a>
                                                            </li>
                                            </ul>
                            </div>
                    <div class="mb-5" data-nav-group>
                <a href="#health" data-nav-title
                   class="block rounded-md px-2 py-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400 hover:text-white aria-[current=true]:text-orange">Health</a>
                                    <ul class="mt-1 space-y-0.5">
                                                    <li data-nav-item>
                                <a href="#health-GETapi-v1-health"
                                   class="block rounded-md px-2 py-1.5 text-tint transition hover:bg-white/10 hover:text-white aria-[current=true]:bg-white/15 aria-[current=true]:font-medium aria-[current=true]:text-white">Health check</a>
                                                            </li>
                                            </ul>
                            </div>
                    <div class="mb-5" data-nav-group>
                <a href="#products-v2" data-nav-title
                   class="block rounded-md px-2 py-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400 hover:text-white aria-[current=true]:text-orange">Products (v2)</a>
                                    <ul class="mt-1 space-y-0.5">
                                                    <li data-nav-item>
                                <a href="#products-v2-GETapi-v2-products"
                                   class="block rounded-md px-2 py-1.5 text-tint transition hover:bg-white/10 hover:text-white aria-[current=true]:bg-white/15 aria-[current=true]:font-medium aria-[current=true]:text-white">List products</a>
                                                            </li>
                                                    <li data-nav-item>
                                <a href="#products-v2-GETapi-v2-products-download"
                                   class="block rounded-md px-2 py-1.5 text-tint transition hover:bg-white/10 hover:text-white aria-[current=true]:bg-white/15 aria-[current=true]:font-medium aria-[current=true]:text-white">GET api/v2/products/download</a>
                                                            </li>
                                                    <li data-nav-item>
                                <a href="#products-v2-GETapi-v2-products--itemCode-"
                                   class="block rounded-md px-2 py-1.5 text-tint transition hover:bg-white/10 hover:text-white aria-[current=true]:bg-white/15 aria-[current=true]:font-medium aria-[current=true]:text-white">Get one product</a>
                                                            </li>
                                            </ul>
                            </div>
                    <div class="mb-5" data-nav-group>
                <a href="#stock-v2" data-nav-title
                   class="block rounded-md px-2 py-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400 hover:text-white aria-[current=true]:text-orange">Stock (v2)</a>
                                    <ul class="mt-1 space-y-0.5">
                                                    <li data-nav-item>
                                <a href="#stock-v2-GETapi-v2-stock"
                                   class="block rounded-md px-2 py-1.5 text-tint transition hover:bg-white/10 hover:text-white aria-[current=true]:bg-white/15 aria-[current=true]:font-medium aria-[current=true]:text-white">List stock rows</a>
                                                            </li>
                                                    <li data-nav-item>
                                <a href="#stock-v2-GETapi-v2-stock--itemCode-"
                                   class="block rounded-md px-2 py-1.5 text-tint transition hover:bg-white/10 hover:text-white aria-[current=true]:bg-white/15 aria-[current=true]:font-medium aria-[current=true]:text-white">Stock for one item</a>
                                                            </li>
                                            </ul>
                            </div>
                    <div class="mb-5" data-nav-group>
                <a href="#api-changelog" data-nav-title
                   class="block rounded-md px-2 py-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400 hover:text-white aria-[current=true]:text-orange">API changelog</a>
                                    <ul class="mt-1 space-y-0.5">
                                                    <li data-nav-item>
                                <a href="#111-2026-11-28"
                                   class="block rounded-md px-2 py-1.5 text-tint transition hover:bg-white/10 hover:text-white aria-[current=true]:bg-white/15 aria-[current=true]:font-medium aria-[current=true]:text-white">1.1.1 (2026-11-28)</a>
                                                            </li>
                                                    <li data-nav-item>
                                <a href="#110-2026-11-28"
                                   class="block rounded-md px-2 py-1.5 text-tint transition hover:bg-white/10 hover:text-white aria-[current=true]:bg-white/15 aria-[current=true]:font-medium aria-[current=true]:text-white">1.1.0 (2026-11-28)</a>
                                                            </li>
                                                    <li data-nav-item>
                                <a href="#100-2026-11-14"
                                   class="block rounded-md px-2 py-1.5 text-tint transition hover:bg-white/10 hover:text-white aria-[current=true]:bg-white/15 aria-[current=true]:font-medium aria-[current=true]:text-white">1.0.0 (2026-11-14)</a>
                                                            </li>
                                            </ul>
                            </div>
            </nav>

    <div class="shrink-0 space-y-1 border-t border-white/10 px-5 py-4 text-xs text-slate-400">
                    <a href="{{ route("scribe.postman") }}" class="block hover:text-white">↓ Postman collection</a>
                            <a href="{{ route("scribe.openapi") }}" class="block hover:text-white">↓ OpenAPI 3 spec</a>
                <p class="pt-1 text-slate-500">API v1.1.1 · Last updated: November 28, 2026</p>
    </div>
</aside>

<main class="px-4 pb-24 pt-8 lg:pl-80 lg:pr-8">
    <div class="mx-auto max-w-6xl">
        
        <div class="mb-10 overflow-hidden rounded-3xl bg-gradient-to-br from-klever-navy via-blue to-klever-dark px-6 py-10 text-white shadow-lg sm:px-10">
            <p class="text-sm font-semibold uppercase tracking-widest text-tint">Look In Tyres · API reference</p>
            <h1 class="mt-2 font-heading text-4xl font-bold tracking-tight sm:text-5xl">Look In Tyres API</h1>
            <p class="mt-3 max-w-2xl text-tint">Tyre catalogue, prices and stock — refreshed about every 30 minutes. Read-only, JSON, <code class="rounded bg-white/10 px-1.5 py-0.5 font-mono text-sm text-white">GET</code> only.</p>
            <div class="mt-6 flex flex-wrap gap-3 text-sm">
                <code class="rounded-lg bg-black/25 px-3 py-2 font-mono text-white ring-1 ring-white/15">https://api.hditsolutions.com/api/v1</code>
                <a href="#products" class="rounded-lg bg-orange px-4 py-2 font-semibold text-white hover:bg-orange/90">Browse endpoints →</a>
            </div>
        </div>

        <article class="{{ \App\Support\DocsStyle::PROSE }} rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200 sm:p-10 dark:bg-slate-900 dark:ring-white/10">
            <h1 id="introduction">Introduction</h1>
<p>Read-only tyre catalogue, prices and stock, refreshed about every 30 minutes.</p>
<aside>
    <strong>Base URL</strong>: <code>https://api.hditsolutions.com</code>
</aside>
<p>The <strong>Look In Tyres Item API</strong> gives you read-only access to the tyre catalogue, prices and stock.
The feed is refreshed about <strong>every 30 minutes</strong>; every response carries <code>feed_updated_at</code>.</p>
<aside class="notice">Base URLs: <code>https://api.hditsolutions.com/api/v1</code> (all products) and <code>https://api.hditsolutions.com/api/v2</code> (products from 2015 onward) · All endpoints are <code>GET</code> · Responses are JSON (UTF-8) · Times are Asia/Dubai (+04:00) · Prices are in <b>AED</b>.</aside>
<h2 id="api-versions-v1-and-v2">API versions: v1 and v2</h2>
<p>Both versions run side by side with the <strong>same API key</strong> and the same filters, search, sorting, paging and <code>fields=</code>.</p>
<table>
<thead>
<tr>
<th></th>
<th><code>/api/v1/…</code></th>
<th><code>/api/v2/…</code></th>
</tr>
</thead>
<tbody>
<tr>
<td>Products (<code>/products</code>, <code>/products/{item_code}</code>, <code>/products/download</code>)</td>
<td>every year</td>
<td>only products from <strong>2015 onward</strong> (year = <code>ITSCAT</code>)</td>
</tr>
<tr>
<td>Stock (<code>/stock</code>, <code>/stock/{item_code}</code>)</td>
<td>every stock row</td>
<td>only rows of products from 2015 onward</td>
</tr>
<tr>
<td><code>/filters</code>, <code>/me</code>, <code>/me/usage</code>, <code>/feed/status</code>, <code>/changelog</code>, <code>/health</code></td>
<td>✓</td>
<td>same as v1</td>
</tr>
</tbody>
</table>
<p>In v2 an older product returns <code>404 NOT_FOUND</code>. Example: <code>GET /api/v2/products?filter[brand]=MIC&amp;filter[year]=2016-2020</code>.</p>
<h2 id="authentication">Authentication</h2>
<p>Send your API key in the <code>X-API-Key</code> header (or <code>Authorization: Bearer &lt;key&gt;</code>). <strong>Keys are never accepted in the URL</strong> — a request with <code>?api_key=</code> is rejected with <code>400 KEY_IN_URL</code>.
Your key is issued by Look In Tyres — contact support to get it or to have it regenerated. Regenerating stops the old key immediately.</p>
<h2 id="ip-whitelisting">IP whitelisting</h2>
<p>If IP restriction is on for your account, calls from other IPs get <code>403 IP_NOT_ALLOWED</code>. Single IPs, CIDR ranges (<code>203.0.113.0/24</code>) and IPv6 are supported. Contact support to change the list.</p>
<h2 id="recommended-sync-full-catalogue-download">Recommended sync: full catalogue download</h2>
<p>To keep a full copy of the catalogue, call <strong><code>GET /api/v1/products/download</code></strong> about every 30 minutes. It returns one pre-built gzip file (<code>{"data":[…],"meta":{…}}</code>) with every item exactly as in the product file. Send the previous <code>ETag</code> in <code>If-None-Match</code> and you get <code>304 Not Modified</code> when nothing changed. Please don't page through <code>/products</code> to sync everything.</p>
<h2 id="data-exactly-as-in-the-feed-files">Data: exactly as in the feed files</h2>
<p>Every item is returned <strong>exactly as it is in the product JSON file</strong> — all keys, with their original names and values
(<code>ITCODE</code>, <code>ITDESC</code>, <code>ITBRND</code>, <code>ITCATE</code>, <code>SPRICE</code>, <code>WPRICE</code>, <code>STOCK</code>, …). Empty values stay as they are (<code>""</code> or <code>null</code>).
Stock endpoints return the rows of the stock file the same way (<code>ITCODE</code>, <code>STKLOC</code>, <code>STOCK</code>, …).
Use <code>fields=ITCODE,ITDESC,WPRICE</code> to receive only some keys (exact names).</p>
<pre><code class="language-json">{"ITCODE":"0036","ITCATE":"2456018","ITGRP":"TYRE","ITBRND":"LFN","ITDESC":"LAUFEN 245/60R18 105T LD01-2024 S","STOCK":0,"SPRICE":270,"WPRICE":390,"ITORIGIN":"KOREA", …}</code></pre>
<p>Per-warehouse stock: <code>GET /api/v1/stock/{item_code}</code> (all stock rows of one item) or <code>GET /api/v1/stock?filter[warehouse]=002</code>.</p>
<h2 id="filtering">Filtering</h2>
<p><strong>Any key of the product file can be used by its own name</strong>, exactly as it appears in the JSON
(case-sensitive): <code>filter[WPRICE][gte]=500</code>, <code>filter[ITBRND]=MIC</code>, <code>filter[ITDESC][like]=pilot</code>, <code>sort=-WPRICE</code>.
Numbers in the file compare as numbers, text compares as text. A key that is not in the file returns a <code>422</code> error.</p>
<p>These short names also work, each linked to a key of the product file. A short name whose key is not in
the current file matches nothing.</p>
<table>
<thead>
<tr>
<th>Filter / sort name</th>
<th>JSON key</th>
<th>Type</th>
</tr>
</thead>
<tbody>
<tr>
<td><code>item_code</code></td>
<td><code>ITCODE</code></td>
<td>text</td>
</tr>
<tr>
<td><code>description</code></td>
<td><code>ITDESC</code></td>
<td>text</td>
</tr>
<tr>
<td><code>category</code>, <code>group</code></td>
<td><code>ITCATE</code>, <code>ITGRP</code></td>
<td>text</td>
</tr>
<tr>
<td><code>brand</code></td>
<td><code>ITBRND</code></td>
<td>text — use <code>/filters</code> for the list of codes</td>
</tr>
<tr>
<td><code>year</code></td>
<td><code>ITSCAT</code></td>
<td>number — one year (<code>filter[year]=2026</code>) or a range (<code>filter[year]=2014-2016</code>, <code>filter[year][between]=2014,2016</code>, <code>filter[year][gte]=2020</code>)</td>
</tr>
<tr>
<td><code>origin_code</code>, <code>origin</code></td>
<td><code>ITORGN</code>, <code>ITORIGIN</code></td>
<td>text</td>
</tr>
<tr>
<td><code>rim_size</code>, <code>width</code>, <code>ratio</code>, <code>diameter</code></td>
<td><code>ITSIZE</code>, <code>WIDTH</code>, <code>RATIO</code>, <code>DIAMETER</code></td>
<td>text</td>
</tr>
<tr>
<td><code>price</code>, <code>fitting_price</code></td>
<td><code>WEBPRICE</code>, <code>FITTPRICE</code></td>
<td>number</td>
</tr>
<tr>
<td><code>special_price</code>, <code>special_price_1</code></td>
<td><code>SPRICE</code>, <code>SPRICE1</code></td>
<td>number</td>
</tr>
<tr>
<td><code>rate</code>, <code>cost</code>, <code>margin_perc</code></td>
<td><code>RATE</code>, <code>WAVRG</code>, <code>PERC</code></td>
<td>number</td>
</tr>
<tr>
<td><code>offer</code></td>
<td><code>OFFER</code></td>
<td>text</td>
</tr>
<tr>
<td><code>stock</code></td>
<td>sum of the stock file rows</td>
<td>number</td>
</tr>
</tbody>
</table>
<p>Operators, in any combination:</p>
<table>
<thead>
<tr>
<th>Field type</th>
<th>Operators</th>
<th>Example</th>
</tr>
</thead>
<tbody>
<tr>
<td>text</td>
<td>exact, any-of, <code>not</code>, <code>like</code>, <code>empty</code></td>
<td><code>filter[brand]=MIC,BR</code> · <code>filter[brand][not]=SM</code> · <code>filter[description][like]=pilot</code></td>
</tr>
<tr>
<td>number</td>
<td>exact, <code>gt</code>, <code>gte</code>, <code>lt</code>, <code>lte</code>, <code>between</code>, <code>empty</code></td>
<td><code>filter[price][gte]=500&amp;filter[price][lte]=1000</code> · <code>filter[price][between]=500,1000</code></td>
</tr>
</tbody>
</table>
<p>Specials: <code>filter[in_stock]=1</code>, <code>filter[stock][gte]=4</code>, <code>filter[warehouse]=002,003</code> (only stock in those warehouses counts), <code>filter[size]=205/55R16</code>, <code>filter[offer][empty]=false</code> (has an offer), <code>search=turanza 205</code> (all words), <code>sort=-price,brand</code>, <code>fields=ITCODE,ITDESC</code>, <code>page</code>, <code>per_page</code> (max 500).</p>
<h2 id="recipes">Recipes</h2>
<p><strong>205/55R16 in stock</strong>
<code>GET /api/v1/products?filter[size]=205/55R16&amp;filter[in_stock]=1&amp;sort=price</code></p>
<p><strong>Several brands, price 500–1000 AED, with an offer</strong>
<code>GET /api/v1/products?filter[brand]=BR,MIC&amp;filter[price][between]=500,1000&amp;filter[offer][empty]=false</code></p>
<p><code>GET /api/v1/products?filter[year]=2014-2016</code> — products from 2014 to 2016 (any number filter accepts <code>from-to</code>, e.g. <code>filter[CPRICE1]=300-600</code>)</p>
<p><strong>Half-hourly sync</strong></p>
<pre><code class="language-bash">curl -s -H "X-API-Key: $KEY" -H "If-None-Match: $LAST_ETAG" -D headers.txt \
     -o catalogue.json.gz "https://api.hditsolutions.com/api/v1/products/download"
# 304 = unchanged; 200 = gunzip catalogue.json.gz and replace your copy; save the new ETag</code></pre>
<h2 id="errors">Errors</h2>
<p>Every error has the same shape, and every response has an <code>X-Request-Id</code> header — quote it when contacting support.</p>
<pre><code class="language-json">{"error": {"code": "IP_NOT_ALLOWED", "message": "…", "request_id": "…"}}</code></pre>
<table>
<thead>
<tr>
<th>Status</th>
<th>Codes</th>
</tr>
</thead>
<tbody>
<tr>
<td>400</td>
<td><code>KEY_IN_URL</code></td>
</tr>
<tr>
<td>401</td>
<td><code>API_KEY_MISSING</code>, <code>API_KEY_INVALID</code></td>
</tr>
<tr>
<td>403</td>
<td><code>ACCOUNT_INACTIVE</code>, <code>CONTRACT_EXPIRED</code>, <code>IP_NOT_ALLOWED</code></td>
</tr>
<tr>
<td>404</td>
<td><code>NOT_FOUND</code></td>
</tr>
<tr>
<td>422</td>
<td><code>INVALID_FILTER</code></td>
</tr>
<tr>
<td>429</td>
<td><code>TOO_MANY_REQUESTS</code> (safety limit; use the full download for syncs)</td>
</tr>
<tr>
<td>503</td>
<td><code>FEED_UNAVAILABLE</code></td>
</tr>
</tbody>
</table>
<h2 id="versioning">Versioning</h2>
<p>The major version is in the URL (<code>/api/v1</code>, <code>/api/v2</code>); the full version is in the <code>X-API-Version</code> header and <code>/me</code>. Additive changes (new fields, filters, endpoints) bump the minor version. <code>/v2</code> shows products from 2015 onward; <code>/v1</code> keeps every product and keeps running. Deprecated endpoints send <code>Deprecation</code>, <code>Sunset</code> and <code>Link</code> headers. See the <a href="https://api.hditsolutions.com/api/v1/changelog">API changelog</a>.</p>
<p>Support: <strong>alice@klever.ae</strong></p>
            <h1 id="authenticating-requests">Authenticating requests</h1>
<p>To authenticate requests, include a <strong><code>X-API-Key</code></strong> header with the value <strong><code>"{YOUR_API_KEY}"</code></strong>.</p>
<p>All authenticated endpoints are marked with a <code>requires authentication</code> badge in the documentation below.</p>
<p>Your key is issued by Look In Tyres (contact support to get or regenerate it). Never send it in the URL.</p>
        </article>

        <section class="mt-16">
        <h1 id="products" class="scroll-mt-24 font-heading text-3xl font-bold tracking-tight text-klever-navy dark:text-white">Products</h1>
                    <div class="{{ \App\Support\DocsStyle::PROSE }} mt-3 text-slate-600 dark:text-slate-400"><p>Tyre catalogue from the item feed. Every item is returned <strong>exactly as in the product JSON file</strong>: all keys,
with their original names (<code>ITCODE</code>, <code>ITDESC</code>, <code>ITBRND</code>, <code>WPRICE</code>, …) and values.</p></div>
        
        <div class="mt-6 space-y-8">
                                                                <section id="products-GETapi-v1-products"
         class="scroll-mt-24 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200 dark:bg-slate-900 dark:ring-white/10">
    <div class="grid lg:grid-cols-2">

        
        <div class="min-w-0 p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-orange/10 text-orange ring-orange/30">X-API-Key required</span>
                            </div>
            <h2 class="mt-3 font-heading text-2xl font-semibold tracking-tight text-klever-navy dark:text-white">List products</h2>

                            <div class="mt-3 flex items-center gap-2 overflow-x-auto rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200 dark:bg-white/5 dark:ring-white/10">
                    <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-400/10 dark:text-emerald-300">GET</span>
                    <code class="whitespace-nowrap font-mono text-sm font-medium text-slate-800 dark:text-slate-100">/api/v1/products</code>
                </div>
            
                            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-5 text-[15px]"><p>Filtered, sorted, paginated products, each exactly as in the product file. Filters use the field names below
(brand, price, size, …), in any combination. String fields: exact (<code>filter[brand]=MIC</code>), any-of (<code>filter[brand]=MIC,BR</code>), <code>[not]</code>, <code>[like]</code>, <code>[empty]</code>.
Number fields: <code>[gt]</code>, <code>[gte]</code>, <code>[lt]</code>, <code>[lte]</code>, <code>[between]=min,max</code>, <code>[empty]</code>.
Specials: <code>filter[in_stock]=1</code>, <code>filter[stock][gte]=4</code>, <code>filter[warehouse]=002,003</code>, <code>filter[size]=205/55R16</code>.</p></div>
            
            <form id="form-GETapi-v1-products" data-method="GET"
                  data-path="api/v1/products"
                  data-authed="1"
                  data-hasfiles="0"
                  data-isarraybody="0"
                  autocomplete="off"
                  onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-products', this);"
                  class="mt-6">

                                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" id="btn-tryout-GETapi-v1-products" onclick="tryItOut('GETapi-v1-products');"
                                class="rounded-lg bg-klever-navy px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue">Try it out ⚡</button>
                        <button type="submit" id="btn-executetryout-GETapi-v1-products" hidden
                                data-initial-text="Send Request 💥"
                                data-loading-text="⏱ Sending..."
                                class="rounded-lg bg-orange px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-orange/90 disabled:opacity-60">Send Request 💥</button>
                        <button type="button" id="btn-canceltryout-GETapi-v1-products" onclick="cancelTryOut('GETapi-v1-products');" hidden
                                class="rounded-lg px-3.5 py-2 text-sm font-semibold text-slate-600 ring-1 ring-slate-300 hover:bg-slate-50 dark:text-slate-300 dark:ring-white/20 dark:hover:bg-white/5">Cancel 🛑</button>
                    </div>
                
                                    <h3 class="mt-7 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Headers</h3>
                    <div class="mt-2 divide-y divide-slate-100 border-y border-slate-100 dark:divide-white/5 dark:border-white/5">
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">X-API-Key</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">{YOUR_API_KEY}</code></p>
        
                                <input type="text"                    name="X-API-Key" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15 auth-value" data-endpoint="GETapi-v1-products"
               value=""
                   data-component="header" placeholder="Paste your API key" autocomplete="off" spellcheck="false">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Content-Type</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Content-Type" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products"
                   value="application/json"
                   data-component="header" placeholder="Content-Type">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Accept</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Accept" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products"
                   value="application/json"
                   data-component="header" placeholder="Accept">
            </div>
                                            </div>
                
                
                                    <h3 class="mt-7 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Query Parameters</h3>
                    <div class="mt-2 divide-y divide-slate-100 border-y border-slate-100 dark:divide-white/5 dark:border-white/5">
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">filter[brand]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Brand code(s), exactly as in the feed.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">BR</code></p>
        
                                <input type="text"                    name="filter[brand]" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products"
                   value="BR"
                   data-component="query" placeholder="filter[brand]">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">filter[year]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Year (ITSCAT): one year, or a range from-to. Also filter[year][between]=2014,2016, filter[year][gte]=2020.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">2014-2016</code></p>
        
                                <input type="text"                    name="filter[year]" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products"
                   value="2014-2016"
                   data-component="query" placeholder="filter[year]">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">filter[price][gte]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">number</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Minimum price (AED).</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">300</code></p>
        
                                <input type="number" step="any"                   name="filter[price][gte]" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products"
                   value="300"
                   data-component="query" placeholder="filter[price][gte]">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">filter[price][lte]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">number</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Maximum price (AED).</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">1000</code></p>
        
                                <input type="number" step="any"                   name="filter[price][lte]" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products"
                   value="1000"
                   data-component="query" placeholder="filter[price][lte]">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">filter[in_stock]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">boolean</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Only items with total_stock &gt; 0.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">true</code></p>
        
                                <div class="mt-2 flex gap-4 text-sm">
                <label data-endpoint="GETapi-v1-products" class="hidden items-center gap-1.5">
                    <input type="radio" name="filter[in_stock]" value="1"
                           data-endpoint="GETapi-v1-products" data-component="query" class="accent-orange"> <code>true</code>
                </label>
                <label data-endpoint="GETapi-v1-products" class="hidden items-center gap-1.5">
                    <input type="radio" name="filter[in_stock]" value="0"
                           data-endpoint="GETapi-v1-products" data-component="query" class="accent-orange"> <code>false</code>
                </label>
            </div>
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">filter[stock]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Stock quantity (<code>total_stock</code>): one number (<code>filter[stock]=10</code>), a range <code>from-to</code> (<code>filter[stock]=10-20</code>), or <code>filter[stock][gte]=50</code> / <code>filter[stock][lte]=5</code>. With <code>filter[warehouse]</code> only those warehouses are counted.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">10-20</code></p>
        
                                <input type="text"                    name="filter[stock]" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products"
                   value="10-20"
                   data-component="query" placeholder="filter[stock]" >
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">filter[size]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Size shortcut: matches width/ratio/diameter or the description.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">205/55R16</code></p>
        
                                <input type="text"                    name="filter[size]" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products"
                   value="205/55R16"
                   data-component="query" placeholder="filter[size]">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">filter[warehouse]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Only stock in these warehouses (total_stock recalculated).</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">002,003</code></p>
        
                                <input type="text"                    name="filter[warehouse]" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products"
                   value="002,003"
                   data-component="query" placeholder="filter[warehouse]">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">search</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>All words must match description, code, brand or category.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">turanza 205</code></p>
        
                                <input type="text"                    name="search" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products"
                   value="turanza 205"
                   data-component="query" placeholder="search">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">sort</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Comma separated, <code>-</code> = descending.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">-price,brand</code></p>
        
                                <input type="text"                    name="sort" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products"
                   value="-price,brand"
                   data-component="query" placeholder="sort">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">fields</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Return only these JSON keys (exact names).</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">ITCODE,ITDESC,ITBRND,STOCK</code></p>
        
                                <input type="text"                    name="fields" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products"
                   value="ITCODE,ITDESC,ITBRND,STOCK"
                   data-component="query" placeholder="fields">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">page</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">integer</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Page number.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">1</code></p>
        
                                <input type="number" step="any"                   name="page" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products"
                   value="1"
                   data-component="query" placeholder="page">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">per_page</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">integer</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Items per page, max 500.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">100</code></p>
        
                                <input type="number" step="any"                   name="per_page" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products"
                   value="100"
                   data-component="query" placeholder="per_page">
            </div>
                                            </div>
                
                            </form>

                    </div>

        
        <div id="code-GETapi-v1-products" class="min-w-0 space-y-5 bg-klever-dark p-5 sm:p-6 lg:rounded-none">
            <div id="example-requests-GETapi-v1-products">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex gap-1 overflow-x-auto rounded-lg bg-black/25 p-1" role="tablist">
                                                    <button type="button" role="tab" data-lang-tab="bash"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">cURL</button>
                                                    <button type="button" role="tab" data-lang-tab="javascript"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">JavaScript</button>
                                                    <button type="button" role="tab" data-lang-tab="php"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">PHP</button>
                                                    <button type="button" role="tab" data-lang-tab="python"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">Python</button>
                                            </div>
                    <button type="button" data-copy="example-requests-GETapi-v1-products" class="rounded-md px-2 py-1 text-xs font-medium text-slate-400 hover:bg-white/10 hover:text-white">Copy</button>
                </div>
                                    <div data-lang="bash" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-bash">curl --request GET \
    --get "https://api.hditsolutions.com/api/v1/products?filter%5Bbrand%5D=BR&amp;filter%5Byear%5D=2014-2016&amp;filter%5Bprice%5D%5Bgte%5D=300&amp;filter%5Bprice%5D%5Blte%5D=1000&amp;filter%5Bin_stock%5D=1&amp;filter%5Bsize%5D=205%2F55R16&amp;filter%5Bwarehouse%5D=002%2C003&amp;search=turanza+205&amp;sort=-price%2Cbrand&amp;fields=ITCODE%2CITDESC%2CITBRND%2CSTOCK&amp;page=1&amp;per_page=100" \
    --header "X-API-Key: {YOUR_API_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>                    </div>
                                    <div data-lang="javascript" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-javascript">const url = new URL(
    "https://api.hditsolutions.com/api/v1/products"
);

const params = {
    "filter[brand]": "BR",
    "filter[year]": "2014-2016",
    "filter[price][gte]": "300",
    "filter[price][lte]": "1000",
    "filter[in_stock]": "1",
    "filter[size]": "205/55R16",
    "filter[warehouse]": "002,003",
    "search": "turanza 205",
    "sort": "-price,brand",
    "fields": "ITCODE,ITDESC,ITBRND,STOCK",
    "page": "1",
    "per_page": "100",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "X-API-Key": "{YOUR_API_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre>                    </div>
                                    <div data-lang="php" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'https://api.hditsolutions.com/api/v1/products';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'X-API-Key' =&gt; '{YOUR_API_KEY}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
        'query' =&gt; [
            'filter[brand]' =&gt; 'BR',
            'filter[year]' =&gt; '2014-2016',
            'filter[price][gte]' =&gt; '300',
            'filter[price][lte]' =&gt; '1000',
            'filter[in_stock]' =&gt; '1',
            'filter[size]' =&gt; '205/55R16',
            'filter[warehouse]' =&gt; '002,003',
            'search' =&gt; 'turanza 205',
            'sort' =&gt; '-price,brand',
            'fields' =&gt; 'ITCODE,ITDESC,ITBRND,STOCK',
            'page' =&gt; '1',
            'per_page' =&gt; '100',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre>                    </div>
                                    <div data-lang="python" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-python">import requests
import json

url = 'https://api.hditsolutions.com/api/v1/products'
params = {
  'filter[brand]': 'BR',
  'filter[year]': '2014-2016',
  'filter[price][gte]': '300',
  'filter[price][lte]': '1000',
  'filter[in_stock]': '1',
  'filter[size]': '205/55R16',
  'filter[warehouse]': '002,003',
  'search': 'turanza 205',
  'sort': '-price,brand',
  'fields': 'ITCODE,ITDESC,ITBRND,STOCK',
  'page': '1',
  'per_page': '100',
}
headers = {
  'X-API-Key': '{YOUR_API_KEY}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers, params=params)
response.json()</code></pre>                    </div>
                            </div>

            <div id="example-responses-GETapi-v1-products" class="space-y-4">
                                                            <div>
                            <p class="flex items-center gap-2 text-xs font-medium text-slate-400">
                                <span class="rounded-md px-1.5 py-0.5 font-mono font-semibold bg-emerald-400/15 text-emerald-300">200</span>
                                Example response
                            </p>
                                                            <details class="mt-2 text-xs text-slate-400">
                                    <summary class="cursor-pointer select-none hover:text-white">Response headers</summary>
                                    <pre class="mt-2 overflow-x-auto rounded-lg bg-black/30 p-3 font-mono text-slate-300"><code class="language-http">cache-control: must-revalidate, private
content-type: application/json
x-request-id: 746484e1-b017-4971-9b55-672fd53dd653
x-api-version: 1.1.1
x-content-type-options: nosniff
referrer-policy: strict-origin-when-cross-origin
x-frame-options: SAMEORIGIN
permissions-policy: camera=(), microphone=(), geolocation=()
strict-transport-security: max-age=31536000; includeSubDomains
access-control-allow-origin: *
</code></pre>
                                </details>
                                                        <pre class="mt-2 max-h-96 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed ring-1 ring-white/10"> <code class="language-json">{
    &quot;data&quot;: [
        {
            &quot;ITCODE&quot;: &quot;10043&quot;,
            &quot;ITBRND&quot;: &quot;BR&quot;,
            &quot;ITDESC&quot;: &quot;BR 205/55R16 91W TURANZA T005 AO-2024 S&quot;,
            &quot;STOCK&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;10347&quot;,
            &quot;ITBRND&quot;: &quot;BR&quot;,
            &quot;ITDESC&quot;: &quot;BR 205/60R16 96W TURANZA T005A THAI-2026&quot;,
            &quot;STOCK&quot;: 4
        },
        {
            &quot;ITCODE&quot;: &quot;13450&quot;,
            &quot;ITBRND&quot;: &quot;BR&quot;,
            &quot;ITDESC&quot;: &quot;BR 205/55R16 91W TURANZA T005 *-2025&quot;,
            &quot;STOCK&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13830&quot;,
            &quot;ITBRND&quot;: &quot;BR&quot;,
            &quot;ITDESC&quot;: &quot;BR 205/55R16 91W TURANZA T005 AO-2025 S&quot;,
            &quot;STOCK&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;4310&quot;,
            &quot;ITBRND&quot;: &quot;BR&quot;,
            &quot;ITDESC&quot;: &quot;BR 205/65 R16 95H TURANZA T005A JAP-2026&quot;,
            &quot;STOCK&quot;: 0
        }
    ],
    &quot;meta&quot;: {
        &quot;page&quot;: 1,
        &quot;per_page&quot;: 100,
        &quot;total&quot;: 5,
        &quot;last_page&quot;: 1,
        &quot;feed_updated_at&quot;: &quot;2026-11-27T14:15:02+04:00&quot;
    },
    &quot;links&quot;: {
        &quot;first&quot;: &quot;https://api.hditsolutions.com/api/v1/products?filter%5Bbrand%5D=BR&amp;filter%5Byear%5D=2014-2016&amp;filter%5Bprice%5D%5Bgte%5D=300&amp;filter%5Bprice%5D%5Blte%5D=1000&amp;filter%5Bin_stock%5D=1&amp;filter%5Bsize%5D=205%2F55R16&amp;filter%5Bwarehouse%5D=002%2C003&amp;search=turanza%20205&amp;sort=-price%2Cbrand&amp;fields=ITCODE%2CITDESC%2CITBRND%2CSTOCK&amp;page=1&amp;per_page=100&quot;,
        &quot;last&quot;: &quot;https://api.hditsolutions.com/api/v1/products?filter%5Bbrand%5D=BR&amp;filter%5Byear%5D=2014-2016&amp;filter%5Bprice%5D%5Bgte%5D=300&amp;filter%5Bprice%5D%5Blte%5D=1000&amp;filter%5Bin_stock%5D=1&amp;filter%5Bsize%5D=205%2F55R16&amp;filter%5Bwarehouse%5D=002%2C003&amp;search=turanza%20205&amp;sort=-price%2Cbrand&amp;fields=ITCODE%2CITDESC%2CITBRND%2CSTOCK&amp;page=1&amp;per_page=100&quot;,
        &quot;prev&quot;: null,
        &quot;next&quot;: null
    }
}</code></pre>
                        </div>
                                                </div>

            <div id="execution-results-GETapi-v1-products" hidden>
                <p class="text-xs font-medium text-emerald-300">Received response <span id="execution-response-status-GETapi-v1-products"></span></p>
                <pre class="mt-2 max-h-[28rem] overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-emerald-400/30"><code id="execution-response-content-GETapi-v1-products" data-empty-response-text="<Empty response>"></code></pre>
            </div>
            <div id="execution-error-GETapi-v1-products" hidden>
                <p class="text-xs font-medium text-rose-300">Request failed with error</p>
                <pre class="mt-2 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] text-rose-200 ring-1 ring-rose-400/30"><code id="execution-error-message-GETapi-v1-products">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </div>
        </div>
    </div>
</section>
                                    <section id="products-GETapi-v1-products-download"
         class="scroll-mt-24 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200 dark:bg-slate-900 dark:ring-white/10">
    <div class="grid lg:grid-cols-2">

        
        <div class="min-w-0 p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-orange/10 text-orange ring-orange/30">X-API-Key required</span>
                            </div>
            <h2 class="mt-3 font-heading text-2xl font-semibold tracking-tight text-klever-navy dark:text-white">GET api/v1/products/download</h2>

                            <div class="mt-3 flex items-center gap-2 overflow-x-auto rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200 dark:bg-white/5 dark:ring-white/10">
                    <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-400/10 dark:text-emerald-300">GET</span>
                    <code class="whitespace-nowrap font-mono text-sm font-medium text-slate-800 dark:text-slate-100">/api/v1/products/download</code>
                </div>
            
            
            <form id="form-GETapi-v1-products-download" data-method="GET"
                  data-path="api/v1/products/download"
                  data-authed="1"
                  data-hasfiles="0"
                  data-isarraybody="0"
                  autocomplete="off"
                  onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-products-download', this);"
                  class="mt-6">

                                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" id="btn-tryout-GETapi-v1-products-download" onclick="tryItOut('GETapi-v1-products-download');"
                                class="rounded-lg bg-klever-navy px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue">Try it out ⚡</button>
                        <button type="submit" id="btn-executetryout-GETapi-v1-products-download" hidden
                                data-initial-text="Send Request 💥"
                                data-loading-text="⏱ Sending..."
                                class="rounded-lg bg-orange px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-orange/90 disabled:opacity-60">Send Request 💥</button>
                        <button type="button" id="btn-canceltryout-GETapi-v1-products-download" onclick="cancelTryOut('GETapi-v1-products-download');" hidden
                                class="rounded-lg px-3.5 py-2 text-sm font-semibold text-slate-600 ring-1 ring-slate-300 hover:bg-slate-50 dark:text-slate-300 dark:ring-white/20 dark:hover:bg-white/5">Cancel 🛑</button>
                    </div>
                
                                    <h3 class="mt-7 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Headers</h3>
                    <div class="mt-2 divide-y divide-slate-100 border-y border-slate-100 dark:divide-white/5 dark:border-white/5">
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">X-API-Key</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">{YOUR_API_KEY}</code></p>
        
                                <input type="text"                    name="X-API-Key" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15 auth-value" data-endpoint="GETapi-v1-products-download"
               value=""
                   data-component="header" placeholder="Paste your API key" autocomplete="off" spellcheck="false">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Content-Type</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Content-Type" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products-download"
                   value="application/json"
                   data-component="header" placeholder="Content-Type">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Accept</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Accept" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products-download"
                   value="application/json"
                   data-component="header" placeholder="Accept">
            </div>
                                            </div>
                
                
                
                            </form>

                    </div>

        
        <div id="code-GETapi-v1-products-download" class="min-w-0 space-y-5 bg-klever-dark p-5 sm:p-6 lg:rounded-none">
            <div id="example-requests-GETapi-v1-products-download">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex gap-1 overflow-x-auto rounded-lg bg-black/25 p-1" role="tablist">
                                                    <button type="button" role="tab" data-lang-tab="bash"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">cURL</button>
                                                    <button type="button" role="tab" data-lang-tab="javascript"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">JavaScript</button>
                                                    <button type="button" role="tab" data-lang-tab="php"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">PHP</button>
                                                    <button type="button" role="tab" data-lang-tab="python"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">Python</button>
                                            </div>
                    <button type="button" data-copy="example-requests-GETapi-v1-products-download" class="rounded-md px-2 py-1 text-xs font-medium text-slate-400 hover:bg-white/10 hover:text-white">Copy</button>
                </div>
                                    <div data-lang="bash" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-bash">curl --request GET \
    --get "https://api.hditsolutions.com/api/v1/products/download" \
    --header "X-API-Key: {YOUR_API_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>                    </div>
                                    <div data-lang="javascript" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-javascript">const url = new URL(
    "https://api.hditsolutions.com/api/v1/products/download"
);

const headers = {
    "X-API-Key": "{YOUR_API_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre>                    </div>
                                    <div data-lang="php" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'https://api.hditsolutions.com/api/v1/products/download';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'X-API-Key' =&gt; '{YOUR_API_KEY}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre>                    </div>
                                    <div data-lang="python" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-python">import requests
import json

url = 'https://api.hditsolutions.com/api/v1/products/download'
headers = {
  'X-API-Key': '{YOUR_API_KEY}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers)
response.json()</code></pre>                    </div>
                            </div>

            <div id="example-responses-GETapi-v1-products-download" class="space-y-4">
                                                                </div>

            <div id="execution-results-GETapi-v1-products-download" hidden>
                <p class="text-xs font-medium text-emerald-300">Received response <span id="execution-response-status-GETapi-v1-products-download"></span></p>
                <pre class="mt-2 max-h-[28rem] overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-emerald-400/30"><code id="execution-response-content-GETapi-v1-products-download" data-empty-response-text="<Empty response>"></code></pre>
            </div>
            <div id="execution-error-GETapi-v1-products-download" hidden>
                <p class="text-xs font-medium text-rose-300">Request failed with error</p>
                <pre class="mt-2 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] text-rose-200 ring-1 ring-rose-400/30"><code id="execution-error-message-GETapi-v1-products-download">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </div>
        </div>
    </div>
</section>
                                    <section id="products-GETapi-v1-products--itemCode-"
         class="scroll-mt-24 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200 dark:bg-slate-900 dark:ring-white/10">
    <div class="grid lg:grid-cols-2">

        
        <div class="min-w-0 p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-orange/10 text-orange ring-orange/30">X-API-Key required</span>
                            </div>
            <h2 class="mt-3 font-heading text-2xl font-semibold tracking-tight text-klever-navy dark:text-white">Get one product</h2>

                            <div class="mt-3 flex items-center gap-2 overflow-x-auto rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200 dark:bg-white/5 dark:ring-white/10">
                    <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-400/10 dark:text-emerald-300">GET</span>
                    <code class="whitespace-nowrap font-mono text-sm font-medium text-slate-800 dark:text-slate-100">/api/v1/products/{itemCode}</code>
                </div>
            
                            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-5 text-[15px]"><p>One product exactly as in the product file.</p></div>
            
            <form id="form-GETapi-v1-products--itemCode-" data-method="GET"
                  data-path="api/v1/products/{itemCode}"
                  data-authed="1"
                  data-hasfiles="0"
                  data-isarraybody="0"
                  autocomplete="off"
                  onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-products--itemCode-', this);"
                  class="mt-6">

                                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" id="btn-tryout-GETapi-v1-products--itemCode-" onclick="tryItOut('GETapi-v1-products--itemCode-');"
                                class="rounded-lg bg-klever-navy px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue">Try it out ⚡</button>
                        <button type="submit" id="btn-executetryout-GETapi-v1-products--itemCode-" hidden
                                data-initial-text="Send Request 💥"
                                data-loading-text="⏱ Sending..."
                                class="rounded-lg bg-orange px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-orange/90 disabled:opacity-60">Send Request 💥</button>
                        <button type="button" id="btn-canceltryout-GETapi-v1-products--itemCode-" onclick="cancelTryOut('GETapi-v1-products--itemCode-');" hidden
                                class="rounded-lg px-3.5 py-2 text-sm font-semibold text-slate-600 ring-1 ring-slate-300 hover:bg-slate-50 dark:text-slate-300 dark:ring-white/20 dark:hover:bg-white/5">Cancel 🛑</button>
                    </div>
                
                                    <h3 class="mt-7 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Headers</h3>
                    <div class="mt-2 divide-y divide-slate-100 border-y border-slate-100 dark:divide-white/5 dark:border-white/5">
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">X-API-Key</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">{YOUR_API_KEY}</code></p>
        
                                <input type="text"                    name="X-API-Key" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15 auth-value" data-endpoint="GETapi-v1-products--itemCode-"
               value=""
                   data-component="header" placeholder="Paste your API key" autocomplete="off" spellcheck="false">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Content-Type</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Content-Type" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products--itemCode-"
                   value="application/json"
                   data-component="header" placeholder="Content-Type">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Accept</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Accept" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products--itemCode-"
                   value="application/json"
                   data-component="header" placeholder="Accept">
            </div>
                                            </div>
                
                                    <h3 class="mt-7 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">URL Parameters</h3>
                    <div class="mt-2 divide-y divide-slate-100 border-y border-slate-100 dark:divide-white/5 dark:border-white/5">
                                                    <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">itemCode</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>        <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">/^^</code></p>
        
                                <input type="text"                    name="itemCode" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products--itemCode-"
                   value="/^^"
                   data-component="url" placeholder="itemCode">
            </div>
                                                    <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">item_code</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>        <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>The item code.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">00001</code></p>
        
                                <input type="text"                    name="item_code" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products--itemCode-"
                   value="00001"
                   data-component="url" placeholder="item_code">
            </div>
                                            </div>
                
                
                            </form>

                    </div>

        
        <div id="code-GETapi-v1-products--itemCode-" class="min-w-0 space-y-5 bg-klever-dark p-5 sm:p-6 lg:rounded-none">
            <div id="example-requests-GETapi-v1-products--itemCode-">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex gap-1 overflow-x-auto rounded-lg bg-black/25 p-1" role="tablist">
                                                    <button type="button" role="tab" data-lang-tab="bash"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">cURL</button>
                                                    <button type="button" role="tab" data-lang-tab="javascript"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">JavaScript</button>
                                                    <button type="button" role="tab" data-lang-tab="php"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">PHP</button>
                                                    <button type="button" role="tab" data-lang-tab="python"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">Python</button>
                                            </div>
                    <button type="button" data-copy="example-requests-GETapi-v1-products--itemCode-" class="rounded-md px-2 py-1 text-xs font-medium text-slate-400 hover:bg-white/10 hover:text-white">Copy</button>
                </div>
                                    <div data-lang="bash" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-bash">curl --request GET \
    --get "https://api.hditsolutions.com/api/v1/products//^^" \
    --header "X-API-Key: {YOUR_API_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>                    </div>
                                    <div data-lang="javascript" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-javascript">const url = new URL(
    "https://api.hditsolutions.com/api/v1/products//^^"
);

const headers = {
    "X-API-Key": "{YOUR_API_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre>                    </div>
                                    <div data-lang="php" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'https://api.hditsolutions.com/api/v1/products//^^';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'X-API-Key' =&gt; '{YOUR_API_KEY}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre>                    </div>
                                    <div data-lang="python" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-python">import requests
import json

url = 'https://api.hditsolutions.com/api/v1/products//^^'
headers = {
  'X-API-Key': '{YOUR_API_KEY}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers)
response.json()</code></pre>                    </div>
                            </div>

            <div id="example-responses-GETapi-v1-products--itemCode-" class="space-y-4">
                                                            <div>
                            <p class="flex items-center gap-2 text-xs font-medium text-slate-400">
                                <span class="rounded-md px-1.5 py-0.5 font-mono font-semibold bg-amber-400/15 text-amber-300">404</span>
                                Example response
                            </p>
                                                            <details class="mt-2 text-xs text-slate-400">
                                    <summary class="cursor-pointer select-none hover:text-white">Response headers</summary>
                                    <pre class="mt-2 overflow-x-auto rounded-lg bg-black/30 p-3 font-mono text-slate-300"><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-request-id: 76885e3e-cb01-471d-93a3-4f282ef60924
x-api-version: 1.1.1
x-content-type-options: nosniff
referrer-policy: strict-origin-when-cross-origin
x-frame-options: SAMEORIGIN
permissions-policy: camera=(), microphone=(), geolocation=()
strict-transport-security: max-age=31536000; includeSubDomains
access-control-allow-origin: *
</code></pre>
                                </details>
                                                        <pre class="mt-2 max-h-96 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed ring-1 ring-white/10"> <code class="language-json">{
    &quot;error&quot;: {
        &quot;code&quot;: &quot;NOT_FOUND&quot;,
        &quot;message&quot;: &quot;Unknown endpoint. See /docs.&quot;,
        &quot;request_id&quot;: &quot;76885e3e-cb01-471d-93a3-4f282ef60924&quot;
    }
}</code></pre>
                        </div>
                                                </div>

            <div id="execution-results-GETapi-v1-products--itemCode-" hidden>
                <p class="text-xs font-medium text-emerald-300">Received response <span id="execution-response-status-GETapi-v1-products--itemCode-"></span></p>
                <pre class="mt-2 max-h-[28rem] overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-emerald-400/30"><code id="execution-response-content-GETapi-v1-products--itemCode-" data-empty-response-text="<Empty response>"></code></pre>
            </div>
            <div id="execution-error-GETapi-v1-products--itemCode-" hidden>
                <p class="text-xs font-medium text-rose-300">Request failed with error</p>
                <pre class="mt-2 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] text-rose-200 ring-1 ring-rose-400/30"><code id="execution-error-message-GETapi-v1-products--itemCode-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </div>
        </div>
    </div>
</section>
                                    </div>
    </section>
    <section class="mt-16">
        <h1 id="stock" class="scroll-mt-24 font-heading text-3xl font-bold tracking-tight text-klever-navy dark:text-white">Stock</h1>
                    <div class="{{ \App\Support\DocsStyle::PROSE }} mt-3 text-slate-600 dark:text-slate-400"><p>Stock rows exactly as in the stock JSON file (all keys, original names and values). Includes items that have no product (we send what is in the feed).
Negative quantities are sent as they are.</p></div>
        
        <div class="mt-6 space-y-8">
                                                                <section id="stock-GETapi-v1-stock"
         class="scroll-mt-24 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200 dark:bg-slate-900 dark:ring-white/10">
    <div class="grid lg:grid-cols-2">

        
        <div class="min-w-0 p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-orange/10 text-orange ring-orange/30">X-API-Key required</span>
                            </div>
            <h2 class="mt-3 font-heading text-2xl font-semibold tracking-tight text-klever-navy dark:text-white">List stock rows</h2>

                            <div class="mt-3 flex items-center gap-2 overflow-x-auto rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200 dark:bg-white/5 dark:ring-white/10">
                    <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-400/10 dark:text-emerald-300">GET</span>
                    <code class="whitespace-nowrap font-mono text-sm font-medium text-slate-800 dark:text-slate-100">/api/v1/stock</code>
                </div>
            
            
            <form id="form-GETapi-v1-stock" data-method="GET"
                  data-path="api/v1/stock"
                  data-authed="1"
                  data-hasfiles="0"
                  data-isarraybody="0"
                  autocomplete="off"
                  onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-stock', this);"
                  class="mt-6">

                                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" id="btn-tryout-GETapi-v1-stock" onclick="tryItOut('GETapi-v1-stock');"
                                class="rounded-lg bg-klever-navy px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue">Try it out ⚡</button>
                        <button type="submit" id="btn-executetryout-GETapi-v1-stock" hidden
                                data-initial-text="Send Request 💥"
                                data-loading-text="⏱ Sending..."
                                class="rounded-lg bg-orange px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-orange/90 disabled:opacity-60">Send Request 💥</button>
                        <button type="button" id="btn-canceltryout-GETapi-v1-stock" onclick="cancelTryOut('GETapi-v1-stock');" hidden
                                class="rounded-lg px-3.5 py-2 text-sm font-semibold text-slate-600 ring-1 ring-slate-300 hover:bg-slate-50 dark:text-slate-300 dark:ring-white/20 dark:hover:bg-white/5">Cancel 🛑</button>
                    </div>
                
                                    <h3 class="mt-7 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Headers</h3>
                    <div class="mt-2 divide-y divide-slate-100 border-y border-slate-100 dark:divide-white/5 dark:border-white/5">
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">X-API-Key</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">{YOUR_API_KEY}</code></p>
        
                                <input type="text"                    name="X-API-Key" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15 auth-value" data-endpoint="GETapi-v1-stock"
               value=""
                   data-component="header" placeholder="Paste your API key" autocomplete="off" spellcheck="false">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Content-Type</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Content-Type" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-stock"
                   value="application/json"
                   data-component="header" placeholder="Content-Type">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Accept</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Accept" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-stock"
                   value="application/json"
                   data-component="header" placeholder="Accept">
            </div>
                                            </div>
                
                
                                    <h3 class="mt-7 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Query Parameters</h3>
                    <div class="mt-2 divide-y divide-slate-100 border-y border-slate-100 dark:divide-white/5 dark:border-white/5">
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">filter[item_code]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>One or more item codes.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">00001,00002</code></p>
        
                                <input type="text"                    name="filter[item_code]" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-stock"
                   value="00001,00002"
                   data-component="query" placeholder="filter[item_code]">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">filter[warehouse]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>One or more warehouses (001–007).</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">002</code></p>
        
                                <input type="text"                    name="filter[warehouse]" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-stock"
                   value="002"
                   data-component="query" placeholder="filter[warehouse]">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">filter[quantity][gte]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">number</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Minimum quantity.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">1</code></p>
        
                                <input type="number" step="any"                   name="filter[quantity][gte]" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-stock"
                   value="1"
                   data-component="query" placeholder="filter[quantity][gte]">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">filter[quantity][lte]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">number</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Maximum quantity.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">100</code></p>
        
                                <input type="number" step="any"                   name="filter[quantity][lte]" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-stock"
                   value="100"
                   data-component="query" placeholder="filter[quantity][lte]">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">page</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">integer</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Page number.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">1</code></p>
        
                                <input type="number" step="any"                   name="page" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-stock"
                   value="1"
                   data-component="query" placeholder="page">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">per_page</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">integer</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Rows per page, max 500.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">100</code></p>
        
                                <input type="number" step="any"                   name="per_page" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-stock"
                   value="100"
                   data-component="query" placeholder="per_page">
            </div>
                                            </div>
                
                            </form>

                    </div>

        
        <div id="code-GETapi-v1-stock" class="min-w-0 space-y-5 bg-klever-dark p-5 sm:p-6 lg:rounded-none">
            <div id="example-requests-GETapi-v1-stock">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex gap-1 overflow-x-auto rounded-lg bg-black/25 p-1" role="tablist">
                                                    <button type="button" role="tab" data-lang-tab="bash"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">cURL</button>
                                                    <button type="button" role="tab" data-lang-tab="javascript"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">JavaScript</button>
                                                    <button type="button" role="tab" data-lang-tab="php"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">PHP</button>
                                                    <button type="button" role="tab" data-lang-tab="python"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">Python</button>
                                            </div>
                    <button type="button" data-copy="example-requests-GETapi-v1-stock" class="rounded-md px-2 py-1 text-xs font-medium text-slate-400 hover:bg-white/10 hover:text-white">Copy</button>
                </div>
                                    <div data-lang="bash" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-bash">curl --request GET \
    --get "https://api.hditsolutions.com/api/v1/stock?filter%5Bitem_code%5D=00001%2C00002&amp;filter%5Bwarehouse%5D=002&amp;filter%5Bquantity%5D%5Bgte%5D=1&amp;filter%5Bquantity%5D%5Blte%5D=100&amp;page=1&amp;per_page=100" \
    --header "X-API-Key: {YOUR_API_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>                    </div>
                                    <div data-lang="javascript" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-javascript">const url = new URL(
    "https://api.hditsolutions.com/api/v1/stock"
);

const params = {
    "filter[item_code]": "00001,00002",
    "filter[warehouse]": "002",
    "filter[quantity][gte]": "1",
    "filter[quantity][lte]": "100",
    "page": "1",
    "per_page": "100",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "X-API-Key": "{YOUR_API_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre>                    </div>
                                    <div data-lang="php" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'https://api.hditsolutions.com/api/v1/stock';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'X-API-Key' =&gt; '{YOUR_API_KEY}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
        'query' =&gt; [
            'filter[item_code]' =&gt; '00001,00002',
            'filter[warehouse]' =&gt; '002',
            'filter[quantity][gte]' =&gt; '1',
            'filter[quantity][lte]' =&gt; '100',
            'page' =&gt; '1',
            'per_page' =&gt; '100',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre>                    </div>
                                    <div data-lang="python" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-python">import requests
import json

url = 'https://api.hditsolutions.com/api/v1/stock'
params = {
  'filter[item_code]': '00001,00002',
  'filter[warehouse]': '002',
  'filter[quantity][gte]': '1',
  'filter[quantity][lte]': '100',
  'page': '1',
  'per_page': '100',
}
headers = {
  'X-API-Key': '{YOUR_API_KEY}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers, params=params)
response.json()</code></pre>                    </div>
                            </div>

            <div id="example-responses-GETapi-v1-stock" class="space-y-4">
                                                            <div>
                            <p class="flex items-center gap-2 text-xs font-medium text-slate-400">
                                <span class="rounded-md px-1.5 py-0.5 font-mono font-semibold bg-emerald-400/15 text-emerald-300">200</span>
                                Example response
                            </p>
                                                            <details class="mt-2 text-xs text-slate-400">
                                    <summary class="cursor-pointer select-none hover:text-white">Response headers</summary>
                                    <pre class="mt-2 overflow-x-auto rounded-lg bg-black/30 p-3 font-mono text-slate-300"><code class="language-http">cache-control: must-revalidate, private
content-type: application/json
x-request-id: 8865d707-a260-46f9-a29c-821648537cac
x-api-version: 1.1.1
x-content-type-options: nosniff
referrer-policy: strict-origin-when-cross-origin
x-frame-options: SAMEORIGIN
permissions-policy: camera=(), microphone=(), geolocation=()
strict-transport-security: max-age=31536000; includeSubDomains
access-control-allow-origin: *
</code></pre>
                                </details>
                                                        <pre class="mt-2 max-h-96 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed ring-1 ring-white/10"> <code class="language-json">{
    &quot;data&quot;: [
        {
            &quot;ITCODE&quot;: &quot;10063&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 805.019,
            &quot;OPSTK&quot;: 20,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13716&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 820,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 4,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13409&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 435,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12452&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 251.41,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 4,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12541&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 87.792,
            &quot;OPSTK&quot;: 5,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12686&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 380,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12665&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 600,
            &quot;OPSTK&quot;: 2,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13050&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 531.8269,
            &quot;OPSTK&quot;: 13,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;1752&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 642.255,
            &quot;OPSTK&quot;: 2,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;9640&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 191.96,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 1,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12349&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 140.2077,
            &quot;OPSTK&quot;: 31,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;5019&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 406.3633,
            &quot;OPSTK&quot;: 12,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13374&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;005&quot;,
            &quot;OPRATE&quot;: 256.76,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;1533&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;005&quot;,
            &quot;OPRATE&quot;: 117.07,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13385&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 1050,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12429&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 60.81,
            &quot;OPSTK&quot;: 2,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13417&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 579.0913,
            &quot;OPSTK&quot;: 40,
            &quot;STOCK&quot;: 8,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12521&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 392.3417,
            &quot;OPSTK&quot;: 12,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;10553&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 128.59,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13309&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 864.705,
            &quot;OPSTK&quot;: 2,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13537&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 912.765,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;4834&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 869.26,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12923&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 231.0142,
            &quot;OPSTK&quot;: 26,
            &quot;STOCK&quot;: 1,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12569&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 325.7325,
            &quot;OPSTK&quot;: 8,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12566&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 251.6687,
            &quot;OPSTK&quot;: 38,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12983&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 398.18,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12790&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 100.745,
            &quot;OPSTK&quot;: 8,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13688&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 175,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13591&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 296.88,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 2,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13819&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 440,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;3042&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 670,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;11288&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;002&quot;,
            &quot;OPRATE&quot;: 235,
            &quot;OPSTK&quot;: 2,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;1211&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 200,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13386&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 880,
            &quot;OPSTK&quot;: 2,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12242&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 175.3238,
            &quot;OPSTK&quot;: 8,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;5030&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;002&quot;,
            &quot;OPRATE&quot;: 175.81,
            &quot;OPSTK&quot;: 2,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13012&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 260,
            &quot;OPSTK&quot;: 11,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12412&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 142.535,
            &quot;OPSTK&quot;: 2,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12792&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;007&quot;,
            &quot;OPRATE&quot;: 126.1932,
            &quot;OPSTK&quot;: 28,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12626&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;002&quot;,
            &quot;OPRATE&quot;: 376.19,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12943&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 860,
            &quot;OPSTK&quot;: 6,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;1426&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 1405,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13347&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;002&quot;,
            &quot;OPRATE&quot;: 142.305,
            &quot;OPSTK&quot;: 2,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;5008&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;005&quot;,
            &quot;OPRATE&quot;: 50,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13598&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 196.36,
            &quot;OPSTK&quot;: 12,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12791&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;005&quot;,
            &quot;OPRATE&quot;: 102.04,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;10073&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 116.13,
            &quot;OPSTK&quot;: 2,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;10337&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 120,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;1771&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 313.1238,
            &quot;OPSTK&quot;: 8,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;11614&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 319.49,
            &quot;OPSTK&quot;: 6,
            &quot;STOCK&quot;: 1,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13125&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 537.47,
            &quot;OPSTK&quot;: 2,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;1139&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 256.298,
            &quot;OPSTK&quot;: 20,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;4064&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;003&quot;,
            &quot;OPRATE&quot;: 131.75,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 1,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12595&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 292.263,
            &quot;OPSTK&quot;: 10,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12973&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;002&quot;,
            &quot;OPRATE&quot;: 270,
            &quot;OPSTK&quot;: 6,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13216&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 515.625,
            &quot;OPSTK&quot;: 8,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;1738&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 160.15,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12956&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 855.792,
            &quot;OPSTK&quot;: 5,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13206&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 390,
            &quot;OPSTK&quot;: 8,
            &quot;STOCK&quot;: 8,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12683&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;002&quot;,
            &quot;OPRATE&quot;: 313.75,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;4445&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;003&quot;,
            &quot;OPRATE&quot;: 214.63,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 1,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13515&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 340,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13725&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 190,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13240&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 435,
            &quot;OPSTK&quot;: 26,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12279&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;005&quot;,
            &quot;OPRATE&quot;: 174.96,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;1516&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 155.92,
            &quot;OPSTK&quot;: 39,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12721&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;002&quot;,
            &quot;OPRATE&quot;: 297.33,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;9882&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 192.63,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12286&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 332.3624,
            &quot;OPSTK&quot;: 90,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;10367&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 86.21,
            &quot;OPSTK&quot;: 6,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;11482&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 404.4,
            &quot;OPSTK&quot;: 23,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13142&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 1175.6917,
            &quot;OPSTK&quot;: 6,
            &quot;STOCK&quot;: 4,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12964&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 909.7245,
            &quot;OPSTK&quot;: 11,
            &quot;STOCK&quot;: 6,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13440&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 513.95,
            &quot;OPSTK&quot;: 9,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12230&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 157.765,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12691&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 275,
            &quot;OPSTK&quot;: 2,
            &quot;STOCK&quot;: 2,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12266&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 181.515,
            &quot;OPSTK&quot;: 6,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;10176&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 661.0875,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13228&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 390,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12679&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 247.267,
            &quot;OPSTK&quot;: 10,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;1371&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 215,
            &quot;OPSTK&quot;: 2,
            &quot;STOCK&quot;: 2,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13618&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 196.36,
            &quot;OPSTK&quot;: 8,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;11528&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 464.0217,
            &quot;OPSTK&quot;: 12,
            &quot;STOCK&quot;: 20,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;1248&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 200,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 1,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12024&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 573.4952,
            &quot;OPSTK&quot;: 23,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13711&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 315,
            &quot;OPSTK&quot;: 12,
            &quot;STOCK&quot;: 6,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;11224&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 1181.25,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;1379&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;002&quot;,
            &quot;OPRATE&quot;: 201.58,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;10298&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;002&quot;,
            &quot;OPRATE&quot;: 128.4675,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12294&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;005&quot;,
            &quot;OPRATE&quot;: 263.89,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12826&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 127.8783,
            &quot;OPSTK&quot;: 12,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12374&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 63.5163,
            &quot;OPSTK&quot;: 8,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13026&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 440,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 1,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12017&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 1100,
            &quot;OPSTK&quot;: 14,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13183&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 536.3325,
            &quot;OPSTK&quot;: 8,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12996&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;002&quot;,
            &quot;OPRATE&quot;: 400.8233,
            &quot;OPSTK&quot;: 3,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13559&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 728.53,
            &quot;OPSTK&quot;: 2,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13653&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;003&quot;,
            &quot;OPRATE&quot;: 360.62,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12992&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 288.39,
            &quot;OPSTK&quot;: 6,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;11838&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 80.53,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        }
    ],
    &quot;meta&quot;: {
        &quot;page&quot;: 1,
        &quot;per_page&quot;: 100,
        &quot;total&quot;: 9467,
        &quot;last_page&quot;: 95,
        &quot;feed_updated_at&quot;: &quot;2026-11-27T14:15:02+04:00&quot;
    },
    &quot;links&quot;: {
        &quot;first&quot;: &quot;https://api.hditsolutions.com/api/v1/stock?filter%5Bitem_code%5D=00001%2C00002&amp;filter%5Bwarehouse%5D=002&amp;filter%5Bquantity%5D%5Bgte%5D=1&amp;filter%5Bquantity%5D%5Blte%5D=100&amp;page=1&amp;per_page=100&quot;,
        &quot;last&quot;: &quot;https://api.hditsolutions.com/api/v1/stock?filter%5Bitem_code%5D=00001%2C00002&amp;filter%5Bwarehouse%5D=002&amp;filter%5Bquantity%5D%5Bgte%5D=1&amp;filter%5Bquantity%5D%5Blte%5D=100&amp;page=95&amp;per_page=100&quot;,
        &quot;prev&quot;: null,
        &quot;next&quot;: &quot;https://api.hditsolutions.com/api/v1/stock?filter%5Bitem_code%5D=00001%2C00002&amp;filter%5Bwarehouse%5D=002&amp;filter%5Bquantity%5D%5Bgte%5D=1&amp;filter%5Bquantity%5D%5Blte%5D=100&amp;page=2&amp;per_page=100&quot;
    }
}</code></pre>
                        </div>
                                                </div>

            <div id="execution-results-GETapi-v1-stock" hidden>
                <p class="text-xs font-medium text-emerald-300">Received response <span id="execution-response-status-GETapi-v1-stock"></span></p>
                <pre class="mt-2 max-h-[28rem] overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-emerald-400/30"><code id="execution-response-content-GETapi-v1-stock" data-empty-response-text="<Empty response>"></code></pre>
            </div>
            <div id="execution-error-GETapi-v1-stock" hidden>
                <p class="text-xs font-medium text-rose-300">Request failed with error</p>
                <pre class="mt-2 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] text-rose-200 ring-1 ring-rose-400/30"><code id="execution-error-message-GETapi-v1-stock">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </div>
        </div>
    </div>
</section>
                                    <section id="stock-GETapi-v1-stock--itemCode-"
         class="scroll-mt-24 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200 dark:bg-slate-900 dark:ring-white/10">
    <div class="grid lg:grid-cols-2">

        
        <div class="min-w-0 p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-orange/10 text-orange ring-orange/30">X-API-Key required</span>
                            </div>
            <h2 class="mt-3 font-heading text-2xl font-semibold tracking-tight text-klever-navy dark:text-white">Stock for one item</h2>

                            <div class="mt-3 flex items-center gap-2 overflow-x-auto rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200 dark:bg-white/5 dark:ring-white/10">
                    <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-400/10 dark:text-emerald-300">GET</span>
                    <code class="whitespace-nowrap font-mono text-sm font-medium text-slate-800 dark:text-slate-100">/api/v1/stock/{itemCode}</code>
                </div>
            
            
            <form id="form-GETapi-v1-stock--itemCode-" data-method="GET"
                  data-path="api/v1/stock/{itemCode}"
                  data-authed="1"
                  data-hasfiles="0"
                  data-isarraybody="0"
                  autocomplete="off"
                  onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-stock--itemCode-', this);"
                  class="mt-6">

                                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" id="btn-tryout-GETapi-v1-stock--itemCode-" onclick="tryItOut('GETapi-v1-stock--itemCode-');"
                                class="rounded-lg bg-klever-navy px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue">Try it out ⚡</button>
                        <button type="submit" id="btn-executetryout-GETapi-v1-stock--itemCode-" hidden
                                data-initial-text="Send Request 💥"
                                data-loading-text="⏱ Sending..."
                                class="rounded-lg bg-orange px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-orange/90 disabled:opacity-60">Send Request 💥</button>
                        <button type="button" id="btn-canceltryout-GETapi-v1-stock--itemCode-" onclick="cancelTryOut('GETapi-v1-stock--itemCode-');" hidden
                                class="rounded-lg px-3.5 py-2 text-sm font-semibold text-slate-600 ring-1 ring-slate-300 hover:bg-slate-50 dark:text-slate-300 dark:ring-white/20 dark:hover:bg-white/5">Cancel 🛑</button>
                    </div>
                
                                    <h3 class="mt-7 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Headers</h3>
                    <div class="mt-2 divide-y divide-slate-100 border-y border-slate-100 dark:divide-white/5 dark:border-white/5">
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">X-API-Key</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">{YOUR_API_KEY}</code></p>
        
                                <input type="text"                    name="X-API-Key" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15 auth-value" data-endpoint="GETapi-v1-stock--itemCode-"
               value=""
                   data-component="header" placeholder="Paste your API key" autocomplete="off" spellcheck="false">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Content-Type</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Content-Type" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-stock--itemCode-"
                   value="application/json"
                   data-component="header" placeholder="Content-Type">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Accept</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Accept" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-stock--itemCode-"
                   value="application/json"
                   data-component="header" placeholder="Accept">
            </div>
                                            </div>
                
                                    <h3 class="mt-7 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">URL Parameters</h3>
                    <div class="mt-2 divide-y divide-slate-100 border-y border-slate-100 dark:divide-white/5 dark:border-white/5">
                                                    <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">itemCode</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>        <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">/^^</code></p>
        
                                <input type="text"                    name="itemCode" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-stock--itemCode-"
                   value="/^^"
                   data-component="url" placeholder="itemCode">
            </div>
                                                    <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">item_code</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>        <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>The item code.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">00001</code></p>
        
                                <input type="text"                    name="item_code" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-stock--itemCode-"
                   value="00001"
                   data-component="url" placeholder="item_code">
            </div>
                                            </div>
                
                
                            </form>

                    </div>

        
        <div id="code-GETapi-v1-stock--itemCode-" class="min-w-0 space-y-5 bg-klever-dark p-5 sm:p-6 lg:rounded-none">
            <div id="example-requests-GETapi-v1-stock--itemCode-">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex gap-1 overflow-x-auto rounded-lg bg-black/25 p-1" role="tablist">
                                                    <button type="button" role="tab" data-lang-tab="bash"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">cURL</button>
                                                    <button type="button" role="tab" data-lang-tab="javascript"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">JavaScript</button>
                                                    <button type="button" role="tab" data-lang-tab="php"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">PHP</button>
                                                    <button type="button" role="tab" data-lang-tab="python"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">Python</button>
                                            </div>
                    <button type="button" data-copy="example-requests-GETapi-v1-stock--itemCode-" class="rounded-md px-2 py-1 text-xs font-medium text-slate-400 hover:bg-white/10 hover:text-white">Copy</button>
                </div>
                                    <div data-lang="bash" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-bash">curl --request GET \
    --get "https://api.hditsolutions.com/api/v1/stock//^^" \
    --header "X-API-Key: {YOUR_API_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>                    </div>
                                    <div data-lang="javascript" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-javascript">const url = new URL(
    "https://api.hditsolutions.com/api/v1/stock//^^"
);

const headers = {
    "X-API-Key": "{YOUR_API_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre>                    </div>
                                    <div data-lang="php" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'https://api.hditsolutions.com/api/v1/stock//^^';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'X-API-Key' =&gt; '{YOUR_API_KEY}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre>                    </div>
                                    <div data-lang="python" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-python">import requests
import json

url = 'https://api.hditsolutions.com/api/v1/stock//^^'
headers = {
  'X-API-Key': '{YOUR_API_KEY}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers)
response.json()</code></pre>                    </div>
                            </div>

            <div id="example-responses-GETapi-v1-stock--itemCode-" class="space-y-4">
                                                            <div>
                            <p class="flex items-center gap-2 text-xs font-medium text-slate-400">
                                <span class="rounded-md px-1.5 py-0.5 font-mono font-semibold bg-amber-400/15 text-amber-300">404</span>
                                Example response
                            </p>
                                                            <details class="mt-2 text-xs text-slate-400">
                                    <summary class="cursor-pointer select-none hover:text-white">Response headers</summary>
                                    <pre class="mt-2 overflow-x-auto rounded-lg bg-black/30 p-3 font-mono text-slate-300"><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-request-id: 9fa81f02-af6c-4125-80a3-bccc639d30c3
x-api-version: 1.1.1
x-content-type-options: nosniff
referrer-policy: strict-origin-when-cross-origin
x-frame-options: SAMEORIGIN
permissions-policy: camera=(), microphone=(), geolocation=()
strict-transport-security: max-age=31536000; includeSubDomains
access-control-allow-origin: *
</code></pre>
                                </details>
                                                        <pre class="mt-2 max-h-96 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed ring-1 ring-white/10"> <code class="language-json">{
    &quot;error&quot;: {
        &quot;code&quot;: &quot;NOT_FOUND&quot;,
        &quot;message&quot;: &quot;Unknown endpoint. See /docs.&quot;,
        &quot;request_id&quot;: &quot;9fa81f02-af6c-4125-80a3-bccc639d30c3&quot;
    }
}</code></pre>
                        </div>
                                                </div>

            <div id="execution-results-GETapi-v1-stock--itemCode-" hidden>
                <p class="text-xs font-medium text-emerald-300">Received response <span id="execution-response-status-GETapi-v1-stock--itemCode-"></span></p>
                <pre class="mt-2 max-h-[28rem] overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-emerald-400/30"><code id="execution-response-content-GETapi-v1-stock--itemCode-" data-empty-response-text="<Empty response>"></code></pre>
            </div>
            <div id="execution-error-GETapi-v1-stock--itemCode-" hidden>
                <p class="text-xs font-medium text-rose-300">Request failed with error</p>
                <pre class="mt-2 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] text-rose-200 ring-1 ring-rose-400/30"><code id="execution-error-message-GETapi-v1-stock--itemCode-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </div>
        </div>
    </div>
</section>
                                    </div>
    </section>
    <section class="mt-16">
        <h1 id="filters" class="scroll-mt-24 font-heading text-3xl font-bold tracking-tight text-klever-navy dark:text-white">Filters</h1>
        
        <div class="mt-6 space-y-8">
                                                                <section id="filters-GETapi-v1-filters"
         class="scroll-mt-24 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200 dark:bg-slate-900 dark:ring-white/10">
    <div class="grid lg:grid-cols-2">

        
        <div class="min-w-0 p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-orange/10 text-orange ring-orange/30">X-API-Key required</span>
                            </div>
            <h2 class="mt-3 font-heading text-2xl font-semibold tracking-tight text-klever-navy dark:text-white">List filter options</h2>

                            <div class="mt-3 flex items-center gap-2 overflow-x-auto rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200 dark:bg-white/5 dark:ring-white/10">
                    <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-400/10 dark:text-emerald-300">GET</span>
                    <code class="whitespace-nowrap font-mono text-sm font-medium text-slate-800 dark:text-slate-100">/api/v1/filters</code>
                </div>
            
                            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-5 text-[15px]"><p><strong>Lists the available options; it does not filter products.</strong> Distinct values with counts for brand codes,
origin, sizes, offer and warehouse, plus min/max for number fields, for your dropdowns or a tyre finder.
Do the actual filtering on <code>GET /products</code>.</p></div>
            
            <form id="form-GETapi-v1-filters" data-method="GET"
                  data-path="api/v1/filters"
                  data-authed="1"
                  data-hasfiles="0"
                  data-isarraybody="0"
                  autocomplete="off"
                  onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-filters', this);"
                  class="mt-6">

                                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" id="btn-tryout-GETapi-v1-filters" onclick="tryItOut('GETapi-v1-filters');"
                                class="rounded-lg bg-klever-navy px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue">Try it out ⚡</button>
                        <button type="submit" id="btn-executetryout-GETapi-v1-filters" hidden
                                data-initial-text="Send Request 💥"
                                data-loading-text="⏱ Sending..."
                                class="rounded-lg bg-orange px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-orange/90 disabled:opacity-60">Send Request 💥</button>
                        <button type="button" id="btn-canceltryout-GETapi-v1-filters" onclick="cancelTryOut('GETapi-v1-filters');" hidden
                                class="rounded-lg px-3.5 py-2 text-sm font-semibold text-slate-600 ring-1 ring-slate-300 hover:bg-slate-50 dark:text-slate-300 dark:ring-white/20 dark:hover:bg-white/5">Cancel 🛑</button>
                    </div>
                
                                    <h3 class="mt-7 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Headers</h3>
                    <div class="mt-2 divide-y divide-slate-100 border-y border-slate-100 dark:divide-white/5 dark:border-white/5">
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">X-API-Key</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">{YOUR_API_KEY}</code></p>
        
                                <input type="text"                    name="X-API-Key" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15 auth-value" data-endpoint="GETapi-v1-filters"
               value=""
                   data-component="header" placeholder="Paste your API key" autocomplete="off" spellcheck="false">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Content-Type</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Content-Type" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-filters"
                   value="application/json"
                   data-component="header" placeholder="Content-Type">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Accept</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Accept" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-filters"
                   value="application/json"
                   data-component="header" placeholder="Accept">
            </div>
                                            </div>
                
                
                
                            </form>

                    </div>

        
        <div id="code-GETapi-v1-filters" class="min-w-0 space-y-5 bg-klever-dark p-5 sm:p-6 lg:rounded-none">
            <div id="example-requests-GETapi-v1-filters">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex gap-1 overflow-x-auto rounded-lg bg-black/25 p-1" role="tablist">
                                                    <button type="button" role="tab" data-lang-tab="bash"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">cURL</button>
                                                    <button type="button" role="tab" data-lang-tab="javascript"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">JavaScript</button>
                                                    <button type="button" role="tab" data-lang-tab="php"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">PHP</button>
                                                    <button type="button" role="tab" data-lang-tab="python"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">Python</button>
                                            </div>
                    <button type="button" data-copy="example-requests-GETapi-v1-filters" class="rounded-md px-2 py-1 text-xs font-medium text-slate-400 hover:bg-white/10 hover:text-white">Copy</button>
                </div>
                                    <div data-lang="bash" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-bash">curl --request GET \
    --get "https://api.hditsolutions.com/api/v1/filters" \
    --header "X-API-Key: {YOUR_API_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>                    </div>
                                    <div data-lang="javascript" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-javascript">const url = new URL(
    "https://api.hditsolutions.com/api/v1/filters"
);

const headers = {
    "X-API-Key": "{YOUR_API_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre>                    </div>
                                    <div data-lang="php" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'https://api.hditsolutions.com/api/v1/filters';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'X-API-Key' =&gt; '{YOUR_API_KEY}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre>                    </div>
                                    <div data-lang="python" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-python">import requests
import json

url = 'https://api.hditsolutions.com/api/v1/filters'
headers = {
  'X-API-Key': '{YOUR_API_KEY}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers)
response.json()</code></pre>                    </div>
                            </div>

            <div id="example-responses-GETapi-v1-filters" class="space-y-4">
                                                            <div>
                            <p class="flex items-center gap-2 text-xs font-medium text-slate-400">
                                <span class="rounded-md px-1.5 py-0.5 font-mono font-semibold bg-emerald-400/15 text-emerald-300">200</span>
                                Example response
                            </p>
                                                            <details class="mt-2 text-xs text-slate-400">
                                    <summary class="cursor-pointer select-none hover:text-white">Response headers</summary>
                                    <pre class="mt-2 overflow-x-auto rounded-lg bg-black/30 p-3 font-mono text-slate-300"><code class="language-http">cache-control: must-revalidate, private
content-type: application/json
x-request-id: cc6dbc7e-8c6d-4f0b-875f-3811df48bf7f
x-api-version: 1.1.1
x-content-type-options: nosniff
referrer-policy: strict-origin-when-cross-origin
x-frame-options: SAMEORIGIN
permissions-policy: camera=(), microphone=(), geolocation=()
strict-transport-security: max-age=31536000; includeSubDomains
access-control-allow-origin: *
</code></pre>
                                </details>
                                                        <pre class="mt-2 max-h-96 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed ring-1 ring-white/10"> <code class="language-json">{
    &quot;data&quot;: {
        &quot;options&quot;: {
            &quot;category&quot;: [
                {
                    &quot;value&quot;: &quot;14&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;16.928&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;17.5-25&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;20.5-25&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;23.525&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;40B19L&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;40B19R&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;50B24L&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;55D23&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;1015&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1101&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1234&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1322.5&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1453&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1692&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1900&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;3110.515&quot;,
                    &quot;count&quot;: 15
                },
                {
                    &quot;value&quot;: &quot;3211.515&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;3312.515&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;3312.517&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;3312.518&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;3312.520&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;3312.522&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;3512.515&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;3512.517&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;3512.518&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;3512.520&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;3512.522&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;3712.517&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;4826&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;5024&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;8026&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;10531&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;11225&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;15512&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;15513&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;16513&quot;,
                    &quot;count&quot;: 12
                },
                {
                    &quot;value&quot;: &quot;16514&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;17514&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;17525&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;18514&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;19514&quot;,
                    &quot;count&quot;: 17
                },
                {
                    &quot;value&quot;: &quot;19515&quot;,
                    &quot;count&quot;: 34
                },
                {
                    &quot;value&quot;: &quot;19516&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;20516&quot;,
                    &quot;count&quot;: 14
                },
                {
                    &quot;value&quot;: &quot;20525&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;21515&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;35300&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;45360&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;50012&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;52410&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;54450&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;55013&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;55450&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;55530&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;55559&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;56068&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;56618&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;57029&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;57258&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;57412&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;58827&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;60038&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;60044&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;60480&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;62580&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;65016&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;70016&quot;,
                    &quot;count&quot;: 12
                },
                {
                    &quot;value&quot;: &quot;70570&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;70620&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;72650&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;72720&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;75016&quot;,
                    &quot;count&quot;: 24
                },
                {
                    &quot;value&quot;: &quot;80780&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;82015&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;82516&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;82520&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;85830&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;90015&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;90016&quot;,
                    &quot;count&quot;: 16
                },
                {
                    &quot;value&quot;: &quot;90017&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;90018&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;90020&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;90800&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;95861&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;120024&quot;,
                    &quot;count&quot;: 12
                },
                {
                    &quot;value&quot;: &quot;120700&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;140024&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;150950&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;160025&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;356533&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;1209016&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1556513&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1655015&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1656014&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;1656513&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;1656514&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;1657013&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1657014&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;1755015&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;1755515&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1756013&quot;,
                    &quot;count&quot;: 12
                },
                {
                    &quot;value&quot;: &quot;1756014&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1756015&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;1756514&quot;,
                    &quot;count&quot;: 28
                },
                {
                    &quot;value&quot;: &quot;1756515&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;1757013&quot;,
                    &quot;count&quot;: 16
                },
                {
                    &quot;value&quot;: &quot;1757014&quot;,
                    &quot;count&quot;: 32
                },
                {
                    &quot;value&quot;: &quot;1855514&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1855515&quot;,
                    &quot;count&quot;: 15
                },
                {
                    &quot;value&quot;: &quot;1855516&quot;,
                    &quot;count&quot;: 16
                },
                {
                    &quot;value&quot;: &quot;1856014&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;1856015&quot;,
                    &quot;count&quot;: 17
                },
                {
                    &quot;value&quot;: &quot;1856016&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1856514&quot;,
                    &quot;count&quot;: 28
                },
                {
                    &quot;value&quot;: &quot;1856515&quot;,
                    &quot;count&quot;: 49
                },
                {
                    &quot;value&quot;: &quot;1857013&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;1857014&quot;,
                    &quot;count&quot;: 20
                },
                {
                    &quot;value&quot;: &quot;1954516&quot;,
                    &quot;count&quot;: 8
                },
                {
                    &quot;value&quot;: &quot;1954517&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;1955015&quot;,
                    &quot;count&quot;: 13
                },
                {
                    &quot;value&quot;: &quot;1955016&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;1955515&quot;,
                    &quot;count&quot;: 11
                },
                {
                    &quot;value&quot;: &quot;1955516&quot;,
                    &quot;count&quot;: 22
                },
                {
                    &quot;value&quot;: &quot;1956014&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;1956015&quot;,
                    &quot;count&quot;: 20
                },
                {
                    &quot;value&quot;: &quot;1956016&quot;,
                    &quot;count&quot;: 20
                },
                {
                    &quot;value&quot;: &quot;1956017&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1956515&quot;,
                    &quot;count&quot;: 47
                },
                {
                    &quot;value&quot;: &quot;1956516&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1957014&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;1957015&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1957516&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;1958015&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;1958516&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2054017&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;2054018&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;2054516&quot;,
                    &quot;count&quot;: 8
                },
                {
                    &quot;value&quot;: &quot;2054517&quot;,
                    &quot;count&quot;: 33
                },
                {
                    &quot;value&quot;: &quot;2055015&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;2055016&quot;,
                    &quot;count&quot;: 14
                },
                {
                    &quot;value&quot;: &quot;2055017&quot;,
                    &quot;count&quot;: 25
                },
                {
                    &quot;value&quot;: &quot;2055516&quot;,
                    &quot;count&quot;: 60
                },
                {
                    &quot;value&quot;: &quot;2055517&quot;,
                    &quot;count&quot;: 22
                },
                {
                    &quot;value&quot;: &quot;2056014&quot;,
                    &quot;count&quot;: 13
                },
                {
                    &quot;value&quot;: &quot;2056015&quot;,
                    &quot;count&quot;: 20
                },
                {
                    &quot;value&quot;: &quot;2056016&quot;,
                    &quot;count&quot;: 37
                },
                {
                    &quot;value&quot;: &quot;2056017&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2056515&quot;,
                    &quot;count&quot;: 29
                },
                {
                    &quot;value&quot;: &quot;2056516&quot;,
                    &quot;count&quot;: 39
                },
                {
                    &quot;value&quot;: &quot;2057014&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;2057015&quot;,
                    &quot;count&quot;: 16
                },
                {
                    &quot;value&quot;: &quot;2057016&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2057514&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;2057515&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2057516&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2058016&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2058516&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2153518&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;2154017&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2154018&quot;,
                    &quot;count&quot;: 11
                },
                {
                    &quot;value&quot;: &quot;2154516&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2154517&quot;,
                    &quot;count&quot;: 35
                },
                {
                    &quot;value&quot;: &quot;2154518&quot;,
                    &quot;count&quot;: 19
                },
                {
                    &quot;value&quot;: &quot;2154520&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;2155017&quot;,
                    &quot;count&quot;: 35
                },
                {
                    &quot;value&quot;: &quot;2155018&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;2155516&quot;,
                    &quot;count&quot;: 28
                },
                {
                    &quot;value&quot;: &quot;2155517&quot;,
                    &quot;count&quot;: 58
                },
                {
                    &quot;value&quot;: &quot;2155518&quot;,
                    &quot;count&quot;: 24
                },
                {
                    &quot;value&quot;: &quot;2156015&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2156016&quot;,
                    &quot;count&quot;: 42
                },
                {
                    &quot;value&quot;: &quot;2156017&quot;,
                    &quot;count&quot;: 49
                },
                {
                    &quot;value&quot;: &quot;2156515&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;2156516&quot;,
                    &quot;count&quot;: 44
                },
                {
                    &quot;value&quot;: &quot;2156517&quot;,
                    &quot;count&quot;: 18
                },
                {
                    &quot;value&quot;: &quot;2157014&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;2157015&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;2157016&quot;,
                    &quot;count&quot;: 48
                },
                {
                    &quot;value&quot;: &quot;2157515&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;2157516&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;2158015&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2253518&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2253519&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;2253520&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2254018&quot;,
                    &quot;count&quot;: 84
                },
                {
                    &quot;value&quot;: &quot;2254019&quot;,
                    &quot;count&quot;: 50
                },
                {
                    &quot;value&quot;: &quot;2254020&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2254517&quot;,
                    &quot;count&quot;: 59
                },
                {
                    &quot;value&quot;: &quot;2254518&quot;,
                    &quot;count&quot;: 73
                },
                {
                    &quot;value&quot;: &quot;2254519&quot;,
                    &quot;count&quot;: 31
                },
                {
                    &quot;value&quot;: &quot;2254521&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2255016&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2255017&quot;,
                    &quot;count&quot;: 41
                },
                {
                    &quot;value&quot;: &quot;2255018&quot;,
                    &quot;count&quot;: 39
                },
                {
                    &quot;value&quot;: &quot;2255019&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2255516&quot;,
                    &quot;count&quot;: 19
                },
                {
                    &quot;value&quot;: &quot;2255517&quot;,
                    &quot;count&quot;: 62
                },
                {
                    &quot;value&quot;: &quot;2255518&quot;,
                    &quot;count&quot;: 48
                },
                {
                    &quot;value&quot;: &quot;2255519&quot;,
                    &quot;count&quot;: 25
                },
                {
                    &quot;value&quot;: &quot;2256016&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;2256017&quot;,
                    &quot;count&quot;: 49
                },
                {
                    &quot;value&quot;: &quot;2256018&quot;,
                    &quot;count&quot;: 37
                },
                {
                    &quot;value&quot;: &quot;2256516&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2256517&quot;,
                    &quot;count&quot;: 68
                },
                {
                    &quot;value&quot;: &quot;2256518&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2257015&quot;,
                    &quot;count&quot;: 11
                },
                {
                    &quot;value&quot;: &quot;2257016&quot;,
                    &quot;count&quot;: 21
                },
                {
                    &quot;value&quot;: &quot;2257017&quot;,
                    &quot;count&quot;: 11
                },
                {
                    &quot;value&quot;: &quot;2257515&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;2257516&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;2259516&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;2353519&quot;,
                    &quot;count&quot;: 50
                },
                {
                    &quot;value&quot;: &quot;2353520&quot;,
                    &quot;count&quot;: 23
                },
                {
                    &quot;value&quot;: &quot;2354018&quot;,
                    &quot;count&quot;: 40
                },
                {
                    &quot;value&quot;: &quot;2354019&quot;,
                    &quot;count&quot;: 50
                },
                {
                    &quot;value&quot;: &quot;2354517&quot;,
                    &quot;count&quot;: 15
                },
                {
                    &quot;value&quot;: &quot;2354518&quot;,
                    &quot;count&quot;: 61
                },
                {
                    &quot;value&quot;: &quot;2354519&quot;,
                    &quot;count&quot;: 16
                },
                {
                    &quot;value&quot;: &quot;2354520&quot;,
                    &quot;count&quot;: 13
                },
                {
                    &quot;value&quot;: &quot;2354521&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2355017&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2355018&quot;,
                    &quot;count&quot;: 52
                },
                {
                    &quot;value&quot;: &quot;2355019&quot;,
                    &quot;count&quot;: 39
                },
                {
                    &quot;value&quot;: &quot;2355020&quot;,
                    &quot;count&quot;: 22
                },
                {
                    &quot;value&quot;: &quot;2355021&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;2355517&quot;,
                    &quot;count&quot;: 35
                },
                {
                    &quot;value&quot;: &quot;2355518&quot;,
                    &quot;count&quot;: 58
                },
                {
                    &quot;value&quot;: &quot;2355519&quot;,
                    &quot;count&quot;: 75
                },
                {
                    &quot;value&quot;: &quot;2355520&quot;,
                    &quot;count&quot;: 51
                },
                {
                    &quot;value&quot;: &quot;2356014&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;2356015&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;2356016&quot;,
                    &quot;count&quot;: 16
                },
                {
                    &quot;value&quot;: &quot;2356017&quot;,
                    &quot;count&quot;: 22
                },
                {
                    &quot;value&quot;: &quot;2356018&quot;,
                    &quot;count&quot;: 66
                },
                {
                    &quot;value&quot;: &quot;2356019&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2356516&quot;,
                    &quot;count&quot;: 20
                },
                {
                    &quot;value&quot;: &quot;2356517&quot;,
                    &quot;count&quot;: 47
                },
                {
                    &quot;value&quot;: &quot;2356518&quot;,
                    &quot;count&quot;: 29
                },
                {
                    &quot;value&quot;: &quot;2356519&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;2357015&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2357016&quot;,
                    &quot;count&quot;: 18
                },
                {
                    &quot;value&quot;: &quot;2357515&quot;,
                    &quot;count&quot;: 19
                },
                {
                    &quot;value&quot;: &quot;2358516&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;2453020&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;2453518&quot;,
                    &quot;count&quot;: 8
                },
                {
                    &quot;value&quot;: &quot;2453519&quot;,
                    &quot;count&quot;: 26
                },
                {
                    &quot;value&quot;: &quot;2453520&quot;,
                    &quot;count&quot;: 49
                },
                {
                    &quot;value&quot;: &quot;2453521&quot;,
                    &quot;count&quot;: 24
                },
                {
                    &quot;value&quot;: &quot;2454017&quot;,
                    &quot;count&quot;: 17
                },
                {
                    &quot;value&quot;: &quot;2454018&quot;,
                    &quot;count&quot;: 52
                },
                {
                    &quot;value&quot;: &quot;2454019&quot;,
                    &quot;count&quot;: 73
                },
                {
                    &quot;value&quot;: &quot;2454020&quot;,
                    &quot;count&quot;: 67
                },
                {
                    &quot;value&quot;: &quot;2454021&quot;,
                    &quot;count&quot;: 15
                },
                {
                    &quot;value&quot;: &quot;2454516&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2454517&quot;,
                    &quot;count&quot;: 32
                },
                {
                    &quot;value&quot;: &quot;2454518&quot;,
                    &quot;count&quot;: 75
                },
                {
                    &quot;value&quot;: &quot;2454519&quot;,
                    &quot;count&quot;: 82
                },
                {
                    &quot;value&quot;: &quot;2454520&quot;,
                    &quot;count&quot;: 59
                },
                {
                    &quot;value&quot;: &quot;2455018&quot;,
                    &quot;count&quot;: 33
                },
                {
                    &quot;value&quot;: &quot;2455019&quot;,
                    &quot;count&quot;: 14
                },
                {
                    &quot;value&quot;: &quot;2455020&quot;,
                    &quot;count&quot;: 36
                },
                {
                    &quot;value&quot;: &quot;2455519&quot;,
                    &quot;count&quot;: 17
                },
                {
                    &quot;value&quot;: &quot;2456014&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2456015&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;2456018&quot;,
                    &quot;count&quot;: 45
                },
                {
                    &quot;value&quot;: &quot;2456020&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2456517&quot;,
                    &quot;count&quot;: 30
                },
                {
                    &quot;value&quot;: &quot;2456518&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2457016&quot;,
                    &quot;count&quot;: 26
                },
                {
                    &quot;value&quot;: &quot;2457017&quot;,
                    &quot;count&quot;: 12
                },
                {
                    &quot;value&quot;: &quot;2457516&quot;,
                    &quot;count&quot;: 8
                },
                {
                    &quot;value&quot;: &quot;2457517&quot;,
                    &quot;count&quot;: 8
                },
                {
                    &quot;value&quot;: &quot;2458516&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2553019&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;2553020&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;2553021&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2553022&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2553518&quot;,
                    &quot;count&quot;: 35
                },
                {
                    &quot;value&quot;: &quot;2553519&quot;,
                    &quot;count&quot;: 79
                },
                {
                    &quot;value&quot;: &quot;2553520&quot;,
                    &quot;count&quot;: 29
                },
                {
                    &quot;value&quot;: &quot;2553521&quot;,
                    &quot;count&quot;: 24
                },
                {
                    &quot;value&quot;: &quot;2553522&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2554018&quot;,
                    &quot;count&quot;: 19
                },
                {
                    &quot;value&quot;: &quot;2554019&quot;,
                    &quot;count&quot;: 38
                },
                {
                    &quot;value&quot;: &quot;2554020&quot;,
                    &quot;count&quot;: 42
                },
                {
                    &quot;value&quot;: &quot;2554021&quot;,
                    &quot;count&quot;: 27
                },
                {
                    &quot;value&quot;: &quot;2554517&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2554518&quot;,
                    &quot;count&quot;: 14
                },
                {
                    &quot;value&quot;: &quot;2554519&quot;,
                    &quot;count&quot;: 36
                },
                {
                    &quot;value&quot;: &quot;2554520&quot;,
                    &quot;count&quot;: 76
                },
                {
                    &quot;value&quot;: &quot;2554521&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2554522&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;2555019&quot;,
                    &quot;count&quot;: 43
                },
                {
                    &quot;value&quot;: &quot;2555020&quot;,
                    &quot;count&quot;: 48
                },
                {
                    &quot;value&quot;: &quot;2555021&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;2555518&quot;,
                    &quot;count&quot;: 23
                },
                {
                    &quot;value&quot;: &quot;2555519&quot;,
                    &quot;count&quot;: 37
                },
                {
                    &quot;value&quot;: &quot;2555520&quot;,
                    &quot;count&quot;: 36
                },
                {
                    &quot;value&quot;: &quot;2556015&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;2556017&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;2556018&quot;,
                    &quot;count&quot;: 25
                },
                {
                    &quot;value&quot;: &quot;2556019&quot;,
                    &quot;count&quot;: 8
                },
                {
                    &quot;value&quot;: &quot;2556020&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;2556516&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;2556517&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;2556518&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;2557015&quot;,
                    &quot;count&quot;: 22
                },
                {
                    &quot;value&quot;: &quot;2557016&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;2557018&quot;,
                    &quot;count&quot;: 13
                },
                {
                    &quot;value&quot;: &quot;2653019&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;2653020&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;2653021&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2653518&quot;,
                    &quot;count&quot;: 28
                },
                {
                    &quot;value&quot;: &quot;2653519&quot;,
                    &quot;count&quot;: 12
                },
                {
                    &quot;value&quot;: &quot;2653520&quot;,
                    &quot;count&quot;: 19
                },
                {
                    &quot;value&quot;: &quot;2653521&quot;,
                    &quot;count&quot;: 23
                },
                {
                    &quot;value&quot;: &quot;2653522&quot;,
                    &quot;count&quot;: 16
                },
                {
                    &quot;value&quot;: &quot;2654018&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2654019&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2654020&quot;,
                    &quot;count&quot;: 17
                },
                {
                    &quot;value&quot;: &quot;2654021&quot;,
                    &quot;count&quot;: 36
                },
                {
                    &quot;value&quot;: &quot;2654022&quot;,
                    &quot;count&quot;: 28
                },
                {
                    &quot;value&quot;: &quot;2654520&quot;,
                    &quot;count&quot;: 32
                },
                {
                    &quot;value&quot;: &quot;2654521&quot;,
                    &quot;count&quot;: 31
                },
                {
                    &quot;value&quot;: &quot;2655015&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2655019&quot;,
                    &quot;count&quot;: 21
                },
                {
                    &quot;value&quot;: &quot;2655020&quot;,
                    &quot;count&quot;: 38
                },
                {
                    &quot;value&quot;: &quot;2655022&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;2655519&quot;,
                    &quot;count&quot;: 16
                },
                {
                    &quot;value&quot;: &quot;2655520&quot;,
                    &quot;count&quot;: 27
                },
                {
                    &quot;value&quot;: &quot;2656018&quot;,
                    &quot;count&quot;: 72
                },
                {
                    &quot;value&quot;: &quot;2656020&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;2656517&quot;,
                    &quot;count&quot;: 83
                },
                {
                    &quot;value&quot;: &quot;2656518&quot;,
                    &quot;count&quot;: 34
                },
                {
                    &quot;value&quot;: &quot;2657016&quot;,
                    &quot;count&quot;: 48
                },
                {
                    &quot;value&quot;: &quot;2657017&quot;,
                    &quot;count&quot;: 57
                },
                {
                    &quot;value&quot;: &quot;2657018&quot;,
                    &quot;count&quot;: 46
                },
                {
                    &quot;value&quot;: &quot;2657516&quot;,
                    &quot;count&quot;: 17
                },
                {
                    &quot;value&quot;: &quot;2753019&quot;,
                    &quot;count&quot;: 17
                },
                {
                    &quot;value&quot;: &quot;2753020&quot;,
                    &quot;count&quot;: 38
                },
                {
                    &quot;value&quot;: &quot;2753021&quot;,
                    &quot;count&quot;: 19
                },
                {
                    &quot;value&quot;: &quot;2753518&quot;,
                    &quot;count&quot;: 13
                },
                {
                    &quot;value&quot;: &quot;2753519&quot;,
                    &quot;count&quot;: 54
                },
                {
                    &quot;value&quot;: &quot;2753520&quot;,
                    &quot;count&quot;: 52
                },
                {
                    &quot;value&quot;: &quot;2753521&quot;,
                    &quot;count&quot;: 41
                },
                {
                    &quot;value&quot;: &quot;2753522&quot;,
                    &quot;count&quot;: 23
                },
                {
                    &quot;value&quot;: &quot;2753523&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;2754018&quot;,
                    &quot;count&quot;: 15
                },
                {
                    &quot;value&quot;: &quot;2754019&quot;,
                    &quot;count&quot;: 43
                },
                {
                    &quot;value&quot;: &quot;2754020&quot;,
                    &quot;count&quot;: 63
                },
                {
                    &quot;value&quot;: &quot;2754021&quot;,
                    &quot;count&quot;: 32
                },
                {
                    &quot;value&quot;: &quot;2754022&quot;,
                    &quot;count&quot;: 58
                },
                {
                    &quot;value&quot;: &quot;2754518&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2754519&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;2754520&quot;,
                    &quot;count&quot;: 41
                },
                {
                    &quot;value&quot;: &quot;2754521&quot;,
                    &quot;count&quot;: 63
                },
                {
                    &quot;value&quot;: &quot;2754522&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;2755019&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2755020&quot;,
                    &quot;count&quot;: 27
                },
                {
                    &quot;value&quot;: &quot;2755021&quot;,
                    &quot;count&quot;: 34
                },
                {
                    &quot;value&quot;: &quot;2755022&quot;,
                    &quot;count&quot;: 44
                },
                {
                    &quot;value&quot;: &quot;2755519&quot;,
                    &quot;count&quot;: 12
                },
                {
                    &quot;value&quot;: &quot;2755520&quot;,
                    &quot;count&quot;: 34
                },
                {
                    &quot;value&quot;: &quot;2756015&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;2756020&quot;,
                    &quot;count&quot;: 71
                },
                {
                    &quot;value&quot;: &quot;2756517&quot;,
                    &quot;count&quot;: 25
                },
                {
                    &quot;value&quot;: &quot;2756518&quot;,
                    &quot;count&quot;: 33
                },
                {
                    &quot;value&quot;: &quot;2756520&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2757016&quot;,
                    &quot;count&quot;: 36
                },
                {
                    &quot;value&quot;: &quot;2757017&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;2757018&quot;,
                    &quot;count&quot;: 13
                },
                {
                    &quot;value&quot;: &quot;2852522&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2853019&quot;,
                    &quot;count&quot;: 14
                },
                {
                    &quot;value&quot;: &quot;2853020&quot;,
                    &quot;count&quot;: 11
                },
                {
                    &quot;value&quot;: &quot;2853021&quot;,
                    &quot;count&quot;: 14
                },
                {
                    &quot;value&quot;: &quot;2853022&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;2853518&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;2853519&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;2853520&quot;,
                    &quot;count&quot;: 23
                },
                {
                    &quot;value&quot;: &quot;2853521&quot;,
                    &quot;count&quot;: 23
                },
                {
                    &quot;value&quot;: &quot;2853522&quot;,
                    &quot;count&quot;: 19
                },
                {
                    &quot;value&quot;: &quot;2853523&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;2854019&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2854020&quot;,
                    &quot;count&quot;: 22
                },
                {
                    &quot;value&quot;: &quot;2854021&quot;,
                    &quot;count&quot;: 21
                },
                {
                    &quot;value&quot;: &quot;2854022&quot;,
                    &quot;count&quot;: 45
                },
                {
                    &quot;value&quot;: &quot;2854023&quot;,
                    &quot;count&quot;: 17
                },
                {
                    &quot;value&quot;: &quot;2854519&quot;,
                    &quot;count&quot;: 8
                },
                {
                    &quot;value&quot;: &quot;2854520&quot;,
                    &quot;count&quot;: 18
                },
                {
                    &quot;value&quot;: &quot;2854521&quot;,
                    &quot;count&quot;: 14
                },
                {
                    &quot;value&quot;: &quot;2854522&quot;,
                    &quot;count&quot;: 55
                },
                {
                    &quot;value&quot;: &quot;2855020&quot;,
                    &quot;count&quot;: 59
                },
                {
                    &quot;value&quot;: &quot;2855520&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;2856018&quot;,
                    &quot;count&quot;: 54
                },
                {
                    &quot;value&quot;: &quot;2856020&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2856517&quot;,
                    &quot;count&quot;: 31
                },
                {
                    &quot;value&quot;: &quot;2856518&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;2857015&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2857017&quot;,
                    &quot;count&quot;: 37
                },
                {
                    &quot;value&quot;: &quot;2857516&quot;,
                    &quot;count&quot;: 18
                },
                {
                    &quot;value&quot;: &quot;2953018&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2953019&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;2953020&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;2953022&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;2953024&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2953520&quot;,
                    &quot;count&quot;: 13
                },
                {
                    &quot;value&quot;: &quot;2953521&quot;,
                    &quot;count&quot;: 43
                },
                {
                    &quot;value&quot;: &quot;2953522&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;2953523&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;2953524&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;2954020&quot;,
                    &quot;count&quot;: 23
                },
                {
                    &quot;value&quot;: &quot;2954021&quot;,
                    &quot;count&quot;: 31
                },
                {
                    &quot;value&quot;: &quot;2954022&quot;,
                    &quot;count&quot;: 23
                },
                {
                    &quot;value&quot;: &quot; 2954022&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2954520&quot;,
                    &quot;count&quot;: 11
                },
                {
                    &quot;value&quot;: &quot;2955015&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;2957017&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2957018&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;3053019&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;3053020&quot;,
                    &quot;count&quot;: 12
                },
                {
                    &quot;value&quot;: &quot;3053021&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;3053518&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;3053520&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;3053523&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;3054020&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;3054022&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;3055520&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;3057016&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;3110515&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;3153021&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;3153022&quot;,
                    &quot;count&quot;: 21
                },
                {
                    &quot;value&quot;: &quot;3153023&quot;,
                    &quot;count&quot;: 8
                },
                {
                    &quot;value&quot;: &quot;3153520&quot;,
                    &quot;count&quot;: 28
                },
                {
                    &quot;value&quot;: &quot;3153521&quot;,
                    &quot;count&quot;: 32
                },
                {
                    &quot;value&quot;: &quot;3153522&quot;,
                    &quot;count&quot;: 14
                },
                {
                    &quot;value&quot;: &quot;3154021&quot;,
                    &quot;count&quot;: 18
                },
                {
                    &quot;value&quot;: &quot;3154521&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;3157017&quot;,
                    &quot;count&quot;: 15
                },
                {
                    &quot;value&quot;: &quot;3157516&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;3253021&quot;,
                    &quot;count&quot;: 11
                },
                {
                    &quot;value&quot;: &quot;3253023&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;3253522&quot;,
                    &quot;count&quot;: 20
                },
                {
                    &quot;value&quot;: &quot;3253523&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;3254021&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;3254022&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;3255522&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;3256518&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;3352520&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;3352522&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;3353020&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;3353024&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;3552521&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;3552524&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;3553019&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;9010019&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;21570175&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;21575175&quot;,
                    &quot;count&quot;: 12
                },
                {
                    &quot;value&quot;: &quot;23575175&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;26570195&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;29580225&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;31570225&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;31580225&quot;,
                    &quot;count&quot;: 16
                },
                {
                    &quot;value&quot;: &quot;38565225&quot;,
                    &quot;count&quot;: 8
                },
                {
                    &quot;value&quot;: &quot;ACC&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;BATTREY&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;MS&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;PORT&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;RIM&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;RING&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;TAX&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;VAL&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;WHEEL&quot;,
                    &quot;count&quot;: 2
                }
            ],
            &quot;group&quot;: [
                {
                    &quot;value&quot;: &quot;ACC&quot;,
                    &quot;count&quot;: 32
                },
                {
                    &quot;value&quot;: &quot;BAT&quot;,
                    &quot;count&quot;: 24
                },
                {
                    &quot;value&quot;: &quot;REEM&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;RIM&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;SERVICE&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;TUB&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;TYRE&quot;,
                    &quot;count&quot;: 7463
                }
            ],
            &quot;brand&quot;: [
                {
                    &quot;value&quot;: &quot;AB&quot;,
                    &quot;count&quot;: 26
                },
                {
                    &quot;value&quot;: &quot;AC&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;ACC&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;ACCELERA&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;ACH&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;ADV&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;ALT&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;ALX&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;AME&quot;,
                    &quot;count&quot;: 8
                },
                {
                    &quot;value&quot;: &quot;ANCH&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;ANN&quot;,
                    &quot;count&quot;: 24
                },
                {
                    &quot;value&quot;: &quot;APT&quot;,
                    &quot;count&quot;: 12
                },
                {
                    &quot;value&quot;: &quot;APTANY&quot;,
                    &quot;count&quot;: 41
                },
                {
                    &quot;value&quot;: &quot;ARS&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;ARV&quot;,
                    &quot;count&quot;: 17
                },
                {
                    &quot;value&quot;: &quot;AT&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;ATL&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;AY&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;BA&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;BF&quot;,
                    &quot;count&quot;: 15
                },
                {
                    &quot;value&quot;: &quot;BR&quot;,
                    &quot;count&quot;: 497
                },
                {
                    &quot;value&quot;: &quot;BS&quot;,
                    &quot;count&quot;: 30
                },
                {
                    &quot;value&quot;: &quot;BW&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;CEN&quot;,
                    &quot;count&quot;: 32
                },
                {
                    &quot;value&quot;: &quot;CH&quot;,
                    &quot;count&quot;: 22
                },
                {
                    &quot;value&quot;: &quot;CL&quot;,
                    &quot;count&quot;: 302
                },
                {
                    &quot;value&quot;: &quot;CLAIM&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;CON&quot;,
                    &quot;count&quot;: 20
                },
                {
                    &quot;value&quot;: &quot;CONS&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;COP&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;CYL&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;D&quot;,
                    &quot;count&quot;: 538
                },
                {
                    &quot;value&quot;: &quot;DBO&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;DK&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;DRN&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;DS&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;DST&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;DYM&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;EF&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;ELX&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;FANTOM&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;FKN&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;FOR&quot;,
                    &quot;count&quot;: 12
                },
                {
                    &quot;value&quot;: &quot;FR&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;FRM&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;FRZ&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;FUCHS&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;FUL&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;FULDA&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;GD&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;GDR&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;GEN&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;GL&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;GLB&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;GLX&quot;,
                    &quot;count&quot;: 46
                },
                {
                    &quot;value&quot;: &quot;GODDARD&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;GRM&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;GY&quot;,
                    &quot;count&quot;: 156
                },
                {
                    &quot;value&quot;: &quot;HAIDA&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;HB&quot;,
                    &quot;count&quot;: 76
                },
                {
                    &quot;value&quot;: &quot;HI&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;HILO&quot;,
                    &quot;count&quot;: 91
                },
                {
                    &quot;value&quot;: &quot;HK&quot;,
                    &quot;count&quot;: 220
                },
                {
                    &quot;value&quot;: &quot;HON&quot;,
                    &quot;count&quot;: 17
                },
                {
                    &quot;value&quot;: &quot;HRZ&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;HW&quot;,
                    &quot;count&quot;: 33
                },
                {
                    &quot;value&quot;: &quot;IK&quot;,
                    &quot;count&quot;: 42
                },
                {
                    &quot;value&quot;: &quot;IMP&quot;,
                    &quot;count&quot;: 40
                },
                {
                    &quot;value&quot;: &quot;INF&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;JAP&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;JP&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;JR&quot;,
                    &quot;count&quot;: 22
                },
                {
                    &quot;value&quot;: &quot;JY&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;KAP&quot;,
                    &quot;count&quot;: 55
                },
                {
                    &quot;value&quot;: &quot;KNG&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;KUM&quot;,
                    &quot;count&quot;: 383
                },
                {
                    &quot;value&quot;: &quot;LAN&quot;,
                    &quot;count&quot;: 27
                },
                {
                    &quot;value&quot;: &quot;LANV&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;LAS&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;LFN&quot;,
                    &quot;count&quot;: 132
                },
                {
                    &quot;value&quot;: &quot;LIL&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;LM&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;LNG&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;LS&quot;,
                    &quot;count&quot;: 12
                },
                {
                    &quot;value&quot;: &quot;LSD&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;LU&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;LUX&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;LVG&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;LW&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;MAS&quot;,
                    &quot;count&quot;: 19
                },
                {
                    &quot;value&quot;: &quot;MAT&quot;,
                    &quot;count&quot;: 582
                },
                {
                    &quot;value&quot;: &quot;MAX&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;MAXA&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;MAXX&quot;,
                    &quot;count&quot;: 19
                },
                {
                    &quot;value&quot;: &quot;MIC&quot;,
                    &quot;count&quot;: 123
                },
                {
                    &quot;value&quot;: &quot;MIN&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;MK&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;MLE&quot;,
                    &quot;count&quot;: 20
                },
                {
                    &quot;value&quot;: &quot;MRL&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;MSC&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;MV&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;NAMA&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;NAN&quot;,
                    &quot;count&quot;: 26
                },
                {
                    &quot;value&quot;: &quot;NL&quot;,
                    &quot;count&quot;: 48
                },
                {
                    &quot;value&quot;: &quot;NT&quot;,
                    &quot;count&quot;: 13
                },
                {
                    &quot;value&quot;: &quot;NXN&quot;,
                    &quot;count&quot;: 763
                },
                {
                    &quot;value&quot;: &quot;OP&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;P&quot;,
                    &quot;count&quot;: 836
                },
                {
                    &quot;value&quot;: &quot;PAD&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;PLTM&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;PLY&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;PRIM&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;PRM&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;PTL&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;PW&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;PX&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;RAP&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;RB&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;RBL&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;RC&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;RING&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;RK&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;RM&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;ROADEX&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;ROB&quot;,
                    &quot;count&quot;: 18
                },
                {
                    &quot;value&quot;: &quot;ROT&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;ROV&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;RS&quot;,
                    &quot;count&quot;: 18
                },
                {
                    &quot;value&quot;: &quot;RT&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;RW&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;RZ&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;SAIL&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;SBK&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;SENSOR&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;SER&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;SHR&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;SIAM&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;SL&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;SM&quot;,
                    &quot;count&quot;: 8
                },
                {
                    &quot;value&quot;: &quot;SNY&quot;,
                    &quot;count&quot;: 22
                },
                {
                    &quot;value&quot;: &quot;SUM&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;SUN&quot;,
                    &quot;count&quot;: 17
                },
                {
                    &quot;value&quot;: &quot;SW&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;TAI&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;TDR&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;TEM&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;TESCHE&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;TF&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;TM&quot;,
                    &quot;count&quot;: 662
                },
                {
                    &quot;value&quot;: &quot;TOY&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;TRAN&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;TRANE&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;TRG&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;TRZ&quot;,
                    &quot;count&quot;: 18
                },
                {
                    &quot;value&quot;: &quot;TS&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;TSM&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;UNF&quot;,
                    &quot;count&quot;: 19
                },
                {
                    &quot;value&quot;: &quot;VER&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;VIT&quot;,
                    &quot;count&quot;: 126
                },
                {
                    &quot;value&quot;: &quot;VR&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;VZ&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;WAN&quot;,
                    &quot;count&quot;: 121
                },
                {
                    &quot;value&quot;: &quot;WDF&quot;,
                    &quot;count&quot;: 327
                },
                {
                    &quot;value&quot;: &quot;WIN&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;WLK&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;Y&quot;,
                    &quot;count&quot;: 403
                },
                {
                    &quot;value&quot;: &quot;YOM&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;ZEE&quot;,
                    &quot;count&quot;: 11
                },
                {
                    &quot;value&quot;: &quot;ZM&quot;,
                    &quot;count&quot;: 16
                },
                {
                    &quot;value&quot;: &quot;ZTX&quot;,
                    &quot;count&quot;: 1
                }
            ],
            &quot;origin_code&quot;: [
                {
                    &quot;value&quot;: &quot;2024&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;BZ&quot;,
                    &quot;count&quot;: 11
                },
                {
                    &quot;value&quot;: &quot;CH&quot;,
                    &quot;count&quot;: 2305
                },
                {
                    &quot;value&quot;: &quot;CHR&quot;,
                    &quot;count&quot;: 132
                },
                {
                    &quot;value&quot;: &quot;EU&quot;,
                    &quot;count&quot;: 27
                },
                {
                    &quot;value&quot;: &quot;FR&quot;,
                    &quot;count&quot;: 47
                },
                {
                    &quot;value&quot;: &quot;GB&quot;,
                    &quot;count&quot;: 99
                },
                {
                    &quot;value&quot;: &quot;GER&quot;,
                    &quot;count&quot;: 511
                },
                {
                    &quot;value&quot;: &quot;HUN&quot;,
                    &quot;count&quot;: 62
                },
                {
                    &quot;value&quot;: &quot;INDO&quot;,
                    &quot;count&quot;: 23
                },
                {
                    &quot;value&quot;: &quot;ITL&quot;,
                    &quot;count&quot;: 90
                },
                {
                    &quot;value&quot;: &quot;JAP&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;JP&quot;,
                    &quot;count&quot;: 1053
                },
                {
                    &quot;value&quot;: &quot;JPN&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;KOR&quot;,
                    &quot;count&quot;: 1431
                },
                {
                    &quot;value&quot;: &quot;LU&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;MAL&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;MX&quot;,
                    &quot;count&quot;: 84
                },
                {
                    &quot;value&quot;: &quot;PHP&quot;,
                    &quot;count&quot;: 30
                },
                {
                    &quot;value&quot;: &quot;POL&quot;,
                    &quot;count&quot;: 160
                },
                {
                    &quot;value&quot;: &quot;PORT&quot;,
                    &quot;count&quot;: 70
                },
                {
                    &quot;value&quot;: &quot;ROM&quot;,
                    &quot;count&quot;: 216
                },
                {
                    &quot;value&quot;: &quot;RS&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;SAF&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;SLVK&quot;,
                    &quot;count&quot;: 35
                },
                {
                    &quot;value&quot;: &quot;SOL&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;SP&quot;,
                    &quot;count&quot;: 29
                },
                {
                    &quot;value&quot;: &quot;SRB&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;THA&quot;,
                    &quot;count&quot;: 769
                },
                {
                    &quot;value&quot;: &quot;TWN&quot;,
                    &quot;count&quot;: 129
                },
                {
                    &quot;value&quot;: &quot;TY&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;UK&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;USA&quot;,
                    &quot;count&quot;: 73
                },
                {
                    &quot;value&quot;: &quot;VIT&quot;,
                    &quot;count&quot;: 110
                }
            ],
            &quot;origin&quot;: [
                {
                    &quot;value&quot;: &quot;BRAZIL&quot;,
                    &quot;count&quot;: 11
                },
                {
                    &quot;value&quot;: &quot;CHINA&quot;,
                    &quot;count&quot;: 2193
                },
                {
                    &quot;value&quot;: &quot;CHINA                                             &quot;,
                    &quot;count&quot;: 112
                },
                {
                    &quot;value&quot;: &quot;CZECH REPUBLIC&quot;,
                    &quot;count&quot;: 107
                },
                {
                    &quot;value&quot;: &quot;CZECH REPUBLIC                                    &quot;,
                    &quot;count&quot;: 25
                },
                {
                    &quot;value&quot;: &quot;EUROPE&quot;,
                    &quot;count&quot;: 18
                },
                {
                    &quot;value&quot;: &quot;EUROPE                                            &quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;FRANCE&quot;,
                    &quot;count&quot;: 30
                },
                {
                    &quot;value&quot;: &quot;FRANCE                                            &quot;,
                    &quot;count&quot;: 17
                },
                {
                    &quot;value&quot;: &quot;G.BRITAIN&quot;,
                    &quot;count&quot;: 95
                },
                {
                    &quot;value&quot;: &quot;G.BRITAIN                                         &quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;GERMANY&quot;,
                    &quot;count&quot;: 468
                },
                {
                    &quot;value&quot;: &quot;GERMANY                                           &quot;,
                    &quot;count&quot;: 43
                },
                {
                    &quot;value&quot;: &quot;HUNGARY&quot;,
                    &quot;count&quot;: 59
                },
                {
                    &quot;value&quot;: &quot;HUNGARY                                           &quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;INDONESIA&quot;,
                    &quot;count&quot;: 19
                },
                {
                    &quot;value&quot;: &quot;INDONESIA                                         &quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;ITALY&quot;,
                    &quot;count&quot;: 81
                },
                {
                    &quot;value&quot;: &quot;ITALY                                             &quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;JAPAN&quot;,
                    &quot;count&quot;: 1019
                },
                {
                    &quot;value&quot;: &quot;JAPAN                                             &quot;,
                    &quot;count&quot;: 34
                },
                {
                    &quot;value&quot;: &quot;KOREA&quot;,
                    &quot;count&quot;: 1381
                },
                {
                    &quot;value&quot;: &quot;KOREA                                             &quot;,
                    &quot;count&quot;: 50
                },
                {
                    &quot;value&quot;: &quot;LUXEMBURG&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;MALAYSIA&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;MEXICO&quot;,
                    &quot;count&quot;: 82
                },
                {
                    &quot;value&quot;: &quot;MEXICO                                            &quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;PHILIPPINE&quot;,
                    &quot;count&quot;: 27
                },
                {
                    &quot;value&quot;: &quot;PHILIPPINE                                        &quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;POLAND&quot;,
                    &quot;count&quot;: 157
                },
                {
                    &quot;value&quot;: &quot;POLAND                                            &quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;PORTUGAL&quot;,
                    &quot;count&quot;: 69
                },
                {
                    &quot;value&quot;: &quot;PORTUGAL                                          &quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;ROMANIA&quot;,
                    &quot;count&quot;: 172
                },
                {
                    &quot;value&quot;: &quot;ROMANIA                                           &quot;,
                    &quot;count&quot;: 44
                },
                {
                    &quot;value&quot;: &quot;RUSSIA                                            &quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;SERBIA&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;SLOVAKY&quot;,
                    &quot;count&quot;: 33
                },
                {
                    &quot;value&quot;: &quot;SLOVAKY                                           &quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;SLOVENIA                                          &quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;SOUTH AFRICA&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;South Africa&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;SPAIN&quot;,
                    &quot;count&quot;: 23
                },
                {
                    &quot;value&quot;: &quot;SPAIN                                             &quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;TAIWAN&quot;,
                    &quot;count&quot;: 125
                },
                {
                    &quot;value&quot;: &quot;TAIWAN                                            &quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;THAILAND&quot;,
                    &quot;count&quot;: 728
                },
                {
                    &quot;value&quot;: &quot;THAILAND                                          &quot;,
                    &quot;count&quot;: 41
                },
                {
                    &quot;value&quot;: &quot;TURKEY&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;TURKEY                                            &quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;U.K&quot;,
                    &quot;count&quot;: 8
                },
                {
                    &quot;value&quot;: &quot;U.K                                               &quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;USA&quot;,
                    &quot;count&quot;: 58
                },
                {
                    &quot;value&quot;: &quot;USA                                               &quot;,
                    &quot;count&quot;: 15
                },
                {
                    &quot;value&quot;: &quot;VIETNAM&quot;,
                    &quot;count&quot;: 101
                },
                {
                    &quot;value&quot;: &quot;VIETNAM                                           &quot;,
                    &quot;count&quot;: 9
                }
            ],
            &quot;rim_size&quot;: [
                {
                    &quot;value&quot;: &quot;01&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;10&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;12&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;13&quot;,
                    &quot;count&quot;: 58
                },
                {
                    &quot;value&quot;: &quot;14&quot;,
                    &quot;count&quot;: 208
                },
                {
                    &quot;value&quot;: &quot;15&quot;,
                    &quot;count&quot;: 443
                },
                {
                    &quot;value&quot;: &quot;16&quot;,
                    &quot;count&quot;: 788
                },
                {
                    &quot;value&quot;: &quot;17&quot;,
                    &quot;count&quot;: 1085
                },
                {
                    &quot;value&quot;: &quot;17.5&quot;,
                    &quot;count&quot;: 19
                },
                {
                    &quot;value&quot;: &quot;18&quot;,
                    &quot;count&quot;: 1345
                },
                {
                    &quot;value&quot;: &quot;19&quot;,
                    &quot;count&quot;: 1048
                },
                {
                    &quot;value&quot;: &quot;19.5&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;20&quot;,
                    &quot;count&quot;: 1303
                },
                {
                    &quot;value&quot;: &quot;21&quot;,
                    &quot;count&quot;: 607
                },
                {
                    &quot;value&quot;: &quot;22&quot;,
                    &quot;count&quot;: 417
                },
                {
                    &quot;value&quot;: &quot;22.5&quot;,
                    &quot;count&quot;: 12
                },
                {
                    &quot;value&quot;: &quot;23&quot;,
                    &quot;count&quot;: 67
                },
                {
                    &quot;value&quot;: &quot;24&quot;,
                    &quot;count&quot;: 24
                },
                {
                    &quot;value&quot;: &quot;25&quot;,
                    &quot;count&quot;: 21
                },
                {
                    &quot;value&quot;: &quot;28&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;29&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;33&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;34&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;49&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;53&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;58&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;61&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;68&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;92&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;60038&quot;,
                    &quot;count&quot;: 1
                }
            ],
            &quot;width&quot;: [],
            &quot;ratio&quot;: [],
            &quot;diameter&quot;: [],
            &quot;offer&quot;: [],
            &quot;warehouse&quot;: [
                {
                    &quot;value&quot;: &quot;001&quot;,
                    &quot;count&quot;: 3705
                },
                {
                    &quot;value&quot;: &quot;002&quot;,
                    &quot;count&quot;: 1215
                },
                {
                    &quot;value&quot;: &quot;003&quot;,
                    &quot;count&quot;: 253
                },
                {
                    &quot;value&quot;: &quot;004&quot;,
                    &quot;count&quot;: 3524
                },
                {
                    &quot;value&quot;: &quot;005&quot;,
                    &quot;count&quot;: 149
                },
                {
                    &quot;value&quot;: &quot;007&quot;,
                    &quot;count&quot;: 621
                }
            ]
        },
        &quot;ranges&quot;: {
            &quot;fitting_price&quot;: {
                &quot;min&quot;: 0,
                &quot;max&quot;: 2150
            },
            &quot;special_price&quot;: {
                &quot;min&quot;: 0,
                &quot;max&quot;: 23500
            },
            &quot;special_price_1&quot;: {
                &quot;min&quot;: 0,
                &quot;max&quot;: 24000
            },
            &quot;rate&quot;: {
                &quot;min&quot;: 60,
                &quot;max&quot;: 2150
            },
            &quot;cost&quot;: {
                &quot;min&quot;: -374.3,
                &quot;max&quot;: 22000
            }
        }
    },
    &quot;meta&quot;: {
        &quot;feed_updated_at&quot;: &quot;2026-11-27T14:15:02+04:00&quot;,
        &quot;currency&quot;: &quot;AED&quot;
    }
}</code></pre>
                        </div>
                                                </div>

            <div id="execution-results-GETapi-v1-filters" hidden>
                <p class="text-xs font-medium text-emerald-300">Received response <span id="execution-response-status-GETapi-v1-filters"></span></p>
                <pre class="mt-2 max-h-[28rem] overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-emerald-400/30"><code id="execution-response-content-GETapi-v1-filters" data-empty-response-text="<Empty response>"></code></pre>
            </div>
            <div id="execution-error-GETapi-v1-filters" hidden>
                <p class="text-xs font-medium text-rose-300">Request failed with error</p>
                <pre class="mt-2 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] text-rose-200 ring-1 ring-rose-400/30"><code id="execution-error-message-GETapi-v1-filters">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </div>
        </div>
    </div>
</section>
                                    </div>
    </section>
    <section class="mt-16">
        <h1 id="account" class="scroll-mt-24 font-heading text-3xl font-bold tracking-tight text-klever-navy dark:text-white">Account</h1>
        
        <div class="mt-6 space-y-8">
                                                                <section id="account-GETapi-v1-me"
         class="scroll-mt-24 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200 dark:bg-slate-900 dark:ring-white/10">
    <div class="grid lg:grid-cols-2">

        
        <div class="min-w-0 p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-orange/10 text-orange ring-orange/30">X-API-Key required</span>
                            </div>
            <h2 class="mt-3 font-heading text-2xl font-semibold tracking-tight text-klever-navy dark:text-white">Account info</h2>

                            <div class="mt-3 flex items-center gap-2 overflow-x-auto rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200 dark:bg-white/5 dark:ring-white/10">
                    <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-400/10 dark:text-emerald-300">GET</span>
                    <code class="whitespace-nowrap font-mono text-sm font-medium text-slate-800 dark:text-slate-100">/api/v1/me</code>
                </div>
            
                            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-5 text-[15px]"><p>Your company, the API version, and the field names you can filter and sort on (<code>key</code>).</p></div>
            
            <form id="form-GETapi-v1-me" data-method="GET"
                  data-path="api/v1/me"
                  data-authed="1"
                  data-hasfiles="0"
                  data-isarraybody="0"
                  autocomplete="off"
                  onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-me', this);"
                  class="mt-6">

                                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" id="btn-tryout-GETapi-v1-me" onclick="tryItOut('GETapi-v1-me');"
                                class="rounded-lg bg-klever-navy px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue">Try it out ⚡</button>
                        <button type="submit" id="btn-executetryout-GETapi-v1-me" hidden
                                data-initial-text="Send Request 💥"
                                data-loading-text="⏱ Sending..."
                                class="rounded-lg bg-orange px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-orange/90 disabled:opacity-60">Send Request 💥</button>
                        <button type="button" id="btn-canceltryout-GETapi-v1-me" onclick="cancelTryOut('GETapi-v1-me');" hidden
                                class="rounded-lg px-3.5 py-2 text-sm font-semibold text-slate-600 ring-1 ring-slate-300 hover:bg-slate-50 dark:text-slate-300 dark:ring-white/20 dark:hover:bg-white/5">Cancel 🛑</button>
                    </div>
                
                                    <h3 class="mt-7 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Headers</h3>
                    <div class="mt-2 divide-y divide-slate-100 border-y border-slate-100 dark:divide-white/5 dark:border-white/5">
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">X-API-Key</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">{YOUR_API_KEY}</code></p>
        
                                <input type="text"                    name="X-API-Key" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15 auth-value" data-endpoint="GETapi-v1-me"
               value=""
                   data-component="header" placeholder="Paste your API key" autocomplete="off" spellcheck="false">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Content-Type</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Content-Type" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-me"
                   value="application/json"
                   data-component="header" placeholder="Content-Type">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Accept</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Accept" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-me"
                   value="application/json"
                   data-component="header" placeholder="Accept">
            </div>
                                            </div>
                
                
                
                            </form>

                    </div>

        
        <div id="code-GETapi-v1-me" class="min-w-0 space-y-5 bg-klever-dark p-5 sm:p-6 lg:rounded-none">
            <div id="example-requests-GETapi-v1-me">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex gap-1 overflow-x-auto rounded-lg bg-black/25 p-1" role="tablist">
                                                    <button type="button" role="tab" data-lang-tab="bash"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">cURL</button>
                                                    <button type="button" role="tab" data-lang-tab="javascript"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">JavaScript</button>
                                                    <button type="button" role="tab" data-lang-tab="php"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">PHP</button>
                                                    <button type="button" role="tab" data-lang-tab="python"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">Python</button>
                                            </div>
                    <button type="button" data-copy="example-requests-GETapi-v1-me" class="rounded-md px-2 py-1 text-xs font-medium text-slate-400 hover:bg-white/10 hover:text-white">Copy</button>
                </div>
                                    <div data-lang="bash" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-bash">curl --request GET \
    --get "https://api.hditsolutions.com/api/v1/me" \
    --header "X-API-Key: {YOUR_API_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>                    </div>
                                    <div data-lang="javascript" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-javascript">const url = new URL(
    "https://api.hditsolutions.com/api/v1/me"
);

const headers = {
    "X-API-Key": "{YOUR_API_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre>                    </div>
                                    <div data-lang="php" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'https://api.hditsolutions.com/api/v1/me';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'X-API-Key' =&gt; '{YOUR_API_KEY}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre>                    </div>
                                    <div data-lang="python" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-python">import requests
import json

url = 'https://api.hditsolutions.com/api/v1/me'
headers = {
  'X-API-Key': '{YOUR_API_KEY}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers)
response.json()</code></pre>                    </div>
                            </div>

            <div id="example-responses-GETapi-v1-me" class="space-y-4">
                                                            <div>
                            <p class="flex items-center gap-2 text-xs font-medium text-slate-400">
                                <span class="rounded-md px-1.5 py-0.5 font-mono font-semibold bg-emerald-400/15 text-emerald-300">200</span>
                                Example response
                            </p>
                                                            <details class="mt-2 text-xs text-slate-400">
                                    <summary class="cursor-pointer select-none hover:text-white">Response headers</summary>
                                    <pre class="mt-2 overflow-x-auto rounded-lg bg-black/30 p-3 font-mono text-slate-300"><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-request-id: 6a9b34e6-5c61-4869-9556-a164c36c6340
x-api-version: 1.1.1
x-content-type-options: nosniff
referrer-policy: strict-origin-when-cross-origin
x-frame-options: SAMEORIGIN
permissions-policy: camera=(), microphone=(), geolocation=()
strict-transport-security: max-age=31536000; includeSubDomains
access-control-allow-origin: *
</code></pre>
                                </details>
                                                        <pre class="mt-2 max-h-96 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed ring-1 ring-white/10"> <code class="language-json">{
    &quot;data&quot;: {
        &quot;company&quot;: {
            &quot;code&quot;: &quot;EXAMPLE-87D7AE&quot;,
            &quot;name&quot;: &quot;Example Company&quot;
        },
        &quot;api_key_prefix&quot;: &quot;kl_3Q1tF&quot;,
        &quot;ip_restriction&quot;: false,
        &quot;valid_until&quot;: null,
        &quot;api_version&quot;: &quot;1.1.1&quot;,
        &quot;fields&quot;: [
            {
                &quot;key&quot;: &quot;item_code&quot;,
                &quot;label&quot;: &quot;Item code&quot;,
                &quot;type&quot;: &quot;string&quot;,
                &quot;group&quot;: &quot;Basic&quot;,
                &quot;description&quot;: &quot;Unique item code.&quot;
            },
            {
                &quot;key&quot;: &quot;description&quot;,
                &quot;label&quot;: &quot;Description&quot;,
                &quot;type&quot;: &quot;string&quot;,
                &quot;group&quot;: &quot;Basic&quot;,
                &quot;description&quot;: &quot;Item description as in the feed.&quot;
            },
            {
                &quot;key&quot;: &quot;category&quot;,
                &quot;label&quot;: &quot;Category&quot;,
                &quot;type&quot;: &quot;string&quot;,
                &quot;group&quot;: &quot;Basic&quot;,
                &quot;description&quot;: &quot;Category code.&quot;
            },
            {
                &quot;key&quot;: &quot;group&quot;,
                &quot;label&quot;: &quot;Group&quot;,
                &quot;type&quot;: &quot;string&quot;,
                &quot;group&quot;: &quot;Basic&quot;,
                &quot;description&quot;: &quot;Item group, e.g. TYRE.&quot;
            },
            {
                &quot;key&quot;: &quot;brand&quot;,
                &quot;label&quot;: &quot;Brand code&quot;,
                &quot;type&quot;: &quot;string&quot;,
                &quot;group&quot;: &quot;Basic&quot;,
                &quot;description&quot;: &quot;Brand code exactly as in the feed (BR, MIC, P&hellip;).&quot;
            },
            {
                &quot;key&quot;: &quot;year&quot;,
                &quot;label&quot;: &quot;Year&quot;,
                &quot;type&quot;: &quot;number&quot;,
                &quot;group&quot;: &quot;Basic&quot;,
                &quot;description&quot;: &quot;Model / production year, e.g. 2026. Range: filter[year]=2014-2016.&quot;
            },
            {
                &quot;key&quot;: &quot;origin_code&quot;,
                &quot;label&quot;: &quot;Origin code&quot;,
                &quot;type&quot;: &quot;string&quot;,
                &quot;group&quot;: &quot;Basic&quot;,
                &quot;description&quot;: &quot;Country of origin code, e.g. JP.&quot;
            },
            {
                &quot;key&quot;: &quot;origin&quot;,
                &quot;label&quot;: &quot;Origin&quot;,
                &quot;type&quot;: &quot;string&quot;,
                &quot;group&quot;: &quot;Basic&quot;,
                &quot;description&quot;: &quot;Country of origin, e.g. JAPAN.&quot;
            },
            {
                &quot;key&quot;: &quot;rim_size&quot;,
                &quot;label&quot;: &quot;Rim size&quot;,
                &quot;type&quot;: &quot;string&quot;,
                &quot;group&quot;: &quot;Size&quot;,
                &quot;description&quot;: &quot;Rim size in inches.&quot;
            },
            {
                &quot;key&quot;: &quot;width&quot;,
                &quot;label&quot;: &quot;Width&quot;,
                &quot;type&quot;: &quot;string&quot;,
                &quot;group&quot;: &quot;Size&quot;,
                &quot;description&quot;: &quot;Section width, e.g. 205.&quot;
            },
            {
                &quot;key&quot;: &quot;ratio&quot;,
                &quot;label&quot;: &quot;Ratio&quot;,
                &quot;type&quot;: &quot;string&quot;,
                &quot;group&quot;: &quot;Size&quot;,
                &quot;description&quot;: &quot;Aspect ratio, e.g. 55.&quot;
            },
            {
                &quot;key&quot;: &quot;diameter&quot;,
                &quot;label&quot;: &quot;Diameter&quot;,
                &quot;type&quot;: &quot;string&quot;,
                &quot;group&quot;: &quot;Size&quot;,
                &quot;description&quot;: &quot;Rim diameter, e.g. 16.&quot;
            },
            {
                &quot;key&quot;: &quot;price&quot;,
                &quot;label&quot;: &quot;Price&quot;,
                &quot;type&quot;: &quot;number&quot;,
                &quot;group&quot;: &quot;Price&quot;,
                &quot;description&quot;: &quot;Web price in AED.&quot;
            },
            {
                &quot;key&quot;: &quot;offer&quot;,
                &quot;label&quot;: &quot;Offer&quot;,
                &quot;type&quot;: &quot;string&quot;,
                &quot;group&quot;: &quot;Price&quot;,
                &quot;description&quot;: &quot;Current offer text; null when there is no offer.&quot;
            },
            {
                &quot;key&quot;: &quot;fitting_price&quot;,
                &quot;label&quot;: &quot;Fitting price&quot;,
                &quot;type&quot;: &quot;number&quot;,
                &quot;group&quot;: &quot;Price&quot;,
                &quot;description&quot;: &quot;Fitting price in AED.&quot;
            },
            {
                &quot;key&quot;: &quot;special_price&quot;,
                &quot;label&quot;: &quot;Special price&quot;,
                &quot;type&quot;: &quot;number&quot;,
                &quot;group&quot;: &quot;Price&quot;,
                &quot;description&quot;: &quot;Special price in AED.&quot;
            },
            {
                &quot;key&quot;: &quot;special_price_1&quot;,
                &quot;label&quot;: &quot;Special price 1&quot;,
                &quot;type&quot;: &quot;number&quot;,
                &quot;group&quot;: &quot;Price&quot;,
                &quot;description&quot;: &quot;Second special price in AED.&quot;
            },
            {
                &quot;key&quot;: &quot;rate&quot;,
                &quot;label&quot;: &quot;Rate&quot;,
                &quot;type&quot;: &quot;number&quot;,
                &quot;group&quot;: &quot;Cost&quot;,
                &quot;description&quot;: &quot;Rate.&quot;
            },
            {
                &quot;key&quot;: &quot;cost&quot;,
                &quot;label&quot;: &quot;Cost (weighted avg.)&quot;,
                &quot;type&quot;: &quot;number&quot;,
                &quot;group&quot;: &quot;Cost&quot;,
                &quot;description&quot;: &quot;Weighted average cost.&quot;
            },
            {
                &quot;key&quot;: &quot;margin_perc&quot;,
                &quot;label&quot;: &quot;Margin %&quot;,
                &quot;type&quot;: &quot;number&quot;,
                &quot;group&quot;: &quot;Cost&quot;,
                &quot;description&quot;: &quot;Margin percentage.&quot;
            },
            {
                &quot;key&quot;: &quot;total_stock&quot;,
                &quot;label&quot;: &quot;Total stock&quot;,
                &quot;type&quot;: &quot;number&quot;,
                &quot;group&quot;: &quot;Stock&quot;,
                &quot;description&quot;: &quot;Sum of all warehouse rows in the stock file. Can be negative.&quot;
            },
            {
                &quot;key&quot;: &quot;stocks&quot;,
                &quot;label&quot;: &quot;Stock per warehouse&quot;,
                &quot;type&quot;: &quot;list&quot;,
                &quot;group&quot;: &quot;Stock&quot;,
                &quot;description&quot;: &quot;List of {warehouse, quantity}.&quot;
            }
        ]
    }
}</code></pre>
                        </div>
                                                </div>

            <div id="execution-results-GETapi-v1-me" hidden>
                <p class="text-xs font-medium text-emerald-300">Received response <span id="execution-response-status-GETapi-v1-me"></span></p>
                <pre class="mt-2 max-h-[28rem] overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-emerald-400/30"><code id="execution-response-content-GETapi-v1-me" data-empty-response-text="<Empty response>"></code></pre>
            </div>
            <div id="execution-error-GETapi-v1-me" hidden>
                <p class="text-xs font-medium text-rose-300">Request failed with error</p>
                <pre class="mt-2 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] text-rose-200 ring-1 ring-rose-400/30"><code id="execution-error-message-GETapi-v1-me">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </div>
        </div>
    </div>
</section>
                                    <section id="account-GETapi-v1-me-usage"
         class="scroll-mt-24 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200 dark:bg-slate-900 dark:ring-white/10">
    <div class="grid lg:grid-cols-2">

        
        <div class="min-w-0 p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-orange/10 text-orange ring-orange/30">X-API-Key required</span>
                            </div>
            <h2 class="mt-3 font-heading text-2xl font-semibold tracking-tight text-klever-navy dark:text-white">Your usage</h2>

                            <div class="mt-3 flex items-center gap-2 overflow-x-auto rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200 dark:bg-white/5 dark:ring-white/10">
                    <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-400/10 dark:text-emerald-300">GET</span>
                    <code class="whitespace-nowrap font-mono text-sm font-medium text-slate-800 dark:text-slate-100">/api/v1/me/usage</code>
                </div>
            
                            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-5 text-[15px]"><p>Your own call statistics per day and endpoint.</p></div>
            
            <form id="form-GETapi-v1-me-usage" data-method="GET"
                  data-path="api/v1/me/usage"
                  data-authed="1"
                  data-hasfiles="0"
                  data-isarraybody="0"
                  autocomplete="off"
                  onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-me-usage', this);"
                  class="mt-6">

                                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" id="btn-tryout-GETapi-v1-me-usage" onclick="tryItOut('GETapi-v1-me-usage');"
                                class="rounded-lg bg-klever-navy px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue">Try it out ⚡</button>
                        <button type="submit" id="btn-executetryout-GETapi-v1-me-usage" hidden
                                data-initial-text="Send Request 💥"
                                data-loading-text="⏱ Sending..."
                                class="rounded-lg bg-orange px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-orange/90 disabled:opacity-60">Send Request 💥</button>
                        <button type="button" id="btn-canceltryout-GETapi-v1-me-usage" onclick="cancelTryOut('GETapi-v1-me-usage');" hidden
                                class="rounded-lg px-3.5 py-2 text-sm font-semibold text-slate-600 ring-1 ring-slate-300 hover:bg-slate-50 dark:text-slate-300 dark:ring-white/20 dark:hover:bg-white/5">Cancel 🛑</button>
                    </div>
                
                                    <h3 class="mt-7 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Headers</h3>
                    <div class="mt-2 divide-y divide-slate-100 border-y border-slate-100 dark:divide-white/5 dark:border-white/5">
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">X-API-Key</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">{YOUR_API_KEY}</code></p>
        
                                <input type="text"                    name="X-API-Key" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15 auth-value" data-endpoint="GETapi-v1-me-usage"
               value=""
                   data-component="header" placeholder="Paste your API key" autocomplete="off" spellcheck="false">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Content-Type</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Content-Type" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-me-usage"
                   value="application/json"
                   data-component="header" placeholder="Content-Type">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Accept</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Accept" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-me-usage"
                   value="application/json"
                   data-component="header" placeholder="Accept">
            </div>
                                            </div>
                
                
                                    <h3 class="mt-7 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Query Parameters</h3>
                    <div class="mt-2 divide-y divide-slate-100 border-y border-slate-100 dark:divide-white/5 dark:border-white/5">
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">from</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>date Start date (YYYY-MM-DD). Defaults to 30 days ago.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">2026-11-01</code></p>
        
                                <input type="text"                    name="from" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-me-usage"
                   value="2026-11-01"
                   data-component="query" placeholder="from">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">to</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>date End date (YYYY-MM-DD). Defaults to today.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">2026-11-13</code></p>
        
                                <input type="text"                    name="to" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-me-usage"
                   value="2026-11-13"
                   data-component="query" placeholder="to">
            </div>
                                            </div>
                
                            </form>

                    </div>

        
        <div id="code-GETapi-v1-me-usage" class="min-w-0 space-y-5 bg-klever-dark p-5 sm:p-6 lg:rounded-none">
            <div id="example-requests-GETapi-v1-me-usage">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex gap-1 overflow-x-auto rounded-lg bg-black/25 p-1" role="tablist">
                                                    <button type="button" role="tab" data-lang-tab="bash"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">cURL</button>
                                                    <button type="button" role="tab" data-lang-tab="javascript"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">JavaScript</button>
                                                    <button type="button" role="tab" data-lang-tab="php"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">PHP</button>
                                                    <button type="button" role="tab" data-lang-tab="python"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">Python</button>
                                            </div>
                    <button type="button" data-copy="example-requests-GETapi-v1-me-usage" class="rounded-md px-2 py-1 text-xs font-medium text-slate-400 hover:bg-white/10 hover:text-white">Copy</button>
                </div>
                                    <div data-lang="bash" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-bash">curl --request GET \
    --get "https://api.hditsolutions.com/api/v1/me/usage?from=2026-11-01&amp;to=2026-11-13" \
    --header "X-API-Key: {YOUR_API_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>                    </div>
                                    <div data-lang="javascript" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-javascript">const url = new URL(
    "https://api.hditsolutions.com/api/v1/me/usage"
);

const params = {
    "from": "2026-11-01",
    "to": "2026-11-13",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "X-API-Key": "{YOUR_API_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre>                    </div>
                                    <div data-lang="php" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'https://api.hditsolutions.com/api/v1/me/usage';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'X-API-Key' =&gt; '{YOUR_API_KEY}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
        'query' =&gt; [
            'from' =&gt; '2026-11-01',
            'to' =&gt; '2026-11-13',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre>                    </div>
                                    <div data-lang="python" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-python">import requests
import json

url = 'https://api.hditsolutions.com/api/v1/me/usage'
params = {
  'from': '2026-11-01',
  'to': '2026-11-13',
}
headers = {
  'X-API-Key': '{YOUR_API_KEY}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers, params=params)
response.json()</code></pre>                    </div>
                            </div>

            <div id="example-responses-GETapi-v1-me-usage" class="space-y-4">
                                                            <div>
                            <p class="flex items-center gap-2 text-xs font-medium text-slate-400">
                                <span class="rounded-md px-1.5 py-0.5 font-mono font-semibold bg-emerald-400/15 text-emerald-300">200</span>
                                Example response
                            </p>
                                                            <details class="mt-2 text-xs text-slate-400">
                                    <summary class="cursor-pointer select-none hover:text-white">Response headers</summary>
                                    <pre class="mt-2 overflow-x-auto rounded-lg bg-black/30 p-3 font-mono text-slate-300"><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-request-id: f34e9b90-2199-4be9-8a3f-fb7e1d7f442a
x-api-version: 1.1.1
x-content-type-options: nosniff
referrer-policy: strict-origin-when-cross-origin
x-frame-options: SAMEORIGIN
permissions-policy: camera=(), microphone=(), geolocation=()
strict-transport-security: max-age=31536000; includeSubDomains
access-control-allow-origin: *
</code></pre>
                                </details>
                                                        <pre class="mt-2 max-h-96 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed ring-1 ring-white/10"> <code class="language-json">{
    &quot;data&quot;: [],
    &quot;meta&quot;: {
        &quot;from&quot;: &quot;2026-11-01&quot;,
        &quot;to&quot;: &quot;2026-11-13&quot;,
        &quot;total_calls&quot;: 0,
        &quot;total_errors&quot;: 0
    }
}</code></pre>
                        </div>
                                                </div>

            <div id="execution-results-GETapi-v1-me-usage" hidden>
                <p class="text-xs font-medium text-emerald-300">Received response <span id="execution-response-status-GETapi-v1-me-usage"></span></p>
                <pre class="mt-2 max-h-[28rem] overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-emerald-400/30"><code id="execution-response-content-GETapi-v1-me-usage" data-empty-response-text="<Empty response>"></code></pre>
            </div>
            <div id="execution-error-GETapi-v1-me-usage" hidden>
                <p class="text-xs font-medium text-rose-300">Request failed with error</p>
                <pre class="mt-2 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] text-rose-200 ring-1 ring-rose-400/30"><code id="execution-error-message-GETapi-v1-me-usage">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </div>
        </div>
    </div>
</section>
                                    <section id="account-GETapi-v1-feed-status"
         class="scroll-mt-24 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200 dark:bg-slate-900 dark:ring-white/10">
    <div class="grid lg:grid-cols-2">

        
        <div class="min-w-0 p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-orange/10 text-orange ring-orange/30">X-API-Key required</span>
                            </div>
            <h2 class="mt-3 font-heading text-2xl font-semibold tracking-tight text-klever-navy dark:text-white">Feed status</h2>

                            <div class="mt-3 flex items-center gap-2 overflow-x-auto rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200 dark:bg-white/5 dark:ring-white/10">
                    <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-400/10 dark:text-emerald-300">GET</span>
                    <code class="whitespace-nowrap font-mono text-sm font-medium text-slate-800 dark:text-slate-100">/api/v1/feed/status</code>
                </div>
            
                            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-5 text-[15px]"><p>When the feed was last updated and how many items it holds. The feed updates about every 30 minutes.</p></div>
            
            <form id="form-GETapi-v1-feed-status" data-method="GET"
                  data-path="api/v1/feed/status"
                  data-authed="1"
                  data-hasfiles="0"
                  data-isarraybody="0"
                  autocomplete="off"
                  onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-feed-status', this);"
                  class="mt-6">

                                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" id="btn-tryout-GETapi-v1-feed-status" onclick="tryItOut('GETapi-v1-feed-status');"
                                class="rounded-lg bg-klever-navy px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue">Try it out ⚡</button>
                        <button type="submit" id="btn-executetryout-GETapi-v1-feed-status" hidden
                                data-initial-text="Send Request 💥"
                                data-loading-text="⏱ Sending..."
                                class="rounded-lg bg-orange px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-orange/90 disabled:opacity-60">Send Request 💥</button>
                        <button type="button" id="btn-canceltryout-GETapi-v1-feed-status" onclick="cancelTryOut('GETapi-v1-feed-status');" hidden
                                class="rounded-lg px-3.5 py-2 text-sm font-semibold text-slate-600 ring-1 ring-slate-300 hover:bg-slate-50 dark:text-slate-300 dark:ring-white/20 dark:hover:bg-white/5">Cancel 🛑</button>
                    </div>
                
                                    <h3 class="mt-7 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Headers</h3>
                    <div class="mt-2 divide-y divide-slate-100 border-y border-slate-100 dark:divide-white/5 dark:border-white/5">
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">X-API-Key</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">{YOUR_API_KEY}</code></p>
        
                                <input type="text"                    name="X-API-Key" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15 auth-value" data-endpoint="GETapi-v1-feed-status"
               value=""
                   data-component="header" placeholder="Paste your API key" autocomplete="off" spellcheck="false">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Content-Type</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Content-Type" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-feed-status"
                   value="application/json"
                   data-component="header" placeholder="Content-Type">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Accept</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Accept" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-feed-status"
                   value="application/json"
                   data-component="header" placeholder="Accept">
            </div>
                                            </div>
                
                
                
                            </form>

                    </div>

        
        <div id="code-GETapi-v1-feed-status" class="min-w-0 space-y-5 bg-klever-dark p-5 sm:p-6 lg:rounded-none">
            <div id="example-requests-GETapi-v1-feed-status">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex gap-1 overflow-x-auto rounded-lg bg-black/25 p-1" role="tablist">
                                                    <button type="button" role="tab" data-lang-tab="bash"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">cURL</button>
                                                    <button type="button" role="tab" data-lang-tab="javascript"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">JavaScript</button>
                                                    <button type="button" role="tab" data-lang-tab="php"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">PHP</button>
                                                    <button type="button" role="tab" data-lang-tab="python"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">Python</button>
                                            </div>
                    <button type="button" data-copy="example-requests-GETapi-v1-feed-status" class="rounded-md px-2 py-1 text-xs font-medium text-slate-400 hover:bg-white/10 hover:text-white">Copy</button>
                </div>
                                    <div data-lang="bash" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-bash">curl --request GET \
    --get "https://api.hditsolutions.com/api/v1/feed/status" \
    --header "X-API-Key: {YOUR_API_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>                    </div>
                                    <div data-lang="javascript" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-javascript">const url = new URL(
    "https://api.hditsolutions.com/api/v1/feed/status"
);

const headers = {
    "X-API-Key": "{YOUR_API_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre>                    </div>
                                    <div data-lang="php" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'https://api.hditsolutions.com/api/v1/feed/status';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'X-API-Key' =&gt; '{YOUR_API_KEY}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre>                    </div>
                                    <div data-lang="python" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-python">import requests
import json

url = 'https://api.hditsolutions.com/api/v1/feed/status'
headers = {
  'X-API-Key': '{YOUR_API_KEY}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers)
response.json()</code></pre>                    </div>
                            </div>

            <div id="example-responses-GETapi-v1-feed-status" class="space-y-4">
                                                            <div>
                            <p class="flex items-center gap-2 text-xs font-medium text-slate-400">
                                <span class="rounded-md px-1.5 py-0.5 font-mono font-semibold bg-emerald-400/15 text-emerald-300">200</span>
                                Example response
                            </p>
                                                            <details class="mt-2 text-xs text-slate-400">
                                    <summary class="cursor-pointer select-none hover:text-white">Response headers</summary>
                                    <pre class="mt-2 overflow-x-auto rounded-lg bg-black/30 p-3 font-mono text-slate-300"><code class="language-http">cache-control: must-revalidate, private
content-type: application/json
x-request-id: 34f19a93-2fb7-44ad-9242-4fcad93b0d66
x-api-version: 1.1.1
x-content-type-options: nosniff
referrer-policy: strict-origin-when-cross-origin
x-frame-options: SAMEORIGIN
permissions-policy: camera=(), microphone=(), geolocation=()
strict-transport-security: max-age=31536000; includeSubDomains
access-control-allow-origin: *
</code></pre>
                                </details>
                                                        <pre class="mt-2 max-h-96 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed ring-1 ring-white/10"> <code class="language-json">{
    &quot;data&quot;: {
        &quot;feed_updated_at&quot;: &quot;2026-11-27T14:15:02+04:00&quot;,
        &quot;products&quot;: 7528,
        &quot;products_in_stock&quot;: 1909,
        &quot;stock_rows&quot;: 9467,
        &quot;warehouses&quot;: [
            &quot;001&quot;,
            &quot;002&quot;,
            &quot;003&quot;,
            &quot;004&quot;,
            &quot;005&quot;,
            &quot;007&quot;
        ],
        &quot;update_frequency_minutes&quot;: 30
    }
}</code></pre>
                        </div>
                                                </div>

            <div id="execution-results-GETapi-v1-feed-status" hidden>
                <p class="text-xs font-medium text-emerald-300">Received response <span id="execution-response-status-GETapi-v1-feed-status"></span></p>
                <pre class="mt-2 max-h-[28rem] overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-emerald-400/30"><code id="execution-response-content-GETapi-v1-feed-status" data-empty-response-text="<Empty response>"></code></pre>
            </div>
            <div id="execution-error-GETapi-v1-feed-status" hidden>
                <p class="text-xs font-medium text-rose-300">Request failed with error</p>
                <pre class="mt-2 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] text-rose-200 ring-1 ring-rose-400/30"><code id="execution-error-message-GETapi-v1-feed-status">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </div>
        </div>
    </div>
</section>
                                    <section id="account-GETapi-v1-changelog"
         class="scroll-mt-24 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200 dark:bg-slate-900 dark:ring-white/10">
    <div class="grid lg:grid-cols-2">

        
        <div class="min-w-0 p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-orange/10 text-orange ring-orange/30">X-API-Key required</span>
                            </div>
            <h2 class="mt-3 font-heading text-2xl font-semibold tracking-tight text-klever-navy dark:text-white">API changelog</h2>

                            <div class="mt-3 flex items-center gap-2 overflow-x-auto rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200 dark:bg-white/5 dark:ring-white/10">
                    <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-400/10 dark:text-emerald-300">GET</span>
                    <code class="whitespace-nowrap font-mono text-sm font-medium text-slate-800 dark:text-slate-100">/api/v1/changelog</code>
                </div>
            
                            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-5 text-[15px]"><p>Customer-facing API changes (Keep a Changelog format), newest first.</p></div>
            
            <form id="form-GETapi-v1-changelog" data-method="GET"
                  data-path="api/v1/changelog"
                  data-authed="1"
                  data-hasfiles="0"
                  data-isarraybody="0"
                  autocomplete="off"
                  onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-changelog', this);"
                  class="mt-6">

                                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" id="btn-tryout-GETapi-v1-changelog" onclick="tryItOut('GETapi-v1-changelog');"
                                class="rounded-lg bg-klever-navy px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue">Try it out ⚡</button>
                        <button type="submit" id="btn-executetryout-GETapi-v1-changelog" hidden
                                data-initial-text="Send Request 💥"
                                data-loading-text="⏱ Sending..."
                                class="rounded-lg bg-orange px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-orange/90 disabled:opacity-60">Send Request 💥</button>
                        <button type="button" id="btn-canceltryout-GETapi-v1-changelog" onclick="cancelTryOut('GETapi-v1-changelog');" hidden
                                class="rounded-lg px-3.5 py-2 text-sm font-semibold text-slate-600 ring-1 ring-slate-300 hover:bg-slate-50 dark:text-slate-300 dark:ring-white/20 dark:hover:bg-white/5">Cancel 🛑</button>
                    </div>
                
                                    <h3 class="mt-7 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Headers</h3>
                    <div class="mt-2 divide-y divide-slate-100 border-y border-slate-100 dark:divide-white/5 dark:border-white/5">
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">X-API-Key</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">{YOUR_API_KEY}</code></p>
        
                                <input type="text"                    name="X-API-Key" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15 auth-value" data-endpoint="GETapi-v1-changelog"
               value=""
                   data-component="header" placeholder="Paste your API key" autocomplete="off" spellcheck="false">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Content-Type</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Content-Type" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-changelog"
                   value="application/json"
                   data-component="header" placeholder="Content-Type">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Accept</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Accept" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-changelog"
                   value="application/json"
                   data-component="header" placeholder="Accept">
            </div>
                                            </div>
                
                
                
                            </form>

                    </div>

        
        <div id="code-GETapi-v1-changelog" class="min-w-0 space-y-5 bg-klever-dark p-5 sm:p-6 lg:rounded-none">
            <div id="example-requests-GETapi-v1-changelog">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex gap-1 overflow-x-auto rounded-lg bg-black/25 p-1" role="tablist">
                                                    <button type="button" role="tab" data-lang-tab="bash"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">cURL</button>
                                                    <button type="button" role="tab" data-lang-tab="javascript"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">JavaScript</button>
                                                    <button type="button" role="tab" data-lang-tab="php"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">PHP</button>
                                                    <button type="button" role="tab" data-lang-tab="python"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">Python</button>
                                            </div>
                    <button type="button" data-copy="example-requests-GETapi-v1-changelog" class="rounded-md px-2 py-1 text-xs font-medium text-slate-400 hover:bg-white/10 hover:text-white">Copy</button>
                </div>
                                    <div data-lang="bash" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-bash">curl --request GET \
    --get "https://api.hditsolutions.com/api/v1/changelog" \
    --header "X-API-Key: {YOUR_API_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>                    </div>
                                    <div data-lang="javascript" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-javascript">const url = new URL(
    "https://api.hditsolutions.com/api/v1/changelog"
);

const headers = {
    "X-API-Key": "{YOUR_API_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre>                    </div>
                                    <div data-lang="php" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'https://api.hditsolutions.com/api/v1/changelog';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'X-API-Key' =&gt; '{YOUR_API_KEY}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre>                    </div>
                                    <div data-lang="python" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-python">import requests
import json

url = 'https://api.hditsolutions.com/api/v1/changelog'
headers = {
  'X-API-Key': '{YOUR_API_KEY}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers)
response.json()</code></pre>                    </div>
                            </div>

            <div id="example-responses-GETapi-v1-changelog" class="space-y-4">
                                                            <div>
                            <p class="flex items-center gap-2 text-xs font-medium text-slate-400">
                                <span class="rounded-md px-1.5 py-0.5 font-mono font-semibold bg-emerald-400/15 text-emerald-300">200</span>
                                Example response
                            </p>
                                                            <details class="mt-2 text-xs text-slate-400">
                                    <summary class="cursor-pointer select-none hover:text-white">Response headers</summary>
                                    <pre class="mt-2 overflow-x-auto rounded-lg bg-black/30 p-3 font-mono text-slate-300"><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-request-id: e6fdbc1f-3678-4f9d-b14b-9363a987d37a
x-api-version: 1.1.1
x-content-type-options: nosniff
referrer-policy: strict-origin-when-cross-origin
x-frame-options: SAMEORIGIN
permissions-policy: camera=(), microphone=(), geolocation=()
strict-transport-security: max-age=31536000; includeSubDomains
access-control-allow-origin: *
</code></pre>
                                </details>
                                                        <pre class="mt-2 max-h-96 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed ring-1 ring-white/10"> <code class="language-json">{
    &quot;data&quot;: [
        {
            &quot;version&quot;: &quot;1.1.0&quot;,
            &quot;date&quot;: &quot;2026-11-28&quot;,
            &quot;sections&quot;: {
                &quot;Added&quot;: [
                    &quot;**API v2** (`/api/v2/&hellip;`): same endpoints and filters as v1, but only products from **2015 onward** (year = `ITSCAT`) in products, the full download and stock. v1 keeps every product.&quot;,
                    &quot;`filter[year]` (`ITSCAT`): one year (`filter[year]=2026`), a range (`filter[year]=2014-2016`, `filter[year][between]=2014,2016`) or `[gte]` / `[lte]`.&quot;,
                    &quot;Any number filter accepts a `from-to` range, e.g. `filter[CPRICE1]=300-600`.&quot;,
                    &quot;Filter and sort on **any JSON key** of the product file by its own name, e.g. `filter[WPRICE][gte]=500`, `sort=-WPRICE`.&quot;,
                    &quot;Accounts can be limited to **stock locations**: products, stock rows, `/filters` warehouse values and the full download only cover those locations.&quot;
                ],
                &quot;Changed&quot;: [
                    &quot;Products and stock rows are returned **exactly as in the JSON files** (original keys such as `ITCODE`, `ITDESC`, `STKLOC`, original values).&quot;,
                    &quot;For accounts limited to stock locations, a product&#039;s `STOCK` is the stock at those locations.&quot;
                ]
            }
        },
        {
            &quot;version&quot;: &quot;1.0.0&quot;,
            &quot;date&quot;: &quot;2026-11-14&quot;,
            &quot;sections&quot;: {
                &quot;Added&quot;: [
                    &quot;`GET /api/v1/products` with filtering on every visible field, search, multi-field sort, `fields=`, `include=stocks` and pagination (max 500 per page).&quot;,
                    &quot;`GET /api/v1/products/{item_code}` with stock per warehouse.&quot;,
                    &quot;`GET /api/v1/products/download`: full catalogue as one pre-built gzip file (recommended sync method).&quot;,
                    &quot;`GET /api/v1/stock` and `GET /api/v1/stock/{item_code}`: raw stock rows, including items without a product.&quot;,
                    &quot;`GET /api/v1/filters`: available filter values with counts, and min/max for number fields.&quot;,
                    &quot;`GET /api/v1/me`, `GET /api/v1/me/usage`, `GET /api/v1/feed/status`, `GET /api/v1/changelog`, `GET /api/v1/health`.&quot;,
                    &quot;`ETag` / `304 Not Modified` on every data endpoint; `X-Request-Id` on every response.&quot;
                ]
            }
        }
    ],
    &quot;meta&quot;: {
        &quot;api_version&quot;: &quot;1.1.1&quot;
    }
}</code></pre>
                        </div>
                                                </div>

            <div id="execution-results-GETapi-v1-changelog" hidden>
                <p class="text-xs font-medium text-emerald-300">Received response <span id="execution-response-status-GETapi-v1-changelog"></span></p>
                <pre class="mt-2 max-h-[28rem] overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-emerald-400/30"><code id="execution-response-content-GETapi-v1-changelog" data-empty-response-text="<Empty response>"></code></pre>
            </div>
            <div id="execution-error-GETapi-v1-changelog" hidden>
                <p class="text-xs font-medium text-rose-300">Request failed with error</p>
                <pre class="mt-2 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] text-rose-200 ring-1 ring-rose-400/30"><code id="execution-error-message-GETapi-v1-changelog">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </div>
        </div>
    </div>
</section>
                                    </div>
    </section>
    <section class="mt-16">
        <h1 id="health" class="scroll-mt-24 font-heading text-3xl font-bold tracking-tight text-klever-navy dark:text-white">Health</h1>
        
        <div class="mt-6 space-y-8">
                                                                <section id="health-GETapi-v1-health"
         class="scroll-mt-24 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200 dark:bg-slate-900 dark:ring-white/10">
    <div class="grid lg:grid-cols-2">

        
        <div class="min-w-0 p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-400/10 dark:text-emerald-300">public</span>
                            </div>
            <h2 class="mt-3 font-heading text-2xl font-semibold tracking-tight text-klever-navy dark:text-white">Health check</h2>

                            <div class="mt-3 flex items-center gap-2 overflow-x-auto rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200 dark:bg-white/5 dark:ring-white/10">
                    <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-400/10 dark:text-emerald-300">GET</span>
                    <code class="whitespace-nowrap font-mono text-sm font-medium text-slate-800 dark:text-slate-100">/api/v1/health</code>
                </div>
            
                            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-5 text-[15px]"><p>Public. <code>status</code> is <code>ok</code>, or <code>degraded</code> when the database is unreachable or the feed is older than 90 minutes.</p></div>
            
            <form id="form-GETapi-v1-health" data-method="GET"
                  data-path="api/v1/health"
                  data-authed="0"
                  data-hasfiles="0"
                  data-isarraybody="0"
                  autocomplete="off"
                  onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-health', this);"
                  class="mt-6">

                                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" id="btn-tryout-GETapi-v1-health" onclick="tryItOut('GETapi-v1-health');"
                                class="rounded-lg bg-klever-navy px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue">Try it out ⚡</button>
                        <button type="submit" id="btn-executetryout-GETapi-v1-health" hidden
                                data-initial-text="Send Request 💥"
                                data-loading-text="⏱ Sending..."
                                class="rounded-lg bg-orange px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-orange/90 disabled:opacity-60">Send Request 💥</button>
                        <button type="button" id="btn-canceltryout-GETapi-v1-health" onclick="cancelTryOut('GETapi-v1-health');" hidden
                                class="rounded-lg px-3.5 py-2 text-sm font-semibold text-slate-600 ring-1 ring-slate-300 hover:bg-slate-50 dark:text-slate-300 dark:ring-white/20 dark:hover:bg-white/5">Cancel 🛑</button>
                    </div>
                
                                    <h3 class="mt-7 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Headers</h3>
                    <div class="mt-2 divide-y divide-slate-100 border-y border-slate-100 dark:divide-white/5 dark:border-white/5">
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Content-Type</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Content-Type" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-health"
                   value="application/json"
                   data-component="header" placeholder="Content-Type">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Accept</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Accept" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-health"
                   value="application/json"
                   data-component="header" placeholder="Accept">
            </div>
                                            </div>
                
                
                
                            </form>

                    </div>

        
        <div id="code-GETapi-v1-health" class="min-w-0 space-y-5 bg-klever-dark p-5 sm:p-6 lg:rounded-none">
            <div id="example-requests-GETapi-v1-health">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex gap-1 overflow-x-auto rounded-lg bg-black/25 p-1" role="tablist">
                                                    <button type="button" role="tab" data-lang-tab="bash"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">cURL</button>
                                                    <button type="button" role="tab" data-lang-tab="javascript"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">JavaScript</button>
                                                    <button type="button" role="tab" data-lang-tab="php"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">PHP</button>
                                                    <button type="button" role="tab" data-lang-tab="python"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">Python</button>
                                            </div>
                    <button type="button" data-copy="example-requests-GETapi-v1-health" class="rounded-md px-2 py-1 text-xs font-medium text-slate-400 hover:bg-white/10 hover:text-white">Copy</button>
                </div>
                                    <div data-lang="bash" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-bash">curl --request GET \
    --get "https://api.hditsolutions.com/api/v1/health" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>                    </div>
                                    <div data-lang="javascript" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-javascript">const url = new URL(
    "https://api.hditsolutions.com/api/v1/health"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre>                    </div>
                                    <div data-lang="php" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'https://api.hditsolutions.com/api/v1/health';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre>                    </div>
                                    <div data-lang="python" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-python">import requests
import json

url = 'https://api.hditsolutions.com/api/v1/health'
headers = {
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers)
response.json()</code></pre>                    </div>
                            </div>

            <div id="example-responses-GETapi-v1-health" class="space-y-4">
                                                            <div>
                            <p class="flex items-center gap-2 text-xs font-medium text-slate-400">
                                <span class="rounded-md px-1.5 py-0.5 font-mono font-semibold bg-emerald-400/15 text-emerald-300">200</span>
                                Example response
                            </p>
                                                            <details class="mt-2 text-xs text-slate-400">
                                    <summary class="cursor-pointer select-none hover:text-white">Response headers</summary>
                                    <pre class="mt-2 overflow-x-auto rounded-lg bg-black/30 p-3 font-mono text-slate-300"><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-request-id: 59089749-f7a8-410a-894e-3d013ed0b977
x-api-version: 1.1.1
x-content-type-options: nosniff
referrer-policy: strict-origin-when-cross-origin
x-frame-options: SAMEORIGIN
permissions-policy: camera=(), microphone=(), geolocation=()
strict-transport-security: max-age=31536000; includeSubDomains
access-control-allow-origin: *
</code></pre>
                                </details>
                                                        <pre class="mt-2 max-h-96 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed ring-1 ring-white/10"> <code class="language-json">{
    &quot;status&quot;: &quot;degraded&quot;,
    &quot;database&quot;: &quot;ok&quot;,
    &quot;feed&quot;: {
        &quot;updated_at&quot;: &quot;2026-11-27T14:15:02+04:00&quot;,
        &quot;age_minutes&quot;: 1203,
        &quot;fresh&quot;: false
    },
    &quot;api_version&quot;: &quot;1.1.1&quot;,
    &quot;product_version&quot;: &quot;1.0.0&quot;,
    &quot;build&quot;: [],
    &quot;time&quot;: &quot;2026-11-28T10:18:02+04:00&quot;
}</code></pre>
                        </div>
                                                </div>

            <div id="execution-results-GETapi-v1-health" hidden>
                <p class="text-xs font-medium text-emerald-300">Received response <span id="execution-response-status-GETapi-v1-health"></span></p>
                <pre class="mt-2 max-h-[28rem] overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-emerald-400/30"><code id="execution-response-content-GETapi-v1-health" data-empty-response-text="<Empty response>"></code></pre>
            </div>
            <div id="execution-error-GETapi-v1-health" hidden>
                <p class="text-xs font-medium text-rose-300">Request failed with error</p>
                <pre class="mt-2 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] text-rose-200 ring-1 ring-rose-400/30"><code id="execution-error-message-GETapi-v1-health">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </div>
        </div>
    </div>
</section>
                                    </div>
    </section>
    <section class="mt-16">
        <h1 id="products-v2" class="scroll-mt-24 font-heading text-3xl font-bold tracking-tight text-klever-navy dark:text-white">Products (v2)</h1>
                    <div class="{{ \App\Support\DocsStyle::PROSE }} mt-3 text-slate-600 dark:text-slate-400"><p>Same as v1, but only products from <strong>2015 onward</strong> (year = <code>ITSCAT</code>, "above 2014"). Every v1 filter
works, incl. <code>filter[year]=2016-2020</code> and the stock filters <code>filter[in_stock]=1</code> and <code>filter[stock]</code> (e.g. <code>filter[stock][gte]=10</code>, <code>filter[stock]=10-20</code>).</p></div>
        
        <div class="mt-6 space-y-8">
                                                                <section id="products-v2-GETapi-v2-products"
         class="scroll-mt-24 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200 dark:bg-slate-900 dark:ring-white/10">
    <div class="grid lg:grid-cols-2">

        
        <div class="min-w-0 p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-orange/10 text-orange ring-orange/30">X-API-Key required</span>
                            </div>
            <h2 class="mt-3 font-heading text-2xl font-semibold tracking-tight text-klever-navy dark:text-white">List products</h2>

                            <div class="mt-3 flex items-center gap-2 overflow-x-auto rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200 dark:bg-white/5 dark:ring-white/10">
                    <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-400/10 dark:text-emerald-300">GET</span>
                    <code class="whitespace-nowrap font-mono text-sm font-medium text-slate-800 dark:text-slate-100">/api/v2/products</code>
                </div>
            
                            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-5 text-[15px]"><p>Filtered, sorted, paginated products, each exactly as in the product file. Filters use the field names below
(brand, price, size, …), in any combination. String fields: exact (<code>filter[brand]=MIC</code>), any-of (<code>filter[brand]=MIC,BR</code>), <code>[not]</code>, <code>[like]</code>, <code>[empty]</code>.
Number fields: <code>[gt]</code>, <code>[gte]</code>, <code>[lt]</code>, <code>[lte]</code>, <code>[between]=min,max</code>, <code>[empty]</code>.
Specials: <code>filter[in_stock]=1</code>, <code>filter[stock][gte]=4</code>, <code>filter[warehouse]=002,003</code>, <code>filter[size]=205/55R16</code>.</p></div>
            
            <form id="form-GETapi-v2-products" data-method="GET"
                  data-path="api/v2/products"
                  data-authed="1"
                  data-hasfiles="0"
                  data-isarraybody="0"
                  autocomplete="off"
                  onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-products', this);"
                  class="mt-6">

                                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" id="btn-tryout-GETapi-v2-products" onclick="tryItOut('GETapi-v2-products');"
                                class="rounded-lg bg-klever-navy px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue">Try it out ⚡</button>
                        <button type="submit" id="btn-executetryout-GETapi-v2-products" hidden
                                data-initial-text="Send Request 💥"
                                data-loading-text="⏱ Sending..."
                                class="rounded-lg bg-orange px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-orange/90 disabled:opacity-60">Send Request 💥</button>
                        <button type="button" id="btn-canceltryout-GETapi-v2-products" onclick="cancelTryOut('GETapi-v2-products');" hidden
                                class="rounded-lg px-3.5 py-2 text-sm font-semibold text-slate-600 ring-1 ring-slate-300 hover:bg-slate-50 dark:text-slate-300 dark:ring-white/20 dark:hover:bg-white/5">Cancel 🛑</button>
                    </div>
                
                                    <h3 class="mt-7 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Headers</h3>
                    <div class="mt-2 divide-y divide-slate-100 border-y border-slate-100 dark:divide-white/5 dark:border-white/5">
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">X-API-Key</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">{YOUR_API_KEY}</code></p>
        
                                <input type="text"                    name="X-API-Key" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15 auth-value" data-endpoint="GETapi-v2-products"
               value=""
                   data-component="header" placeholder="Paste your API key" autocomplete="off" spellcheck="false">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Content-Type</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Content-Type" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-products"
                   value="application/json"
                   data-component="header" placeholder="Content-Type">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Accept</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Accept" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-products"
                   value="application/json"
                   data-component="header" placeholder="Accept">
            </div>
                                            </div>
                
                
                                    <h3 class="mt-7 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Query Parameters</h3>
                    <div class="mt-2 divide-y divide-slate-100 border-y border-slate-100 dark:divide-white/5 dark:border-white/5">
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">filter[brand]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Brand code(s), exactly as in the feed.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">BR</code></p>
        
                                <input type="text"                    name="filter[brand]" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-products"
                   value="BR"
                   data-component="query" placeholder="filter[brand]">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">filter[year]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Year (ITSCAT): one year, or a range from-to. Also filter[year][between]=2014,2016, filter[year][gte]=2020.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">2014-2016</code></p>
        
                                <input type="text"                    name="filter[year]" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-products"
                   value="2014-2016"
                   data-component="query" placeholder="filter[year]">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">filter[price][gte]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">number</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Minimum price (AED).</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">300</code></p>
        
                                <input type="number" step="any"                   name="filter[price][gte]" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-products"
                   value="300"
                   data-component="query" placeholder="filter[price][gte]">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">filter[price][lte]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">number</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Maximum price (AED).</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">1000</code></p>
        
                                <input type="number" step="any"                   name="filter[price][lte]" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-products"
                   value="1000"
                   data-component="query" placeholder="filter[price][lte]">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">filter[in_stock]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">boolean</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Only items with total_stock &gt; 0.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">true</code></p>
        
                                <div class="mt-2 flex gap-4 text-sm">
                <label data-endpoint="GETapi-v2-products" class="hidden items-center gap-1.5">
                    <input type="radio" name="filter[in_stock]" value="1"
                           data-endpoint="GETapi-v2-products" data-component="query" class="accent-orange"> <code>true</code>
                </label>
                <label data-endpoint="GETapi-v2-products" class="hidden items-center gap-1.5">
                    <input type="radio" name="filter[in_stock]" value="0"
                           data-endpoint="GETapi-v2-products" data-component="query" class="accent-orange"> <code>false</code>
                </label>
            </div>
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">filter[stock]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Stock quantity (<code>total_stock</code>): one number (<code>filter[stock]=10</code>), a range <code>from-to</code> (<code>filter[stock]=10-20</code>), or <code>filter[stock][gte]=50</code> / <code>filter[stock][lte]=5</code>. With <code>filter[warehouse]</code> only those warehouses are counted.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">10-20</code></p>
        
                                <input type="text"                    name="filter[stock]" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-products"
                   value="10-20"
                   data-component="query" placeholder="filter[stock]" >
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">filter[size]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Size shortcut: matches width/ratio/diameter or the description.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">205/55R16</code></p>
        
                                <input type="text"                    name="filter[size]" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-products"
                   value="205/55R16"
                   data-component="query" placeholder="filter[size]">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">filter[warehouse]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Only stock in these warehouses (total_stock recalculated).</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">002,003</code></p>
        
                                <input type="text"                    name="filter[warehouse]" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-products"
                   value="002,003"
                   data-component="query" placeholder="filter[warehouse]">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">search</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>All words must match description, code, brand or category.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">turanza 205</code></p>
        
                                <input type="text"                    name="search" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-products"
                   value="turanza 205"
                   data-component="query" placeholder="search">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">sort</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Comma separated, <code>-</code> = descending.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">-price,brand</code></p>
        
                                <input type="text"                    name="sort" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-products"
                   value="-price,brand"
                   data-component="query" placeholder="sort">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">fields</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Return only these JSON keys (exact names).</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">ITCODE,ITDESC,ITBRND,STOCK</code></p>
        
                                <input type="text"                    name="fields" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-products"
                   value="ITCODE,ITDESC,ITBRND,STOCK"
                   data-component="query" placeholder="fields">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">page</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">integer</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Page number.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">1</code></p>
        
                                <input type="number" step="any"                   name="page" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-products"
                   value="1"
                   data-component="query" placeholder="page">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">per_page</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">integer</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Items per page, max 500.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">100</code></p>
        
                                <input type="number" step="any"                   name="per_page" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-products"
                   value="100"
                   data-component="query" placeholder="per_page">
            </div>
                                            </div>
                
                            </form>

                    </div>

        
        <div id="code-GETapi-v2-products" class="min-w-0 space-y-5 bg-klever-dark p-5 sm:p-6 lg:rounded-none">
            <div id="example-requests-GETapi-v2-products">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex gap-1 overflow-x-auto rounded-lg bg-black/25 p-1" role="tablist">
                                                    <button type="button" role="tab" data-lang-tab="bash"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">cURL</button>
                                                    <button type="button" role="tab" data-lang-tab="javascript"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">JavaScript</button>
                                                    <button type="button" role="tab" data-lang-tab="php"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">PHP</button>
                                                    <button type="button" role="tab" data-lang-tab="python"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">Python</button>
                                            </div>
                    <button type="button" data-copy="example-requests-GETapi-v2-products" class="rounded-md px-2 py-1 text-xs font-medium text-slate-400 hover:bg-white/10 hover:text-white">Copy</button>
                </div>
                                    <div data-lang="bash" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-bash">curl --request GET \
    --get "https://api.hditsolutions.com/api/v2/products?filter%5Bbrand%5D=BR&amp;filter%5Byear%5D=2014-2016&amp;filter%5Bprice%5D%5Bgte%5D=300&amp;filter%5Bprice%5D%5Blte%5D=1000&amp;filter%5Bin_stock%5D=1&amp;filter%5Bsize%5D=205%2F55R16&amp;filter%5Bwarehouse%5D=002%2C003&amp;search=turanza+205&amp;sort=-price%2Cbrand&amp;fields=ITCODE%2CITDESC%2CITBRND%2CSTOCK&amp;page=1&amp;per_page=100" \
    --header "X-API-Key: {YOUR_API_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>                    </div>
                                    <div data-lang="javascript" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-javascript">const url = new URL(
    "https://api.hditsolutions.com/api/v2/products"
);

const params = {
    "filter[brand]": "BR",
    "filter[year]": "2014-2016",
    "filter[price][gte]": "300",
    "filter[price][lte]": "1000",
    "filter[in_stock]": "1",
    "filter[size]": "205/55R16",
    "filter[warehouse]": "002,003",
    "search": "turanza 205",
    "sort": "-price,brand",
    "fields": "ITCODE,ITDESC,ITBRND,STOCK",
    "page": "1",
    "per_page": "100",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "X-API-Key": "{YOUR_API_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre>                    </div>
                                    <div data-lang="php" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'https://api.hditsolutions.com/api/v2/products';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'X-API-Key' =&gt; '{YOUR_API_KEY}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
        'query' =&gt; [
            'filter[brand]' =&gt; 'BR',
            'filter[year]' =&gt; '2014-2016',
            'filter[price][gte]' =&gt; '300',
            'filter[price][lte]' =&gt; '1000',
            'filter[in_stock]' =&gt; '1',
            'filter[size]' =&gt; '205/55R16',
            'filter[warehouse]' =&gt; '002,003',
            'search' =&gt; 'turanza 205',
            'sort' =&gt; '-price,brand',
            'fields' =&gt; 'ITCODE,ITDESC,ITBRND,STOCK',
            'page' =&gt; '1',
            'per_page' =&gt; '100',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre>                    </div>
                                    <div data-lang="python" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-python">import requests
import json

url = 'https://api.hditsolutions.com/api/v2/products'
params = {
  'filter[brand]': 'BR',
  'filter[year]': '2014-2016',
  'filter[price][gte]': '300',
  'filter[price][lte]': '1000',
  'filter[in_stock]': '1',
  'filter[size]': '205/55R16',
  'filter[warehouse]': '002,003',
  'search': 'turanza 205',
  'sort': '-price,brand',
  'fields': 'ITCODE,ITDESC,ITBRND,STOCK',
  'page': '1',
  'per_page': '100',
}
headers = {
  'X-API-Key': '{YOUR_API_KEY}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers, params=params)
response.json()</code></pre>                    </div>
                            </div>

            <div id="example-responses-GETapi-v2-products" class="space-y-4">
                                                            <div>
                            <p class="flex items-center gap-2 text-xs font-medium text-slate-400">
                                <span class="rounded-md px-1.5 py-0.5 font-mono font-semibold bg-emerald-400/15 text-emerald-300">200</span>
                                Example response
                            </p>
                                                            <details class="mt-2 text-xs text-slate-400">
                                    <summary class="cursor-pointer select-none hover:text-white">Response headers</summary>
                                    <pre class="mt-2 overflow-x-auto rounded-lg bg-black/30 p-3 font-mono text-slate-300"><code class="language-http">cache-control: must-revalidate, private
content-type: application/json
x-request-id: fdb7ebc9-6797-41db-8353-9ca35c3aac6f
x-api-version: 1.1.1
x-content-type-options: nosniff
referrer-policy: strict-origin-when-cross-origin
x-frame-options: SAMEORIGIN
permissions-policy: camera=(), microphone=(), geolocation=()
strict-transport-security: max-age=31536000; includeSubDomains
access-control-allow-origin: *
</code></pre>
                                </details>
                                                        <pre class="mt-2 max-h-96 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed ring-1 ring-white/10"> <code class="language-json">{
    &quot;data&quot;: [
        {
            &quot;ITCODE&quot;: &quot;10043&quot;,
            &quot;ITBRND&quot;: &quot;BR&quot;,
            &quot;ITDESC&quot;: &quot;BR 205/55R16 91W TURANZA T005 AO-2024 S&quot;,
            &quot;STOCK&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;10347&quot;,
            &quot;ITBRND&quot;: &quot;BR&quot;,
            &quot;ITDESC&quot;: &quot;BR 205/60R16 96W TURANZA T005A THAI-2026&quot;,
            &quot;STOCK&quot;: 4
        },
        {
            &quot;ITCODE&quot;: &quot;13450&quot;,
            &quot;ITBRND&quot;: &quot;BR&quot;,
            &quot;ITDESC&quot;: &quot;BR 205/55R16 91W TURANZA T005 *-2025&quot;,
            &quot;STOCK&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13830&quot;,
            &quot;ITBRND&quot;: &quot;BR&quot;,
            &quot;ITDESC&quot;: &quot;BR 205/55R16 91W TURANZA T005 AO-2025 S&quot;,
            &quot;STOCK&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;4310&quot;,
            &quot;ITBRND&quot;: &quot;BR&quot;,
            &quot;ITDESC&quot;: &quot;BR 205/65 R16 95H TURANZA T005A JAP-2026&quot;,
            &quot;STOCK&quot;: 0
        }
    ],
    &quot;meta&quot;: {
        &quot;page&quot;: 1,
        &quot;per_page&quot;: 100,
        &quot;total&quot;: 5,
        &quot;last_page&quot;: 1,
        &quot;feed_updated_at&quot;: &quot;2026-11-27T14:15:02+04:00&quot;
    },
    &quot;links&quot;: {
        &quot;first&quot;: &quot;https://api.hditsolutions.com/api/v2/products?filter%5Bbrand%5D=BR&amp;filter%5Byear%5D=2014-2016&amp;filter%5Bprice%5D%5Bgte%5D=300&amp;filter%5Bprice%5D%5Blte%5D=1000&amp;filter%5Bin_stock%5D=1&amp;filter%5Bsize%5D=205%2F55R16&amp;filter%5Bwarehouse%5D=002%2C003&amp;search=turanza%20205&amp;sort=-price%2Cbrand&amp;fields=ITCODE%2CITDESC%2CITBRND%2CSTOCK&amp;page=1&amp;per_page=100&quot;,
        &quot;last&quot;: &quot;https://api.hditsolutions.com/api/v2/products?filter%5Bbrand%5D=BR&amp;filter%5Byear%5D=2014-2016&amp;filter%5Bprice%5D%5Bgte%5D=300&amp;filter%5Bprice%5D%5Blte%5D=1000&amp;filter%5Bin_stock%5D=1&amp;filter%5Bsize%5D=205%2F55R16&amp;filter%5Bwarehouse%5D=002%2C003&amp;search=turanza%20205&amp;sort=-price%2Cbrand&amp;fields=ITCODE%2CITDESC%2CITBRND%2CSTOCK&amp;page=1&amp;per_page=100&quot;,
        &quot;prev&quot;: null,
        &quot;next&quot;: null
    }
}</code></pre>
                        </div>
                                                </div>

            <div id="execution-results-GETapi-v2-products" hidden>
                <p class="text-xs font-medium text-emerald-300">Received response <span id="execution-response-status-GETapi-v2-products"></span></p>
                <pre class="mt-2 max-h-[28rem] overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-emerald-400/30"><code id="execution-response-content-GETapi-v2-products" data-empty-response-text="<Empty response>"></code></pre>
            </div>
            <div id="execution-error-GETapi-v2-products" hidden>
                <p class="text-xs font-medium text-rose-300">Request failed with error</p>
                <pre class="mt-2 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] text-rose-200 ring-1 ring-rose-400/30"><code id="execution-error-message-GETapi-v2-products">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </div>
        </div>
    </div>
</section>
                                    <section id="products-v2-GETapi-v2-products-download"
         class="scroll-mt-24 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200 dark:bg-slate-900 dark:ring-white/10">
    <div class="grid lg:grid-cols-2">

        
        <div class="min-w-0 p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-orange/10 text-orange ring-orange/30">X-API-Key required</span>
                            </div>
            <h2 class="mt-3 font-heading text-2xl font-semibold tracking-tight text-klever-navy dark:text-white">GET api/v2/products/download</h2>

                            <div class="mt-3 flex items-center gap-2 overflow-x-auto rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200 dark:bg-white/5 dark:ring-white/10">
                    <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-400/10 dark:text-emerald-300">GET</span>
                    <code class="whitespace-nowrap font-mono text-sm font-medium text-slate-800 dark:text-slate-100">/api/v2/products/download</code>
                </div>
            
            
            <form id="form-GETapi-v2-products-download" data-method="GET"
                  data-path="api/v2/products/download"
                  data-authed="1"
                  data-hasfiles="0"
                  data-isarraybody="0"
                  autocomplete="off"
                  onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-products-download', this);"
                  class="mt-6">

                                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" id="btn-tryout-GETapi-v2-products-download" onclick="tryItOut('GETapi-v2-products-download');"
                                class="rounded-lg bg-klever-navy px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue">Try it out ⚡</button>
                        <button type="submit" id="btn-executetryout-GETapi-v2-products-download" hidden
                                data-initial-text="Send Request 💥"
                                data-loading-text="⏱ Sending..."
                                class="rounded-lg bg-orange px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-orange/90 disabled:opacity-60">Send Request 💥</button>
                        <button type="button" id="btn-canceltryout-GETapi-v2-products-download" onclick="cancelTryOut('GETapi-v2-products-download');" hidden
                                class="rounded-lg px-3.5 py-2 text-sm font-semibold text-slate-600 ring-1 ring-slate-300 hover:bg-slate-50 dark:text-slate-300 dark:ring-white/20 dark:hover:bg-white/5">Cancel 🛑</button>
                    </div>
                
                                    <h3 class="mt-7 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Headers</h3>
                    <div class="mt-2 divide-y divide-slate-100 border-y border-slate-100 dark:divide-white/5 dark:border-white/5">
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">X-API-Key</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">{YOUR_API_KEY}</code></p>
        
                                <input type="text"                    name="X-API-Key" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15 auth-value" data-endpoint="GETapi-v2-products-download"
               value=""
                   data-component="header" placeholder="Paste your API key" autocomplete="off" spellcheck="false">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Content-Type</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Content-Type" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-products-download"
                   value="application/json"
                   data-component="header" placeholder="Content-Type">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Accept</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Accept" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-products-download"
                   value="application/json"
                   data-component="header" placeholder="Accept">
            </div>
                                            </div>
                
                
                
                            </form>

                    </div>

        
        <div id="code-GETapi-v2-products-download" class="min-w-0 space-y-5 bg-klever-dark p-5 sm:p-6 lg:rounded-none">
            <div id="example-requests-GETapi-v2-products-download">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex gap-1 overflow-x-auto rounded-lg bg-black/25 p-1" role="tablist">
                                                    <button type="button" role="tab" data-lang-tab="bash"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">cURL</button>
                                                    <button type="button" role="tab" data-lang-tab="javascript"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">JavaScript</button>
                                                    <button type="button" role="tab" data-lang-tab="php"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">PHP</button>
                                                    <button type="button" role="tab" data-lang-tab="python"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">Python</button>
                                            </div>
                    <button type="button" data-copy="example-requests-GETapi-v2-products-download" class="rounded-md px-2 py-1 text-xs font-medium text-slate-400 hover:bg-white/10 hover:text-white">Copy</button>
                </div>
                                    <div data-lang="bash" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-bash">curl --request GET \
    --get "https://api.hditsolutions.com/api/v2/products/download" \
    --header "X-API-Key: {YOUR_API_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>                    </div>
                                    <div data-lang="javascript" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-javascript">const url = new URL(
    "https://api.hditsolutions.com/api/v2/products/download"
);

const headers = {
    "X-API-Key": "{YOUR_API_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre>                    </div>
                                    <div data-lang="php" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'https://api.hditsolutions.com/api/v2/products/download';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'X-API-Key' =&gt; '{YOUR_API_KEY}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre>                    </div>
                                    <div data-lang="python" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-python">import requests
import json

url = 'https://api.hditsolutions.com/api/v2/products/download'
headers = {
  'X-API-Key': '{YOUR_API_KEY}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers)
response.json()</code></pre>                    </div>
                            </div>

            <div id="example-responses-GETapi-v2-products-download" class="space-y-4">
                                                                </div>

            <div id="execution-results-GETapi-v2-products-download" hidden>
                <p class="text-xs font-medium text-emerald-300">Received response <span id="execution-response-status-GETapi-v2-products-download"></span></p>
                <pre class="mt-2 max-h-[28rem] overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-emerald-400/30"><code id="execution-response-content-GETapi-v2-products-download" data-empty-response-text="<Empty response>"></code></pre>
            </div>
            <div id="execution-error-GETapi-v2-products-download" hidden>
                <p class="text-xs font-medium text-rose-300">Request failed with error</p>
                <pre class="mt-2 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] text-rose-200 ring-1 ring-rose-400/30"><code id="execution-error-message-GETapi-v2-products-download">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </div>
        </div>
    </div>
</section>
                                    <section id="products-v2-GETapi-v2-products--itemCode-"
         class="scroll-mt-24 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200 dark:bg-slate-900 dark:ring-white/10">
    <div class="grid lg:grid-cols-2">

        
        <div class="min-w-0 p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-orange/10 text-orange ring-orange/30">X-API-Key required</span>
                            </div>
            <h2 class="mt-3 font-heading text-2xl font-semibold tracking-tight text-klever-navy dark:text-white">Get one product</h2>

                            <div class="mt-3 flex items-center gap-2 overflow-x-auto rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200 dark:bg-white/5 dark:ring-white/10">
                    <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-400/10 dark:text-emerald-300">GET</span>
                    <code class="whitespace-nowrap font-mono text-sm font-medium text-slate-800 dark:text-slate-100">/api/v2/products/{itemCode}</code>
                </div>
            
                            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-5 text-[15px]"><p>One product exactly as in the product file.</p></div>
            
            <form id="form-GETapi-v2-products--itemCode-" data-method="GET"
                  data-path="api/v2/products/{itemCode}"
                  data-authed="1"
                  data-hasfiles="0"
                  data-isarraybody="0"
                  autocomplete="off"
                  onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-products--itemCode-', this);"
                  class="mt-6">

                                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" id="btn-tryout-GETapi-v2-products--itemCode-" onclick="tryItOut('GETapi-v2-products--itemCode-');"
                                class="rounded-lg bg-klever-navy px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue">Try it out ⚡</button>
                        <button type="submit" id="btn-executetryout-GETapi-v2-products--itemCode-" hidden
                                data-initial-text="Send Request 💥"
                                data-loading-text="⏱ Sending..."
                                class="rounded-lg bg-orange px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-orange/90 disabled:opacity-60">Send Request 💥</button>
                        <button type="button" id="btn-canceltryout-GETapi-v2-products--itemCode-" onclick="cancelTryOut('GETapi-v2-products--itemCode-');" hidden
                                class="rounded-lg px-3.5 py-2 text-sm font-semibold text-slate-600 ring-1 ring-slate-300 hover:bg-slate-50 dark:text-slate-300 dark:ring-white/20 dark:hover:bg-white/5">Cancel 🛑</button>
                    </div>
                
                                    <h3 class="mt-7 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Headers</h3>
                    <div class="mt-2 divide-y divide-slate-100 border-y border-slate-100 dark:divide-white/5 dark:border-white/5">
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">X-API-Key</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">{YOUR_API_KEY}</code></p>
        
                                <input type="text"                    name="X-API-Key" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15 auth-value" data-endpoint="GETapi-v2-products--itemCode-"
               value=""
                   data-component="header" placeholder="Paste your API key" autocomplete="off" spellcheck="false">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Content-Type</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Content-Type" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-products--itemCode-"
                   value="application/json"
                   data-component="header" placeholder="Content-Type">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Accept</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Accept" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-products--itemCode-"
                   value="application/json"
                   data-component="header" placeholder="Accept">
            </div>
                                            </div>
                
                                    <h3 class="mt-7 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">URL Parameters</h3>
                    <div class="mt-2 divide-y divide-slate-100 border-y border-slate-100 dark:divide-white/5 dark:border-white/5">
                                                    <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">itemCode</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>        <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">/^^</code></p>
        
                                <input type="text"                    name="itemCode" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-products--itemCode-"
                   value="/^^"
                   data-component="url" placeholder="itemCode">
            </div>
                                                    <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">item_code</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>        <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>The item code.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">00001</code></p>
        
                                <input type="text"                    name="item_code" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-products--itemCode-"
                   value="00001"
                   data-component="url" placeholder="item_code">
            </div>
                                            </div>
                
                
                            </form>

                    </div>

        
        <div id="code-GETapi-v2-products--itemCode-" class="min-w-0 space-y-5 bg-klever-dark p-5 sm:p-6 lg:rounded-none">
            <div id="example-requests-GETapi-v2-products--itemCode-">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex gap-1 overflow-x-auto rounded-lg bg-black/25 p-1" role="tablist">
                                                    <button type="button" role="tab" data-lang-tab="bash"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">cURL</button>
                                                    <button type="button" role="tab" data-lang-tab="javascript"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">JavaScript</button>
                                                    <button type="button" role="tab" data-lang-tab="php"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">PHP</button>
                                                    <button type="button" role="tab" data-lang-tab="python"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">Python</button>
                                            </div>
                    <button type="button" data-copy="example-requests-GETapi-v2-products--itemCode-" class="rounded-md px-2 py-1 text-xs font-medium text-slate-400 hover:bg-white/10 hover:text-white">Copy</button>
                </div>
                                    <div data-lang="bash" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-bash">curl --request GET \
    --get "https://api.hditsolutions.com/api/v2/products//^^" \
    --header "X-API-Key: {YOUR_API_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>                    </div>
                                    <div data-lang="javascript" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-javascript">const url = new URL(
    "https://api.hditsolutions.com/api/v2/products//^^"
);

const headers = {
    "X-API-Key": "{YOUR_API_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre>                    </div>
                                    <div data-lang="php" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'https://api.hditsolutions.com/api/v2/products//^^';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'X-API-Key' =&gt; '{YOUR_API_KEY}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre>                    </div>
                                    <div data-lang="python" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-python">import requests
import json

url = 'https://api.hditsolutions.com/api/v2/products//^^'
headers = {
  'X-API-Key': '{YOUR_API_KEY}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers)
response.json()</code></pre>                    </div>
                            </div>

            <div id="example-responses-GETapi-v2-products--itemCode-" class="space-y-4">
                                                            <div>
                            <p class="flex items-center gap-2 text-xs font-medium text-slate-400">
                                <span class="rounded-md px-1.5 py-0.5 font-mono font-semibold bg-amber-400/15 text-amber-300">404</span>
                                Example response
                            </p>
                                                            <details class="mt-2 text-xs text-slate-400">
                                    <summary class="cursor-pointer select-none hover:text-white">Response headers</summary>
                                    <pre class="mt-2 overflow-x-auto rounded-lg bg-black/30 p-3 font-mono text-slate-300"><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-request-id: aecb424c-a167-494f-bb67-e5fc6cae380d
x-api-version: 1.1.1
x-content-type-options: nosniff
referrer-policy: strict-origin-when-cross-origin
x-frame-options: SAMEORIGIN
permissions-policy: camera=(), microphone=(), geolocation=()
strict-transport-security: max-age=31536000; includeSubDomains
access-control-allow-origin: *
</code></pre>
                                </details>
                                                        <pre class="mt-2 max-h-96 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed ring-1 ring-white/10"> <code class="language-json">{
    &quot;error&quot;: {
        &quot;code&quot;: &quot;NOT_FOUND&quot;,
        &quot;message&quot;: &quot;Unknown endpoint. See /docs.&quot;,
        &quot;request_id&quot;: &quot;aecb424c-a167-494f-bb67-e5fc6cae380d&quot;
    }
}</code></pre>
                        </div>
                                                </div>

            <div id="execution-results-GETapi-v2-products--itemCode-" hidden>
                <p class="text-xs font-medium text-emerald-300">Received response <span id="execution-response-status-GETapi-v2-products--itemCode-"></span></p>
                <pre class="mt-2 max-h-[28rem] overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-emerald-400/30"><code id="execution-response-content-GETapi-v2-products--itemCode-" data-empty-response-text="<Empty response>"></code></pre>
            </div>
            <div id="execution-error-GETapi-v2-products--itemCode-" hidden>
                <p class="text-xs font-medium text-rose-300">Request failed with error</p>
                <pre class="mt-2 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] text-rose-200 ring-1 ring-rose-400/30"><code id="execution-error-message-GETapi-v2-products--itemCode-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </div>
        </div>
    </div>
</section>
                                    </div>
    </section>
    <section class="mt-16">
        <h1 id="stock-v2" class="scroll-mt-24 font-heading text-3xl font-bold tracking-tight text-klever-navy dark:text-white">Stock (v2)</h1>
                    <div class="{{ \App\Support\DocsStyle::PROSE }} mt-3 text-slate-600 dark:text-slate-400"><p>Same as v1, but only stock rows of products from <strong>2015 onward</strong> (year = <code>ITSCAT</code>).</p></div>
        
        <div class="mt-6 space-y-8">
                                                                <section id="stock-v2-GETapi-v2-stock"
         class="scroll-mt-24 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200 dark:bg-slate-900 dark:ring-white/10">
    <div class="grid lg:grid-cols-2">

        
        <div class="min-w-0 p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-orange/10 text-orange ring-orange/30">X-API-Key required</span>
                            </div>
            <h2 class="mt-3 font-heading text-2xl font-semibold tracking-tight text-klever-navy dark:text-white">List stock rows</h2>

                            <div class="mt-3 flex items-center gap-2 overflow-x-auto rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200 dark:bg-white/5 dark:ring-white/10">
                    <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-400/10 dark:text-emerald-300">GET</span>
                    <code class="whitespace-nowrap font-mono text-sm font-medium text-slate-800 dark:text-slate-100">/api/v2/stock</code>
                </div>
            
            
            <form id="form-GETapi-v2-stock" data-method="GET"
                  data-path="api/v2/stock"
                  data-authed="1"
                  data-hasfiles="0"
                  data-isarraybody="0"
                  autocomplete="off"
                  onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-stock', this);"
                  class="mt-6">

                                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" id="btn-tryout-GETapi-v2-stock" onclick="tryItOut('GETapi-v2-stock');"
                                class="rounded-lg bg-klever-navy px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue">Try it out ⚡</button>
                        <button type="submit" id="btn-executetryout-GETapi-v2-stock" hidden
                                data-initial-text="Send Request 💥"
                                data-loading-text="⏱ Sending..."
                                class="rounded-lg bg-orange px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-orange/90 disabled:opacity-60">Send Request 💥</button>
                        <button type="button" id="btn-canceltryout-GETapi-v2-stock" onclick="cancelTryOut('GETapi-v2-stock');" hidden
                                class="rounded-lg px-3.5 py-2 text-sm font-semibold text-slate-600 ring-1 ring-slate-300 hover:bg-slate-50 dark:text-slate-300 dark:ring-white/20 dark:hover:bg-white/5">Cancel 🛑</button>
                    </div>
                
                                    <h3 class="mt-7 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Headers</h3>
                    <div class="mt-2 divide-y divide-slate-100 border-y border-slate-100 dark:divide-white/5 dark:border-white/5">
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">X-API-Key</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">{YOUR_API_KEY}</code></p>
        
                                <input type="text"                    name="X-API-Key" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15 auth-value" data-endpoint="GETapi-v2-stock"
               value=""
                   data-component="header" placeholder="Paste your API key" autocomplete="off" spellcheck="false">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Content-Type</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Content-Type" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-stock"
                   value="application/json"
                   data-component="header" placeholder="Content-Type">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Accept</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Accept" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-stock"
                   value="application/json"
                   data-component="header" placeholder="Accept">
            </div>
                                            </div>
                
                
                                    <h3 class="mt-7 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Query Parameters</h3>
                    <div class="mt-2 divide-y divide-slate-100 border-y border-slate-100 dark:divide-white/5 dark:border-white/5">
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">filter[item_code]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>One or more item codes.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">00001,00002</code></p>
        
                                <input type="text"                    name="filter[item_code]" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-stock"
                   value="00001,00002"
                   data-component="query" placeholder="filter[item_code]">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">filter[warehouse]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>One or more warehouses (001–007).</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">002</code></p>
        
                                <input type="text"                    name="filter[warehouse]" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-stock"
                   value="002"
                   data-component="query" placeholder="filter[warehouse]">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">filter[quantity][gte]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">number</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Minimum quantity.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">1</code></p>
        
                                <input type="number" step="any"                   name="filter[quantity][gte]" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-stock"
                   value="1"
                   data-component="query" placeholder="filter[quantity][gte]">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">filter[quantity][lte]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">number</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Maximum quantity.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">100</code></p>
        
                                <input type="number" step="any"                   name="filter[quantity][lte]" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-stock"
                   value="100"
                   data-component="query" placeholder="filter[quantity][lte]">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">page</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">integer</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Page number.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">1</code></p>
        
                                <input type="number" step="any"                   name="page" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-stock"
                   value="1"
                   data-component="query" placeholder="page">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">per_page</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">integer</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Rows per page, max 500.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">100</code></p>
        
                                <input type="number" step="any"                   name="per_page" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-stock"
                   value="100"
                   data-component="query" placeholder="per_page">
            </div>
                                            </div>
                
                            </form>

                    </div>

        
        <div id="code-GETapi-v2-stock" class="min-w-0 space-y-5 bg-klever-dark p-5 sm:p-6 lg:rounded-none">
            <div id="example-requests-GETapi-v2-stock">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex gap-1 overflow-x-auto rounded-lg bg-black/25 p-1" role="tablist">
                                                    <button type="button" role="tab" data-lang-tab="bash"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">cURL</button>
                                                    <button type="button" role="tab" data-lang-tab="javascript"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">JavaScript</button>
                                                    <button type="button" role="tab" data-lang-tab="php"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">PHP</button>
                                                    <button type="button" role="tab" data-lang-tab="python"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">Python</button>
                                            </div>
                    <button type="button" data-copy="example-requests-GETapi-v2-stock" class="rounded-md px-2 py-1 text-xs font-medium text-slate-400 hover:bg-white/10 hover:text-white">Copy</button>
                </div>
                                    <div data-lang="bash" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-bash">curl --request GET \
    --get "https://api.hditsolutions.com/api/v2/stock?filter%5Bitem_code%5D=00001%2C00002&amp;filter%5Bwarehouse%5D=002&amp;filter%5Bquantity%5D%5Bgte%5D=1&amp;filter%5Bquantity%5D%5Blte%5D=100&amp;page=1&amp;per_page=100" \
    --header "X-API-Key: {YOUR_API_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>                    </div>
                                    <div data-lang="javascript" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-javascript">const url = new URL(
    "https://api.hditsolutions.com/api/v2/stock"
);

const params = {
    "filter[item_code]": "00001,00002",
    "filter[warehouse]": "002",
    "filter[quantity][gte]": "1",
    "filter[quantity][lte]": "100",
    "page": "1",
    "per_page": "100",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "X-API-Key": "{YOUR_API_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre>                    </div>
                                    <div data-lang="php" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'https://api.hditsolutions.com/api/v2/stock';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'X-API-Key' =&gt; '{YOUR_API_KEY}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
        'query' =&gt; [
            'filter[item_code]' =&gt; '00001,00002',
            'filter[warehouse]' =&gt; '002',
            'filter[quantity][gte]' =&gt; '1',
            'filter[quantity][lte]' =&gt; '100',
            'page' =&gt; '1',
            'per_page' =&gt; '100',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre>                    </div>
                                    <div data-lang="python" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-python">import requests
import json

url = 'https://api.hditsolutions.com/api/v2/stock'
params = {
  'filter[item_code]': '00001,00002',
  'filter[warehouse]': '002',
  'filter[quantity][gte]': '1',
  'filter[quantity][lte]': '100',
  'page': '1',
  'per_page': '100',
}
headers = {
  'X-API-Key': '{YOUR_API_KEY}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers, params=params)
response.json()</code></pre>                    </div>
                            </div>

            <div id="example-responses-GETapi-v2-stock" class="space-y-4">
                                                            <div>
                            <p class="flex items-center gap-2 text-xs font-medium text-slate-400">
                                <span class="rounded-md px-1.5 py-0.5 font-mono font-semibold bg-emerald-400/15 text-emerald-300">200</span>
                                Example response
                            </p>
                                                            <details class="mt-2 text-xs text-slate-400">
                                    <summary class="cursor-pointer select-none hover:text-white">Response headers</summary>
                                    <pre class="mt-2 overflow-x-auto rounded-lg bg-black/30 p-3 font-mono text-slate-300"><code class="language-http">cache-control: must-revalidate, private
content-type: application/json
x-request-id: bee2eee0-fc7d-4171-894d-a3793b9ac6d9
x-api-version: 1.1.1
x-content-type-options: nosniff
referrer-policy: strict-origin-when-cross-origin
x-frame-options: SAMEORIGIN
permissions-policy: camera=(), microphone=(), geolocation=()
strict-transport-security: max-age=31536000; includeSubDomains
access-control-allow-origin: *
</code></pre>
                                </details>
                                                        <pre class="mt-2 max-h-96 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed ring-1 ring-white/10"> <code class="language-json">{
    &quot;data&quot;: [
        {
            &quot;ITCODE&quot;: &quot;10063&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 805.019,
            &quot;OPSTK&quot;: 20,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13716&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 820,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 4,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13409&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 435,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12452&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 251.41,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 4,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12541&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 87.792,
            &quot;OPSTK&quot;: 5,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12686&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 380,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12665&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 600,
            &quot;OPSTK&quot;: 2,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13050&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 531.8269,
            &quot;OPSTK&quot;: 13,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;1752&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 642.255,
            &quot;OPSTK&quot;: 2,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;9640&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 191.96,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 1,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12349&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 140.2077,
            &quot;OPSTK&quot;: 31,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;5019&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 406.3633,
            &quot;OPSTK&quot;: 12,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13374&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;005&quot;,
            &quot;OPRATE&quot;: 256.76,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;1533&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;005&quot;,
            &quot;OPRATE&quot;: 117.07,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13385&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 1050,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12429&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 60.81,
            &quot;OPSTK&quot;: 2,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13417&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 579.0913,
            &quot;OPSTK&quot;: 40,
            &quot;STOCK&quot;: 8,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12521&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 392.3417,
            &quot;OPSTK&quot;: 12,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;10553&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 128.59,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13309&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 864.705,
            &quot;OPSTK&quot;: 2,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13537&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 912.765,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;4834&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 869.26,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12923&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 231.0142,
            &quot;OPSTK&quot;: 26,
            &quot;STOCK&quot;: 1,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12569&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 325.7325,
            &quot;OPSTK&quot;: 8,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12566&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 251.6687,
            &quot;OPSTK&quot;: 38,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12983&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 398.18,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12790&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 100.745,
            &quot;OPSTK&quot;: 8,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13688&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 175,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13591&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 296.88,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 2,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13819&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 440,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;3042&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 670,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;11288&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;002&quot;,
            &quot;OPRATE&quot;: 235,
            &quot;OPSTK&quot;: 2,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;1211&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 200,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13386&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 880,
            &quot;OPSTK&quot;: 2,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12242&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 175.3238,
            &quot;OPSTK&quot;: 8,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;5030&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;002&quot;,
            &quot;OPRATE&quot;: 175.81,
            &quot;OPSTK&quot;: 2,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13012&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 260,
            &quot;OPSTK&quot;: 11,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12412&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 142.535,
            &quot;OPSTK&quot;: 2,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12792&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;007&quot;,
            &quot;OPRATE&quot;: 126.1932,
            &quot;OPSTK&quot;: 28,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12626&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;002&quot;,
            &quot;OPRATE&quot;: 376.19,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12943&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 860,
            &quot;OPSTK&quot;: 6,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;1426&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 1405,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13347&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;002&quot;,
            &quot;OPRATE&quot;: 142.305,
            &quot;OPSTK&quot;: 2,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;5008&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;005&quot;,
            &quot;OPRATE&quot;: 50,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13598&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 196.36,
            &quot;OPSTK&quot;: 12,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12791&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;005&quot;,
            &quot;OPRATE&quot;: 102.04,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;10073&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 116.13,
            &quot;OPSTK&quot;: 2,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;10337&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 120,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;1771&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 313.1238,
            &quot;OPSTK&quot;: 8,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;11614&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 319.49,
            &quot;OPSTK&quot;: 6,
            &quot;STOCK&quot;: 1,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13125&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 537.47,
            &quot;OPSTK&quot;: 2,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;1139&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 256.298,
            &quot;OPSTK&quot;: 20,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;4064&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;003&quot;,
            &quot;OPRATE&quot;: 131.75,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 1,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12595&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 292.263,
            &quot;OPSTK&quot;: 10,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12973&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;002&quot;,
            &quot;OPRATE&quot;: 270,
            &quot;OPSTK&quot;: 6,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13216&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 515.625,
            &quot;OPSTK&quot;: 8,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;1738&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 160.15,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12956&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 855.792,
            &quot;OPSTK&quot;: 5,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13206&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 390,
            &quot;OPSTK&quot;: 8,
            &quot;STOCK&quot;: 8,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12683&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;002&quot;,
            &quot;OPRATE&quot;: 313.75,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;4445&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;003&quot;,
            &quot;OPRATE&quot;: 214.63,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 1,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13515&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 340,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13725&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 190,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13240&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 435,
            &quot;OPSTK&quot;: 26,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12279&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;005&quot;,
            &quot;OPRATE&quot;: 174.96,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;1516&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 155.92,
            &quot;OPSTK&quot;: 39,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12721&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;002&quot;,
            &quot;OPRATE&quot;: 297.33,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;9882&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 192.63,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12286&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 332.3624,
            &quot;OPSTK&quot;: 90,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;10367&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 86.21,
            &quot;OPSTK&quot;: 6,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;11482&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 404.4,
            &quot;OPSTK&quot;: 23,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13142&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 1175.6917,
            &quot;OPSTK&quot;: 6,
            &quot;STOCK&quot;: 4,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12964&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 909.7245,
            &quot;OPSTK&quot;: 11,
            &quot;STOCK&quot;: 6,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13440&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 513.95,
            &quot;OPSTK&quot;: 9,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12230&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 157.765,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12691&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 275,
            &quot;OPSTK&quot;: 2,
            &quot;STOCK&quot;: 2,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12266&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 181.515,
            &quot;OPSTK&quot;: 6,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;10176&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 661.0875,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13228&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 390,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12679&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 247.267,
            &quot;OPSTK&quot;: 10,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;1371&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 215,
            &quot;OPSTK&quot;: 2,
            &quot;STOCK&quot;: 2,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13618&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 196.36,
            &quot;OPSTK&quot;: 8,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;11528&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 464.0217,
            &quot;OPSTK&quot;: 12,
            &quot;STOCK&quot;: 20,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;1248&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 200,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 1,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12024&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 573.4952,
            &quot;OPSTK&quot;: 23,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13711&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 315,
            &quot;OPSTK&quot;: 12,
            &quot;STOCK&quot;: 6,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;11224&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 1181.25,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;1379&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;002&quot;,
            &quot;OPRATE&quot;: 201.58,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;10298&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;002&quot;,
            &quot;OPRATE&quot;: 128.4675,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12294&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;005&quot;,
            &quot;OPRATE&quot;: 263.89,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12826&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 127.8783,
            &quot;OPSTK&quot;: 12,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12374&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 63.5163,
            &quot;OPSTK&quot;: 8,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13026&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 440,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 1,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12017&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;001&quot;,
            &quot;OPRATE&quot;: 1100,
            &quot;OPSTK&quot;: 14,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13183&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 536.3325,
            &quot;OPSTK&quot;: 8,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12996&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;002&quot;,
            &quot;OPRATE&quot;: 400.8233,
            &quot;OPSTK&quot;: 3,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13559&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 728.53,
            &quot;OPSTK&quot;: 2,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;13653&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;003&quot;,
            &quot;OPRATE&quot;: 360.62,
            &quot;OPSTK&quot;: 1,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;12992&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 288.39,
            &quot;OPSTK&quot;: 6,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        },
        {
            &quot;ITCODE&quot;: &quot;11838&quot;,
            &quot;BATCHNO&quot;: &quot;&quot;,
            &quot;EXPDATE&quot;: null,
            &quot;STKLOC&quot;: &quot;004&quot;,
            &quot;OPRATE&quot;: 80.53,
            &quot;OPSTK&quot;: 4,
            &quot;STOCK&quot;: 0,
            &quot;OPVAL&quot;: 0,
            &quot;RESVSTK&quot;: 0,
            &quot;MNSTK&quot;: 0,
            &quot;SLNO&quot;: 0,
            &quot;ManfDate&quot;: null,
            &quot;AGE1&quot;: null,
            &quot;AGE2&quot;: null,
            &quot;AGE3&quot;: null,
            &quot;AGE4&quot;: null,
            &quot;WTD_AVG&quot;: 0
        }
    ],
    &quot;meta&quot;: {
        &quot;page&quot;: 1,
        &quot;per_page&quot;: 100,
        &quot;total&quot;: 9466,
        &quot;last_page&quot;: 95,
        &quot;feed_updated_at&quot;: &quot;2026-11-27T14:15:02+04:00&quot;
    },
    &quot;links&quot;: {
        &quot;first&quot;: &quot;https://api.hditsolutions.com/api/v2/stock?filter%5Bitem_code%5D=00001%2C00002&amp;filter%5Bwarehouse%5D=002&amp;filter%5Bquantity%5D%5Bgte%5D=1&amp;filter%5Bquantity%5D%5Blte%5D=100&amp;page=1&amp;per_page=100&quot;,
        &quot;last&quot;: &quot;https://api.hditsolutions.com/api/v2/stock?filter%5Bitem_code%5D=00001%2C00002&amp;filter%5Bwarehouse%5D=002&amp;filter%5Bquantity%5D%5Bgte%5D=1&amp;filter%5Bquantity%5D%5Blte%5D=100&amp;page=95&amp;per_page=100&quot;,
        &quot;prev&quot;: null,
        &quot;next&quot;: &quot;https://api.hditsolutions.com/api/v2/stock?filter%5Bitem_code%5D=00001%2C00002&amp;filter%5Bwarehouse%5D=002&amp;filter%5Bquantity%5D%5Bgte%5D=1&amp;filter%5Bquantity%5D%5Blte%5D=100&amp;page=2&amp;per_page=100&quot;
    }
}</code></pre>
                        </div>
                                                </div>

            <div id="execution-results-GETapi-v2-stock" hidden>
                <p class="text-xs font-medium text-emerald-300">Received response <span id="execution-response-status-GETapi-v2-stock"></span></p>
                <pre class="mt-2 max-h-[28rem] overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-emerald-400/30"><code id="execution-response-content-GETapi-v2-stock" data-empty-response-text="<Empty response>"></code></pre>
            </div>
            <div id="execution-error-GETapi-v2-stock" hidden>
                <p class="text-xs font-medium text-rose-300">Request failed with error</p>
                <pre class="mt-2 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] text-rose-200 ring-1 ring-rose-400/30"><code id="execution-error-message-GETapi-v2-stock">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </div>
        </div>
    </div>
</section>
                                    <section id="stock-v2-GETapi-v2-stock--itemCode-"
         class="scroll-mt-24 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200 dark:bg-slate-900 dark:ring-white/10">
    <div class="grid lg:grid-cols-2">

        
        <div class="min-w-0 p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-orange/10 text-orange ring-orange/30">X-API-Key required</span>
                            </div>
            <h2 class="mt-3 font-heading text-2xl font-semibold tracking-tight text-klever-navy dark:text-white">Stock for one item</h2>

                            <div class="mt-3 flex items-center gap-2 overflow-x-auto rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200 dark:bg-white/5 dark:ring-white/10">
                    <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-400/10 dark:text-emerald-300">GET</span>
                    <code class="whitespace-nowrap font-mono text-sm font-medium text-slate-800 dark:text-slate-100">/api/v2/stock/{itemCode}</code>
                </div>
            
            
            <form id="form-GETapi-v2-stock--itemCode-" data-method="GET"
                  data-path="api/v2/stock/{itemCode}"
                  data-authed="1"
                  data-hasfiles="0"
                  data-isarraybody="0"
                  autocomplete="off"
                  onsubmit="event.preventDefault(); executeTryOut('GETapi-v2-stock--itemCode-', this);"
                  class="mt-6">

                                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" id="btn-tryout-GETapi-v2-stock--itemCode-" onclick="tryItOut('GETapi-v2-stock--itemCode-');"
                                class="rounded-lg bg-klever-navy px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue">Try it out ⚡</button>
                        <button type="submit" id="btn-executetryout-GETapi-v2-stock--itemCode-" hidden
                                data-initial-text="Send Request 💥"
                                data-loading-text="⏱ Sending..."
                                class="rounded-lg bg-orange px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-orange/90 disabled:opacity-60">Send Request 💥</button>
                        <button type="button" id="btn-canceltryout-GETapi-v2-stock--itemCode-" onclick="cancelTryOut('GETapi-v2-stock--itemCode-');" hidden
                                class="rounded-lg px-3.5 py-2 text-sm font-semibold text-slate-600 ring-1 ring-slate-300 hover:bg-slate-50 dark:text-slate-300 dark:ring-white/20 dark:hover:bg-white/5">Cancel 🛑</button>
                    </div>
                
                                    <h3 class="mt-7 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Headers</h3>
                    <div class="mt-2 divide-y divide-slate-100 border-y border-slate-100 dark:divide-white/5 dark:border-white/5">
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">X-API-Key</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">{YOUR_API_KEY}</code></p>
        
                                <input type="text"                    name="X-API-Key" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15 auth-value" data-endpoint="GETapi-v2-stock--itemCode-"
               value=""
                   data-component="header" placeholder="Paste your API key" autocomplete="off" spellcheck="false">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Content-Type</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Content-Type" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-stock--itemCode-"
                   value="application/json"
                   data-component="header" placeholder="Content-Type">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">Accept</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Accept" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-stock--itemCode-"
                   value="application/json"
                   data-component="header" placeholder="Accept">
            </div>
                                            </div>
                
                                    <h3 class="mt-7 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">URL Parameters</h3>
                    <div class="mt-2 divide-y divide-slate-100 border-y border-slate-100 dark:divide-white/5 dark:border-white/5">
                                                    <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">itemCode</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>        <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">/^^</code></p>
        
                                <input type="text"                    name="itemCode" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-stock--itemCode-"
                   value="/^^"
                   data-component="url" placeholder="itemCode">
            </div>
                                                    <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">item_code</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>        <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

            <div class="{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>The item code.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">00001</code></p>
        
                                <input type="text"                    name="item_code" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v2-stock--itemCode-"
                   value="00001"
                   data-component="url" placeholder="item_code">
            </div>
                                            </div>
                
                
                            </form>

                    </div>

        
        <div id="code-GETapi-v2-stock--itemCode-" class="min-w-0 space-y-5 bg-klever-dark p-5 sm:p-6 lg:rounded-none">
            <div id="example-requests-GETapi-v2-stock--itemCode-">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex gap-1 overflow-x-auto rounded-lg bg-black/25 p-1" role="tablist">
                                                    <button type="button" role="tab" data-lang-tab="bash"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">cURL</button>
                                                    <button type="button" role="tab" data-lang-tab="javascript"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">JavaScript</button>
                                                    <button type="button" role="tab" data-lang-tab="php"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">PHP</button>
                                                    <button type="button" role="tab" data-lang-tab="python"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">Python</button>
                                            </div>
                    <button type="button" data-copy="example-requests-GETapi-v2-stock--itemCode-" class="rounded-md px-2 py-1 text-xs font-medium text-slate-400 hover:bg-white/10 hover:text-white">Copy</button>
                </div>
                                    <div data-lang="bash" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-bash">curl --request GET \
    --get "https://api.hditsolutions.com/api/v2/stock//^^" \
    --header "X-API-Key: {YOUR_API_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>                    </div>
                                    <div data-lang="javascript" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-javascript">const url = new URL(
    "https://api.hditsolutions.com/api/v2/stock//^^"
);

const headers = {
    "X-API-Key": "{YOUR_API_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre>                    </div>
                                    <div data-lang="php" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'https://api.hditsolutions.com/api/v2/stock//^^';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'X-API-Key' =&gt; '{YOUR_API_KEY}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre>                    </div>
                                    <div data-lang="python" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-python">import requests
import json

url = 'https://api.hditsolutions.com/api/v2/stock//^^'
headers = {
  'X-API-Key': '{YOUR_API_KEY}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers)
response.json()</code></pre>                    </div>
                            </div>

            <div id="example-responses-GETapi-v2-stock--itemCode-" class="space-y-4">
                                                            <div>
                            <p class="flex items-center gap-2 text-xs font-medium text-slate-400">
                                <span class="rounded-md px-1.5 py-0.5 font-mono font-semibold bg-amber-400/15 text-amber-300">404</span>
                                Example response
                            </p>
                                                            <details class="mt-2 text-xs text-slate-400">
                                    <summary class="cursor-pointer select-none hover:text-white">Response headers</summary>
                                    <pre class="mt-2 overflow-x-auto rounded-lg bg-black/30 p-3 font-mono text-slate-300"><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-request-id: 7b98a8c0-f78e-49ff-8599-ded05c4d56bf
x-api-version: 1.1.1
x-content-type-options: nosniff
referrer-policy: strict-origin-when-cross-origin
x-frame-options: SAMEORIGIN
permissions-policy: camera=(), microphone=(), geolocation=()
strict-transport-security: max-age=31536000; includeSubDomains
access-control-allow-origin: *
</code></pre>
                                </details>
                                                        <pre class="mt-2 max-h-96 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed ring-1 ring-white/10"> <code class="language-json">{
    &quot;error&quot;: {
        &quot;code&quot;: &quot;NOT_FOUND&quot;,
        &quot;message&quot;: &quot;Unknown endpoint. See /docs.&quot;,
        &quot;request_id&quot;: &quot;7b98a8c0-f78e-49ff-8599-ded05c4d56bf&quot;
    }
}</code></pre>
                        </div>
                                                </div>

            <div id="execution-results-GETapi-v2-stock--itemCode-" hidden>
                <p class="text-xs font-medium text-emerald-300">Received response <span id="execution-response-status-GETapi-v2-stock--itemCode-"></span></p>
                <pre class="mt-2 max-h-[28rem] overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-emerald-400/30"><code id="execution-response-content-GETapi-v2-stock--itemCode-" data-empty-response-text="<Empty response>"></code></pre>
            </div>
            <div id="execution-error-GETapi-v2-stock--itemCode-" hidden>
                <p class="text-xs font-medium text-rose-300">Request failed with error</p>
                <pre class="mt-2 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] text-rose-200 ring-1 ring-rose-400/30"><code id="execution-error-message-GETapi-v2-stock--itemCode-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
            </div>
        </div>
    </div>
</section>
                                    </div>
    </section>

                    <article class="{{ \App\Support\DocsStyle::PROSE }} mt-10 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200 sm:p-10 dark:bg-slate-900 dark:ring-white/10"><h1 id="api-changelog">API changelog</h1>
<p>Current API version <strong>1.1.1</strong>, also sent in every response as <code>X-API-Version</code>. Breaking changes only ship in a new major version (a new <code>/v2</code> URL); <code>/v1</code> keeps running for at least 6 months after that.</p>
<h2 id="111-2026-11-28">1.1.1 (2026-11-28)</h2>
<p><strong>Removed</strong></p>
<ul>
<li>Stock-location limits per account: every API account sees all locations again (products, stock rows, <code>/filters</code>, the full download and <code>STOCK</code> cover every location).</li>
</ul>
<h2 id="110-2026-11-28">1.1.0 (2026-11-28)</h2>
<p><strong>Added</strong></p>
<ul>
<li><strong>API v2</strong> (<code>/api/v2/…</code>): same endpoints and filters as v1, but only products from <strong>2015 onward</strong> (year = <code>ITSCAT</code>) in products, the full download and stock. v1 keeps every product.</li>
<li><code>filter[year]</code> (<code>ITSCAT</code>): one year (<code>filter[year]=2026</code>), a range (<code>filter[year]=2014-2016</code>, <code>filter[year][between]=2014,2016</code>) or <code>[gte]</code> / <code>[lte]</code>.</li>
<li>Any number filter accepts a <code>from-to</code> range, e.g. <code>filter[CPRICE1]=300-600</code>.</li>
<li>Filter and sort on <strong>any JSON key</strong> of the product file by its own name, e.g. <code>filter[WPRICE][gte]=500</code>, <code>sort=-WPRICE</code>.</li>
<li>Accounts can be limited to <strong>stock locations</strong>: products, stock rows, <code>/filters</code> warehouse values and the full download only cover those locations.</li>
</ul>
<p><strong>Changed</strong></p>
<ul>
<li>Products and stock rows are returned <strong>exactly as in the JSON files</strong> (original keys such as <code>ITCODE</code>, <code>ITDESC</code>, <code>STKLOC</code>, original values).</li>
<li>For accounts limited to stock locations, a product's <code>STOCK</code> is the stock at those locations.</li>
</ul>
<h2 id="100-2026-11-14">1.0.0 (2026-11-14)</h2>
<p><strong>Added</strong></p>
<ul>
<li><code>GET /api/v1/products</code> with filtering on every visible field, search, multi-field sort, <code>fields=</code>, <code>include=stocks</code> and pagination (max 500 per page).</li>
<li><code>GET /api/v1/products/{item_code}</code> with stock per warehouse.</li>
<li><code>GET /api/v1/products/download</code>: full catalogue as one pre-built gzip file (recommended sync method).</li>
<li><code>GET /api/v1/stock</code> and <code>GET /api/v1/stock/{item_code}</code>: raw stock rows, including items without a product.</li>
<li><code>GET /api/v1/filters</code>: available filter values with counts, and min/max for number fields.</li>
<li><code>GET /api/v1/me</code>, <code>GET /api/v1/me/usage</code>, <code>GET /api/v1/feed/status</code>, <code>GET /api/v1/changelog</code>, <code>GET /api/v1/health</code>.</li>
<li><code>ETag</code> / <code>304 Not Modified</code> on every data endpoint; <code>X-Request-Id</code> on every response.</li>
</ul></article>
        
        <footer class="mt-16 flex flex-col gap-2 border-t border-slate-200 pt-6 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between dark:border-white/10">
            <p>API v{{ config('api.contract_version') }}</p>
            <p>Support <a href="mailto:{{ \App\Support\Settings::get('support_email') }}" class="font-medium text-blue hover:underline dark:text-sky-300">{{ \App\Support\Settings::get('support_email') }}</a> · API v1.1.0 · Last updated: November 28, 2026</p>
        </footer>
    </div>
</main>


<script src="/docs/prefill.js" defer></script>
</body>
</html>
