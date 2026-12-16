{{-- Stock per store (customer Product browser): used by the Stock column's hover card and the eye pop-up.
     $stores = ["001" => "40", "002" => "6"] (only stores with stock), $total = "46". --}}
@if (empty($stores))
    <p class="text-sm text-gray-500 dark:text-gray-400">No stock at your stores.</p>
@else
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left text-gray-500 dark:text-gray-400">
                <th class="pb-2 font-semibold">Store</th>
                <th class="pb-2 text-end font-semibold">Stock</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($stores as $store => $qty)
                <tr class="border-b border-gray-100 dark:border-white/10">
                    <td class="py-2 text-gray-950 dark:text-white">{{ \App\Models\Location::nameFor((string) $store) ?? $store }}</td> {{-- the store's name, not its code --}}
                    <td class="py-2 text-end font-medium text-success-600 dark:text-success-400">{{ $qty }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td class="pt-2 font-semibold text-gray-950 dark:text-white">Total</td>
                <td class="pt-2 text-end font-semibold text-gray-950 dark:text-white">{{ $total }}</td>
            </tr>
        </tfoot>
    </table>
@endif
