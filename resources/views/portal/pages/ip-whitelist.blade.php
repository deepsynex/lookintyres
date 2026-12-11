<x-filament-panels::page>
    <div class="rounded-xl border border-klever-blue/20 bg-klever-blue/5 px-4 py-3 text-sm text-gray-700 dark:text-gray-300">
        Your current IP is <code class="font-mono font-semibold">{{ $currentIp }}</code> —
        @if ($company->ipAllowed($currentIp))
            API calls from here are allowed.
        @else
            API calls from here would be <strong>blocked</strong>.
        @endif
        {{ $this->addCurrentIpAction }}
    </div>

    @unless ($company->allow_self_manage_ips)
        <div class="rounded-xl border border-warning-300 bg-warning-50 px-4 py-3 text-sm text-warning-800 dark:border-warning-500/30 dark:bg-warning-500/10 dark:text-warning-300">
            Your IP whitelist is managed by Look In Tyres. Contact {{ \App\Support\Settings::get('support_email') }} to change it.
        </div>
    @endunless

    <form wire:submit="save" class="space-y-6">
        {{ $this->form }}

        @if ($company->allow_self_manage_ips)
            <div class="flex items-center justify-between gap-4">
                <p class="text-xs text-gray-500 dark:text-gray-400">Portal login is never IP-restricted, so you can always come back and fix this list.</p>
                <x-filament::button type="submit" icon="heroicon-o-check">Save</x-filament::button>
            </div>
        @endif
    </form>

    <x-filament-actions::modals />
</x-filament-panels::page>
