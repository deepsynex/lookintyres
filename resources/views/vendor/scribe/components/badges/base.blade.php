@php
    $styles = [
        'green' => 'bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-400/10 dark:text-emerald-300',
        'darkgreen' => 'bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-400/10 dark:text-emerald-300',
        'darkblue' => 'bg-sky-100 text-sky-800 ring-sky-600/20 dark:bg-sky-400/10 dark:text-sky-300',
        'purple' => 'bg-violet-100 text-violet-800 ring-violet-600/20 dark:bg-violet-400/10 dark:text-violet-300',
        'red' => 'bg-rose-100 text-rose-800 ring-rose-600/20 dark:bg-rose-400/10 dark:text-rose-300',
        'darkred' => 'bg-orange/10 text-orange ring-orange/30',
        'darkgoldenrod' => 'bg-amber-100 text-amber-800 ring-amber-600/20 dark:bg-amber-400/10 dark:text-amber-300',
    ];
@endphp
<span class="inline-flex items-center rounded-md px-2 py-0.5 font-mono text-[11px] font-semibold uppercase tracking-wide ring-1 ring-inset {{ $styles[$colour] ?? 'bg-slate-100 text-slate-700 ring-slate-500/20' }}">{{ $text }}</span>
