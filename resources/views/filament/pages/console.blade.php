<x-filament-panels::page>
    <div class="space-y-4">
        <div class="rounded-xl shadow-sm ring-1 ring-gray-950/10 dark:ring-white/10" style="background:#030712;color:#f3f4f6;overflow:hidden">
            <div class="flex items-center justify-between px-4 py-2 text-xs" style="color:#9ca3af;border-bottom:1px solid rgba(255,255,255,.1)">
                <span>{{ config('app.url') }} · {{ app()->environment() }} · {{ base_path() }}{{ \App\Support\WebConsole::shellEnabled() ? '' : ' · artisan only' }}</span>
                @if ($runs)
                    <button type="button" wire:click="clearRuns" style="color:#d1d5db">Clear</button>
                @endif
            </div>

            <div
                x-data
                x-init="$el.scrollTop = $el.scrollHeight"
                x-on:console-ran.window="$nextTick(() => $el.scrollTop = $el.scrollHeight)"
                class="px-4 py-3 font-mono leading-relaxed" style="max-height:60vh;overflow-y:auto;overflow-x:hidden;font-size:13px;line-height:1.6"
            >
                @forelse ($runs as $run)
                    <div style="margin-bottom:.75rem">
                        <div style="color:#34d399">
                            <span style="color:#6b7280">[{{ $run['at'] }}]</span> {{ \App\Support\WebConsole::promptPath($run['where'] ?? $run['cwd'] ?? null) }} $ {{ $run['command'] }}
                        </div>
                        <pre style="color:#e5e7eb;margin:0;white-space:pre-wrap;word-break:break-word;font-family:inherit;font-size:inherit">{{ $run['output'] }}</pre>
                        <div class="text-xs" style="color:{{ $run['exit'] === 0 ? '#6b7280' : '#f87171' }}">
                            exit {{ $run['exit'] }} · {{ number_format($run['ms'] / 1000, 2) }} s
                        </div>
                    </div>
                @empty
                    <div style="color:#6b7280">Type a command below and press Enter, e.g. <span style="color:#d1d5db">migrate:status</span>@if (\App\Support\WebConsole::shellEnabled()) or <span style="color:#d1d5db">ls -la</span>@endif.</div>
                @endforelse
            </div>

            <form wire:submit="run" class="flex items-center gap-2 px-4 py-3 font-mono" style="font-size:13px;border-top:1px solid rgba(255,255,255,.1)">
                <span class="shrink-0" style="color:#34d399">{{ \App\Support\WebConsole::promptPath($cwd) }} $</span>
                <input
                    type="text"
                    wire:model="command"
                    autocomplete="off"
                    spellcheck="false"
                    autofocus
                    placeholder="php artisan migrate:status{{ \App\Support\WebConsole::shellEnabled() ? '   or   ls -la' : '' }}"
                    class="min-w-0 flex-1 border-0 p-0 focus:ring-0" style="background:transparent;color:#f3f4f6;outline:none;box-shadow:none"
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

        <x-filament::section collapsible collapsed heading="How it works">
            <ul class="list-disc space-y-1 ps-5 text-sm text-gray-600 dark:text-gray-400">
                <li><span class="font-mono">php artisan migrate</span>, <span class="font-mono">artisan migrate</span> or just <span class="font-mono">migrate</span>: any artisan command. <span class="font-mono">--force</span> is added when needed.</li>
                @if (\App\Support\WebConsole::shellEnabled())
                    <li>Anything else runs as a shell command in <span class="font-mono">{{ base_path() }}</span> (e.g. <span class="font-mono">ls -la</span>, <span class="font-mono">git status</span>, <span class="font-mono">composer show</span>), for up to {{ \App\Support\WebConsole::SHELL_TIMEOUT }} seconds. The first shell command of a visit asks for your password.@unless (\App\Support\WebConsole::shellAvailable()) <span class="font-medium text-danger-600">This server has PHP's proc_open disabled, so shell commands cannot run here.</span>@endunless</li>
                @endif
                <li><span class="font-mono">cd folder</span> changes the folder for the next shell commands (<span class="font-mono">cd ..</span>, <span class="font-mono">cd ~</span> = the app folder); artisan always runs in the app folder. <span class="font-mono">cls</span> / <span class="font-mono">clear</span> empties the screen.</li>
                <li>Commands that can change the database or files ask before they run. Reading commands (status, list, <span class="font-mono">ls</span>, <span class="font-mono">cat</span>, <span class="font-mono">tail</span> …) and cache clears run straight away.</li>
                <li>Never allowed: {{ implode(', ', array_keys(\App\Support\WebConsole::BLOCKED)) }}, and shell commands that delete the server or app folder, format disks or stop the server.</li>
                <li>Every run is saved in System → Activity log (log "console"), with passwords and keys hidden.</li>
            </ul>
        </x-filament::section>
    </div>

</x-filament-panels::page>
