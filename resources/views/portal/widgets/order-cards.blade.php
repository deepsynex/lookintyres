{{-- Customer dashboard, top of the page: Order value, Order qty, Sales order, Sales enquiry, You saved.
     White cards with a red base strip and a small lift on hover (Tailwind classes only). --}}
@php
    $icons = ['heroicon-o-banknotes', 'heroicon-o-cube', 'heroicon-o-clipboard-document-list'];
@endphp
<x-filament-widgets::widget>
    <div class="relative isolate">

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($cards as $i => [$label, $value])
                <div class="relative flex min-h-40 flex-col overflow-hidden rounded-2xl border border-gray-200 bg-white p-5 pb-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md dark:border-white/10 dark:bg-white/5">
                    <span class="absolute inset-x-0 bottom-0 h-1 bg-primary-600" aria-hidden="true"></span>
                    <div class="flex items-start justify-between gap-3">
                        <h3 class="text-base font-semibold uppercase tracking-wide text-gray-950 dark:text-white">{{ $label }}</h3>
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-primary-50 text-primary-600 ring-1 ring-primary-600/10 dark:bg-white/10 dark:text-primary-400"><x-filament::icon :icon="$icons[$i]" class="size-5" /></span>
                    </div>
                    <p class="mt-auto pt-8 text-2xl font-bold tabular-nums text-gray-800 dark:text-gray-100">{{ $value }}</p>
                </div>
            @endforeach

            <div class="relative flex min-h-40 flex-col overflow-hidden rounded-2xl border border-gray-200 bg-white p-5 pb-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md dark:border-white/10 dark:bg-white/5">
                    <span class="absolute inset-x-0 bottom-0 h-1 bg-primary-600" aria-hidden="true"></span>
                <div class="flex items-start justify-between gap-3">
                    <h3 class="text-base font-semibold uppercase tracking-wide text-gray-950 dark:text-white">Sales Enquiry</h3>
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-primary-50 text-primary-600 ring-1 ring-primary-600/10 dark:bg-white/10 dark:text-primary-400"><x-filament::icon icon="heroicon-o-chat-bubble-left-right" class="size-5" /></span>
                </div>
                <ul class="mt-3 space-y-2 text-sm text-gray-800 dark:text-gray-200">
                    @foreach ($enquiry['phones'] as [$place, $number, $whatsapp])
                        <li class="flex items-center gap-3">
                            <a href="tel:{{ preg_replace('/\D+/', '', $number) }}" class="tabular-nums hover:text-primary-600">{{ $place }}: {{ $number }}</a>
                            <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener" aria-label="WhatsApp {{ $place }} {{ $number }}" title="WhatsApp {{ $place }}"
                               class="grid transition-transform hover:scale-110 size-6 place-items-center rounded-full bg-[#25D366] text-white shadow-[0_6px_14px_-4px_rgb(37_211_102/0.7)] ring-2 ring-white dark:ring-white/20">
                                <svg class="size-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.5 14.4c-.3-.1-1.8-.9-2-1-.3-.1-.5-.1-.7.1-.2.3-.8 1-.9 1.2-.2.2-.3.2-.6.1-.3-.1-1.3-.5-2.4-1.5-.9-.8-1.5-1.8-1.7-2.1-.2-.3 0-.5.1-.6l.4-.5c.2-.2.2-.3.3-.5.1-.2 0-.4 0-.5l-.9-2.2c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.5s1.1 2.9 1.2 3.1c.1.2 2.1 3.2 5.1 4.5.7.3 1.3.5 1.7.6.7.2 1.4.2 1.9.1.6-.1 1.8-.7 2-1.4.2-.7.2-1.3.2-1.4-.1-.1-.3-.2-.6-.4ZM12 21.8c-1.8 0-3.5-.5-5-1.4l-.4-.2-3.7 1 1-3.6-.2-.4A9.8 9.8 0 1 1 12 21.8Zm0-21.6A11.8 11.8 0 0 0 1.9 17.8L.2 23.8l6.2-1.6A11.8 11.8 0 1 0 12 .2Z"/></svg>
                            </a>
                        </li>
                    @endforeach
                    <li><a href="mailto:{{ $enquiry['email'] }}" class="hover:text-primary-600">Email: {{ $enquiry['email'] }}</a></li>
                </ul>
            </div>

            <div class="relative flex min-h-40 flex-col overflow-hidden rounded-2xl border border-gray-200 bg-white p-5 pb-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md dark:border-white/10 dark:bg-white/5">
                    <span class="absolute inset-x-0 bottom-0 h-1 bg-primary-600" aria-hidden="true"></span>
                <div class="flex items-start justify-between gap-3">
                    <h3 class="text-base font-semibold uppercase tracking-wide text-gray-950 dark:text-white">You Saved</h3>
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-primary-50 text-primary-600 ring-1 ring-primary-600/10 dark:bg-white/10 dark:text-primary-400"><x-filament::icon icon="heroicon-o-sparkles" class="size-5" /></span>
                </div>
                <p class="mt-auto pt-8 text-2xl font-bold tabular-nums text-gray-800 dark:text-gray-100">{{ $saved }}</p>
            </div>
        </div>
    </div>
</x-filament-widgets::widget>
