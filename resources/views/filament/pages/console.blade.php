<x-filament-panels::page>
    <div class="space-y-4">
        <div class="rounded-xl bg-gray-950 text-gray-100 shadow-sm ring-1 ring-gray-950/10 dark:ring-white/10">
            <div class="flex items-center justify-between border-b border-white/10 px-4 py-2 text-xs text-gray-400">
                <span>{{ config('app.url') }} · {{ app()->environment() }} · runs artisan commands only</span>
                @if ($runs)
                    <button type="button" wire:click="clearRuns" class="hover:text-white">Clear</button>
                @endif
            </div>

            <div
                x-data
                x-init="$el.scrollTop = $el.scrollHeight"
                x-on:console-ran.window="$nextTick(() => $el.scrollTop = $el.scrollHeight)"
                class="max-h-[60vh] overflow-y-auto px-4 py-3 font-mono text-[13px] leading-relaxed"
            >
                @forelse ($runs as $run)
                    <div class="mb-3">
                        <div class="text-emerald-400">
                            <span class="text-gray-500">[{{ $run['at'] }}]</span> $ php artisan {{ $run['command'] }}
                        </div>
                        <pre class="whitespace-pre-wrap break-words text-gray-200">{{ $run['output'] }}</pre>
                        <div class="text-xs {{ $run['exit'] === 0 ? 'text-gray-500' : 'text-red-400' }}">
                            exit {{ $run['exit'] }} · {{ number_format($run['ms'] / 1000, 2) }} s
                        </div>
                    </div>
                @empty
                    <div class="text-gray-500">Type a command below, e.g. <span class="text-gray-300">migrate:status</span>, and press Enter.</div>
                @endforelse
            </div>

            <form wire:submit="run" class="flex items-center gap-2 border-t border-white/10 px-4 py-3 font-mono text-[13px]">
                <span class="shrink-0 text-emerald-400">$ php artisan</span>
                <input
                    type="text"
                    wire:model="command"
                    autocomplete="off"
                    spellcheck="false"
                    autofocus
                    placeholder="migrate:status"
                    class="min-w-0 flex-1 border-0 bg-transparent p-0 text-gray-100 placeholder-gray-600 focus:ring-0"
                />
                <x-filament::button type="submit" size="sm" icon="heroicon-m-play" wire:loading.attr="disabled" wire:target="run">
                    <span wire:loading.remove wire:target="run">Run</span>
                    <span wire:loading wire:target="run">Running…</span>
                </x-filament::button>
            </form>
        </div>

        <div class="flex flex-wrap gap-2">
            @foreach ($this->quickCommands() as $quick)
                <x-filament::button size="xs" color="gray" wire:click="run(@js($quick))" class="font-mono">{{ $quick }}</x-filament::button>
            @endforeach
        </div>

        <x-filament::section collapsible collapsed heading="Allowed commands" description="Commands that change data ask before they run. Every run is saved in System → Activity log (log &quot;console&quot;).">
            <div class="divide-y divide-gray-100 text-sm dark:divide-white/10">
                @foreach ($this->allowedCommands() as $name => [$what, $confirm])
                    <div class="flex flex-wrap items-baseline gap-x-3 py-1.5">
                        <span class="w-64 font-mono font-medium">{{ $name }}</span>
                        <span class="text-gray-600 dark:text-gray-400">{{ $what }}</span>
                        @if ($confirm)
                            <x-filament::badge color="warning" size="sm">asks first</x-filament::badge>
                        @endif
                    </div>
                @endforeach
            </div>
        </x-filament::section>
    </div>

</x-filament-panels::page>
