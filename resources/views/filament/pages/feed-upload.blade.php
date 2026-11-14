<x-filament-panels::page>
    <div class="rounded-xl border border-gray-200 bg-white px-5 py-4 text-sm text-gray-600 dark:border-white/10 dark:bg-white/5 dark:text-gray-300">
        Use <strong class="font-semibold text-gray-950 dark:text-white">Upload files</strong> (top right) to replace the product and/or stock JSON.
        The current files are kept below before being replaced, and you can download or restore any previous version.
        The FTP upload keeps working as before.
    </div>

    {{ $this->table }}
</x-filament-panels::page>
