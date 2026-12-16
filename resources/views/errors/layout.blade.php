{{-- Klever error / maintenance page (Tailwind, resources/css/app.css). API routes return JSON errors instead. --}}
<!doctype html>
<html lang="en" class="[--font-family:Work_Sans] h-full">
<head>
    <meta charset="utf-8">
    <script>document.documentElement.classList.toggle('dark', matchMedia('(prefers-color-scheme: dark)').matches)</script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') · @yield('title') · Look In Tyres</title>
    <link rel="icon" href="/images/favicon.ico" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite('resources/css/app.css')
    @endif
</head>
<body class="flex h-full flex-col bg-gradient-to-br from-klever-navy via-blue to-klever-dark font-sans text-body antialiased">
    <main class="flex flex-1 items-center justify-center px-4 py-16">
        <div class="w-full max-w-lg rounded-3xl bg-white p-8 text-center shadow-2xl ring-1 ring-black/5 sm:p-10 dark:bg-slate-900 dark:text-slate-300">
            <img src="/images/logo.png" alt="Look In Tyres" class="mx-auto h-12 w-auto dark:[filter:drop-shadow(0_0_1px_#fff)_drop-shadow(0_0_1px_#fff)]">

            <p class="mt-8 font-heading text-6xl font-bold tracking-tight text-orange">@yield('code')</p>
            <h1 class="mt-3 font-heading text-2xl font-semibold tracking-tight text-klever-navy dark:text-white">@yield('title')</h1>
            <p class="mt-3 text-slate-600 dark:text-slate-400">@yield('message')</p>

            <div class="mt-8 flex flex-wrap justify-center gap-3 text-sm font-semibold">
                @hasSection('actions')
                    @yield('actions')
                @else
                    <a href="javascript:history.back()" class="rounded-lg px-4 py-2.5 text-slate-700 ring-1 ring-slate-300 hover:bg-slate-50 dark:text-slate-200 dark:ring-white/20 dark:hover:bg-white/5">Go back</a>
                    <a href="{{ url('/dashboard') }}" class="rounded-lg bg-orange px-4 py-2.5 text-white shadow-sm hover:bg-orange/90">Customer portal</a>
                @endif
            </div>
        </div>
    </main>
    <footer class="pb-6 text-center text-xs text-tint">
        Need help? <a href="mailto:{{ \App\Support\Settings::get('support_email') }}" class="font-medium text-white hover:underline">{{ \App\Support\Settings::get('support_email') }}</a>
    </footer>
</body>
</html>
