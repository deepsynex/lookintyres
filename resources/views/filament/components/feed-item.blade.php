@php($stocks = $item['stocks'] ?? null)
<div class="space-y-6">
    <dl class="grid grid-cols-1 gap-x-6 gap-y-2 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($fields->without('stocks')->fields as $key => $f)
            @continue(! isset($item[$key]) || (is_scalar($item[$key]) && ! is_bool($item[$key]) && in_array(trim((string) $item[$key]), ['', '-', '—'], true)) || (is_numeric($item[$key]) && (float) $item[$key] == 0.0)) {{-- empty, 0 and "-" are not shown --}}
            <div class="flex items-baseline justify-between gap-4 border-b border-gray-100 pb-2 dark:border-white/10">
                <dt class="text-xs font-medium uppercase tracking-wide {{ $f['sensitive'] ? 'text-danger-600 dark:text-danger-400' : 'text-gray-500 dark:text-gray-400' }}">
                    {{ $f['label'] }}
                </dt>
                <dd class="text-right text-sm text-gray-950 dark:text-white">
                    {{ $item[$key] ?? '—' }}
                    @if ($f['group'] === 'Price' && $f['type'] === 'number' && isset($item[$key]))
                        <span class="text-xs text-gray-400">{{ $item['currency'] ?? 'AED' }}</span>
                    @endif
                </dd>
            </div>
        @endforeach
    </dl>

    @if (is_array($stocks))
        <div>
            <h3 class="mb-2 text-sm font-semibold text-gray-950 dark:text-white">Stock per warehouse</h3>
            @if (count($stocks))
                <div class="grid grid-cols-3 gap-2 sm:grid-cols-7">
                    @foreach ($stocks as $s)
                        <div class="rounded-lg border border-gray-200 px-3 py-2 text-center dark:border-white/10">
                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $s['warehouse'] }}</div>
                            <div @class([
                                'text-lg font-semibold',
                                'text-success-600 dark:text-success-400' => ($s['quantity'] ?? 0) > 0,
                                'text-danger-600 dark:text-danger-400' => ($s['quantity'] ?? 0) < 0,
                                'text-gray-400' => ($s['quantity'] ?? 0) == 0,
                            ])>{{ $s['quantity'] ?? '—' }}</div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-500 dark:text-gray-400">No rows in the stock file for this item.</p>
            @endif
        </div>
    @endif
</div>
