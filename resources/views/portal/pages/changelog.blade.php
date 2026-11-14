<x-filament-panels::page>
    <p class="text-sm text-gray-500 dark:text-gray-400">
        Current API version <strong class="font-mono text-gray-950 dark:text-white">{{ config('api.contract_version') }}</strong>,
        also sent in every response as <code class="font-mono">X-API-Version</code>. Breaking changes only ship in a new major version (a new <code class="font-mono">/v2</code> URL); <code class="font-mono">/v1</code> keeps running for at least 6 months after that.
    </p>

    <div class="space-y-6">
        @forelse ($entries as $entry)
            <x-filament::section>
                <x-slot name="heading">
                    <span class="font-mono">{{ $entry['version'] }}</span>
                    @if ($entry['date'])
                        <span class="ml-2 text-sm font-normal text-gray-500 dark:text-gray-400">{{ $entry['date'] }}</span>
                    @endif
                </x-slot>
                <div class="space-y-4">
                    @foreach ($entry['sections'] as $section => $items)
                        <div>
                            <h4 @class([
                                'mb-1 text-xs font-semibold uppercase tracking-wide',
                                'text-success-600 dark:text-success-400' => $section === 'Added',
                                'text-warning-600 dark:text-warning-400' => in_array($section, ['Changed', 'Deprecated']),
                                'text-danger-600 dark:text-danger-400' => in_array($section, ['Removed', 'Security']),
                                'text-info-600 dark:text-info-400' => $section === 'Fixed',
                            ])>{{ $section }}</h4>
                            <ul class="list-disc space-y-1 pl-5 text-sm text-gray-700 dark:text-gray-300">
                                @foreach ($items as $item)
                                    <li>{!! \Illuminate\Support\Str::inlineMarkdown($item) !!}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            </x-filament::section>
        @empty
            <p class="text-sm text-gray-500">No entries yet.</p>
        @endforelse
    </div>
</x-filament-panels::page>
