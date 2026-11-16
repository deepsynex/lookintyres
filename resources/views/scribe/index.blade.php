<!doctype html>
<html lang="en" class="h-full scroll-smooth scroll-pt-20 motion-reduce:scroll-auto">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Klever Item API · Documentation</title>
    <meta name="description" content="Klever Item API: tyre catalogue, prices and stock.">
    <link rel="icon" href="/images/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@500;600;700&family=Work+Sans:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/docs.css', 'resources/js/docs.js'])

    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js" defer></script>
    <script>
        var tryItOutBaseUrl = "https://api.hditsolutions.com";
        var useCsrf = Boolean();
        var csrfUrl = "/sanctum/csrf-cookie";
    </script>
    <script src="{{ asset("/vendor/scribe/js/tryitout-5.11.0.js") }}" defer></script>
</head>

<body class="h-full bg-paper font-sans text-body antialiased dark:bg-slate-950 dark:text-slate-300"
      data-languages="[&quot;bash&quot;,&quot;javascript&quot;,&quot;php&quot;,&quot;python&quot;]">


<header class="sticky top-0 z-40 border-b border-slate-200 bg-white/90 backdrop-blur dark:border-white/10 dark:bg-slate-900/90">
    <div class="flex h-16 items-center gap-4 px-4 lg:pl-80 lg:pr-8">
        <button id="docs-menu" type="button" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden dark:text-slate-300 dark:hover:bg-white/10" aria-label="Open menu">
            <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
        </button>
        <a href="#" class="flex items-center gap-2 lg:hidden">
            <img src="/images/klever-logo.svg" alt="Klever" class="h-7 dark:hidden">
            <img src="/images/klever-logo-white.svg" alt="Klever" class="hidden h-7 dark:block">
        </a>

        <div class="relative hidden max-w-md flex-1 sm:block">
            <svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 10.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0Z"/></svg>
            <input id="docs-search" type="search" placeholder="Search endpoints…  ( / )"
                   class="w-full rounded-lg border-0 bg-slate-100 py-2 pl-9 pr-3 text-sm text-slate-900 ring-1 ring-transparent placeholder:text-slate-400 focus:bg-white focus:ring-blue dark:bg-white/10 dark:text-white dark:focus:bg-white/15">
        </div>

        <nav class="ml-auto flex items-center gap-1 text-sm font-medium">
            <span class="hidden rounded-full bg-navy/10 px-2.5 py-1 font-mono text-xs font-semibold text-navy md:inline dark:bg-white/10 dark:text-sky-200">v{{ config('api.contract_version') }}</span>
                            <a href="{{ route("scribe.postman") }}" class="hidden rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-100 hover:text-navy md:block dark:text-slate-300 dark:hover:bg-white/10">Postman</a>
                                        <a href="{{ route("scribe.openapi") }}" class="hidden rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-100 hover:text-navy md:block dark:text-slate-300 dark:hover:bg-white/10">OpenAPI</a>
                        <a href="#api-changelog" class="hidden rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-100 hover:text-navy md:block dark:text-slate-300 dark:hover:bg-white/10">Changelog</a>
            <a href="/" class="rounded-lg bg-orange px-3.5 py-2 text-white shadow-sm hover:bg-orange/90">Customer portal</a>
        </nav>
    </div>
</header>

<div id="docs-backdrop" class="fixed inset-0 z-40 bg-slate-950/50 lg:hidden" hidden></div>

<aside id="docs-sidebar"
       class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col bg-ink text-tint transition-transform duration-200 lg:translate-x-0">
    <div class="flex h-16 shrink-0 items-center gap-2 border-b border-white/10 px-5">
        <img src="/images/klever-logo-white.svg" alt="Klever" class="h-7">
        <span class="rounded-md bg-orange/15 px-2 py-0.5 text-[11px] font-semibold uppercase tracking-wider text-orange">API docs</span>
    </div>

    <nav class="flex-1 overflow-y-auto px-3 py-5 text-sm" aria-label="Documentation">
                    <div class="mb-5" data-nav-group>
                <a href="#introduction" data-nav-title
                   class="block rounded-md px-2 py-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400 hover:text-white aria-[current=true]:text-orange">Introduction</a>
                                    <ul class="mt-1 space-y-0.5">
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
                                <a href="#fields"
                                   class="block rounded-md px-2 py-1.5 text-tint transition hover:bg-white/10 hover:text-white aria-[current=true]:bg-white/15 aria-[current=true]:font-medium aria-[current=true]:text-white">Fields</a>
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
                                   class="block rounded-md px-2 py-1.5 text-tint transition hover:bg-white/10 hover:text-white aria-[current=true]:bg-white/15 aria-[current=true]:font-medium aria-[current=true]:text-white">Download full catalogue</a>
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
                <a href="#api-changelog" data-nav-title
                   class="block rounded-md px-2 py-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400 hover:text-white aria-[current=true]:text-orange">API changelog</a>
                                    <ul class="mt-1 space-y-0.5">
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
                <p class="pt-1 text-slate-500">API v1.0.0 · Last updated: November 16, 2026</p>
    </div>
</aside>

<main class="px-4 pb-24 pt-8 lg:pl-80 lg:pr-8">
    <div class="mx-auto max-w-6xl">
        
        <div class="mb-10 overflow-hidden rounded-3xl bg-gradient-to-br from-navy via-blue to-ink px-6 py-10 text-white shadow-lg sm:px-10">
            <p class="text-sm font-semibold uppercase tracking-widest text-tint">Klever · API reference</p>
            <h1 class="mt-2 font-heading text-4xl font-bold tracking-tight sm:text-5xl">Klever Item API</h1>
            <p class="mt-3 max-w-2xl text-tint">Tyre catalogue, prices and stock — refreshed about every 30 minutes. Read-only, JSON, <code class="rounded bg-white/10 px-1.5 py-0.5 font-mono text-sm text-white">GET</code> only.</p>
            <div class="mt-6 flex flex-wrap gap-3 text-sm">
                <code class="rounded-lg bg-black/25 px-3 py-2 font-mono text-white ring-1 ring-white/15">https://api.hditsolutions.com/api/v1</code>
                <a href="#products" class="rounded-lg bg-orange px-4 py-2 font-semibold text-white hover:bg-orange/90">Browse endpoints →</a>
            </div>
        </div>

        <article class="prose-klever rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200 sm:p-10 dark:bg-slate-900 dark:ring-white/10">
            <h1 id="introduction">Introduction</h1>
<p>Read-only tyre catalogue, prices and stock, refreshed about every 30 minutes.</p>
<aside>
    <strong>Base URL</strong>: <code>https://api.hditsolutions.com</code>
</aside>
<p>The <strong>Klever Item API</strong> gives you read-only access to the tyre catalogue, prices and stock.
The feed is refreshed about <strong>every 30 minutes</strong>; every response carries <code>feed_updated_at</code>.</p>
<aside class="notice">Base URL: <code>https://api.hditsolutions.com/api/v1</code> · All endpoints are <code>GET</code> · Responses are JSON (UTF-8) · Times are Asia/Dubai (+04:00) · Prices are in <b>AED</b>.</aside>
<h2 id="authentication">Authentication</h2>
<p>Send your API key in the <code>X-API-Key</code> header (or <code>Authorization: Bearer &lt;key&gt;</code>). <strong>Keys are never accepted in the URL</strong> — a request with <code>?api_key=</code> is rejected with <code>400 KEY_IN_URL</code>.
Owners can view, copy and regenerate the key in the <strong>Klever Customer Portal</strong> (<code>/login</code>). Regenerating stops the old key immediately.</p>
<h2 id="ip-whitelisting">IP whitelisting</h2>
<p>If IP restriction is on for your account, calls from other IPs get <code>403 IP_NOT_ALLOWED</code>. Single IPs, CIDR ranges (<code>203.0.113.0/24</code>) and IPv6 are supported. Owners manage the list themselves in the portal (portal login itself is never IP-restricted).</p>
<h2 id="recommended-sync-full-catalogue-download">Recommended sync: full catalogue download</h2>
<p>To keep a full copy of the catalogue, call <strong><code>GET /api/v1/products/download</code></strong> about every 30 minutes. It returns one pre-built gzip file (<code>{"data":[…],"meta":{…}}</code>) with exactly your account's fields. Send the previous <code>ETag</code> in <code>If-None-Match</code> and you get <code>304 Not Modified</code> when nothing changed. Please don't page through <code>/products</code> to sync everything.</p>
<h2 id="fields">Fields</h2>
<p>Which fields you receive depends on your account — see <code>GET /api/v1/me</code>. Requesting a field you don't have with <code>fields=</code> silently drops it; <strong>filtering or sorting</strong> on it returns <code>422 FIELD_NOT_ALLOWED</code>.</p>
<table>
<thead>
<tr>
<th>Field</th>
<th>Type</th>
<th>Notes</th>
</tr>
</thead>
<tbody>
<tr>
<td><code>item_code</code></td>
<td>string</td>
<td>Unique item code</td>
</tr>
<tr>
<td><code>description</code></td>
<td>string</td>
<td>As in the feed</td>
</tr>
<tr>
<td><code>category</code>, <code>group</code></td>
<td>string</td>
<td>e.g. <code>2055516</code>, <code>TYRE</code></td>
</tr>
<tr>
<td><code>brand</code></td>
<td>string</td>
<td>Brand <strong>code</strong> exactly as in the feed (<code>BR</code>, <code>MIC</code>, <code>P</code>…). Use <code>/filters</code> for the list</td>
</tr>
<tr>
<td><code>origin_code</code>, <code>origin</code></td>
<td>string</td>
<td>e.g. <code>JP</code>, <code>JAPAN</code></td>
</tr>
<tr>
<td><code>rim_size</code>, <code>width</code>, <code>ratio</code>, <code>diameter</code></td>
<td>string</td>
<td>Size parts; <code>null</code> when unknown</td>
</tr>
<tr>
<td><code>price</code>, <code>fitting_price</code></td>
<td>number</td>
<td>AED; <code>currency: "AED"</code> is added whenever a price is sent</td>
</tr>
<tr>
<td><code>offer</code></td>
<td>string</td>
<td><code>null</code> when there is no offer</td>
</tr>
<tr>
<td><code>total_stock</code></td>
<td>number</td>
<td>Sum of all warehouses. <strong>Can be negative</strong> (sent as-is)</td>
</tr>
<tr>
<td><code>stocks</code></td>
<td>list</td>
<td><code>[{"warehouse":"002","quantity":4}]</code> with <code>include=stocks</code> and on single-item endpoints</td>
</tr>
</tbody>
</table>
<p>Empty values are always <code>null</code>.</p>
<h2 id="filtering">Filtering</h2>
<p>Any visible field can be filtered, in any combination:</p>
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
<p>Specials: <code>filter[in_stock]=1</code>, <code>filter[stock][gte]=4</code>, <code>filter[warehouse]=002,003</code> (total_stock recalculated for those warehouses), <code>filter[size]=205/55R16</code>, <code>filter[offer][empty]=false</code> (has an offer), <code>search=turanza 205</code> (all words), <code>sort=-price,brand</code>, <code>fields=item_code,price</code>, <code>include=stocks</code>, <code>page</code>, <code>per_page</code> (max 500).</p>
<h2 id="recipes">Recipes</h2>
<p><strong>205/55R16 in stock</strong>
<code>GET /api/v1/products?filter[size]=205/55R16&amp;filter[in_stock]=1&amp;sort=price</code></p>
<p><strong>Several brands, price 500–1000 AED, with an offer</strong>
<code>GET /api/v1/products?filter[brand]=BR,MIC&amp;filter[price][between]=500,1000&amp;filter[offer][empty]=false</code></p>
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
<td><code>ACCOUNT_INACTIVE</code>, <code>CONTRACT_EXPIRED</code>, <code>IP_NOT_ALLOWED</code>, <code>FIELD_NOT_ALLOWED</code> (stock endpoints)</td>
</tr>
<tr>
<td>404</td>
<td><code>NOT_FOUND</code></td>
</tr>
<tr>
<td>422</td>
<td><code>FIELD_NOT_ALLOWED</code>, <code>INVALID_FILTER</code></td>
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
<p>The major version is in the URL (<code>/api/v1</code>); the full version is in the <code>X-API-Version</code> header and <code>/me</code>. Additive changes (new fields, filters, endpoints) bump the minor version; breaking changes only ship as a new <code>/v2</code>, and <code>/v1</code> keeps running for at least 6 months. Deprecated endpoints send <code>Deprecation</code>, <code>Sunset</code> and <code>Link</code> headers. See the <a href="https://api.hditsolutions.com/api/v1/changelog">API changelog</a>.</p>
<p>Support: <strong>alice@klever.ae</strong></p>
            <h1 id="authenticating-requests">Authenticating requests</h1>
<p>To authenticate requests, include a <strong><code>X-API-Key</code></strong> header with the value <strong><code>"{YOUR_API_KEY}"</code></strong>.</p>
<p>All authenticated endpoints are marked with a <code>requires authentication</code> badge in the documentation below.</p>
<p>Company owners view, copy and regenerate the key in the Klever Customer Portal (/login). Never send it in the URL.</p>
        </article>

        <section class="mt-16">
        <h1 id="products" class="scroll-mt-24 font-heading text-3xl font-bold tracking-tight text-navy dark:text-white">Products</h1>
                    <div class="prose-klever mt-3 text-slate-600 dark:text-slate-400"><p>Tyre catalogue from the item feed. Which fields you receive depends on your account (see <code>GET /me</code>).</p></div>
        
        <div class="mt-6 space-y-8">
                                                                <section id="products-GETapi-v1-products"
         class="scroll-mt-24 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200 dark:bg-slate-900 dark:ring-white/10">
    <div class="grid lg:grid-cols-2">

        
        <div class="min-w-0 p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-orange/10 text-orange ring-orange/30">X-API-Key required</span>
                            </div>
            <h2 class="mt-3 font-heading text-2xl font-semibold tracking-tight text-navy dark:text-white">List products</h2>

                            <div class="mt-3 flex items-center gap-2 overflow-x-auto rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200 dark:bg-white/5 dark:ring-white/10">
                    <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-400/10 dark:text-emerald-300">GET</span>
                    <code class="whitespace-nowrap font-mono text-sm font-medium text-slate-800 dark:text-slate-100">/api/v1/products</code>
                </div>
            
                            <div class="prose-klever mt-5 text-[15px]"><p>Filtered, sorted, paginated products with <code>total_stock</code>. Filters work on every field your account can see,
in any combination. String fields: exact (<code>filter[brand]=MIC</code>), any-of (<code>filter[brand]=MIC,BR</code>), <code>[not]</code>, <code>[like]</code>, <code>[empty]</code>.
Number fields: <code>[gt]</code>, <code>[gte]</code>, <code>[lt]</code>, <code>[lte]</code>, <code>[between]=min,max</code>, <code>[empty]</code>.
Specials: <code>filter[in_stock]=1</code>, <code>filter[stock][gte]=4</code>, <code>filter[warehouse]=002,003</code>, <code>filter[size]=205/55R16</code>.
Filtering or sorting on a field your account can't see returns <code>422 FIELD_NOT_ALLOWED</code>.</p></div>
            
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
                                class="rounded-lg bg-navy px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue">Try it out ⚡</button>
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
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">X-API-Key</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">{YOUR_API_KEY}</code></p>
        
                                <input type="text"                    name="X-API-Key" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15 auth-value" data-endpoint="GETapi-v1-products"
                   value="{YOUR_API_KEY}"
                   data-component="header" placeholder="X-API-Key">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">Content-Type</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Content-Type" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products"
                   value="application/json"
                   data-component="header" placeholder="Content-Type">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">Accept</code>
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
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">filter[brand]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="prose-klever mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Brand code(s), exactly as in the feed.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">BR</code></p>
        
                                <input type="text"                    name="filter[brand]" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products"
                   value="BR"
                   data-component="query" placeholder="filter[brand]">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">filter[price][gte]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">number</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="prose-klever mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Minimum price (AED).</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">300</code></p>
        
                                <input type="number" step="any"                   name="filter[price][gte]" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products"
                   value="300"
                   data-component="query" placeholder="filter[price][gte]">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">filter[price][lte]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">number</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="prose-klever mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Maximum price (AED).</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">1000</code></p>
        
                                <input type="number" step="any"                   name="filter[price][lte]" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products"
                   value="1000"
                   data-component="query" placeholder="filter[price][lte]">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">filter[in_stock]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">boolean</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="prose-klever mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Only items with total_stock &gt; 0.</p></div>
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
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">filter[size]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="prose-klever mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Size shortcut: matches width/ratio/diameter or the description.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">205/55R16</code></p>
        
                                <input type="text"                    name="filter[size]" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products"
                   value="205/55R16"
                   data-component="query" placeholder="filter[size]">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">filter[warehouse]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="prose-klever mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Only stock in these warehouses (total_stock recalculated).</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">002,003</code></p>
        
                                <input type="text"                    name="filter[warehouse]" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products"
                   value="002,003"
                   data-component="query" placeholder="filter[warehouse]">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">search</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="prose-klever mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>All words must match description, code, brand or category.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">turanza 205</code></p>
        
                                <input type="text"                    name="search" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products"
                   value="turanza 205"
                   data-component="query" placeholder="search">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">sort</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="prose-klever mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Comma separated, <code>-</code> = descending.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">-price,brand</code></p>
        
                                <input type="text"                    name="sort" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products"
                   value="-price,brand"
                   data-component="query" placeholder="sort">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">fields</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="prose-klever mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Return only these fields.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">item_code,description,price,total_stock</code></p>
        
                                <input type="text"                    name="fields" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products"
                   value="item_code,description,price,total_stock"
                   data-component="query" placeholder="fields">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">include</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="prose-klever mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p><code>stocks</code> adds per-warehouse stock.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">stocks</code></p>
        
                                <input type="text"                    name="include" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products"
                   value="stocks"
                   data-component="query" placeholder="include">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">page</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">integer</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="prose-klever mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Page number.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">1</code></p>
        
                                <input type="number" step="any"                   name="page" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products"
                   value="1"
                   data-component="query" placeholder="page">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">per_page</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">integer</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="prose-klever mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Items per page, max 500.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">100</code></p>
        
                                <input type="number" step="any"                   name="per_page" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products"
                   value="100"
                   data-component="query" placeholder="per_page">
            </div>
                                            </div>
                
                            </form>

                    </div>

        
        <div id="code-GETapi-v1-products" class="min-w-0 space-y-5 bg-ink p-5 sm:p-6 lg:rounded-none">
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
    --get "https://api.hditsolutions.com/api/v1/products?filter%5Bbrand%5D=BR&amp;filter%5Bprice%5D%5Bgte%5D=300&amp;filter%5Bprice%5D%5Blte%5D=1000&amp;filter%5Bin_stock%5D=1&amp;filter%5Bsize%5D=205%2F55R16&amp;filter%5Bwarehouse%5D=002%2C003&amp;search=turanza+205&amp;sort=-price%2Cbrand&amp;fields=item_code%2Cdescription%2Cprice%2Ctotal_stock&amp;include=stocks&amp;page=1&amp;per_page=100" \
    --header "X-API-Key: {YOUR_API_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre>                    </div>
                                    <div data-lang="javascript" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        <pre><code class="language-javascript">const url = new URL(
    "https://api.hditsolutions.com/api/v1/products"
);

const params = {
    "filter[brand]": "BR",
    "filter[price][gte]": "300",
    "filter[price][lte]": "1000",
    "filter[in_stock]": "1",
    "filter[size]": "205/55R16",
    "filter[warehouse]": "002,003",
    "search": "turanza 205",
    "sort": "-price,brand",
    "fields": "item_code,description,price,total_stock",
    "include": "stocks",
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
            'filter[price][gte]' =&gt; '300',
            'filter[price][lte]' =&gt; '1000',
            'filter[in_stock]' =&gt; '1',
            'filter[size]' =&gt; '205/55R16',
            'filter[warehouse]' =&gt; '002,003',
            'search' =&gt; 'turanza 205',
            'sort' =&gt; '-price,brand',
            'fields' =&gt; 'item_code,description,price,total_stock',
            'include' =&gt; 'stocks',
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
  'filter[price][gte]': '300',
  'filter[price][lte]': '1000',
  'filter[in_stock]': '1',
  'filter[size]': '205/55R16',
  'filter[warehouse]': '002,003',
  'search': 'turanza 205',
  'sort': '-price,brand',
  'fields': 'item_code,description,price,total_stock',
  'include': 'stocks',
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
x-request-id: c70fde5e-7b9b-492c-b2b3-05c1dd1d7116
x-api-version: 1.0.0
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
            &quot;item_code&quot;: &quot;39313&quot;,
            &quot;description&quot;: &quot;BR 205/55R17 95W TURANZA6A  ENLITEN-2026&quot;,
            &quot;price&quot;: 873.6,
            &quot;total_stock&quot;: 4,
            &quot;currency&quot;: &quot;AED&quot;
        },
        {
            &quot;item_code&quot;: &quot;47939&quot;,
            &quot;description&quot;: &quot;BR 205/55R17 TURANZA T005 091W - 2025&quot;,
            &quot;price&quot;: 723.45,
            &quot;total_stock&quot;: 0,
            &quot;currency&quot;: &quot;AED&quot;
        },
        {
            &quot;item_code&quot;: &quot;41327&quot;,
            &quot;description&quot;: &quot;BR 205/55R16 91W TURANZA T005 * RFT - 2024&quot;,
            &quot;price&quot;: 694.58,
            &quot;total_stock&quot;: 0,
            &quot;currency&quot;: &quot;AED&quot;
        },
        {
            &quot;item_code&quot;: &quot;30848&quot;,
            &quot;description&quot;: &quot;BR 205/55R16 91W TURANZA T005 * RFT - 2023&quot;,
            &quot;price&quot;: 673.31,
            &quot;total_stock&quot;: 0,
            &quot;currency&quot;: &quot;AED&quot;
        },
        {
            &quot;item_code&quot;: &quot;21424&quot;,
            &quot;description&quot;: &quot;BR  205/45R17 88W TURANZA T005 DG FRT- 2022&quot;,
            &quot;price&quot;: 637.88,
            &quot;total_stock&quot;: 0,
            &quot;currency&quot;: &quot;AED&quot;
        },
        {
            &quot;item_code&quot;: &quot;23656&quot;,
            &quot;description&quot;: &quot;BR 205/55R17 91W TURANZA T001 RFT*- 2022&quot;,
            &quot;price&quot;: 637.88,
            &quot;total_stock&quot;: 0,
            &quot;currency&quot;: &quot;AED&quot;
        },
        {
            &quot;item_code&quot;: &quot;23648&quot;,
            &quot;description&quot;: &quot;BR 205/55R17 91W TURANZA T001- 2022&quot;,
            &quot;price&quot;: 623.7,
            &quot;total_stock&quot;: 0,
            &quot;currency&quot;: &quot;AED&quot;
        },
        {
            &quot;item_code&quot;: &quot;39310&quot;,
            &quot;description&quot;: &quot;BR 205/65R15 99V TURANZA6 ENLITEN -2026&quot;,
            &quot;price&quot;: 623.7,
            &quot;total_stock&quot;: 12,
            &quot;currency&quot;: &quot;AED&quot;
        },
        {
            &quot;item_code&quot;: &quot;41322&quot;,
            &quot;description&quot;: &quot;BR  205/45R17 88W TURANZA T005 DG RFT- 2024&quot;,
            &quot;price&quot;: 567,
            &quot;total_stock&quot;: 1,
            &quot;currency&quot;: &quot;AED&quot;
        },
        {
            &quot;item_code&quot;: &quot;17996&quot;,
            &quot;description&quot;: &quot;BR 205/55R16 91W TURANZA T005 * RFT - 2021&quot;,
            &quot;price&quot;: 552.83,
            &quot;total_stock&quot;: 0,
            &quot;currency&quot;: &quot;AED&quot;
        },
        {
            &quot;item_code&quot;: &quot;41329&quot;,
            &quot;description&quot;: &quot;BR 205/55VR16 91V TURANZA 6 ENLITEN-2024&quot;,
            &quot;price&quot;: 510.3,
            &quot;total_stock&quot;: 0,
            &quot;currency&quot;: &quot;AED&quot;
        },
        {
            &quot;item_code&quot;: &quot;15860&quot;,
            &quot;description&quot;: &quot;BR 205/55R17 91V T001 TURANZA * - 2020&quot;,
            &quot;price&quot;: 489.04,
            &quot;total_stock&quot;: 0,
            &quot;currency&quot;: &quot;AED&quot;
        },
        {
            &quot;item_code&quot;: &quot;41325&quot;,
            &quot;description&quot;: &quot;BR 205/55R16 94W TURANZA T005 DG RFT-2024&quot;,
            &quot;price&quot;: 489.04,
            &quot;total_stock&quot;: 1,
            &quot;currency&quot;: &quot;AED&quot;
        },
        {
            &quot;item_code&quot;: &quot;20978&quot;,
            &quot;description&quot;: &quot;BR 205/55R16 91W TURANZA T005 - 2021&quot;,
            &quot;price&quot;: 467.78,
            &quot;total_stock&quot;: 0,
            &quot;currency&quot;: &quot;AED&quot;
        },
        {
            &quot;item_code&quot;: &quot;30847&quot;,
            &quot;description&quot;: &quot;BR 205/55R 16 91V TURANZA ER300A - 2023&quot;,
            &quot;price&quot;: 425.25,
            &quot;total_stock&quot;: 0,
            &quot;currency&quot;: &quot;AED&quot;
        },
        {
            &quot;item_code&quot;: &quot;21399&quot;,
            &quot;description&quot;: &quot;BR 205/55R16 94W TURANZA T005 DG RFT-2022&quot;,
            &quot;price&quot;: 418.16,
            &quot;total_stock&quot;: 0,
            &quot;currency&quot;: &quot;AED&quot;
        },
        {
            &quot;item_code&quot;: &quot;06903&quot;,
            &quot;description&quot;: &quot;BR 205/55R16 91H T001 EVO TURANZA- 2018&quot;,
            &quot;price&quot;: 333.11,
            &quot;total_stock&quot;: 0,
            &quot;currency&quot;: &quot;AED&quot;
        },
        {
            &quot;item_code&quot;: &quot;22596&quot;,
            &quot;description&quot;: &quot;BR 205/55R16 91H TURANZA T005 - 2022&quot;,
            &quot;price&quot;: 326.03,
            &quot;total_stock&quot;: 0,
            &quot;currency&quot;: &quot;AED&quot;
        },
        {
            &quot;item_code&quot;: &quot;11015&quot;,
            &quot;description&quot;: &quot;BR 205/55R 16 91V TURANZA ER300* RFT- 2021&quot;,
            &quot;price&quot;: 235.2,
            &quot;total_stock&quot;: 0,
            &quot;currency&quot;: &quot;AED&quot;
        },
        {
            &quot;item_code&quot;: &quot;49305&quot;,
            &quot;description&quot;: &quot;BR 205/55R16 TURANZA T005 AO 91W 2025&quot;,
            &quot;price&quot;: 0,
            &quot;total_stock&quot;: 0,
            &quot;currency&quot;: &quot;AED&quot;
        }
    ],
    &quot;meta&quot;: {
        &quot;page&quot;: 1,
        &quot;per_page&quot;: 100,
        &quot;total&quot;: 20,
        &quot;last_page&quot;: 1,
        &quot;feed_updated_at&quot;: &quot;2026-11-14T13:48:18+04:00&quot;
    },
    &quot;links&quot;: {
        &quot;first&quot;: &quot;https://api.hditsolutions.com/api/v1/products?filter%5Bbrand%5D=BR&amp;filter%5Bprice%5D%5Bgte%5D=300&amp;filter%5Bprice%5D%5Blte%5D=1000&amp;filter%5Bin_stock%5D=1&amp;filter%5Bsize%5D=205%2F55R16&amp;filter%5Bwarehouse%5D=002%2C003&amp;search=turanza%20205&amp;sort=-price%2Cbrand&amp;fields=item_code%2Cdescription%2Cprice%2Ctotal_stock&amp;include=stocks&amp;page=1&amp;per_page=100&quot;,
        &quot;last&quot;: &quot;https://api.hditsolutions.com/api/v1/products?filter%5Bbrand%5D=BR&amp;filter%5Bprice%5D%5Bgte%5D=300&amp;filter%5Bprice%5D%5Blte%5D=1000&amp;filter%5Bin_stock%5D=1&amp;filter%5Bsize%5D=205%2F55R16&amp;filter%5Bwarehouse%5D=002%2C003&amp;search=turanza%20205&amp;sort=-price%2Cbrand&amp;fields=item_code%2Cdescription%2Cprice%2Ctotal_stock&amp;include=stocks&amp;page=1&amp;per_page=100&quot;,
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
            <h2 class="mt-3 font-heading text-2xl font-semibold tracking-tight text-navy dark:text-white">Download full catalogue</h2>

                            <div class="mt-3 flex items-center gap-2 overflow-x-auto rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200 dark:bg-white/5 dark:ring-white/10">
                    <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-400/10 dark:text-emerald-300">GET</span>
                    <code class="whitespace-nowrap font-mono text-sm font-medium text-slate-800 dark:text-slate-100">/api/v1/products/download</code>
                </div>
            
                            <div class="prose-klever mt-5 text-[15px]"><p>The whole catalogue for your account's fields as one pre-built gzip file (<code>application/gzip</code>, JSON inside:
<code>{"data":[…],"meta":{…}}</code>). Same data as <code>/products</code> without paging. <strong>Recommended way to sync everything</strong>
(the feed updates about every 30 minutes). Send <code>If-None-Match</code> with the previous ETag to get <code>304</code> when unchanged.</p></div>
            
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
                                class="rounded-lg bg-navy px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue">Try it out ⚡</button>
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
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">X-API-Key</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">{YOUR_API_KEY}</code></p>
        
                                <input type="text"                    name="X-API-Key" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15 auth-value" data-endpoint="GETapi-v1-products-download"
                   value="{YOUR_API_KEY}"
                   data-component="header" placeholder="X-API-Key">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">Content-Type</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Content-Type" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products-download"
                   value="application/json"
                   data-component="header" placeholder="Content-Type">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">Accept</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Accept" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products-download"
                   value="application/json"
                   data-component="header" placeholder="Accept">
            </div>
                                            </div>
                
                
                
                            </form>

                    </div>

        
        <div id="code-GETapi-v1-products-download" class="min-w-0 space-y-5 bg-ink p-5 sm:p-6 lg:rounded-none">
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
                                                            <div>
                            <p class="flex items-center gap-2 text-xs font-medium text-slate-400">
                                <span class="rounded-md px-1.5 py-0.5 font-mono font-semibold bg-emerald-400/15 text-emerald-300">200</span>
                                Example response · application/gzip (shown decompressed)
                            </p>
                                                        <pre class="mt-2 max-h-96 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed ring-1 ring-white/10"> <code class="language-json">{
    &quot;data&quot;: [
        {
            &quot;item_code&quot;: &quot;00001&quot;,
            &quot;description&quot;: &quot;BR  275/40R20 106Y D-SPORT XL NO P -2016&quot;,
            &quot;brand&quot;: &quot;BR&quot;,
            &quot;price&quot;: 354.38,
            &quot;currency&quot;: &quot;AED&quot;,
            &quot;total_stock&quot;: 0,
            &quot;stocks&quot;: []
        }
    ],
    &quot;meta&quot;: {
        &quot;total&quot;: 39765,
        &quot;feed_updated_at&quot;: &quot;2026-11-14T10:17:30+04:00&quot;,
        &quot;fields&quot;: [
            &quot;item_code&quot;,
            &quot;description&quot;,
            &quot;brand&quot;,
            &quot;price&quot;,
            &quot;total_stock&quot;,
            &quot;stocks&quot;
        ]
    }
}</code></pre>
                        </div>
                                            <div>
                            <p class="flex items-center gap-2 text-xs font-medium text-slate-400">
                                <span class="rounded-md px-1.5 py-0.5 font-mono font-semibold bg-sky-400/15 text-sky-300">304</span>
                                Example response · unchanged since your last download (If-None-Match)
                            </p>
                                                        <pre class="mt-2 max-h-96 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed ring-1 ring-white/10"><code class="text-slate-400">Empty response</code></pre>
                        </div>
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
            <h2 class="mt-3 font-heading text-2xl font-semibold tracking-tight text-navy dark:text-white">Get one product</h2>

                            <div class="mt-3 flex items-center gap-2 overflow-x-auto rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200 dark:bg-white/5 dark:ring-white/10">
                    <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-400/10 dark:text-emerald-300">GET</span>
                    <code class="whitespace-nowrap font-mono text-sm font-medium text-slate-800 dark:text-slate-100">/api/v1/products/{itemCode}</code>
                </div>
            
                            <div class="prose-klever mt-5 text-[15px]"><p>One product with stock per warehouse.</p></div>
            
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
                                class="rounded-lg bg-navy px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue">Try it out ⚡</button>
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
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">X-API-Key</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">{YOUR_API_KEY}</code></p>
        
                                <input type="text"                    name="X-API-Key" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15 auth-value" data-endpoint="GETapi-v1-products--itemCode-"
                   value="{YOUR_API_KEY}"
                   data-component="header" placeholder="X-API-Key">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">Content-Type</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Content-Type" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products--itemCode-"
                   value="application/json"
                   data-component="header" placeholder="Content-Type">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">Accept</code>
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
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">itemCode</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>        <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">/^^</code></p>
        
                                <input type="text"                    name="itemCode" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products--itemCode-"
                   value="/^^"
                   data-component="url" placeholder="itemCode">
            </div>
                                                    <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">item_code</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>        <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

            <div class="prose-klever mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>The item code.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">00001</code></p>
        
                                <input type="text"                    name="item_code" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-products--itemCode-"
                   value="00001"
                   data-component="url" placeholder="item_code">
            </div>
                                            </div>
                
                
                            </form>

                    </div>

        
        <div id="code-GETapi-v1-products--itemCode-" class="min-w-0 space-y-5 bg-ink p-5 sm:p-6 lg:rounded-none">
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
x-request-id: d27e9a49-54b8-4d2e-be7f-318fd7bc8b7f
x-api-version: 1.0.0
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
        &quot;request_id&quot;: &quot;d27e9a49-54b8-4d2e-be7f-318fd7bc8b7f&quot;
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
        <h1 id="stock" class="scroll-mt-24 font-heading text-3xl font-bold tracking-tight text-navy dark:text-white">Stock</h1>
                    <div class="prose-klever mt-3 text-slate-600 dark:text-slate-400"><p>Raw stock rows from the stock file. Includes items that have no product (we send what is in the feed).
Negative quantities are sent as they are.</p></div>
        
        <div class="mt-6 space-y-8">
                                                                <section id="stock-GETapi-v1-stock"
         class="scroll-mt-24 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200 dark:bg-slate-900 dark:ring-white/10">
    <div class="grid lg:grid-cols-2">

        
        <div class="min-w-0 p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-orange/10 text-orange ring-orange/30">X-API-Key required</span>
                            </div>
            <h2 class="mt-3 font-heading text-2xl font-semibold tracking-tight text-navy dark:text-white">List stock rows</h2>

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
                                class="rounded-lg bg-navy px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue">Try it out ⚡</button>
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
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">X-API-Key</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">{YOUR_API_KEY}</code></p>
        
                                <input type="text"                    name="X-API-Key" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15 auth-value" data-endpoint="GETapi-v1-stock"
                   value="{YOUR_API_KEY}"
                   data-component="header" placeholder="X-API-Key">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">Content-Type</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Content-Type" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-stock"
                   value="application/json"
                   data-component="header" placeholder="Content-Type">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">Accept</code>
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
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">filter[item_code]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="prose-klever mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>One or more item codes.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">00001,00002</code></p>
        
                                <input type="text"                    name="filter[item_code]" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-stock"
                   value="00001,00002"
                   data-component="query" placeholder="filter[item_code]">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">filter[warehouse]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="prose-klever mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>One or more warehouses (001–007).</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">002</code></p>
        
                                <input type="text"                    name="filter[warehouse]" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-stock"
                   value="002"
                   data-component="query" placeholder="filter[warehouse]">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">filter[quantity][gte]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">number</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="prose-klever mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Minimum quantity.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">1</code></p>
        
                                <input type="number" step="any"                   name="filter[quantity][gte]" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-stock"
                   value="1"
                   data-component="query" placeholder="filter[quantity][gte]">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">filter[quantity][lte]</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">number</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="prose-klever mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Maximum quantity.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">100</code></p>
        
                                <input type="number" step="any"                   name="filter[quantity][lte]" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-stock"
                   value="100"
                   data-component="query" placeholder="filter[quantity][lte]">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">page</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">integer</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="prose-klever mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Page number.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">1</code></p>
        
                                <input type="number" step="any"                   name="page" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-stock"
                   value="1"
                   data-component="query" placeholder="page">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">per_page</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">integer</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="prose-klever mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>Rows per page, max 500.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">100</code></p>
        
                                <input type="number" step="any"                   name="per_page" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-stock"
                   value="100"
                   data-component="query" placeholder="per_page">
            </div>
                                            </div>
                
                            </form>

                    </div>

        
        <div id="code-GETapi-v1-stock" class="min-w-0 space-y-5 bg-ink p-5 sm:p-6 lg:rounded-none">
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
x-request-id: 66caa9c7-670c-4531-b809-ce5c754e21d5
x-api-version: 1.0.0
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
            &quot;item_code&quot;: &quot;55372&quot;,
            &quot;warehouse&quot;: &quot;005&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;35210&quot;,
            &quot;warehouse&quot;: &quot;005&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;26791&quot;,
            &quot;warehouse&quot;: &quot;005&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;11258&quot;,
            &quot;warehouse&quot;: &quot;005&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;61619&quot;,
            &quot;warehouse&quot;: &quot;005&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;42122&quot;,
            &quot;warehouse&quot;: &quot;005&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;62882&quot;,
            &quot;warehouse&quot;: &quot;003&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;55272&quot;,
            &quot;warehouse&quot;: &quot;005&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;55274&quot;,
            &quot;warehouse&quot;: &quot;005&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;26210&quot;,
            &quot;warehouse&quot;: &quot;005&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;33796&quot;,
            &quot;warehouse&quot;: &quot;003&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;62921&quot;,
            &quot;warehouse&quot;: &quot;002&quot;,
            &quot;quantity&quot;: 1,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;62922&quot;,
            &quot;warehouse&quot;: &quot;002&quot;,
            &quot;quantity&quot;: 1,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;62923&quot;,
            &quot;warehouse&quot;: &quot;002&quot;,
            &quot;quantity&quot;: 2,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;62924&quot;,
            &quot;warehouse&quot;: &quot;002&quot;,
            &quot;quantity&quot;: 2,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;14629&quot;,
            &quot;warehouse&quot;: &quot;002&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;20498&quot;,
            &quot;warehouse&quot;: &quot;002&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;62925&quot;,
            &quot;warehouse&quot;: &quot;002&quot;,
            &quot;quantity&quot;: 31,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;62926&quot;,
            &quot;warehouse&quot;: &quot;002&quot;,
            &quot;quantity&quot;: 10,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;62927&quot;,
            &quot;warehouse&quot;: &quot;007&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;62928&quot;,
            &quot;warehouse&quot;: &quot;007&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;54462&quot;,
            &quot;warehouse&quot;: &quot;004&quot;,
            &quot;quantity&quot;: 4,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;62929&quot;,
            &quot;warehouse&quot;: &quot;007&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;62930&quot;,
            &quot;warehouse&quot;: &quot;007&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;62931&quot;,
            &quot;warehouse&quot;: &quot;007&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;61746&quot;,
            &quot;warehouse&quot;: &quot;003&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;33828&quot;,
            &quot;warehouse&quot;: &quot;007&quot;,
            &quot;quantity&quot;: 4,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;52334&quot;,
            &quot;warehouse&quot;: &quot;007&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;59845&quot;,
            &quot;warehouse&quot;: &quot;004&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;75413&quot;,
            &quot;warehouse&quot;: &quot;006&quot;,
            &quot;quantity&quot;: 12,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;61746&quot;,
            &quot;warehouse&quot;: &quot;004&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;39487&quot;,
            &quot;warehouse&quot;: &quot;006&quot;,
            &quot;quantity&quot;: 4,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;41018&quot;,
            &quot;warehouse&quot;: &quot;003&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;49534&quot;,
            &quot;warehouse&quot;: &quot;005&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;54546&quot;,
            &quot;warehouse&quot;: &quot;005&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;25996&quot;,
            &quot;warehouse&quot;: &quot;005&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;55275&quot;,
            &quot;warehouse&quot;: &quot;005&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;55276&quot;,
            &quot;warehouse&quot;: &quot;005&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;34315&quot;,
            &quot;warehouse&quot;: &quot;004&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;62941&quot;,
            &quot;warehouse&quot;: &quot;005&quot;,
            &quot;quantity&quot;: 4,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;62942&quot;,
            &quot;warehouse&quot;: &quot;005&quot;,
            &quot;quantity&quot;: 4,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;62943&quot;,
            &quot;warehouse&quot;: &quot;005&quot;,
            &quot;quantity&quot;: 4,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;62938&quot;,
            &quot;warehouse&quot;: &quot;005&quot;,
            &quot;quantity&quot;: 4,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;62926&quot;,
            &quot;warehouse&quot;: &quot;005&quot;,
            &quot;quantity&quot;: 6,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;62935&quot;,
            &quot;warehouse&quot;: &quot;005&quot;,
            &quot;quantity&quot;: 4,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;62936&quot;,
            &quot;warehouse&quot;: &quot;005&quot;,
            &quot;quantity&quot;: 4,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;62937&quot;,
            &quot;warehouse&quot;: &quot;005&quot;,
            &quot;quantity&quot;: 4,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;39625&quot;,
            &quot;warehouse&quot;: &quot;007&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;54835&quot;,
            &quot;warehouse&quot;: &quot;007&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;33924&quot;,
            &quot;warehouse&quot;: &quot;007&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;62883&quot;,
            &quot;warehouse&quot;: &quot;002&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;62884&quot;,
            &quot;warehouse&quot;: &quot;002&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;62932&quot;,
            &quot;warehouse&quot;: &quot;004&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;62933&quot;,
            &quot;warehouse&quot;: &quot;004&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;61743&quot;,
            &quot;warehouse&quot;: &quot;004&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;62934&quot;,
            &quot;warehouse&quot;: &quot;002&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;62935&quot;,
            &quot;warehouse&quot;: &quot;002&quot;,
            &quot;quantity&quot;: 1,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;62936&quot;,
            &quot;warehouse&quot;: &quot;002&quot;,
            &quot;quantity&quot;: 1,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;62937&quot;,
            &quot;warehouse&quot;: &quot;002&quot;,
            &quot;quantity&quot;: 1,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;62938&quot;,
            &quot;warehouse&quot;: &quot;002&quot;,
            &quot;quantity&quot;: 9,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;62939&quot;,
            &quot;warehouse&quot;: &quot;002&quot;,
            &quot;quantity&quot;: 13,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;62940&quot;,
            &quot;warehouse&quot;: &quot;002&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;62941&quot;,
            &quot;warehouse&quot;: &quot;002&quot;,
            &quot;quantity&quot;: 9,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;62942&quot;,
            &quot;warehouse&quot;: &quot;002&quot;,
            &quot;quantity&quot;: 9,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;62943&quot;,
            &quot;warehouse&quot;: &quot;002&quot;,
            &quot;quantity&quot;: 7,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;62944&quot;,
            &quot;warehouse&quot;: &quot;002&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;55277&quot;,
            &quot;warehouse&quot;: &quot;005&quot;,
            &quot;quantity&quot;: 20,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;75449&quot;,
            &quot;warehouse&quot;: &quot;001&quot;,
            &quot;quantity&quot;: 16,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;62946&quot;,
            &quot;warehouse&quot;: &quot;007&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;62940&quot;,
            &quot;warehouse&quot;: &quot;005&quot;,
            &quot;quantity&quot;: 2,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;62951&quot;,
            &quot;warehouse&quot;: &quot;007&quot;,
            &quot;quantity&quot;: 1,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;52195&quot;,
            &quot;warehouse&quot;: &quot;002&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;51435&quot;,
            &quot;warehouse&quot;: &quot;003&quot;,
            &quot;quantity&quot;: 4,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;62953&quot;,
            &quot;warehouse&quot;: &quot;003&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;55278&quot;,
            &quot;warehouse&quot;: &quot;005&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;54625&quot;,
            &quot;warehouse&quot;: &quot;001&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;51116&quot;,
            &quot;warehouse&quot;: &quot;001&quot;,
            &quot;quantity&quot;: 30,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;51616&quot;,
            &quot;warehouse&quot;: &quot;007&quot;,
            &quot;quantity&quot;: 4,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;51893&quot;,
            &quot;warehouse&quot;: &quot;007&quot;,
            &quot;quantity&quot;: 4,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;61696&quot;,
            &quot;warehouse&quot;: &quot;007&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;51558&quot;,
            &quot;warehouse&quot;: &quot;007&quot;,
            &quot;quantity&quot;: 8,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;39500&quot;,
            &quot;warehouse&quot;: &quot;007&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;75299&quot;,
            &quot;warehouse&quot;: &quot;007&quot;,
            &quot;quantity&quot;: 4,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;52396&quot;,
            &quot;warehouse&quot;: &quot;007&quot;,
            &quot;quantity&quot;: 4,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;55278&quot;,
            &quot;warehouse&quot;: &quot;002&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;61761&quot;,
            &quot;warehouse&quot;: &quot;007&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;54518&quot;,
            &quot;warehouse&quot;: &quot;003&quot;,
            &quot;quantity&quot;: 4,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;61743&quot;,
            &quot;warehouse&quot;: &quot;002&quot;,
            &quot;quantity&quot;: 4,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;54770&quot;,
            &quot;warehouse&quot;: &quot;002&quot;,
            &quot;quantity&quot;: 4,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;39534&quot;,
            &quot;warehouse&quot;: &quot;007&quot;,
            &quot;quantity&quot;: 1,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;54605&quot;,
            &quot;warehouse&quot;: &quot;004&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;55283&quot;,
            &quot;warehouse&quot;: &quot;002&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;55284&quot;,
            &quot;warehouse&quot;: &quot;005&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;53820&quot;,
            &quot;warehouse&quot;: &quot;005&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;75275&quot;,
            &quot;warehouse&quot;: &quot;004&quot;,
            &quot;quantity&quot;: 2,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;75238&quot;,
            &quot;warehouse&quot;: &quot;003&quot;,
            &quot;quantity&quot;: 4,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;12405&quot;,
            &quot;warehouse&quot;: &quot;003&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;12016&quot;,
            &quot;warehouse&quot;: &quot;005&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: false
        },
        {
            &quot;item_code&quot;: &quot;62952&quot;,
            &quot;warehouse&quot;: &quot;004&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: true
        },
        {
            &quot;item_code&quot;: &quot;62954&quot;,
            &quot;warehouse&quot;: &quot;007&quot;,
            &quot;quantity&quot;: 0,
            &quot;in_catalogue&quot;: false
        }
    ],
    &quot;meta&quot;: {
        &quot;page&quot;: 1,
        &quot;per_page&quot;: 100,
        &quot;total&quot;: 31561,
        &quot;last_page&quot;: 316,
        &quot;feed_updated_at&quot;: &quot;2026-11-14T13:48:18+04:00&quot;
    },
    &quot;links&quot;: {
        &quot;first&quot;: &quot;https://api.hditsolutions.com/api/v1/stock?filter%5Bitem_code%5D=00001%2C00002&amp;filter%5Bwarehouse%5D=002&amp;filter%5Bquantity%5D%5Bgte%5D=1&amp;filter%5Bquantity%5D%5Blte%5D=100&amp;page=1&amp;per_page=100&quot;,
        &quot;last&quot;: &quot;https://api.hditsolutions.com/api/v1/stock?filter%5Bitem_code%5D=00001%2C00002&amp;filter%5Bwarehouse%5D=002&amp;filter%5Bquantity%5D%5Bgte%5D=1&amp;filter%5Bquantity%5D%5Blte%5D=100&amp;page=316&amp;per_page=100&quot;,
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
            <h2 class="mt-3 font-heading text-2xl font-semibold tracking-tight text-navy dark:text-white">Stock for one item</h2>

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
                                class="rounded-lg bg-navy px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue">Try it out ⚡</button>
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
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">X-API-Key</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">{YOUR_API_KEY}</code></p>
        
                                <input type="text"                    name="X-API-Key" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15 auth-value" data-endpoint="GETapi-v1-stock--itemCode-"
                   value="{YOUR_API_KEY}"
                   data-component="header" placeholder="X-API-Key">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">Content-Type</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Content-Type" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-stock--itemCode-"
                   value="application/json"
                   data-component="header" placeholder="Content-Type">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">Accept</code>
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
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">itemCode</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>        <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">/^^</code></p>
        
                                <input type="text"                    name="itemCode" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-stock--itemCode-"
                   value="/^^"
                   data-component="url" placeholder="itemCode">
            </div>
                                                    <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">item_code</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>        <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

            <div class="prose-klever mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>The item code.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">00001</code></p>
        
                                <input type="text"                    name="item_code" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-stock--itemCode-"
                   value="00001"
                   data-component="url" placeholder="item_code">
            </div>
                                            </div>
                
                
                            </form>

                    </div>

        
        <div id="code-GETapi-v1-stock--itemCode-" class="min-w-0 space-y-5 bg-ink p-5 sm:p-6 lg:rounded-none">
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
x-request-id: c3735da1-6ded-4d46-afe9-b0604ec32ee5
x-api-version: 1.0.0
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
        &quot;request_id&quot;: &quot;c3735da1-6ded-4d46-afe9-b0604ec32ee5&quot;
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
        <h1 id="filters" class="scroll-mt-24 font-heading text-3xl font-bold tracking-tight text-navy dark:text-white">Filters</h1>
        
        <div class="mt-6 space-y-8">
                                                                <section id="filters-GETapi-v1-filters"
         class="scroll-mt-24 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200 dark:bg-slate-900 dark:ring-white/10">
    <div class="grid lg:grid-cols-2">

        
        <div class="min-w-0 p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-orange/10 text-orange ring-orange/30">X-API-Key required</span>
                            </div>
            <h2 class="mt-3 font-heading text-2xl font-semibold tracking-tight text-navy dark:text-white">List filter options</h2>

                            <div class="mt-3 flex items-center gap-2 overflow-x-auto rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200 dark:bg-white/5 dark:ring-white/10">
                    <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-400/10 dark:text-emerald-300">GET</span>
                    <code class="whitespace-nowrap font-mono text-sm font-medium text-slate-800 dark:text-slate-100">/api/v1/filters</code>
                </div>
            
                            <div class="prose-klever mt-5 text-[15px]"><p><strong>Lists the available options; it does not filter products.</strong> Distinct values with counts for brand codes,
origin, sizes, offer and warehouse, plus min/max for number fields, for your dropdowns or a tyre finder.
Only covers fields your account can see. Do the actual filtering on <code>GET /products</code>.</p></div>
            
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
                                class="rounded-lg bg-navy px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue">Try it out ⚡</button>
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
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">X-API-Key</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">{YOUR_API_KEY}</code></p>
        
                                <input type="text"                    name="X-API-Key" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15 auth-value" data-endpoint="GETapi-v1-filters"
                   value="{YOUR_API_KEY}"
                   data-component="header" placeholder="X-API-Key">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">Content-Type</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Content-Type" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-filters"
                   value="application/json"
                   data-component="header" placeholder="Content-Type">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">Accept</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Accept" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-filters"
                   value="application/json"
                   data-component="header" placeholder="Accept">
            </div>
                                            </div>
                
                
                
                            </form>

                    </div>

        
        <div id="code-GETapi-v1-filters" class="min-w-0 space-y-5 bg-ink p-5 sm:p-6 lg:rounded-none">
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
x-request-id: fb587f7e-009d-4c0c-89fe-bad716651f68
x-api-version: 1.0.0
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
                    &quot;value&quot;: &quot;7.00-12&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;12.00R24&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;12R22.5&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;33X12.5&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;37X12.50&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1015&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1016.5&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1122.5&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;3110.501&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;3115&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;3215&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;6009&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;8195&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;9225&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;10225&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;11225&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;11245&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;13225&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;14512&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;14513&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;15512&quot;,
                    &quot;count&quot;: 37
                },
                {
                    &quot;value&quot;: &quot;15513&quot;,
                    &quot;count&quot;: 12
                },
                {
                    &quot;value&quot;: &quot;16513&quot;,
                    &quot;count&quot;: 26
                },
                {
                    &quot;value&quot;: &quot;16514&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;17513&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;17514&quot;,
                    &quot;count&quot;: 8
                },
                {
                    &quot;value&quot;: &quot;17525&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;18514&quot;,
                    &quot;count&quot;: 53
                },
                {
                    &quot;value&quot;: &quot;18515&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;19514&quot;,
                    &quot;count&quot;: 63
                },
                {
                    &quot;value&quot;: &quot;19515&quot;,
                    &quot;count&quot;: 191
                },
                {
                    &quot;value&quot;: &quot;20514&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;20516&quot;,
                    &quot;count&quot;: 72
                },
                {
                    &quot;value&quot;: &quot;21515&quot;,
                    &quot;count&quot;: 26
                },
                {
                    &quot;value&quot;: &quot;23525&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;23812&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;26525&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;28915&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;29525&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;30015&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;50012&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;55012&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;55013&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;60015&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;64014&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;65010&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;65016&quot;,
                    &quot;count&quot;: 21
                },
                {
                    &quot;value&quot;: &quot;70012&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;70015&quot;,
                    &quot;count&quot;: 17
                },
                {
                    &quot;value&quot;: &quot;70016&quot;,
                    &quot;count&quot;: 67
                },
                {
                    &quot;value&quot;: &quot;75015&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;75016&quot;,
                    &quot;count&quot;: 152
                },
                {
                    &quot;value&quot;: &quot;82015&quot;,
                    &quot;count&quot;: 17
                },
                {
                    &quot;value&quot;: &quot;82515&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;82516&quot;,
                    &quot;count&quot;: 23
                },
                {
                    &quot;value&quot;: &quot;82517&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;82518&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;82520&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;90015&quot;,
                    &quot;count&quot;: 31
                },
                {
                    &quot;value&quot;: &quot;90016&quot;,
                    &quot;count&quot;: 133
                },
                {
                    &quot;value&quot;: &quot;90017&quot;,
                    &quot;count&quot;: 98
                },
                {
                    &quot;value&quot;: &quot;90018&quot;,
                    &quot;count&quot;: 45
                },
                {
                    &quot;value&quot;: &quot;100015&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;100020&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;112250&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;120020&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;120024&quot;,
                    &quot;count&quot;: 24
                },
                {
                    &quot;value&quot;: &quot;140020&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;160020&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;231012&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;281314&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;309515&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;1257019&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1258013&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1357019&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1358012&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1358013&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1456513&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;1457012&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;1457013&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;1458012&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1458013&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;1555514&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;1556015&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;1556513&quot;,
                    &quot;count&quot;: 15
                },
                {
                    &quot;value&quot;: &quot;1556514&quot;,
                    &quot;count&quot;: 11
                },
                {
                    &quot;value&quot;: &quot;1557012&quot;,
                    &quot;count&quot;: 15
                },
                {
                    &quot;value&quot;: &quot;1557013&quot;,
                    &quot;count&quot;: 19
                },
                {
                    &quot;value&quot;: &quot;1557014&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;1558012&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;1558013&quot;,
                    &quot;count&quot;: 23
                },
                {
                    &quot;value&quot;: &quot;1558014&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1655015&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;1655016&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;1655514&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;1655515&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;1656014&quot;,
                    &quot;count&quot;: 35
                },
                {
                    &quot;value&quot;: &quot;1656015&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;1656513&quot;,
                    &quot;count&quot;: 50
                },
                {
                    &quot;value&quot;: &quot;1656514&quot;,
                    &quot;count&quot;: 45
                },
                {
                    &quot;value&quot;: &quot;1656515&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1657012&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;1657013&quot;,
                    &quot;count&quot;: 31
                },
                {
                    &quot;value&quot;: &quot;1657014&quot;,
                    &quot;count&quot;: 31
                },
                {
                    &quot;value&quot;: &quot;1658013&quot;,
                    &quot;count&quot;: 12
                },
                {
                    &quot;value&quot;: &quot;1658014&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1755015&quot;,
                    &quot;count&quot;: 20
                },
                {
                    &quot;value&quot;: &quot;1755016&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1755515&quot;,
                    &quot;count&quot;: 13
                },
                {
                    &quot;value&quot;: &quot;1756013&quot;,
                    &quot;count&quot;: 37
                },
                {
                    &quot;value&quot;: &quot;1756014&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;1756015&quot;,
                    &quot;count&quot;: 13
                },
                {
                    &quot;value&quot;: &quot;1756016&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;1756513&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;1756514&quot;,
                    &quot;count&quot;: 179
                },
                {
                    &quot;value&quot;: &quot;1756515&quot;,
                    &quot;count&quot;: 68
                },
                {
                    &quot;value&quot;: &quot;1757012&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;1757013&quot;,
                    &quot;count&quot;: 77
                },
                {
                    &quot;value&quot;: &quot;1757014&quot;,
                    &quot;count&quot;: 170
                },
                {
                    &quot;value&quot;: &quot;1757515&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1758014&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;1758015&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1758016&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1854515&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1855016&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;1855514&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;1855515&quot;,
                    &quot;count&quot;: 83
                },
                {
                    &quot;value&quot;: &quot;1855516&quot;,
                    &quot;count&quot;: 60
                },
                {
                    &quot;value&quot;: &quot;1856013&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;1856014&quot;,
                    &quot;count&quot;: 35
                },
                {
                    &quot;value&quot;: &quot;1856015&quot;,
                    &quot;count&quot;: 111
                },
                {
                    &quot;value&quot;: &quot;1856016&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;1856514&quot;,
                    &quot;count&quot;: 113
                },
                {
                    &quot;value&quot;: &quot;1856515&quot;,
                    &quot;count&quot;: 257
                },
                {
                    &quot;value&quot;: &quot;1857013&quot;,
                    &quot;count&quot;: 29
                },
                {
                    &quot;value&quot;: &quot;1857014&quot;,
                    &quot;count&quot;: 122
                },
                {
                    &quot;value&quot;: &quot;1857516&quot;,
                    &quot;count&quot;: 14
                },
                {
                    &quot;value&quot;: &quot;1858014&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;1858015&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;1858516&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;1954017&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;1954515&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;1954516&quot;,
                    &quot;count&quot;: 44
                },
                {
                    &quot;value&quot;: &quot;1954517&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1955015&quot;,
                    &quot;count&quot;: 62
                },
                {
                    &quot;value&quot;: &quot;1955016&quot;,
                    &quot;count&quot;: 42
                },
                {
                    &quot;value&quot;: &quot;1955515&quot;,
                    &quot;count&quot;: 66
                },
                {
                    &quot;value&quot;: &quot;1955516&quot;,
                    &quot;count&quot;: 135
                },
                {
                    &quot;value&quot;: &quot;1955520&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1956014&quot;,
                    &quot;count&quot;: 16
                },
                {
                    &quot;value&quot;: &quot;1956015&quot;,
                    &quot;count&quot;: 92
                },
                {
                    &quot;value&quot;: &quot;1956016&quot;,
                    &quot;count&quot;: 78
                },
                {
                    &quot;value&quot;: &quot;1956514&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;1956515&quot;,
                    &quot;count&quot;: 294
                },
                {
                    &quot;value&quot;: &quot;1956516&quot;,
                    &quot;count&quot;: 8
                },
                {
                    &quot;value&quot;: &quot;1957014&quot;,
                    &quot;count&quot;: 63
                },
                {
                    &quot;value&quot;: &quot;1957015&quot;,
                    &quot;count&quot;: 26
                },
                {
                    &quot;value&quot;: &quot;1957016&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1957514&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;1957515&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;1957516&quot;,
                    &quot;count&quot;: 41
                },
                {
                    &quot;value&quot;: &quot;1958015&quot;,
                    &quot;count&quot;: 12
                },
                {
                    &quot;value&quot;: &quot;2052520&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2054017&quot;,
                    &quot;count&quot;: 44
                },
                {
                    &quot;value&quot;: &quot;2054018&quot;,
                    &quot;count&quot;: 55
                },
                {
                    &quot;value&quot;: &quot;2054516&quot;,
                    &quot;count&quot;: 43
                },
                {
                    &quot;value&quot;: &quot;2054517&quot;,
                    &quot;count&quot;: 155
                },
                {
                    &quot;value&quot;: &quot;2054518&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2055015&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;2055016&quot;,
                    &quot;count&quot;: 38
                },
                {
                    &quot;value&quot;: &quot;2055017&quot;,
                    &quot;count&quot;: 123
                },
                {
                    &quot;value&quot;: &quot;2055515&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;2055516&quot;,
                    &quot;count&quot;: 432
                },
                {
                    &quot;value&quot;: &quot;2055517&quot;,
                    &quot;count&quot;: 153
                },
                {
                    &quot;value&quot;: &quot;2056014&quot;,
                    &quot;count&quot;: 37
                },
                {
                    &quot;value&quot;: &quot;2056015&quot;,
                    &quot;count&quot;: 74
                },
                {
                    &quot;value&quot;: &quot;2056016&quot;,
                    &quot;count&quot;: 272
                },
                {
                    &quot;value&quot;: &quot;2056017&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;2056515&quot;,
                    &quot;count&quot;: 184
                },
                {
                    &quot;value&quot;: &quot;2056516&quot;,
                    &quot;count&quot;: 177
                },
                {
                    &quot;value&quot;: &quot;2057014&quot;,
                    &quot;count&quot;: 23
                },
                {
                    &quot;value&quot;: &quot;2057015&quot;,
                    &quot;count&quot;: 110
                },
                {
                    &quot;value&quot;: &quot;2057016&quot;,
                    &quot;count&quot;: 14
                },
                {
                    &quot;value&quot;: &quot;2057514&quot;,
                    &quot;count&quot;: 22
                },
                {
                    &quot;value&quot;: &quot;2057515&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;2057516&quot;,
                    &quot;count&quot;: 12
                },
                {
                    &quot;value&quot;: &quot;2058016&quot;,
                    &quot;count&quot;: 23
                },
                {
                    &quot;value&quot;: &quot;2058516&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;2153518&quot;,
                    &quot;count&quot;: 19
                },
                {
                    &quot;value&quot;: &quot;2153519&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2154017&quot;,
                    &quot;count&quot;: 28
                },
                {
                    &quot;value&quot;: &quot;2154018&quot;,
                    &quot;count&quot;: 64
                },
                {
                    &quot;value&quot;: &quot;2154516&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;2154517&quot;,
                    &quot;count&quot;: 169
                },
                {
                    &quot;value&quot;: &quot;2154518&quot;,
                    &quot;count&quot;: 86
                },
                {
                    &quot;value&quot;: &quot;2154520&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;2155017&quot;,
                    &quot;count&quot;: 164
                },
                {
                    &quot;value&quot;: &quot;2155018&quot;,
                    &quot;count&quot;: 19
                },
                {
                    &quot;value&quot;: &quot;2155019&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2155516&quot;,
                    &quot;count&quot;: 125
                },
                {
                    &quot;value&quot;: &quot;2155517&quot;,
                    &quot;count&quot;: 343
                },
                {
                    &quot;value&quot;: &quot;2155518&quot;,
                    &quot;count&quot;: 116
                },
                {
                    &quot;value&quot;: &quot;2156015&quot;,
                    &quot;count&quot;: 16
                },
                {
                    &quot;value&quot;: &quot;2156016&quot;,
                    &quot;count&quot;: 303
                },
                {
                    &quot;value&quot;: &quot;2156017&quot;,
                    &quot;count&quot;: 178
                },
                {
                    &quot;value&quot;: &quot;2156515&quot;,
                    &quot;count&quot;: 30
                },
                {
                    &quot;value&quot;: &quot;2156516&quot;,
                    &quot;count&quot;: 203
                },
                {
                    &quot;value&quot;: &quot;2156517&quot;,
                    &quot;count&quot;: 78
                },
                {
                    &quot;value&quot;: &quot;2156520&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2157014&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;2157015&quot;,
                    &quot;count&quot;: 83
                },
                {
                    &quot;value&quot;: &quot;2157016&quot;,
                    &quot;count&quot;: 172
                },
                {
                    &quot;value&quot;: &quot;2157515&quot;,
                    &quot;count&quot;: 54
                },
                {
                    &quot;value&quot;: &quot;2157516&quot;,
                    &quot;count&quot;: 14
                },
                {
                    &quot;value&quot;: &quot;2157517.&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2158015&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;2158516&quot;,
                    &quot;count&quot;: 17
                },
                {
                    &quot;value&quot;: &quot;2253020&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2253518&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;2253519&quot;,
                    &quot;count&quot;: 98
                },
                {
                    &quot;value&quot;: &quot;2253520&quot;,
                    &quot;count&quot;: 32
                },
                {
                    &quot;value&quot;: &quot;2254018&quot;,
                    &quot;count&quot;: 567
                },
                {
                    &quot;value&quot;: &quot;2254019&quot;,
                    &quot;count&quot;: 331
                },
                {
                    &quot;value&quot;: &quot;2254020&quot;,
                    &quot;count&quot;: 12
                },
                {
                    &quot;value&quot;: &quot;2254517&quot;,
                    &quot;count&quot;: 416
                },
                {
                    &quot;value&quot;: &quot;2254518&quot;,
                    &quot;count&quot;: 382
                },
                {
                    &quot;value&quot;: &quot;2254519&quot;,
                    &quot;count&quot;: 162
                },
                {
                    &quot;value&quot;: &quot;2254521&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;2255016&quot;,
                    &quot;count&quot;: 31
                },
                {
                    &quot;value&quot;: &quot;2255017&quot;,
                    &quot;count&quot;: 299
                },
                {
                    &quot;value&quot;: &quot;2255018&quot;,
                    &quot;count&quot;: 159
                },
                {
                    &quot;value&quot;: &quot;2255019&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;2255516&quot;,
                    &quot;count&quot;: 113
                },
                {
                    &quot;value&quot;: &quot;2255517&quot;,
                    &quot;count&quot;: 330
                },
                {
                    &quot;value&quot;: &quot;2255518&quot;,
                    &quot;count&quot;: 233
                },
                {
                    &quot;value&quot;: &quot;2255519&quot;,
                    &quot;count&quot;: 109
                },
                {
                    &quot;value&quot;: &quot;2256015&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2256016&quot;,
                    &quot;count&quot;: 101
                },
                {
                    &quot;value&quot;: &quot;2256017&quot;,
                    &quot;count&quot;: 205
                },
                {
                    &quot;value&quot;: &quot;2256018&quot;,
                    &quot;count&quot;: 168
                },
                {
                    &quot;value&quot;: &quot;2256516&quot;,
                    &quot;count&quot;: 22
                },
                {
                    &quot;value&quot;: &quot;2256517&quot;,
                    &quot;count&quot;: 268
                },
                {
                    &quot;value&quot;: &quot;2256518&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;2257015&quot;,
                    &quot;count&quot;: 89
                },
                {
                    &quot;value&quot;: &quot;2257016&quot;,
                    &quot;count&quot;: 86
                },
                {
                    &quot;value&quot;: &quot;2257017&quot;,
                    &quot;count&quot;: 39
                },
                {
                    &quot;value&quot;: &quot;2257515&quot;,
                    &quot;count&quot;: 42
                },
                {
                    &quot;value&quot;: &quot;2257516&quot;,
                    &quot;count&quot;: 71
                },
                {
                    &quot;value&quot;: &quot;2258015&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2258516&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2259516&quot;,
                    &quot;count&quot;: 37
                },
                {
                    &quot;value&quot;: &quot;2353020&quot;,
                    &quot;count&quot;: 11
                },
                {
                    &quot;value&quot;: &quot;2353022&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;2353519&quot;,
                    &quot;count&quot;: 382
                },
                {
                    &quot;value&quot;: &quot;2353520&quot;,
                    &quot;count&quot;: 127
                },
                {
                    &quot;value&quot;: &quot;2354018&quot;,
                    &quot;count&quot;: 247
                },
                {
                    &quot;value&quot;: &quot;2354019&quot;,
                    &quot;count&quot;: 275
                },
                {
                    &quot;value&quot;: &quot;2354020&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;2354517&quot;,
                    &quot;count&quot;: 149
                },
                {
                    &quot;value&quot;: &quot;2354518&quot;,
                    &quot;count&quot;: 338
                },
                {
                    &quot;value&quot;: &quot;2354519&quot;,
                    &quot;count&quot;: 104
                },
                {
                    &quot;value&quot;: &quot;2354520&quot;,
                    &quot;count&quot;: 49
                },
                {
                    &quot;value&quot;: &quot;2354521&quot;,
                    &quot;count&quot;: 11
                },
                {
                    &quot;value&quot;: &quot;2355017&quot;,
                    &quot;count&quot;: 17
                },
                {
                    &quot;value&quot;: &quot;2355018&quot;,
                    &quot;count&quot;: 249
                },
                {
                    &quot;value&quot;: &quot;2355019&quot;,
                    &quot;count&quot;: 163
                },
                {
                    &quot;value&quot;: &quot;2355020&quot;,
                    &quot;count&quot;: 76
                },
                {
                    &quot;value&quot;: &quot;2355021&quot;,
                    &quot;count&quot;: 8
                },
                {
                    &quot;value&quot;: &quot;2355517&quot;,
                    &quot;count&quot;: 206
                },
                {
                    &quot;value&quot;: &quot;2355518&quot;,
                    &quot;count&quot;: 330
                },
                {
                    &quot;value&quot;: &quot;2355519&quot;,
                    &quot;count&quot;: 476
                },
                {
                    &quot;value&quot;: &quot;2355520&quot;,
                    &quot;count&quot;: 182
                },
                {
                    &quot;value&quot;: &quot;2356016&quot;,
                    &quot;count&quot;: 106
                },
                {
                    &quot;value&quot;: &quot;2356017&quot;,
                    &quot;count&quot;: 84
                },
                {
                    &quot;value&quot;: &quot;2356018&quot;,
                    &quot;count&quot;: 351
                },
                {
                    &quot;value&quot;: &quot;2356019&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;2356516&quot;,
                    &quot;count&quot;: 76
                },
                {
                    &quot;value&quot;: &quot;2356517&quot;,
                    &quot;count&quot;: 179
                },
                {
                    &quot;value&quot;: &quot;2356518&quot;,
                    &quot;count&quot;: 139
                },
                {
                    &quot;value&quot;: &quot;2356519&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;2357015&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;2357016&quot;,
                    &quot;count&quot;: 73
                },
                {
                    &quot;value&quot;: &quot;2357017&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;2357515&quot;,
                    &quot;count&quot;: 66
                },
                {
                    &quot;value&quot;: &quot;2357516&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2358017&quot;,
                    &quot;count&quot;: 19
                },
                {
                    &quot;value&quot;: &quot;2358516&quot;,
                    &quot;count&quot;: 81
                },
                {
                    &quot;value&quot;: &quot;2453019&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;2453020&quot;,
                    &quot;count&quot;: 56
                },
                {
                    &quot;value&quot;: &quot;2453021&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2453022&quot;,
                    &quot;count&quot;: 11
                },
                {
                    &quot;value&quot;: &quot;2453518&quot;,
                    &quot;count&quot;: 73
                },
                {
                    &quot;value&quot;: &quot;2453519&quot;,
                    &quot;count&quot;: 223
                },
                {
                    &quot;value&quot;: &quot;2453520&quot;,
                    &quot;count&quot;: 370
                },
                {
                    &quot;value&quot;: &quot;2453521&quot;,
                    &quot;count&quot;: 138
                },
                {
                    &quot;value&quot;: &quot;2454017&quot;,
                    &quot;count&quot;: 93
                },
                {
                    &quot;value&quot;: &quot;2454018&quot;,
                    &quot;count&quot;: 408
                },
                {
                    &quot;value&quot;: &quot;2454019&quot;,
                    &quot;count&quot;: 394
                },
                {
                    &quot;value&quot;: &quot;2454020&quot;,
                    &quot;count&quot;: 343
                },
                {
                    &quot;value&quot;: &quot;2454021&quot;,
                    &quot;count&quot;: 49
                },
                {
                    &quot;value&quot;: &quot;2454515&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2454517&quot;,
                    &quot;count&quot;: 199
                },
                {
                    &quot;value&quot;: &quot;2454518&quot;,
                    &quot;count&quot;: 462
                },
                {
                    &quot;value&quot;: &quot;2454519&quot;,
                    &quot;count&quot;: 429
                },
                {
                    &quot;value&quot;: &quot;2454520&quot;,
                    &quot;count&quot;: 287
                },
                {
                    &quot;value&quot;: &quot;2454521&quot;,
                    &quot;count&quot;: 11
                },
                {
                    &quot;value&quot;: &quot;2455018&quot;,
                    &quot;count&quot;: 133
                },
                {
                    &quot;value&quot;: &quot;2455019&quot;,
                    &quot;count&quot;: 32
                },
                {
                    &quot;value&quot;: &quot;2455020&quot;,
                    &quot;count&quot;: 144
                },
                {
                    &quot;value&quot;: &quot;2455517&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;2455519&quot;,
                    &quot;count&quot;: 61
                },
                {
                    &quot;value&quot;: &quot;2456018&quot;,
                    &quot;count&quot;: 220
                },
                {
                    &quot;value&quot;: &quot;2456020&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;2456517&quot;,
                    &quot;count&quot;: 154
                },
                {
                    &quot;value&quot;: &quot;2457016&quot;,
                    &quot;count&quot;: 96
                },
                {
                    &quot;value&quot;: &quot;2457017&quot;,
                    &quot;count&quot;: 46
                },
                {
                    &quot;value&quot;: &quot;2457515&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;2457516&quot;,
                    &quot;count&quot;: 69
                },
                {
                    &quot;value&quot;: &quot;2457517&quot;,
                    &quot;count&quot;: 60
                },
                {
                    &quot;value&quot;: &quot;2458516&quot;,
                    &quot;count&quot;: 25
                },
                {
                    &quot;value&quot;: &quot;2553019&quot;,
                    &quot;count&quot;: 89
                },
                {
                    &quot;value&quot;: &quot;2553020&quot;,
                    &quot;count&quot;: 55
                },
                {
                    &quot;value&quot;: &quot;2553021&quot;,
                    &quot;count&quot;: 13
                },
                {
                    &quot;value&quot;: &quot;2553022&quot;,
                    &quot;count&quot;: 16
                },
                {
                    &quot;value&quot;: &quot;2553024&quot;,
                    &quot;count&quot;: 8
                },
                {
                    &quot;value&quot;: &quot;2553518&quot;,
                    &quot;count&quot;: 206
                },
                {
                    &quot;value&quot;: &quot;2553519&quot;,
                    &quot;count&quot;: 504
                },
                {
                    &quot;value&quot;: &quot;2553520&quot;,
                    &quot;count&quot;: 218
                },
                {
                    &quot;value&quot;: &quot;2553521&quot;,
                    &quot;count&quot;: 86
                },
                {
                    &quot;value&quot;: &quot;2553522&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;2554017&quot;,
                    &quot;count&quot;: 29
                },
                {
                    &quot;value&quot;: &quot;2554018&quot;,
                    &quot;count&quot;: 143
                },
                {
                    &quot;value&quot;: &quot;2554019&quot;,
                    &quot;count&quot;: 214
                },
                {
                    &quot;value&quot;: &quot;2554020&quot;,
                    &quot;count&quot;: 272
                },
                {
                    &quot;value&quot;: &quot;2554021&quot;,
                    &quot;count&quot;: 141
                },
                {
                    &quot;value&quot;: &quot;2554022&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;2554023&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;2554517&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;2554518&quot;,
                    &quot;count&quot;: 126
                },
                {
                    &quot;value&quot;: &quot;2554519&quot;,
                    &quot;count&quot;: 213
                },
                {
                    &quot;value&quot;: &quot;2554520&quot;,
                    &quot;count&quot;: 337
                },
                {
                    &quot;value&quot;: &quot;2554521&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;2554522&quot;,
                    &quot;count&quot;: 16
                },
                {
                    &quot;value&quot;: &quot;2555019&quot;,
                    &quot;count&quot;: 285
                },
                {
                    &quot;value&quot;: &quot;2555020&quot;,
                    &quot;count&quot;: 258
                },
                {
                    &quot;value&quot;: &quot;2555021&quot;,
                    &quot;count&quot;: 18
                },
                {
                    &quot;value&quot;: &quot;2555516&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2555518&quot;,
                    &quot;count&quot;: 233
                },
                {
                    &quot;value&quot;: &quot;2555519&quot;,
                    &quot;count&quot;: 220
                },
                {
                    &quot;value&quot;: &quot;2555520&quot;,
                    &quot;count&quot;: 146
                },
                {
                    &quot;value&quot;: &quot;2556015&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2556017&quot;,
                    &quot;count&quot;: 36
                },
                {
                    &quot;value&quot;: &quot;2556018&quot;,
                    &quot;count&quot;: 99
                },
                {
                    &quot;value&quot;: &quot;2556019&quot;,
                    &quot;count&quot;: 47
                },
                {
                    &quot;value&quot;: &quot;2556020&quot;,
                    &quot;count&quot;: 20
                },
                {
                    &quot;value&quot;: &quot;2556516&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;2556517&quot;,
                    &quot;count&quot;: 35
                },
                {
                    &quot;value&quot;: &quot;2556518&quot;,
                    &quot;count&quot;: 21
                },
                {
                    &quot;value&quot;: &quot;2556519&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;2557015&quot;,
                    &quot;count&quot;: 88
                },
                {
                    &quot;value&quot;: &quot;2557016&quot;,
                    &quot;count&quot;: 52
                },
                {
                    &quot;value&quot;: &quot;2557017&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;2557018&quot;,
                    &quot;count&quot;: 68
                },
                {
                    &quot;value&quot;: &quot;2653019&quot;,
                    &quot;count&quot;: 54
                },
                {
                    &quot;value&quot;: &quot;2653020&quot;,
                    &quot;count&quot;: 60
                },
                {
                    &quot;value&quot;: &quot;2653021&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;2653022&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;2653518&quot;,
                    &quot;count&quot;: 145
                },
                {
                    &quot;value&quot;: &quot;2653519&quot;,
                    &quot;count&quot;: 131
                },
                {
                    &quot;value&quot;: &quot;2653520&quot;,
                    &quot;count&quot;: 133
                },
                {
                    &quot;value&quot;: &quot;2653521&quot;,
                    &quot;count&quot;: 89
                },
                {
                    &quot;value&quot;: &quot;2653522&quot;,
                    &quot;count&quot;: 87
                },
                {
                    &quot;value&quot;: &quot;2654018&quot;,
                    &quot;count&quot;: 26
                },
                {
                    &quot;value&quot;: &quot;2654019&quot;,
                    &quot;count&quot;: 25
                },
                {
                    &quot;value&quot;: &quot;2654020&quot;,
                    &quot;count&quot;: 78
                },
                {
                    &quot;value&quot;: &quot;2654021&quot;,
                    &quot;count&quot;: 199
                },
                {
                    &quot;value&quot;: &quot;2654022&quot;,
                    &quot;count&quot;: 102
                },
                {
                    &quot;value&quot;: &quot;2654518&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;2654519&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;2654520&quot;,
                    &quot;count&quot;: 200
                },
                {
                    &quot;value&quot;: &quot;2654521&quot;,
                    &quot;count&quot;: 141
                },
                {
                    &quot;value&quot;: &quot;2655019&quot;,
                    &quot;count&quot;: 130
                },
                {
                    &quot;value&quot;: &quot;2655020&quot;,
                    &quot;count&quot;: 193
                },
                {
                    &quot;value&quot;: &quot;2655022&quot;,
                    &quot;count&quot;: 13
                },
                {
                    &quot;value&quot;: &quot;2655519&quot;,
                    &quot;count&quot;: 29
                },
                {
                    &quot;value&quot;: &quot;2655520&quot;,
                    &quot;count&quot;: 48
                },
                {
                    &quot;value&quot;: &quot;2656018&quot;,
                    &quot;count&quot;: 300
                },
                {
                    &quot;value&quot;: &quot;2656020&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;2656517&quot;,
                    &quot;count&quot;: 317
                },
                {
                    &quot;value&quot;: &quot;2656518&quot;,
                    &quot;count&quot;: 132
                },
                {
                    &quot;value&quot;: &quot;2657015&quot;,
                    &quot;count&quot;: 33
                },
                {
                    &quot;value&quot;: &quot;2657016&quot;,
                    &quot;count&quot;: 233
                },
                {
                    &quot;value&quot;: &quot;2657017&quot;,
                    &quot;count&quot;: 279
                },
                {
                    &quot;value&quot;: &quot;2657018&quot;,
                    &quot;count&quot;: 204
                },
                {
                    &quot;value&quot;: &quot;2657516&quot;,
                    &quot;count&quot;: 125
                },
                {
                    &quot;value&quot;: &quot;2752521&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2752524&quot;,
                    &quot;count&quot;: 8
                },
                {
                    &quot;value&quot;: &quot;2752526&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;2752528&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2752530&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2753019&quot;,
                    &quot;count&quot;: 90
                },
                {
                    &quot;value&quot;: &quot;2753020&quot;,
                    &quot;count&quot;: 204
                },
                {
                    &quot;value&quot;: &quot;2753021&quot;,
                    &quot;count&quot;: 100
                },
                {
                    &quot;value&quot;: &quot;2753024&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2753518&quot;,
                    &quot;count&quot;: 44
                },
                {
                    &quot;value&quot;: &quot;2753519&quot;,
                    &quot;count&quot;: 244
                },
                {
                    &quot;value&quot;: &quot;2753520&quot;,
                    &quot;count&quot;: 328
                },
                {
                    &quot;value&quot;: &quot;2753521&quot;,
                    &quot;count&quot;: 209
                },
                {
                    &quot;value&quot;: &quot;2753522&quot;,
                    &quot;count&quot;: 96
                },
                {
                    &quot;value&quot;: &quot;2753523&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;2754017&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;2754018&quot;,
                    &quot;count&quot;: 84
                },
                {
                    &quot;value&quot;: &quot;2754019&quot;,
                    &quot;count&quot;: 247
                },
                {
                    &quot;value&quot;: &quot;2754020&quot;,
                    &quot;count&quot;: 319
                },
                {
                    &quot;value&quot;: &quot;2754021&quot;,
                    &quot;count&quot;: 103
                },
                {
                    &quot;value&quot;: &quot;2754022&quot;,
                    &quot;count&quot;: 206
                },
                {
                    &quot;value&quot;: &quot;2754518&quot;,
                    &quot;count&quot;: 25
                },
                {
                    &quot;value&quot;: &quot;2754519&quot;,
                    &quot;count&quot;: 50
                },
                {
                    &quot;value&quot;: &quot;2754520&quot;,
                    &quot;count&quot;: 301
                },
                {
                    &quot;value&quot;: &quot;2754521&quot;,
                    &quot;count&quot;: 271
                },
                {
                    &quot;value&quot;: &quot;2754522&quot;,
                    &quot;count&quot;: 32
                },
                {
                    &quot;value&quot;: &quot;2755019&quot;,
                    &quot;count&quot;: 13
                },
                {
                    &quot;value&quot;: &quot;2755020&quot;,
                    &quot;count&quot;: 122
                },
                {
                    &quot;value&quot;: &quot;2755021&quot;,
                    &quot;count&quot;: 98
                },
                {
                    &quot;value&quot;: &quot;2755022&quot;,
                    &quot;count&quot;: 135
                },
                {
                    &quot;value&quot;: &quot;2755517&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;2755519&quot;,
                    &quot;count&quot;: 67
                },
                {
                    &quot;value&quot;: &quot;2755520&quot;,
                    &quot;count&quot;: 167
                },
                {
                    &quot;value&quot;: &quot;2756015&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2756016&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2756017&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2756018&quot;,
                    &quot;count&quot;: 17
                },
                {
                    &quot;value&quot;: &quot;2756020&quot;,
                    &quot;count&quot;: 287
                },
                {
                    &quot;value&quot;: &quot;2756517&quot;,
                    &quot;count&quot;: 152
                },
                {
                    &quot;value&quot;: &quot;2756518&quot;,
                    &quot;count&quot;: 142
                },
                {
                    &quot;value&quot;: &quot;2756520&quot;,
                    &quot;count&quot;: 11
                },
                {
                    &quot;value&quot;: &quot;2757016&quot;,
                    &quot;count&quot;: 183
                },
                {
                    &quot;value&quot;: &quot;2757017&quot;,
                    &quot;count&quot;: 11
                },
                {
                    &quot;value&quot;: &quot;2757018&quot;,
                    &quot;count&quot;: 71
                },
                {
                    &quot;value&quot;: &quot;2852520&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;2853018&quot;,
                    &quot;count&quot;: 15
                },
                {
                    &quot;value&quot;: &quot;2853019&quot;,
                    &quot;count&quot;: 101
                },
                {
                    &quot;value&quot;: &quot;2853020&quot;,
                    &quot;count&quot;: 99
                },
                {
                    &quot;value&quot;: &quot;2853021&quot;,
                    &quot;count&quot;: 79
                },
                {
                    &quot;value&quot;: &quot;2853022&quot;,
                    &quot;count&quot;: 14
                },
                {
                    &quot;value&quot;: &quot;2853518&quot;,
                    &quot;count&quot;: 30
                },
                {
                    &quot;value&quot;: &quot;2853519&quot;,
                    &quot;count&quot;: 48
                },
                {
                    &quot;value&quot;: &quot;2853520&quot;,
                    &quot;count&quot;: 140
                },
                {
                    &quot;value&quot;: &quot;2853521&quot;,
                    &quot;count&quot;: 127
                },
                {
                    &quot;value&quot;: &quot;2853522&quot;,
                    &quot;count&quot;: 116
                },
                {
                    &quot;value&quot;: &quot;2853523&quot;,
                    &quot;count&quot;: 34
                },
                {
                    &quot;value&quot;: &quot;2853524&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2854019&quot;,
                    &quot;count&quot;: 39
                },
                {
                    &quot;value&quot;: &quot;2854020&quot;,
                    &quot;count&quot;: 80
                },
                {
                    &quot;value&quot;: &quot;2854021&quot;,
                    &quot;count&quot;: 99
                },
                {
                    &quot;value&quot;: &quot;2854022&quot;,
                    &quot;count&quot;: 170
                },
                {
                    &quot;value&quot;: &quot;2854023&quot;,
                    &quot;count&quot;: 43
                },
                {
                    &quot;value&quot;: &quot;2854024&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;2854519&quot;,
                    &quot;count&quot;: 56
                },
                {
                    &quot;value&quot;: &quot;2854520&quot;,
                    &quot;count&quot;: 72
                },
                {
                    &quot;value&quot;: &quot;2854521&quot;,
                    &quot;count&quot;: 79
                },
                {
                    &quot;value&quot;: &quot;2854522&quot;,
                    &quot;count&quot;: 194
                },
                {
                    &quot;value&quot;: &quot;2855020&quot;,
                    &quot;count&quot;: 218
                },
                {
                    &quot;value&quot;: &quot;2855520&quot;,
                    &quot;count&quot;: 17
                },
                {
                    &quot;value&quot;: &quot;2856018&quot;,
                    &quot;count&quot;: 210
                },
                {
                    &quot;value&quot;: &quot;2856020&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2856517&quot;,
                    &quot;count&quot;: 137
                },
                {
                    &quot;value&quot;: &quot;2856518&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;2856520&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;2857015&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2857016&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2857017&quot;,
                    &quot;count&quot;: 146
                },
                {
                    &quot;value&quot;: &quot;2857018&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2857516&quot;,
                    &quot;count&quot;: 71
                },
                {
                    &quot;value&quot;: &quot;2857517&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2952520&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;2952521&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;2952522&quot;,
                    &quot;count&quot;: 11
                },
                {
                    &quot;value&quot;: &quot;2952528&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;2953018&quot;,
                    &quot;count&quot;: 17
                },
                {
                    &quot;value&quot;: &quot;2953019&quot;,
                    &quot;count&quot;: 43
                },
                {
                    &quot;value&quot;: &quot;2953020&quot;,
                    &quot;count&quot;: 117
                },
                {
                    &quot;value&quot;: &quot;2953021&quot;,
                    &quot;count&quot;: 17
                },
                {
                    &quot;value&quot;: &quot;2953022&quot;,
                    &quot;count&quot;: 35
                },
                {
                    &quot;value&quot;: &quot;2953024&quot;,
                    &quot;count&quot;: 8
                },
                {
                    &quot;value&quot;: &quot;2953026&quot;,
                    &quot;count&quot;: 8
                },
                {
                    &quot;value&quot;: &quot;2953518&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;2953519&quot;,
                    &quot;count&quot;: 12
                },
                {
                    &quot;value&quot;: &quot;2953520&quot;,
                    &quot;count&quot;: 99
                },
                {
                    &quot;value&quot;: &quot;2953521&quot;,
                    &quot;count&quot;: 289
                },
                {
                    &quot;value&quot;: &quot;2953522&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;2953523&quot;,
                    &quot;count&quot;: 20
                },
                {
                    &quot;value&quot;: &quot;2953524&quot;,
                    &quot;count&quot;: 15
                },
                {
                    &quot;value&quot;: &quot;2954019&quot;,
                    &quot;count&quot;: 8
                },
                {
                    &quot;value&quot;: &quot;2954020&quot;,
                    &quot;count&quot;: 104
                },
                {
                    &quot;value&quot;: &quot;2954021&quot;,
                    &quot;count&quot;: 117
                },
                {
                    &quot;value&quot;: &quot;2954022&quot;,
                    &quot;count&quot;: 81
                },
                {
                    &quot;value&quot;: &quot;2954519&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2954520&quot;,
                    &quot;count&quot;: 43
                },
                {
                    &quot;value&quot;: &quot;2955020&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2955520&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2955522&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2956020&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2957017&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;2957018&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;3052520&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;3052521&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;3052522&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;3053019&quot;,
                    &quot;count&quot;: 51
                },
                {
                    &quot;value&quot;: &quot;3053020&quot;,
                    &quot;count&quot;: 115
                },
                {
                    &quot;value&quot;: &quot;3053021&quot;,
                    &quot;count&quot;: 29
                },
                {
                    &quot;value&quot;: &quot;3053022&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;3053023&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;3053026&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;3053519&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;3053520&quot;,
                    &quot;count&quot;: 24
                },
                {
                    &quot;value&quot;: &quot;3053521&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;3053522&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;3053523&quot;,
                    &quot;count&quot;: 8
                },
                {
                    &quot;value&quot;: &quot;3053524&quot;,
                    &quot;count&quot;: 26
                },
                {
                    &quot;value&quot;: &quot;3054020&quot;,
                    &quot;count&quot;: 20
                },
                {
                    &quot;value&quot;: &quot;3054022&quot;,
                    &quot;count&quot;: 37
                },
                {
                    &quot;value&quot;: &quot;3054522&quot;,
                    &quot;count&quot;: 20
                },
                {
                    &quot;value&quot;: &quot;3055020&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;3055520&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;3056018&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;3056517&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;3057016&quot;,
                    &quot;count&quot;: 14
                },
                {
                    &quot;value&quot;: &quot;3057017&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;3057018&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;3095015&quot;,
                    &quot;count&quot;: 11
                },
                {
                    &quot;value&quot;: &quot;3152522&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;3152523&quot;,
                    &quot;count&quot;: 11
                },
                {
                    &quot;value&quot;: &quot;3153020&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;3153021&quot;,
                    &quot;count&quot;: 56
                },
                {
                    &quot;value&quot;: &quot;3153022&quot;,
                    &quot;count&quot;: 84
                },
                {
                    &quot;value&quot;: &quot;3153023&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;3153520&quot;,
                    &quot;count&quot;: 167
                },
                {
                    &quot;value&quot;: &quot;3153521&quot;,
                    &quot;count&quot;: 92
                },
                {
                    &quot;value&quot;: &quot;3153522&quot;,
                    &quot;count&quot;: 40
                },
                {
                    &quot;value&quot;: &quot;3153524&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;3154021&quot;,
                    &quot;count&quot;: 83
                },
                {
                    &quot;value&quot;: &quot;3154521&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;3155520&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;3157017&quot;,
                    &quot;count&quot;: 74
                },
                {
                    &quot;value&quot;: &quot;3157516&quot;,
                    &quot;count&quot;: 11
                },
                {
                    &quot;value&quot;: &quot;3158022&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;3252520&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;3252521&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;3253019&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;3253020&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;3253021&quot;,
                    &quot;count&quot;: 91
                },
                {
                    &quot;value&quot;: &quot;3253023&quot;,
                    &quot;count&quot;: 15
                },
                {
                    &quot;value&quot;: &quot;3253520&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;3253522&quot;,
                    &quot;count&quot;: 54
                },
                {
                    &quot;value&quot;: &quot;3253523&quot;,
                    &quot;count&quot;: 22
                },
                {
                    &quot;value&quot;: &quot;3254021&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;3254022&quot;,
                    &quot;count&quot;: 14
                },
                {
                    &quot;value&quot;: &quot;3255522&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;3256018&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;3256020&quot;,
                    &quot;count&quot;: 11
                },
                {
                    &quot;value&quot;: &quot;3256518&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;3259524&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;3352520&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;3352522&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;3353020&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;3353021&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;3353023&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;3353024&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;3353517&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;3452521&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;3453019&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;3453020&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;3512515&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;3552521&quot;,
                    &quot;count&quot;: 11
                },
                {
                    &quot;value&quot;: &quot;3552524&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;3553019&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;3712517&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;3856522&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;3856522.&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;6501016&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;6501610&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;7501614&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;18570155&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;19560175&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;19570175&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;20560175&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;20580175&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;21560155&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;21570175&quot;,
                    &quot;count&quot;: 14
                },
                {
                    &quot;value&quot;: &quot;21575175&quot;,
                    &quot;count&quot;: 25
                },
                {
                    &quot;value&quot;: &quot;22550125&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;22560175&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;22590175&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;23575175&quot;,
                    &quot;count&quot;: 13
                },
                {
                    &quot;value&quot;: &quot;24570175&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;24570195&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;25574051&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;26565617&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;26570195&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;28570195&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;29580225&quot;,
                    &quot;count&quot;: 8
                },
                {
                    &quot;value&quot;: &quot;31105015&quot;,
                    &quot;count&quot;: 86
                },
                {
                    &quot;value&quot;: &quot;31570225&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;31580225&quot;,
                    &quot;count&quot;: 57
                },
                {
                    &quot;value&quot;: &quot;32115015&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;32125015&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;33125015&quot;,
                    &quot;count&quot;: 19
                },
                {
                    &quot;value&quot;: &quot;33125017&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;33125018&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;33125020&quot;,
                    &quot;count&quot;: 8
                },
                {
                    &quot;value&quot;: &quot;33125022&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;35125015&quot;,
                    &quot;count&quot;: 12
                },
                {
                    &quot;value&quot;: &quot;35125017&quot;,
                    &quot;count&quot;: 22
                },
                {
                    &quot;value&quot;: &quot;35125018&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;35125020&quot;,
                    &quot;count&quot;: 21
                },
                {
                    &quot;value&quot;: &quot;35125022&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;35125024&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;37125017&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;37125020&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;37125022&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;37135017&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;37135018&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;37135020&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;37135022&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;37135024&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;38155020&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;38565225&quot;,
                    &quot;count&quot;: 28
                },
                {
                    &quot;value&quot;: &quot;40135017&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;42135020&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;ACC&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;AG&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;BP&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;SENSOR&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;TYRE&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;WIPER&quot;,
                    &quot;count&quot;: 1
                }
            ],
            &quot;group&quot;: [
                {
                    &quot;value&quot;: &quot;TYRE&quot;,
                    &quot;count&quot;: 39765
                }
            ],
            &quot;brand&quot;: [
                {
                    &quot;value&quot;: &quot;AC&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;ACC&quot;,
                    &quot;count&quot;: 463
                },
                {
                    &quot;value&quot;: &quot;AC DELCO&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;ACH&quot;,
                    &quot;count&quot;: 82
                },
                {
                    &quot;value&quot;: &quot;AGP&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;AL&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;ALLO&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;ALT&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;ALTENZA&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;ALTZ&quot;,
                    &quot;count&quot;: 133
                },
                {
                    &quot;value&quot;: &quot;ALX&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;AMB&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;ANC&quot;,
                    &quot;count&quot;: 8
                },
                {
                    &quot;value&quot;: &quot;ANN&quot;,
                    &quot;count&quot;: 14
                },
                {
                    &quot;value&quot;: &quot;ANSW&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;AOS&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;APL&quot;,
                    &quot;count&quot;: 15
                },
                {
                    &quot;value&quot;: &quot;APO&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;APTANY&quot;,
                    &quot;count&quot;: 51
                },
                {
                    &quot;value&quot;: &quot;AR&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;ARD&quot;,
                    &quot;count&quot;: 13
                },
                {
                    &quot;value&quot;: &quot;ARIVO&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;ARMSTNG&quot;,
                    &quot;count&quot;: 14
                },
                {
                    &quot;value&quot;: &quot;ARRO&quot;,
                    &quot;count&quot;: 21
                },
                {
                    &quot;value&quot;: &quot;ARSUN&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;ARTNG&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;AST&quot;,
                    &quot;count&quot;: 33
                },
                {
                    &quot;value&quot;: &quot;ATL&quot;,
                    &quot;count&quot;: 24
                },
                {
                    &quot;value&quot;: &quot;ATLNDER&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;ATLS&quot;,
                    &quot;count&quot;: 58
                },
                {
                    &quot;value&quot;: &quot;ATTURO&quot;,
                    &quot;count&quot;: 19
                },
                {
                    &quot;value&quot;: &quot;AUB&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;AVON&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;BA&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;BB&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;BEARWAY&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;BELL&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;BEN&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;BF&quot;,
                    &quot;count&quot;: 100
                },
                {
                    &quot;value&quot;: &quot;BH&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;BKT&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;BL&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;BLA&quot;,
                    &quot;count&quot;: 14
                },
                {
                    &quot;value&quot;: &quot;BOSCH&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;BR&quot;,
                    &quot;count&quot;: 3022
                },
                {
                    &quot;value&quot;: &quot;BSAFSTON&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;BULL&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;BW&quot;,
                    &quot;count&quot;: 16
                },
                {
                    &quot;value&quot;: &quot;CENT&quot;,
                    &quot;count&quot;: 39
                },
                {
                    &quot;value&quot;: &quot;CEROS&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;CH&quot;,
                    &quot;count&quot;: 200
                },
                {
                    &quot;value&quot;: &quot;CHG&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;CL&quot;,
                    &quot;count&quot;: 3067
                },
                {
                    &quot;value&quot;: &quot;CMP&quot;,
                    &quot;count&quot;: 11
                },
                {
                    &quot;value&quot;: &quot;CMRO&quot;,
                    &quot;count&quot;: 21
                },
                {
                    &quot;value&quot;: &quot;CN&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;CO&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;COM&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;COMRO&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;CON&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;COOPER&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;COP&quot;,
                    &quot;count&quot;: 62
                },
                {
                    &quot;value&quot;: &quot;COTE&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;CR&quot;,
                    &quot;count&quot;: 116
                },
                {
                    &quot;value&quot;: &quot;CRYSTAL&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;CT&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;CW&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;D&quot;,
                    &quot;count&quot;: 2070
                },
                {
                    &quot;value&quot;: &quot;DAV&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;DC&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;DCN&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;DEE&quot;,
                    &quot;count&quot;: 75
                },
                {
                    &quot;value&quot;: &quot;DELI&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;DH&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;DK&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;DLM&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;DM&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;DOL&quot;,
                    &quot;count&quot;: 16
                },
                {
                    &quot;value&quot;: &quot;DOVR&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;DR&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;DRN&quot;,
                    &quot;count&quot;: 31
                },
                {
                    &quot;value&quot;: &quot;DS&quot;,
                    &quot;count&quot;: 44
                },
                {
                    &quot;value&quot;: &quot;DST&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;DTN&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;DU&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;DUR&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;DURA&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;DUUN&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;ECO&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;ECS&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;ES&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;ETR&quot;,
                    &quot;count&quot;: 46
                },
                {
                    &quot;value&quot;: &quot;EVO&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;EVRFRCE&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;FAR&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;FKN&quot;,
                    &quot;count&quot;: 205
                },
                {
                    &quot;value&quot;: &quot;FL&quot;,
                    &quot;count&quot;: 57
                },
                {
                    &quot;value&quot;: &quot;FORC&quot;,
                    &quot;count&quot;: 28
                },
                {
                    &quot;value&quot;: &quot;FORT&quot;,
                    &quot;count&quot;: 107
                },
                {
                    &quot;value&quot;: &quot;FRIZ&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;FRM&quot;,
                    &quot;count&quot;: 12
                },
                {
                    &quot;value&quot;: &quot;FRN&quot;,
                    &quot;count&quot;: 17
                },
                {
                    &quot;value&quot;: &quot;FRT&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;FRTC&quot;,
                    &quot;count&quot;: 19
                },
                {
                    &quot;value&quot;: &quot;FRZ&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;FS&quot;,
                    &quot;count&quot;: 64
                },
                {
                    &quot;value&quot;: &quot;FUL&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;FULD&quot;,
                    &quot;count&quot;: 30
                },
                {
                    &quot;value&quot;: &quot;FULLRIDE&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;FZ&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;GB&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;GD&quot;,
                    &quot;count&quot;: 11
                },
                {
                    &quot;value&quot;: &quot;GEN&quot;,
                    &quot;count&quot;: 84
                },
                {
                    &quot;value&quot;: &quot;GHZ&quot;,
                    &quot;count&quot;: 26
                },
                {
                    &quot;value&quot;: &quot;GITI&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;GLDE&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;GLW&quot;,
                    &quot;count&quot;: 50
                },
                {
                    &quot;value&quot;: &quot;GLX&quot;,
                    &quot;count&quot;: 41
                },
                {
                    &quot;value&quot;: &quot;GM&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;GNT&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;GODOWN&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;GOODRICH&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;GP&quot;,
                    &quot;count&quot;: 136
                },
                {
                    &quot;value&quot;: &quot;GR&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;GRN&quot;,
                    &quot;count&quot;: 18
                },
                {
                    &quot;value&quot;: &quot;GRNT&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;GRP&quot;,
                    &quot;count&quot;: 34
                },
                {
                    &quot;value&quot;: &quot;GS&quot;,
                    &quot;count&quot;: 67
                },
                {
                    &quot;value&quot;: &quot;GT&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;GW&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;GY&quot;,
                    &quot;count&quot;: 1477
                },
                {
                    &quot;value&quot;: &quot;GYR&quot;,
                    &quot;count&quot;: 329
                },
                {
                    &quot;value&quot;: &quot;HAB&quot;,
                    &quot;count&quot;: 22
                },
                {
                    &quot;value&quot;: &quot;HAIDA&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;HBL&quot;,
                    &quot;count&quot;: 160
                },
                {
                    &quot;value&quot;: &quot;HC&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;HDA&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;HEDWY&quot;,
                    &quot;count&quot;: 8
                },
                {
                    &quot;value&quot;: &quot;HEM&quot;,
                    &quot;count&quot;: 16
                },
                {
                    &quot;value&quot;: &quot;HER&quot;,
                    &quot;count&quot;: 12
                },
                {
                    &quot;value&quot;: &quot;HH&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;HI&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;HILO&quot;,
                    &quot;count&quot;: 46
                },
                {
                    &quot;value&quot;: &quot;HK&quot;,
                    &quot;count&quot;: 834
                },
                {
                    &quot;value&quot;: &quot;HL&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;HNR&quot;,
                    &quot;count&quot;: 56
                },
                {
                    &quot;value&quot;: &quot;HOR&quot;,
                    &quot;count&quot;: 172
                },
                {
                    &quot;value&quot;: &quot;HYPER&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;I LINK&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;IMP&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;IMPL&quot;,
                    &quot;count&quot;: 59
                },
                {
                    &quot;value&quot;: &quot;INF&quot;,
                    &quot;count&quot;: 26
                },
                {
                    &quot;value&quot;: &quot;JKT&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;JLT&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;JOU&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;JP&quot;,
                    &quot;count&quot;: 83
                },
                {
                    &quot;value&quot;: &quot;JR&quot;,
                    &quot;count&quot;: 32
                },
                {
                    &quot;value&quot;: &quot;KAP&quot;,
                    &quot;count&quot;: 40
                },
                {
                    &quot;value&quot;: &quot;KB&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;KEN&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;KF&quot;,
                    &quot;count&quot;: 21
                },
                {
                    &quot;value&quot;: &quot;KH&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;KINGRUN&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;KMO&quot;,
                    &quot;count&quot;: 1208
                },
                {
                    &quot;value&quot;: &quot;KPA&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;KS&quot;,
                    &quot;count&quot;: 19
                },
                {
                    &quot;value&quot;: &quot;KUM&quot;,
                    &quot;count&quot;: 33
                },
                {
                    &quot;value&quot;: &quot;LAND/JAG&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;LCR&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;LEXX&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;LG&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;LI&quot;,
                    &quot;count&quot;: 1677
                },
                {
                    &quot;value&quot;: &quot;LION&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;LLD&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;LM&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;LND&quot;,
                    &quot;count&quot;: 80
                },
                {
                    &quot;value&quot;: &quot;LNDSP&quot;,
                    &quot;count&quot;: 50
                },
                {
                    &quot;value&quot;: &quot;LNG&quot;,
                    &quot;count&quot;: 357
                },
                {
                    &quot;value&quot;: &quot;LNK&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;LP&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;LS&quot;,
                    &quot;count&quot;: 16
                },
                {
                    &quot;value&quot;: &quot;LSP&quot;,
                    &quot;count&quot;: 17
                },
                {
                    &quot;value&quot;: &quot;LSR&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;LUF&quot;,
                    &quot;count&quot;: 129
                },
                {
                    &quot;value&quot;: &quot;LUI&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;LUX&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;LVG&quot;,
                    &quot;count&quot;: 1318
                },
                {
                    &quot;value&quot;: &quot;LW&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;LX&quot;,
                    &quot;count&quot;: 21
                },
                {
                    &quot;value&quot;: &quot;LYKN&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;MAS&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;MASIMO&quot;,
                    &quot;count&quot;: 11
                },
                {
                    &quot;value&quot;: &quot;MAT&quot;,
                    &quot;count&quot;: 161
                },
                {
                    &quot;value&quot;: &quot;MAX&quot;,
                    &quot;count&quot;: 35
                },
                {
                    &quot;value&quot;: &quot;MAXTREK&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;MAXZ&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;MAZ&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;MC&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;MES&quot;,
                    &quot;count&quot;: 61
                },
                {
                    &quot;value&quot;: &quot;MIC&quot;,
                    &quot;count&quot;: 4074
                },
                {
                    &quot;value&quot;: &quot;MIL&quot;,
                    &quot;count&quot;: 8
                },
                {
                    &quot;value&quot;: &quot;MILE&quot;,
                    &quot;count&quot;: 11
                },
                {
                    &quot;value&quot;: &quot;MIN&quot;,
                    &quot;count&quot;: 19
                },
                {
                    &quot;value&quot;: &quot;MINN&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;MITSUB&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;MLKN&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;MO&quot;,
                    &quot;count&quot;: 14
                },
                {
                    &quot;value&quot;: &quot;MONEX&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;MR&quot;,
                    &quot;count&quot;: 26
                },
                {
                    &quot;value&quot;: &quot;MRL&quot;,
                    &quot;count&quot;: 17
                },
                {
                    &quot;value&quot;: &quot;MRN&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;MRS&quot;,
                    &quot;count&quot;: 60
                },
                {
                    &quot;value&quot;: &quot;MSC&quot;,
                    &quot;count&quot;: 13
                },
                {
                    &quot;value&quot;: &quot;MUMTAZ&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;MV&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;MW&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;NA&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;NAMA&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;NAN&quot;,
                    &quot;count&quot;: 92
                },
                {
                    &quot;value&quot;: &quot;NE&quot;,
                    &quot;count&quot;: 14
                },
                {
                    &quot;value&quot;: &quot;NEO&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;NEOL&quot;,
                    &quot;count&quot;: 21
                },
                {
                    &quot;value&quot;: &quot;NI&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;NIP&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;NISON&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;NIT&quot;,
                    &quot;count&quot;: 79
                },
                {
                    &quot;value&quot;: &quot;NORX&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;NSM&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;NXN&quot;,
                    &quot;count&quot;: 2369
                },
                {
                    &quot;value&quot;: &quot;OHT&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;ONX&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;OPL&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;ORN&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;OT&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;P&quot;,
                    &quot;count&quot;: 5164
                },
                {
                    &quot;value&quot;: &quot;PAC&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;PETLS&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;PK&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;PORSCHE&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;PRINX&quot;,
                    &quot;count&quot;: 56
                },
                {
                    &quot;value&quot;: &quot;PRLY&quot;,
                    &quot;count&quot;: 158
                },
                {
                    &quot;value&quot;: &quot;PRM&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;PRS&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;PWT&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;RAP&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;RB&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;RBD&quot;,
                    &quot;count&quot;: 24
                },
                {
                    &quot;value&quot;: &quot;RBK&quot;,
                    &quot;count&quot;: 30
                },
                {
                    &quot;value&quot;: &quot;RDT&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;RF&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;RK&quot;,
                    &quot;count&quot;: 21
                },
                {
                    &quot;value&quot;: &quot;RKN&quot;,
                    &quot;count&quot;: 62
                },
                {
                    &quot;value&quot;: &quot;RM&quot;,
                    &quot;count&quot;: 23
                },
                {
                    &quot;value&quot;: &quot;ROADCRUZ&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;ROADMARC&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;ROADSTAR&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;ROT&quot;,
                    &quot;count&quot;: 70
                },
                {
                    &quot;value&quot;: &quot;ROU&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;RS&quot;,
                    &quot;count&quot;: 275
                },
                {
                    &quot;value&quot;: &quot;RWING&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;RX&quot;,
                    &quot;count&quot;: 20
                },
                {
                    &quot;value&quot;: &quot;RYDANZ&quot;,
                    &quot;count&quot;: 38
                },
                {
                    &quot;value&quot;: &quot;S&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;SAFB&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;SAVA&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;SF&quot;,
                    &quot;count&quot;: 11
                },
                {
                    &quot;value&quot;: &quot;SHR&quot;,
                    &quot;count&quot;: 59
                },
                {
                    &quot;value&quot;: &quot;SIAM&quot;,
                    &quot;count&quot;: 22
                },
                {
                    &quot;value&quot;: &quot;SIM&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;SIN&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;SLN&quot;,
                    &quot;count&quot;: 32
                },
                {
                    &quot;value&quot;: &quot;SLW&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;SM&quot;,
                    &quot;count&quot;: 4342
                },
                {
                    &quot;value&quot;: &quot;SMFR&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;SNDR&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;SNY&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;SPR&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;SR&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;SRN&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;STR&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;SUM&quot;,
                    &quot;count&quot;: 390
                },
                {
                    &quot;value&quot;: &quot;SUMAXX&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;SW&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;SYM&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;TBB&quot;,
                    &quot;count&quot;: 8
                },
                {
                    &quot;value&quot;: &quot;TES&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;TFX&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;THU&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;TI&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;TK&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;TMX&quot;,
                    &quot;count&quot;: 130
                },
                {
                    &quot;value&quot;: &quot;TOKAK&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;TOY&quot;,
                    &quot;count&quot;: 57
                },
                {
                    &quot;value&quot;: &quot;TRA&quot;,
                    &quot;count&quot;: 12
                },
                {
                    &quot;value&quot;: &quot;TRACMAX&quot;,
                    &quot;count&quot;: 184
                },
                {
                    &quot;value&quot;: &quot;TRGL&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;TRN&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;TRV&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;TVS&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;TZ&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;UF&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;UNI&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;UT&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;VAK&quot;,
                    &quot;count&quot;: 11
                },
                {
                    &quot;value&quot;: &quot;VAL&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;VER&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;VICTOR&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;VIT&quot;,
                    &quot;count&quot;: 35
                },
                {
                    &quot;value&quot;: &quot;VIZ&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;VRED&quot;,
                    &quot;count&quot;: 93
                },
                {
                    &quot;value&quot;: &quot;VRN&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;VW&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;WAN&quot;,
                    &quot;count&quot;: 63
                },
                {
                    &quot;value&quot;: &quot;WANLI&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;WB&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;WDF&quot;,
                    &quot;count&quot;: 72
                },
                {
                    &quot;value&quot;: &quot;WDW&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;WF&quot;,
                    &quot;count&quot;: 19
                },
                {
                    &quot;value&quot;: &quot;WIN&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;WINDA&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;WINRUN&quot;,
                    &quot;count&quot;: 130
                },
                {
                    &quot;value&quot;: &quot;WLK&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;WNF&quot;,
                    &quot;count&quot;: 28
                },
                {
                    &quot;value&quot;: &quot;WOR&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;WOS&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;WT&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;WYN&quot;,
                    &quot;count&quot;: 16
                },
                {
                    &quot;value&quot;: &quot;XC&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;Y&quot;,
                    &quot;count&quot;: 932
                },
                {
                    &quot;value&quot;: &quot;YKG&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;YOM&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;YT&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;ZET&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;ZLD&quot;,
                    &quot;count&quot;: 38
                },
                {
                    &quot;value&quot;: &quot;ZMX&quot;,
                    &quot;count&quot;: 17
                },
                {
                    &quot;value&quot;: &quot;ZTM&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;ZTX&quot;,
                    &quot;count&quot;: 180
                },
                {
                    &quot;value&quot;: &quot;ZXT&quot;,
                    &quot;count&quot;: 6
                }
            ],
            &quot;origin_code&quot;: [
                {
                    &quot;value&quot;: &quot;.00&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;BRI&quot;,
                    &quot;count&quot;: 192
                },
                {
                    &quot;value&quot;: &quot;BZ&quot;,
                    &quot;count&quot;: 115
                },
                {
                    &quot;value&quot;: &quot;CH&quot;,
                    &quot;count&quot;: 7992
                },
                {
                    &quot;value&quot;: &quot;CHILE&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;CHINA&quot;,
                    &quot;count&quot;: 83
                },
                {
                    &quot;value&quot;: &quot;CMB&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;CN&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;CND&quot;,
                    &quot;count&quot;: 88
                },
                {
                    &quot;value&quot;: &quot;COST&quot;,
                    &quot;count&quot;: 22
                },
                {
                    &quot;value&quot;: &quot;CSTRCA&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;CZECK&quot;,
                    &quot;count&quot;: 1187
                },
                {
                    &quot;value&quot;: &quot;DNM&quot;,
                    &quot;count&quot;: 104
                },
                {
                    &quot;value&quot;: &quot;EU&quot;,
                    &quot;count&quot;: 173
                },
                {
                    &quot;value&quot;: &quot;EUR&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;FR&quot;,
                    &quot;count&quot;: 1466
                },
                {
                    &quot;value&quot;: &quot;GB&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;GER&quot;,
                    &quot;count&quot;: 3243
                },
                {
                    &quot;value&quot;: &quot;HONG&quot;,
                    &quot;count&quot;: 633
                },
                {
                    &quot;value&quot;: &quot;HUNGRY&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;IN&quot;,
                    &quot;count&quot;: 56
                },
                {
                    &quot;value&quot;: &quot;INDO&quot;,
                    &quot;count&quot;: 591
                },
                {
                    &quot;value&quot;: &quot;IT&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;ITL&quot;,
                    &quot;count&quot;: 995
                },
                {
                    &quot;value&quot;: &quot;ITLY&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;JAP&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;JAPAN&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;JP&quot;,
                    &quot;count&quot;: 4040
                },
                {
                    &quot;value&quot;: &quot;KOR&quot;,
                    &quot;count&quot;: 3640
                },
                {
                    &quot;value&quot;: &quot;KSA&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;LU&quot;,
                    &quot;count&quot;: 24
                },
                {
                    &quot;value&quot;: &quot;LUX&quot;,
                    &quot;count&quot;: 19
                },
                {
                    &quot;value&quot;: &quot;MALY&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;MX&quot;,
                    &quot;count&quot;: 358
                },
                {
                    &quot;value&quot;: &quot;NL&quot;,
                    &quot;count&quot;: 59
                },
                {
                    &quot;value&quot;: &quot;PHI&quot;,
                    &quot;count&quot;: 36
                },
                {
                    &quot;value&quot;: &quot;POL&quot;,
                    &quot;count&quot;: 962
                },
                {
                    &quot;value&quot;: &quot;POLND&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;PORT&quot;,
                    &quot;count&quot;: 553
                },
                {
                    &quot;value&quot;: &quot;RO&quot;,
                    &quot;count&quot;: 973
                },
                {
                    &quot;value&quot;: &quot;ROM&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;RU&quot;,
                    &quot;count&quot;: 24
                },
                {
                    &quot;value&quot;: &quot;SAF&quot;,
                    &quot;count&quot;: 81
                },
                {
                    &quot;value&quot;: &quot;SER&quot;,
                    &quot;count&quot;: 44
                },
                {
                    &quot;value&quot;: &quot;SK&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;SLO&quot;,
                    &quot;count&quot;: 65
                },
                {
                    &quot;value&quot;: &quot;SLOV&quot;,
                    &quot;count&quot;: 84
                },
                {
                    &quot;value&quot;: &quot;SLVK&quot;,
                    &quot;count&quot;: 74
                },
                {
                    &quot;value&quot;: &quot;SP&quot;,
                    &quot;count&quot;: 454
                },
                {
                    &quot;value&quot;: &quot;SPAIN&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;SPN&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;TH&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;THA&quot;,
                    &quot;count&quot;: 3050
                },
                {
                    &quot;value&quot;: &quot;THAI&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;THAILAND&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;THI&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;THL&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;TWN&quot;,
                    &quot;count&quot;: 335
                },
                {
                    &quot;value&quot;: &quot;TY&quot;,
                    &quot;count&quot;: 54
                },
                {
                    &quot;value&quot;: &quot;UAE&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;UK&quot;,
                    &quot;count&quot;: 350
                },
                {
                    &quot;value&quot;: &quot;USA&quot;,
                    &quot;count&quot;: 704
                },
                {
                    &quot;value&quot;: &quot;VIT&quot;,
                    &quot;count&quot;: 179
                }
            ],
            &quot;origin&quot;: [
                {
                    &quot;value&quot;: &quot;BRAZIL&quot;,
                    &quot;count&quot;: 116
                },
                {
                    &quot;value&quot;: &quot;BRITINA&quot;,
                    &quot;count&quot;: 192
                },
                {
                    &quot;value&quot;: &quot;CAMBODIA&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;CANADA&quot;,
                    &quot;count&quot;: 88
                },
                {
                    &quot;value&quot;: &quot;CH&quot;,
                    &quot;count&quot;: 81
                },
                {
                    &quot;value&quot;: &quot;CHILE&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;CHINA&quot;,
                    &quot;count&quot;: 7996
                },
                {
                    &quot;value&quot;: &quot;COASTARICA&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;COSTA RICA&quot;,
                    &quot;count&quot;: 22
                },
                {
                    &quot;value&quot;: &quot;CZECH REP.&quot;,
                    &quot;count&quot;: 1188
                },
                {
                    &quot;value&quot;: &quot;DENMARK&quot;,
                    &quot;count&quot;: 104
                },
                {
                    &quot;value&quot;: &quot;EURO&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;EUROPE&quot;,
                    &quot;count&quot;: 173
                },
                {
                    &quot;value&quot;: &quot;FRANCE&quot;,
                    &quot;count&quot;: 1464
                },
                {
                    &quot;value&quot;: &quot;GERMANY&quot;,
                    &quot;count&quot;: 3244
                },
                {
                    &quot;value&quot;: &quot;GREAT BRITAIN&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;HONGERY&quot;,
                    &quot;count&quot;: 32
                },
                {
                    &quot;value&quot;: &quot;HUNGARY&quot;,
                    &quot;count&quot;: 599
                },
                {
                    &quot;value&quot;: &quot;INDIA&quot;,
                    &quot;count&quot;: 57
                },
                {
                    &quot;value&quot;: &quot;INDONESIA&quot;,
                    &quot;count&quot;: 591
                },
                {
                    &quot;value&quot;: &quot;ITALY&quot;,
                    &quot;count&quot;: 998
                },
                {
                    &quot;value&quot;: &quot;JAPAN&quot;,
                    &quot;count&quot;: 4041
                },
                {
                    &quot;value&quot;: &quot;KOREA&quot;,
                    &quot;count&quot;: 3639
                },
                {
                    &quot;value&quot;: &quot;KSA&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;LUXEMBOURG&quot;,
                    &quot;count&quot;: 19
                },
                {
                    &quot;value&quot;: &quot;LUXEMBURG&quot;,
                    &quot;count&quot;: 24
                },
                {
                    &quot;value&quot;: &quot;MALAYSIA&quot;,
                    &quot;count&quot;: 10
                },
                {
                    &quot;value&quot;: &quot;MEXICO&quot;,
                    &quot;count&quot;: 358
                },
                {
                    &quot;value&quot;: &quot;Netherlands&quot;,
                    &quot;count&quot;: 59
                },
                {
                    &quot;value&quot;: &quot;PHILIPINES&quot;,
                    &quot;count&quot;: 36
                },
                {
                    &quot;value&quot;: &quot;POLAND&quot;,
                    &quot;count&quot;: 967
                },
                {
                    &quot;value&quot;: &quot;PORTAGAL&quot;,
                    &quot;count&quot;: 33
                },
                {
                    &quot;value&quot;: &quot;PORTUGAL&quot;,
                    &quot;count&quot;: 519
                },
                {
                    &quot;value&quot;: &quot;ROMANIA&quot;,
                    &quot;count&quot;: 936
                },
                {
                    &quot;value&quot;: &quot;RUMANIA&quot;,
                    &quot;count&quot;: 37
                },
                {
                    &quot;value&quot;: &quot;RUSSIA&quot;,
                    &quot;count&quot;: 24
                },
                {
                    &quot;value&quot;: &quot;SERBIA&quot;,
                    &quot;count&quot;: 44
                },
                {
                    &quot;value&quot;: &quot;SLOVAKIA&quot;,
                    &quot;count&quot;: 84
                },
                {
                    &quot;value&quot;: &quot;SLOVAKY&quot;,
                    &quot;count&quot;: 74
                },
                {
                    &quot;value&quot;: &quot;SLOVENIA&quot;,
                    &quot;count&quot;: 65
                },
                {
                    &quot;value&quot;: &quot;South Africa&quot;,
                    &quot;count&quot;: 81
                },
                {
                    &quot;value&quot;: &quot;SPAIN&quot;,
                    &quot;count&quot;: 459
                },
                {
                    &quot;value&quot;: &quot;TAIWAN&quot;,
                    &quot;count&quot;: 334
                },
                {
                    &quot;value&quot;: &quot;THAILAND&quot;,
                    &quot;count&quot;: 3061
                },
                {
                    &quot;value&quot;: &quot;TURKEY&quot;,
                    &quot;count&quot;: 54
                },
                {
                    &quot;value&quot;: &quot;U.K&quot;,
                    &quot;count&quot;: 352
                },
                {
                    &quot;value&quot;: &quot;UAE&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;USA&quot;,
                    &quot;count&quot;: 705
                },
                {
                    &quot;value&quot;: &quot;VITNAM&quot;,
                    &quot;count&quot;: 179
                }
            ],
            &quot;rim_size&quot;: [
                {
                    &quot;value&quot;: &quot;9&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;10&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;12&quot;,
                    &quot;count&quot;: 94
                },
                {
                    &quot;value&quot;: &quot;13&quot;,
                    &quot;count&quot;: 341
                },
                {
                    &quot;value&quot;: &quot;14&quot;,
                    &quot;count&quot;: 1016
                },
                {
                    &quot;value&quot;: &quot;15&quot;,
                    &quot;count&quot;: 2422
                },
                {
                    &quot;value&quot;: &quot;16&quot;,
                    &quot;count&quot;: 4314
                },
                {
                    &quot;value&quot;: &quot;17&quot;,
                    &quot;count&quot;: 5450
                },
                {
                    &quot;value&quot;: &quot;17.5&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;18&quot;,
                    &quot;count&quot;: 7108
                },
                {
                    &quot;value&quot;: &quot;19&quot;,
                    &quot;count&quot;: 6141
                },
                {
                    &quot;value&quot;: &quot;19.5&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;20&quot;,
                    &quot;count&quot;: 6688
                },
                {
                    &quot;value&quot;: &quot;21&quot;,
                    &quot;count&quot;: 2732
                },
                {
                    &quot;value&quot;: &quot;22&quot;,
                    &quot;count&quot;: 1564
                },
                {
                    &quot;value&quot;: &quot;23&quot;,
                    &quot;count&quot;: 171
                },
                {
                    &quot;value&quot;: &quot;24&quot;,
                    &quot;count&quot;: 97
                },
                {
                    &quot;value&quot;: &quot;25&quot;,
                    &quot;count&quot;: 8
                },
                {
                    &quot;value&quot;: &quot;26&quot;,
                    &quot;count&quot;: 15
                },
                {
                    &quot;value&quot;: &quot;28&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;30&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;175&quot;,
                    &quot;count&quot;: 33
                },
                {
                    &quot;value&quot;: &quot;225&quot;,
                    &quot;count&quot;: 68
                },
                {
                    &quot;value&quot;: &quot;ACC&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;AG&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;BP&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;OLD&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;PC&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;PS&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;TBR&quot;,
                    &quot;count&quot;: 33
                },
                {
                    &quot;value&quot;: &quot;WIPER&quot;,
                    &quot;count&quot;: 1
                }
            ],
            &quot;width&quot;: [
                {
                    &quot;value&quot;: &quot;.&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;0&quot;,
                    &quot;count&quot;: 133
                },
                {
                    &quot;value&quot;: &quot;9&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;10&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;11&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;12&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;12.00&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;15&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;16&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;17&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;20&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;21&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;22&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;23&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;23.5&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;24&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;30&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;31&quot;,
                    &quot;count&quot;: 22
                },
                {
                    &quot;value&quot;: &quot;32&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;33&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;33X12.50&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;35&quot;,
                    &quot;count&quot;: 17
                },
                {
                    &quot;value&quot;: &quot;37&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;40&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;45&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;55&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;70&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;103&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;125&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;145&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;155&quot;,
                    &quot;count&quot;: 27
                },
                {
                    &quot;value&quot;: &quot;160&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;165&quot;,
                    &quot;count&quot;: 66
                },
                {
                    &quot;value&quot;: &quot;175&quot;,
                    &quot;count&quot;: 135
                },
                {
                    &quot;value&quot;: &quot;185&quot;,
                    &quot;count&quot;: 235
                },
                {
                    &quot;value&quot;: &quot;186&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;195&quot;,
                    &quot;count&quot;: 333
                },
                {
                    &quot;value&quot;: &quot;205&quot;,
                    &quot;count&quot;: 684
                },
                {
                    &quot;value&quot;: &quot;215&quot;,
                    &quot;count&quot;: 840
                },
                {
                    &quot;value&quot;: &quot;225&quot;,
                    &quot;count&quot;: 1593
                },
                {
                    &quot;value&quot;: &quot;234&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;235&quot;,
                    &quot;count&quot;: 1787
                },
                {
                    &quot;value&quot;: &quot;245&quot;,
                    &quot;count&quot;: 1698
                },
                {
                    &quot;value&quot;: &quot;255&quot;,
                    &quot;count&quot;: 1837
                },
                {
                    &quot;value&quot;: &quot;264&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;265&quot;,
                    &quot;count&quot;: 1370
                },
                {
                    &quot;value&quot;: &quot;272&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;275&quot;,
                    &quot;count&quot;: 1640
                },
                {
                    &quot;value&quot;: &quot;285&quot;,
                    &quot;count&quot;: 1043
                },
                {
                    &quot;value&quot;: &quot;286&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;295&quot;,
                    &quot;count&quot;: 455
                },
                {
                    &quot;value&quot;: &quot;300&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;302&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;305&quot;,
                    &quot;count&quot;: 151
                },
                {
                    &quot;value&quot;: &quot;309&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;315&quot;,
                    &quot;count&quot;: 340
                },
                {
                    &quot;value&quot;: &quot;318&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;325&quot;,
                    &quot;count&quot;: 121
                },
                {
                    &quot;value&quot;: &quot;335&quot;,
                    &quot;count&quot;: 6
                },
                {
                    &quot;value&quot;: &quot;345&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;355&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;385&quot;,
                    &quot;count&quot;: 16
                },
                {
                    &quot;value&quot;: &quot;550&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;650&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;700&quot;,
                    &quot;count&quot;: 19
                },
                {
                    &quot;value&quot;: &quot;750&quot;,
                    &quot;count&quot;: 39
                },
                {
                    &quot;value&quot;: &quot;825&quot;,
                    &quot;count&quot;: 8
                },
                {
                    &quot;value&quot;: &quot;900&quot;,
                    &quot;count&quot;: 81
                },
                {
                    &quot;value&quot;: &quot;1100&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2253&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2355&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;3713&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;21545&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;25535&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;90016&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;90017&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;311050&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2255518&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2354518&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2454018&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;2454517&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2553518&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2554020&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2555019&quot;,
                    &quot;count&quot;: 1
                }
            ],
            &quot;ratio&quot;: [
                {
                    &quot;value&quot;: &quot;0&quot;,
                    &quot;count&quot;: 148
                },
                {
                    &quot;value&quot;: &quot;1&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;4&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;5&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;10&quot;,
                    &quot;count&quot;: 15
                },
                {
                    &quot;value&quot;: &quot;10.5&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;12&quot;,
                    &quot;count&quot;: 20
                },
                {
                    &quot;value&quot;: &quot;12.50&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;13&quot;,
                    &quot;count&quot;: 13
                },
                {
                    &quot;value&quot;: &quot;14&quot;,
                    &quot;count&quot;: 56
                },
                {
                    &quot;value&quot;: &quot;15&quot;,
                    &quot;count&quot;: 61
                },
                {
                    &quot;value&quot;: &quot;16&quot;,
                    &quot;count&quot;: 131
                },
                {
                    &quot;value&quot;: &quot;16.5&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;17&quot;,
                    &quot;count&quot;: 53
                },
                {
                    &quot;value&quot;: &quot;17.5&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;18&quot;,
                    &quot;count&quot;: 83
                },
                {
                    &quot;value&quot;: &quot;19&quot;,
                    &quot;count&quot;: 42
                },
                {
                    &quot;value&quot;: &quot;20&quot;,
                    &quot;count&quot;: 92
                },
                {
                    &quot;value&quot;: &quot;21&quot;,
                    &quot;count&quot;: 67
                },
                {
                    &quot;value&quot;: &quot;22&quot;,
                    &quot;count&quot;: 36
                },
                {
                    &quot;value&quot;: &quot;22.5&quot;,
                    &quot;count&quot;: 15
                },
                {
                    &quot;value&quot;: &quot;22.50&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;23&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;24&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;25&quot;,
                    &quot;count&quot;: 28
                },
                {
                    &quot;value&quot;: &quot;30&quot;,
                    &quot;count&quot;: 761
                },
                {
                    &quot;value&quot;: &quot;31&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;35&quot;,
                    &quot;count&quot;: 2190
                },
                {
                    &quot;value&quot;: &quot;38&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;40&quot;,
                    &quot;count&quot;: 2388
                },
                {
                    &quot;value&quot;: &quot;41&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;45&quot;,
                    &quot;count&quot;: 2129
                },
                {
                    &quot;value&quot;: &quot;46&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;47&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;50&quot;,
                    &quot;count&quot;: 1157
                },
                {
                    &quot;value&quot;: &quot;55&quot;,
                    &quot;count&quot;: 1546
                },
                {
                    &quot;value&quot;: &quot;60&quot;,
                    &quot;count&quot;: 1074
                },
                {
                    &quot;value&quot;: &quot;65&quot;,
                    &quot;count&quot;: 1048
                },
                {
                    &quot;value&quot;: &quot;70&quot;,
                    &quot;count&quot;: 961
                },
                {
                    &quot;value&quot;: &quot;75&quot;,
                    &quot;count&quot;: 292
                },
                {
                    &quot;value&quot;: &quot;80&quot;,
                    &quot;count&quot;: 57
                },
                {
                    &quot;value&quot;: &quot;85&quot;,
                    &quot;count&quot;: 93
                },
                {
                    &quot;value&quot;: &quot;91&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;95&quot;,
                    &quot;count&quot;: 33
                },
                {
                    &quot;value&quot;: &quot;175&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;225&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;255&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;275&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;751&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;1050&quot;,
                    &quot;count&quot;: 7
                },
                {
                    &quot;value&quot;: &quot;1250&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;1350&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;`&quot;,
                    &quot;count&quot;: 1
                }
            ],
            &quot;diameter&quot;: [
                {
                    &quot;value&quot;: &quot;0&quot;,
                    &quot;count&quot;: 146
                },
                {
                    &quot;value&quot;: &quot;6&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;8&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;10&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;12&quot;,
                    &quot;count&quot;: 25
                },
                {
                    &quot;value&quot;: &quot;12.50&quot;,
                    &quot;count&quot;: 4
                },
                {
                    &quot;value&quot;: &quot;13&quot;,
                    &quot;count&quot;: 61
                },
                {
                    &quot;value&quot;: &quot;14&quot;,
                    &quot;count&quot;: 182
                },
                {
                    &quot;value&quot;: &quot;15&quot;,
                    &quot;count&quot;: 690
                },
                {
                    &quot;value&quot;: &quot;16&quot;,
                    &quot;count&quot;: 1377
                },
                {
                    &quot;value&quot;: &quot;16.5&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;17&quot;,
                    &quot;count&quot;: 1804
                },
                {
                    &quot;value&quot;: &quot;17.5&quot;,
                    &quot;count&quot;: 19
                },
                {
                    &quot;value&quot;: &quot;17.50&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;18&quot;,
                    &quot;count&quot;: 2557
                },
                {
                    &quot;value&quot;: &quot;19&quot;,
                    &quot;count&quot;: 2440
                },
                {
                    &quot;value&quot;: &quot;20&quot;,
                    &quot;count&quot;: 2593
                },
                {
                    &quot;value&quot;: &quot;21&quot;,
                    &quot;count&quot;: 1255
                },
                {
                    &quot;value&quot;: &quot;22&quot;,
                    &quot;count&quot;: 682
                },
                {
                    &quot;value&quot;: &quot;22.5&quot;,
                    &quot;count&quot;: 15
                },
                {
                    &quot;value&quot;: &quot;23&quot;,
                    &quot;count&quot;: 111
                },
                {
                    &quot;value&quot;: &quot;24&quot;,
                    &quot;count&quot;: 21
                },
                {
                    &quot;value&quot;: &quot;25&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;26&quot;,
                    &quot;count&quot;: 8
                },
                {
                    &quot;value&quot;: &quot;28&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;30&quot;,
                    &quot;count&quot;: 60
                },
                {
                    &quot;value&quot;: &quot;35&quot;,
                    &quot;count&quot;: 88
                },
                {
                    &quot;value&quot;: &quot;40&quot;,
                    &quot;count&quot;: 97
                },
                {
                    &quot;value&quot;: &quot;45&quot;,
                    &quot;count&quot;: 54
                },
                {
                    &quot;value&quot;: &quot;50&quot;,
                    &quot;count&quot;: 35
                },
                {
                    &quot;value&quot;: &quot;55&quot;,
                    &quot;count&quot;: 40
                },
                {
                    &quot;value&quot;: &quot;60&quot;,
                    &quot;count&quot;: 43
                },
                {
                    &quot;value&quot;: &quot;65&quot;,
                    &quot;count&quot;: 44
                },
                {
                    &quot;value&quot;: &quot;70&quot;,
                    &quot;count&quot;: 45
                },
                {
                    &quot;value&quot;: &quot;75&quot;,
                    &quot;count&quot;: 16
                },
                {
                    &quot;value&quot;: &quot;80&quot;,
                    &quot;count&quot;: 9
                },
                {
                    &quot;value&quot;: &quot;85&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;91&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;95&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;102&quot;,
                    &quot;count&quot;: 17
                },
                {
                    &quot;value&quot;: &quot;103&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;106&quot;,
                    &quot;count&quot;: 11
                },
                {
                    &quot;value&quot;: &quot;110&quot;,
                    &quot;count&quot;: 19
                },
                {
                    &quot;value&quot;: &quot;112&quot;,
                    &quot;count&quot;: 15
                },
                {
                    &quot;value&quot;: &quot;115&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;116&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;175&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;180&quot;,
                    &quot;count&quot;: 5
                },
                {
                    &quot;value&quot;: &quot;185.&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;189&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;210&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;215&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;225&quot;,
                    &quot;count&quot;: 3
                },
                {
                    &quot;value&quot;: &quot;225.5&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;1250&quot;,
                    &quot;count&quot;: 1
                }
            ],
            &quot;offer&quot;: [
                {
                    &quot;value&quot;: &quot;2+1&quot;,
                    &quot;count&quot;: 1
                },
                {
                    &quot;value&quot;: &quot;2+2&quot;,
                    &quot;count&quot;: 52
                },
                {
                    &quot;value&quot;: &quot;3+1&quot;,
                    &quot;count&quot;: 1257
                },
                {
                    &quot;value&quot;: &quot;OFFER 1&quot;,
                    &quot;count&quot;: 2
                },
                {
                    &quot;value&quot;: &quot;OFFER 1T&quot;,
                    &quot;count&quot;: 2
                }
            ],
            &quot;warehouse&quot;: [
                {
                    &quot;value&quot;: &quot;001&quot;,
                    &quot;count&quot;: 5568
                },
                {
                    &quot;value&quot;: &quot;002&quot;,
                    &quot;count&quot;: 5978
                },
                {
                    &quot;value&quot;: &quot;003&quot;,
                    &quot;count&quot;: 7992
                },
                {
                    &quot;value&quot;: &quot;004&quot;,
                    &quot;count&quot;: 5195
                },
                {
                    &quot;value&quot;: &quot;005&quot;,
                    &quot;count&quot;: 5244
                },
                {
                    &quot;value&quot;: &quot;006&quot;,
                    &quot;count&quot;: 583
                },
                {
                    &quot;value&quot;: &quot;007&quot;,
                    &quot;count&quot;: 1001
                }
            ]
        },
        &quot;ranges&quot;: {
            &quot;price&quot;: {
                &quot;min&quot;: 0,
                &quot;max&quot;: 27216
            },
            &quot;fitting_price&quot;: {
                &quot;min&quot;: 0,
                &quot;max&quot;: 0
            }
        }
    },
    &quot;meta&quot;: {
        &quot;feed_updated_at&quot;: &quot;2026-11-14T13:48:18+04:00&quot;,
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
        <h1 id="account" class="scroll-mt-24 font-heading text-3xl font-bold tracking-tight text-navy dark:text-white">Account</h1>
        
        <div class="mt-6 space-y-8">
                                                                <section id="account-GETapi-v1-me"
         class="scroll-mt-24 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200 dark:bg-slate-900 dark:ring-white/10">
    <div class="grid lg:grid-cols-2">

        
        <div class="min-w-0 p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-orange/10 text-orange ring-orange/30">X-API-Key required</span>
                            </div>
            <h2 class="mt-3 font-heading text-2xl font-semibold tracking-tight text-navy dark:text-white">Account info</h2>

                            <div class="mt-3 flex items-center gap-2 overflow-x-auto rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200 dark:bg-white/5 dark:ring-white/10">
                    <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-400/10 dark:text-emerald-300">GET</span>
                    <code class="whitespace-nowrap font-mono text-sm font-medium text-slate-800 dark:text-slate-100">/api/v1/me</code>
                </div>
            
                            <div class="prose-klever mt-5 text-[15px]"><p>Your company, the fields your account receives, and the API version.</p></div>
            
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
                                class="rounded-lg bg-navy px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue">Try it out ⚡</button>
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
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">X-API-Key</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">{YOUR_API_KEY}</code></p>
        
                                <input type="text"                    name="X-API-Key" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15 auth-value" data-endpoint="GETapi-v1-me"
                   value="{YOUR_API_KEY}"
                   data-component="header" placeholder="X-API-Key">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">Content-Type</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Content-Type" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-me"
                   value="application/json"
                   data-component="header" placeholder="Content-Type">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">Accept</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Accept" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-me"
                   value="application/json"
                   data-component="header" placeholder="Accept">
            </div>
                                            </div>
                
                
                
                            </form>

                    </div>

        
        <div id="code-GETapi-v1-me" class="min-w-0 space-y-5 bg-ink p-5 sm:p-6 lg:rounded-none">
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
x-request-id: bf296d7e-5e43-484f-8ebd-89fd9bc4ebee
x-api-version: 1.0.0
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
            &quot;code&quot;: &quot;EXAMPLE-7A7417&quot;,
            &quot;name&quot;: &quot;Example Company&quot;
        },
        &quot;api_key_prefix&quot;: &quot;kl_fakAq&quot;,
        &quot;ip_restriction&quot;: false,
        &quot;valid_until&quot;: null,
        &quot;api_version&quot;: &quot;1.0.0&quot;,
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
                &quot;description&quot;: &quot;Brand code exactly as in the feed (BR, MIC, P&hellip;). No brand-name list in Phase 1.&quot;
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
                &quot;description&quot;: &quot;List of {warehouse, quantity}. Returned with include=stocks and on single-item endpoints.&quot;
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
            <h2 class="mt-3 font-heading text-2xl font-semibold tracking-tight text-navy dark:text-white">Your usage</h2>

                            <div class="mt-3 flex items-center gap-2 overflow-x-auto rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200 dark:bg-white/5 dark:ring-white/10">
                    <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-400/10 dark:text-emerald-300">GET</span>
                    <code class="whitespace-nowrap font-mono text-sm font-medium text-slate-800 dark:text-slate-100">/api/v1/me/usage</code>
                </div>
            
                            <div class="prose-klever mt-5 text-[15px]"><p>Your own call statistics per day and endpoint.</p></div>
            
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
                                class="rounded-lg bg-navy px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue">Try it out ⚡</button>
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
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">X-API-Key</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">{YOUR_API_KEY}</code></p>
        
                                <input type="text"                    name="X-API-Key" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15 auth-value" data-endpoint="GETapi-v1-me-usage"
                   value="{YOUR_API_KEY}"
                   data-component="header" placeholder="X-API-Key">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">Content-Type</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Content-Type" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-me-usage"
                   value="application/json"
                   data-component="header" placeholder="Content-Type">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">Accept</code>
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
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">from</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="prose-klever mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>date Start date (YYYY-MM-DD). Defaults to 30 days ago.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">2026-11-01</code></p>
        
                                <input type="text"                    name="from" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-me-usage"
                   value="2026-11-01"
                   data-component="query" placeholder="from">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">to</code>
        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">string</span>                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>            </div>

            <div class="prose-klever mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0"><p>date End date (YYYY-MM-DD). Defaults to today.</p></div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">2026-11-13</code></p>
        
                                <input type="text"                    name="to" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-me-usage"
                   value="2026-11-13"
                   data-component="query" placeholder="to">
            </div>
                                            </div>
                
                            </form>

                    </div>

        
        <div id="code-GETapi-v1-me-usage" class="min-w-0 space-y-5 bg-ink p-5 sm:p-6 lg:rounded-none">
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
x-request-id: 67586da6-9641-4c18-8ff1-79775ddf12b3
x-api-version: 1.0.0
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
            <h2 class="mt-3 font-heading text-2xl font-semibold tracking-tight text-navy dark:text-white">Feed status</h2>

                            <div class="mt-3 flex items-center gap-2 overflow-x-auto rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200 dark:bg-white/5 dark:ring-white/10">
                    <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-400/10 dark:text-emerald-300">GET</span>
                    <code class="whitespace-nowrap font-mono text-sm font-medium text-slate-800 dark:text-slate-100">/api/v1/feed/status</code>
                </div>
            
                            <div class="prose-klever mt-5 text-[15px]"><p>When the feed was last updated and how many items it holds. The feed updates about every 30 minutes.</p></div>
            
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
                                class="rounded-lg bg-navy px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue">Try it out ⚡</button>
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
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">X-API-Key</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">{YOUR_API_KEY}</code></p>
        
                                <input type="text"                    name="X-API-Key" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15 auth-value" data-endpoint="GETapi-v1-feed-status"
                   value="{YOUR_API_KEY}"
                   data-component="header" placeholder="X-API-Key">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">Content-Type</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Content-Type" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-feed-status"
                   value="application/json"
                   data-component="header" placeholder="Content-Type">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">Accept</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Accept" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-feed-status"
                   value="application/json"
                   data-component="header" placeholder="Accept">
            </div>
                                            </div>
                
                
                
                            </form>

                    </div>

        
        <div id="code-GETapi-v1-feed-status" class="min-w-0 space-y-5 bg-ink p-5 sm:p-6 lg:rounded-none">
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
x-request-id: 42c4b3fd-14e6-4fcf-b72c-ccf085019f01
x-api-version: 1.0.0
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
        &quot;feed_updated_at&quot;: &quot;2026-11-14T13:48:18+04:00&quot;,
        &quot;products&quot;: 39765,
        &quot;products_in_stock&quot;: 2998,
        &quot;stock_rows&quot;: 31561,
        &quot;warehouses&quot;: [
            &quot;001&quot;,
            &quot;002&quot;,
            &quot;003&quot;,
            &quot;004&quot;,
            &quot;005&quot;,
            &quot;006&quot;,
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
            <h2 class="mt-3 font-heading text-2xl font-semibold tracking-tight text-navy dark:text-white">API changelog</h2>

                            <div class="mt-3 flex items-center gap-2 overflow-x-auto rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200 dark:bg-white/5 dark:ring-white/10">
                    <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-400/10 dark:text-emerald-300">GET</span>
                    <code class="whitespace-nowrap font-mono text-sm font-medium text-slate-800 dark:text-slate-100">/api/v1/changelog</code>
                </div>
            
                            <div class="prose-klever mt-5 text-[15px]"><p>Customer-facing API changes (Keep a Changelog format), newest first.</p></div>
            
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
                                class="rounded-lg bg-navy px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue">Try it out ⚡</button>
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
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">X-API-Key</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">{YOUR_API_KEY}</code></p>
        
                                <input type="text"                    name="X-API-Key" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15 auth-value" data-endpoint="GETapi-v1-changelog"
                   value="{YOUR_API_KEY}"
                   data-component="header" placeholder="X-API-Key">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">Content-Type</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Content-Type" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-changelog"
                   value="application/json"
                   data-component="header" placeholder="Content-Type">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">Accept</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Accept" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-changelog"
                   value="application/json"
                   data-component="header" placeholder="Accept">
            </div>
                                            </div>
                
                
                
                            </form>

                    </div>

        
        <div id="code-GETapi-v1-changelog" class="min-w-0 space-y-5 bg-ink p-5 sm:p-6 lg:rounded-none">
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
x-request-id: 74f8b5e5-6d42-4ab8-96d7-4304984f3726
x-api-version: 1.0.0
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
        &quot;api_version&quot;: &quot;1.0.0&quot;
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
        <h1 id="health" class="scroll-mt-24 font-heading text-3xl font-bold tracking-tight text-navy dark:text-white">Health</h1>
        
        <div class="mt-6 space-y-8">
                                                                <section id="health-GETapi-v1-health"
         class="scroll-mt-24 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200 dark:bg-slate-900 dark:ring-white/10">
    <div class="grid lg:grid-cols-2">

        
        <div class="min-w-0 p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-400/10 dark:text-emerald-300">public</span>
                            </div>
            <h2 class="mt-3 font-heading text-2xl font-semibold tracking-tight text-navy dark:text-white">Health check</h2>

                            <div class="mt-3 flex items-center gap-2 overflow-x-auto rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200 dark:bg-white/5 dark:ring-white/10">
                    <span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-400/10 dark:text-emerald-300">GET</span>
                    <code class="whitespace-nowrap font-mono text-sm font-medium text-slate-800 dark:text-slate-100">/api/v1/health</code>
                </div>
            
                            <div class="prose-klever mt-5 text-[15px]"><p>Public. <code>status</code> is <code>ok</code>, or <code>degraded</code> when the database is unreachable or the feed is older than 90 minutes.</p></div>
            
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
                                class="rounded-lg bg-navy px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue">Try it out ⚡</button>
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
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">Content-Type</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Content-Type" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-health"
                   value="application/json"
                   data-component="header" placeholder="Content-Type">
            </div>
                                                                                <div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-navy dark:text-sky-200">Accept</code>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>                    </div>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">application/json</code></p>
        
                                <input type="text"                    name="Accept" class="hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15" data-endpoint="GETapi-v1-health"
                   value="application/json"
                   data-component="header" placeholder="Accept">
            </div>
                                            </div>
                
                
                
                            </form>

                    </div>

        
        <div id="code-GETapi-v1-health" class="min-w-0 space-y-5 bg-ink p-5 sm:p-6 lg:rounded-none">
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
x-request-id: df5691fc-fc8f-43a2-bfc3-36396eb67ef1
x-api-version: 1.0.0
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
        &quot;updated_at&quot;: &quot;2026-11-14T13:48:18+04:00&quot;,
        &quot;age_minutes&quot;: 3100,
        &quot;fresh&quot;: false
    },
    &quot;api_version&quot;: &quot;1.0.0&quot;,
    &quot;product_version&quot;: &quot;1.0.0&quot;,
    &quot;build&quot;: [],
    &quot;time&quot;: &quot;2026-11-16T17:28:42+04:00&quot;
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

                    <article class="prose-klever mt-10 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200 sm:p-10 dark:bg-slate-900 dark:ring-white/10"><h1 id="api-changelog">API changelog</h1>
<p>Current API version <strong>1.0.0</strong>, also sent in every response as <code>X-API-Version</code>. Breaking changes only ship in a new major version (a new <code>/v2</code> URL); <code>/v1</code> keeps running for at least 6 months after that.</p>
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
            <p>Powered by <a href="https://www.klever.ae" class="font-semibold text-navy hover:text-orange dark:text-white" target="_blank" rel="noopener">Klever</a> · API v{{ config('api.contract_version') }}</p>
            <p>Support <a href="mailto:{{ \App\Support\Settings::get('support_email') }}" class="font-medium text-blue hover:underline dark:text-sky-300">{{ \App\Support\Settings::get('support_email') }}</a> · API v1.0.0 · Last updated: November 16, 2026</p>
        </footer>
    </div>
</main>


<script src="/docs/prefill.js" defer></script>
</body>
</html>
