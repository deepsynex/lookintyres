@php
    use Knuckles\Scribe\Tools\WritingUtils as u;
    $languages = array_values(array_map(fn ($l) => $l, $metadata['example_languages'] ?? []));
@endphp
{{--
    Klever API docs theme — Tailwind CSS v4 (resources/css/app.css + resources/js/docs.js).
    This view is rendered by `php artisan scribe:generate`; lines written as @@… / @{{ … }} below
    are emitted as Blade into resources/views/scribe/index.blade.php and run on every request.
--}}
<!doctype html>
<html lang="en" class="[--font-family:Work_Sans] [--font-family-mono:JetBrains_Mono] h-full scroll-smooth scroll-pt-20 motion-reduce:scroll-auto">
<head>
    <meta charset="utf-8">
    <script>document.documentElement.classList.toggle('dark', matchMedia('(prefers-color-scheme: dark)').matches)</script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{!! $metadata['title'] !!} · Documentation</title>
    <meta name="description" content="Look In Tyres API: tyre catalogue, prices and stock.">
    <link rel="icon" href="/images/favicon.ico" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@500;600;700&family=Work+Sans:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    @@vite(['resources/css/app.css', 'resources/js/docs.js'])

    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js" defer></script>
@if($tryItOut['enabled'] ?? true)
    <script>
        // "Try it out" calls the API of the site showing these docs (the key filled in belongs to it);
        // the code samples keep showing the public address. (@@json is written into the generated
        // docs view and runs on each page view.)
        var tryItOutBaseUrl = @@json(rtrim(request()->getSchemeAndHttpHost(), '/'));
        var useCsrf = Boolean({!! $tryItOut['use_csrf'] ?? null !!});
        var csrfUrl = "{!! $tryItOut['csrf_url'] ?? null !!}";
    </script>
    <script src="{{ u::getVersionedAsset($assetPathPrefix.'js/tryitout.js') }}" defer></script>
@endif
</head>

<body class="h-full bg-paper font-sans text-body antialiased dark:bg-slate-950 dark:text-slate-300 [&_.hljs]:bg-transparent [&_.hljs]:text-slate-100 [&_.hljs-string]:text-emerald-300 [&_.hljs-number]:text-orange [&_.hljs-literal]:text-orange [&_.hljs-attr]:text-sky-300 [&_.hljs-property]:text-sky-300 [&_.hljs-keyword]:text-violet-300 [&_.hljs-built\_in]:text-violet-300 [&_.hljs-meta]:text-violet-300 [&_.hljs-comment]:text-slate-500 [&_.hljs-comment]:italic [&_.hljs-variable]:text-amber-200 [&_.hljs-params]:text-amber-200 [&_button:not(:disabled)]:cursor-pointer [&_summary]:cursor-pointer [&_label[for]]:cursor-pointer [&_input[type=radio]:not(:disabled)]:cursor-pointer [&_button:disabled]:cursor-not-allowed"
      data-languages="{{ json_encode($languages) }}">

{{-- Top bar --}}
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
            <span class="hidden rounded-full bg-klever-navy/10 px-2.5 py-1 font-mono text-xs font-semibold text-klever-navy md:inline dark:bg-white/10 dark:text-sky-200">v@{{ config('api.contract_version') }}</span>
            @if($metadata['postman_collection_url'])
                <a href="{!! $metadata['postman_collection_url'] !!}" class="hidden rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-100 hover:text-klever-navy md:block dark:text-slate-300 dark:hover:bg-white/10">Postman</a>
            @endif
            @if($metadata['openapi_spec_url'])
                <a href="{!! $metadata['openapi_spec_url'] !!}" class="hidden rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-100 hover:text-klever-navy md:block dark:text-slate-300 dark:hover:bg-white/10">OpenAPI</a>
            @endif
            <a href="#api-changelog" class="hidden rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-100 hover:text-klever-navy md:block dark:text-slate-300 dark:hover:bg-white/10">Changelog</a>
            <a href="/" class="rounded-lg bg-orange px-3.5 py-2 text-white shadow-sm hover:bg-orange/90">Customer portal</a>
        </nav>
    </div>
</header>

@include("scribe::themes.default.sidebar")

<main class="px-4 pb-24 pt-8 lg:pl-80 lg:pr-8">
    <div class="mx-auto max-w-6xl">
        {{-- Hero --}}
        <div class="mb-10 overflow-hidden rounded-3xl bg-gradient-to-br from-klever-navy via-blue to-klever-dark px-6 py-10 text-white shadow-lg sm:px-10">
            <p class="text-sm font-semibold uppercase tracking-widest text-tint">Look In Tyres · API reference</p>
            <h1 class="mt-2 font-heading text-4xl font-bold tracking-tight sm:text-5xl">{!! $metadata['title'] !!}</h1>
            <p class="mt-3 max-w-2xl text-tint">Tyre catalogue, prices and stock — refreshed about every 30 minutes. Read-only, JSON, <code class="rounded bg-white/10 px-1.5 py-0.5 font-mono text-sm text-white">GET</code> only.</p>
            <div class="mt-6 flex flex-wrap gap-3 text-sm">
                <code class="rounded-lg bg-black/25 px-3 py-2 font-mono text-white ring-1 ring-white/15">{{ rtrim($baseUrl, '/') }}/api/v1</code>
                <a href="#products" class="rounded-lg bg-orange px-4 py-2 font-semibold text-white hover:bg-orange/90">Browse endpoints →</a>
            </div>
        </div>

        <article class="@{{ \App\Support\DocsStyle::PROSE }} rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200 sm:p-10 dark:bg-slate-900 dark:ring-white/10">
            {!! $intro !!}
            {!! $auth !!}
        </article>

        @include("scribe::themes.default.groups")

        @if(trim($append))
            <article class="@{{ \App\Support\DocsStyle::PROSE }} mt-10 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200 sm:p-10 dark:bg-slate-900 dark:ring-white/10">{!! $append !!}</article>
        @endif

        <footer class="mt-16 flex flex-col gap-2 border-t border-slate-200 pt-6 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between dark:border-white/10">
            <p>API v@{{ config('api.contract_version') }}</p>
            <p>Support <a href="mailto:@{{ \App\Support\Settings::get('support_email') }}" class="font-medium text-blue hover:underline dark:text-sky-300">@{{ \App\Support\Settings::get('support_email') }}</a> · {{ $metadata['last_updated'] }}</p>
        </footer>
    </div>
</main>

{{-- Logged-in portal owners get "Try it out" pre-filled with their own key (PLAN §8.4); never baked into the docs --}}
<script src="/docs/prefill.js" defer></script>
</body>
</html>
