<x-filament-panels::page>
    @php($feed = app(\App\Feed\FeedRepository::class))
    @php($meta = $feed->meta())
    @if ($feed->available() && (! method_exists($this, 'showsFeedSummary') || $this->showsFeedSummary()))
        <div class="flex flex-wrap items-center gap-x-6 gap-y-1 text-sm text-gray-500 dark:text-gray-400">
            <span>Feed updated <strong class="text-gray-950 dark:text-white">{{ \Illuminate\Support\Carbon::parse($meta['built_at'])->diffForHumans() }}</strong> ({{ \App\Support\UserTime::format($meta['built_at']) }})</span>
            <span>{{ number_format($meta['product_rows'] ?? 0) }} products</span>
            <span>{{ number_format($meta['in_stock_products'] ?? 0) }} in stock</span>
            <span>{{ number_format($meta['stock_rows'] ?? 0) }} stock rows</span>
            <span>Warehouses {{ implode(', ', $meta['warehouses'] ?? []) }}</span>
        </div>
    @endif

    {{-- page-specific views above the table, e.g. the Shop's banner slider --}}
    @foreach (method_exists($this, 'headerViews') ? $this->headerViews() : [] as $headerView)
        @include($headerView)
    @endforeach

    {{ $this->table }}

    {{-- page-specific extras, e.g. the Shop's "Added to cart" pop-up --}}
    @foreach (method_exists($this, 'extraViews') ? $this->extraViews() : [] as $extraView)
        @include($extraView)
    @endforeach
</x-filament-panels::page>
