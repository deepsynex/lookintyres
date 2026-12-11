<x-filament-panels::page>
    <x-filament::section>
        <x-slot name="heading">Your API key</x-slot>
        <x-slot name="description">Send it in the <code class="font-mono">X-API-Key</code> header. Never put it in a URL or share it by email.</x-slot>

        <div class="space-y-4">
            @if ($revealed)
                @include('filament.components.secret', ['value' => $revealed, 'note' => 'Keep this key secret. Anyone with it can read your catalogue.'])
            @else
                <div class="flex flex-wrap items-center gap-3">
                    <code class="rounded-lg bg-gray-100 px-3 py-2 font-mono text-sm text-gray-900 dark:bg-white/5 dark:text-white">{{ $company->maskedKey() ?? 'No key yet' }}</code>
                    {{ $this->revealAction }}
                </div>
            @endif

            <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-3">
                <div>
                    <dt class="text-gray-500 dark:text-gray-400">Key prefix</dt>
                    <dd class="font-mono font-medium text-gray-950 dark:text-white">{{ $company->api_key_prefix ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-gray-500 dark:text-gray-400">Created</dt>
                    <dd class="font-medium text-gray-950 dark:text-white">{{ \App\Support\UserTime::format($company->api_key_generated_at) ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-gray-500 dark:text-gray-400">Last used</dt>
                    <dd class="font-medium text-gray-950 dark:text-white">{{ \App\Support\UserTime::format($company->api_key_last_used_at) ?? 'Never' }}</dd>
                </div>
            </dl>
        </div>
    </x-filament::section>

    <x-filament::section>
        <x-slot name="heading">Generate a new key</x-slot>
        <x-slot name="description">Use this if your key may have leaked. The old key stops working immediately; your company owners and Look In Tyres are notified by email.</x-slot>
        @if ($company->allow_self_regenerate_key)
            {{ $this->regenerateAction }}
        @else
            <p class="text-sm text-gray-500 dark:text-gray-400">Key regeneration is managed by Look In Tyres for your account. Contact {{ \App\Support\Settings::get('support_email') }}.</p>
        @endif
    </x-filament::section>

    <x-filament::section>
        <x-slot name="heading">Quick test</x-slot>
        <pre class="overflow-x-auto rounded-lg bg-gray-950 p-4 font-mono text-xs text-emerald-300">curl -H "X-API-Key: {{ $revealed ?? 'YOUR_KEY' }}" "{{ url('/api/v1/products?per_page=5') }}"</pre>
    </x-filament::section>

    <x-filament-actions::modals />
</x-filament-panels::page>
