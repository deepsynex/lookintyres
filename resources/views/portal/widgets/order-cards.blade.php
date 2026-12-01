{{-- Customer dashboard, top of the page: Order value, Order qty, Sales order, Sales enquiry, You saved.
     "Antigravity" look: frosted glass cards floating over soft brand glows, layered shadows, a red base
     strip, staggered float-in and a gentle lift on hover (theme.css .lit-ag-*; no motion for reduced-motion). --}}
@php
    $icons = ['heroicon-o-banknotes', 'heroicon-o-cube', 'heroicon-o-clipboard-document-list'];
@endphp
<x-filament-widgets::widget>
    <div class="lit-ag relative isolate">
        {{-- depth: blurred glows far behind the cards --}}
        <div aria-hidden="true" class="pointer-events-none absolute -left-10 -top-10 -z-10 size-72 rounded-full bg-primary-500/15 blur-3xl dark:bg-primary-500/10"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-16 right-1/4 -z-10 size-80 rounded-full bg-rose-300/25 blur-3xl dark:bg-rose-500/10"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -right-8 top-0 -z-10 size-56 rounded-full bg-gray-300/40 blur-3xl dark:bg-white/5"></div>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($cards as $i => [$label, $value])
                <div class="lit-ag-card" style="--ag-delay: {{ $i * 0.1 }}s">
                    <div class="flex items-start justify-between gap-3">
                        <h3 class="lit-ag-title">{{ $label }}</h3>
                        <span class="lit-ag-icon"><x-filament::icon :icon="$icons[$i]" class="size-5" /></span>
                    </div>
                    <p class="lit-ag-value">{{ $value }}</p>
                </div>
            @endforeach

            <div class="lit-ag-card" style="--ag-delay: 0.3s">
                <div class="flex items-start justify-between gap-3">
                    <h3 class="lit-ag-title">Sales Enquiry</h3>
                    <span class="lit-ag-icon"><x-filament::icon icon="heroicon-o-chat-bubble-left-right" class="size-5" /></span>
                </div>
                <ul class="mt-3 space-y-2 text-sm text-gray-800 dark:text-gray-200">
                    @foreach ($enquiry['phones'] as [$place, $number, $whatsapp])
                        <li class="flex items-center gap-3">
                            <a href="tel:{{ preg_replace('/\D+/', '', $number) }}" class="tabular-nums hover:text-primary-600">{{ $place }}: {{ $number }}</a>
                            <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener" aria-label="WhatsApp {{ $place }} {{ $number }}" title="WhatsApp {{ $place }}"
                               class="lit-ag-wa grid size-6 place-items-center rounded-full bg-[#25D366] text-white shadow-[0_6px_14px_-4px_rgb(37_211_102/0.7)] ring-2 ring-white dark:ring-white/20">
                                <svg class="size-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.5 14.4c-.3-.1-1.8-.9-2-1-.3-.1-.5-.1-.7.1-.2.3-.8 1-.9 1.2-.2.2-.3.2-.6.1-.3-.1-1.3-.5-2.4-1.5-.9-.8-1.5-1.8-1.7-2.1-.2-.3 0-.5.1-.6l.4-.5c.2-.2.2-.3.3-.5.1-.2 0-.4 0-.5l-.9-2.2c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.5s1.1 2.9 1.2 3.1c.1.2 2.1 3.2 5.1 4.5.7.3 1.3.5 1.7.6.7.2 1.4.2 1.9.1.6-.1 1.8-.7 2-1.4.2-.7.2-1.3.2-1.4-.1-.1-.3-.2-.6-.4ZM12 21.8c-1.8 0-3.5-.5-5-1.4l-.4-.2-3.7 1 1-3.6-.2-.4A9.8 9.8 0 1 1 12 21.8Zm0-21.6A11.8 11.8 0 0 0 1.9 17.8L.2 23.8l6.2-1.6A11.8 11.8 0 1 0 12 .2Z"/></svg>
                            </a>
                        </li>
                    @endforeach
                    <li><a href="mailto:{{ $enquiry['email'] }}" class="hover:text-primary-600">Email: {{ $enquiry['email'] }}</a></li>
                </ul>
            </div>

            <div class="lit-ag-card" style="--ag-delay: 0.4s">
                <div class="flex items-start justify-between gap-3">
                    <h3 class="lit-ag-title">You Saved</h3>
                    <span class="lit-ag-icon"><x-filament::icon icon="heroicon-o-sparkles" class="size-5" /></span>
                </div>
                <p class="lit-ag-value">{{ $saved }}</p>
            </div>
        </div>
    </div>
</x-filament-widgets::widget>
