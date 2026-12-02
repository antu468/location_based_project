<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Store Details
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-100 min-h-screen">
        <div class="max-w-5xl mx-auto px-4">

            <div class="bg-white p-8 rounded-xl shadow-sm mb-6">

                <h1 class="text-2xl font-bold mb-5">
                    {{ $store->name }}
                </h1>

                <p class="mb-3">
                    <strong>Address:</strong>
                    {{ $store->address }}
                </p>

                <p class="mb-3">
                    <strong>Latitude:</strong>
                    {{ $store->latitude ?? 'Not provided' }}
                </p>

                <p class="mb-3">
                    <strong>Longitude:</strong>
                    {{ $store->longitude ?? 'Not provided' }}
                </p>

                <a href="{{ route('stores.edit', $store) }}"
                   class="inline-block bg-blue-600 text-white px-5 py-2 rounded-lg mt-3">
                    Edit Store
                </a>

            </div>

            <div class="bg-white p-8 rounded-xl shadow-sm">

                <h2 class="text-xl font-bold mb-5">
                    Store Inventory
                </h2>

                <table class="w-full text-left">

                    <thead class="bg-gray-50">
                        <tr>
                            <th class="p-3">Product</th>
                            <th class="p-3">Price</th>
                            <th class="p-3">Stock</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($store->inventories as $item)
                            <tr class="border-t">
                                <td class="p-3">
                                    {{ $item->product->name }}
                                </td>

                                <td class="p-3">
                                    ৳{{ number_format($item->price, 2) }}
                                </td>

                                <td class="p-3">
                                    {{ $item->stock }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="p-5 text-center text-gray-500">
                                    No inventory available for this store.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

                <a href="{{ route('stores.index') }}"
                   class="inline-block mt-5 bg-gray-200 px-5 py-2 rounded-lg">
                    Back to Stores
                </a>

            </div>

        </div>
    </div>

</x-app-layout>