<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Inventory Management
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-4">

            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-5">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-bold">Store Inventory</h1>
                    <p class="text-gray-500">
                        Manage product prices and stock across stores.
                    </p>
                </div>

                <a href="{{ route('inventories.create') }}"
                   class="bg-blue-600 text-white px-5 py-3 rounded-lg">
                    + Add Inventory
                </a>
            </div>

            <div class="bg-white rounded-xl shadow-sm overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-gray-50">
                        <tr>
                            <th class="p-4">ID</th>
                            <th class="p-4">Store</th>
                            <th class="p-4">Product</th>
                            <th class="p-4">Price</th>
                            <th class="p-4">Stock</th>
                            <th class="p-4">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($inventories as $inventory)

                            <tr class="border-t">

                                <td class="p-4">{{ $inventory->id }}</td>

                                <td class="p-4">
                                    {{ $inventory->store->name }}
                                </td>

                                <td class="p-4">
                                    {{ $inventory->product->name }}
                                </td>

                                <td class="p-4 font-semibold">
                                    ৳{{ number_format($inventory->price, 2) }}
                                </td>

                                <td class="p-4">
                                    {{ $inventory->stock }}
                                </td>

                                <td class="p-4">
                                    <div class="flex gap-3">

                                        <a href="{{ route('inventories.edit', $inventory) }}"
                                           class="text-blue-600">
                                            Edit
                                        </a>

                                        <form action="{{ route('inventories.destroy', $inventory) }}"
                                              method="POST"
                                              onsubmit="return confirm('Delete this inventory record?')">

                                            @csrf
                                            @method('DELETE')

                                            <button class="text-red-600">
                                                Delete
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="p-8 text-center text-gray-500">
                                    No inventory records found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

                <div class="p-5">
                    {{ $inventories->links() }}
                </div>

            </div>

        </div>
    </div>

</x-app-layout>