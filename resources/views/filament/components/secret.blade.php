<div x-data="{ copied: false }" class="space-y-3">
    <div class="flex items-center gap-2">
        <code class="flex-1 break-all rounded-lg bg-gray-100 px-3 py-2 font-mono text-sm text-gray-900 select-all dark:bg-white/5 dark:text-white">{{ $value }}</code>
        <button type="button"
            x-on:click="navigator.clipboard.writeText(@js($value)); copied = true; setTimeout(() => copied = false, 2000)"
            class="rounded-lg bg-primary-600 px-3 py-2 text-sm font-semibold text-white hover:bg-primary-500">
            <span x-show="! copied">Copy</span><span x-show="copied" x-cloak>Copied</span>
        </button>
    </div>
    @isset($note)
        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $note }}</p>
    @endisset
</div>
