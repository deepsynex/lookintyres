<div class="space-y-4">
    <form wire:submit="update" class="space-y-4">
        {{ $this->form }}

        <x-filament::button type="submit" icon="heroicon-o-check">
            Update
        </x-filament::button>
    </form>

    <div>
        <div class="mb-1 text-sm font-semibold text-gray-950 dark:text-white">Comments history</div>
        <div>{!! $history !!}</div>
    </div>
</div>
