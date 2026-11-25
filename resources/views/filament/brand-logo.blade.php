{{-- Look In Tyres logo for both panels (dark text, so it sits on a white chip in dark mode). --}}
<div class="flex items-center gap-2">
    <img src="{{ asset('images/logo.png') }}" alt="Look In Tyres" class="h-10 w-auto dark:rounded-md dark:bg-white dark:p-0.5">
    @if (\Filament\Facades\Filament::getCurrentPanel()?->getId() === 'portal')
        <span class="rounded-md bg-klever-orange/10 px-2 py-0.5 text-xs font-semibold uppercase tracking-wide text-klever-orange">Customer Portal</span>
    @endif
</div>
