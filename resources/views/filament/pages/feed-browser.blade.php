<x-filament-panels::page>
    @php($feed = app(\App\Feed\FeedRepository::class))
    @php($meta = $feed->meta())
    @if ($feed->available())
        <div class="flex flex-wrap items-center gap-x-6 gap-y-1 text-sm text-gray-500 dark:text-gray-400">
            <span>Feed updated <strong class="text-gray-950 dark:text-white">{{ \Illuminate\Support\Carbon::parse($meta['built_at'])->diffForHumans() }}</strong> ({{ \Illuminate\Support\Carbon::parse($meta['built_at'])->format('Y-m-d H:i') }})</span>
            <span>{{ number_format($meta['product_rows'] ?? 0) }} products</span>
            <span>{{ number_format($meta['in_stock_products'] ?? 0) }} in stock</span>
            <span>{{ number_format($meta['stock_rows'] ?? 0) }} stock rows</span>
            <span>Warehouses {{ implode(', ', $meta['warehouses'] ?? []) }}</span>
        </div>
    @endif

    {{ $this->table }}
</x-filament-panels::page>
