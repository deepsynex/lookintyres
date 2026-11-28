<div class="flex items-center">
    <x-filament::icon-button
        tag="a"
        :href="$url"
        icon="heroicon-o-shopping-cart"
        :color="$active ? 'primary' : 'gray'"
        size="lg"
        :label="$count ? 'Cart ('.$count.' items)' : 'Cart'"
        :tooltip="$count ? 'Cart ('.$count.' items)' : 'Cart'"
        :badge="$count ?: null"
        badge-color="primary"
    />
</div>
