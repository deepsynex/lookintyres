<div class="space-y-2">
    <pre class="max-h-[60vh] overflow-auto rounded-lg bg-gray-950 p-4 font-mono text-xs leading-relaxed text-emerald-300">{{ json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION) }}</pre>
    @isset($note)
        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $note }}</p>
    @endisset
</div>
