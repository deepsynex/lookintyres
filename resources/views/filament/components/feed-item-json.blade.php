{{-- Admin Feed browser "View": one item exactly as in the product file (JSON keys and values), plus its stock-file rows. --}}
@php
    $cell = fn ($v) => match (true) {
        $v === null => 'null',
        is_bool($v) => $v ? 'true' : 'false',
        is_array($v) => json_encode($v, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        default => (string) $v,
    };
    // The grid shows only the fields that say something: null, "", 0 and "-" are left out (the JSON below keeps them all).
    $blank = fn ($v) => $v === null || (is_scalar($v) && ! is_bool($v) && in_array(trim((string) $v), ['', '-', '—'], true)) || (is_numeric($v) && (float) $v == 0.0);
    $json = json_encode($item, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
@endphp
<div class="space-y-4">
    @if ($item === [])
        <p class="text-sm text-gray-500 dark:text-gray-400">This item is not in the current feed.</p>
    @else
        <dl class="grid grid-cols-1 gap-x-6 gap-y-1 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($item as $key => $value)
                @continue($blank($value))
                <div class="flex items-baseline justify-between gap-4 border-b border-gray-100 pb-1.5 dark:border-white/10">
                    <dt class="font-mono text-xs font-semibold text-gray-500 dark:text-gray-400">{{ $key }}</dt>
                    <dd class="text-right font-mono text-sm break-all text-gray-950 dark:text-white">{{ $cell($value) }}</dd>
                </div>
            @endforeach
        </dl>

        @if ($stock !== [])
            <div>
                <h3 class="mb-2 text-sm font-semibold text-gray-950 dark:text-white">Rows in the stock file</h3>
                <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-white/10">
                    <table class="w-full text-left font-mono text-xs">
                        <thead class="bg-gray-50 text-gray-500 dark:bg-white/5 dark:text-gray-400">
                            <tr>@foreach (array_keys($stock[0]) as $key)<th class="px-3 py-2 font-semibold">{{ $key }}</th>@endforeach</tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-gray-950 dark:divide-white/10 dark:text-white">
                            @foreach ($stock as $row)
                                <tr>@foreach ($row as $value)<td class="px-3 py-1.5">{{ $cell($value) }}</td>@endforeach</tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <details class="rounded-lg border border-gray-200 dark:border-white/10">
            <summary class="cursor-pointer px-3 py-2 text-sm font-semibold text-gray-950 dark:text-white">JSON (as in the file)</summary>
            <pre class="max-h-96 overflow-auto border-t border-gray-200 bg-gray-950 p-3 font-mono text-xs text-emerald-300 dark:border-white/10">{{ $json }}</pre>
        </details>
    @endif
</div>
