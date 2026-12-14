{{-- Look In Tyres logo for both panels (dark text, so it sits on a white chip in dark mode). --}}
<div class="flex h-full items-center gap-2">
    <img src="{{ asset('images/logo.png') }}" alt="Look In Tyres" class="h-8 w-auto sm:h-10 dark:[filter:drop-shadow(0_0_1px_#fff)_drop-shadow(0_0_1px_#fff)]">
    @if (\Filament\Facades\Filament::getCurrentPanel()?->getId() === 'portal')
        {{-- hidden on small laptops (1024-1279 px): there it touched the first menu item --}}
        <span class="hidden whitespace-nowrap rounded-md bg-klever-orange/10 sm:inline lg:max-xl:hidden px-2 py-0.5 text-xs font-semibold uppercase tracking-wide text-klever-orange">Customer Portal</span>
    @endif
</div>
