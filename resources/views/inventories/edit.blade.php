<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Inventory
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-100 min-h-screen">
        <div class="max-w-3xl mx-auto px-4">

            <div class="bg-white p-8 rounded-xl shadow-sm">

                <form method="POST"
                      action="{{ route('inventories.update', $inventory) }}">

                    @csrf
                    @method('PUT')

                    <div class="mb-5">
                        <label class="block font-medium mb-2">
                            Store
                        </label>

                        <select name="store_id"
                                class="w-full border-gray-300 rounded-lg">

                            @foreach($stores as $store)
                                <option value="{{ $store->id }}"
                                    {{ old('store_id', $inventory->store_id) == $store->id ? 'selected' : '' }}>
                                    {{ $store->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('store_id')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label class="block font-medium mb-2">
                            Product
                        </label>

                        <select name="product_id"
                                class="w-full border-gray-300 rounded-lg">

                            @foreach($products as $product)
                                <option value="{{ $product->id }}"
                                    {{ old('product_id', $inventory->product_id) == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('product_id')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label class="block font-medium mb-2">
                            Price (BDT)
                        </label>

                        <input type="number"
                               name="price"
                               step="0.01"
                               min="0"
                               value="{{ old('price', $inventory->price) }}"
                               class="w-full border-gray-300 rounded-lg">

                        @error('price')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block font-medium mb-2">
                            Available Stock
                        </label>

                        <input type="number"
                               name="stock"
                               min="0"
                               value="{{ old('stock', $inventory->stock) }}"
                               class="w-full border-gray-300 rounded-lg">

                        @error('stock')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-3">

                        <button type="submit"
                                class="bg-blue-600 text-white px-6 py-3 rounded-lg">
                            Update Inventory
                        </button>

                        <a href="{{ route('inventories.index') }}"
                           class="bg-gray-200 px-6 py-3 rounded-lg">
                            Cancel
                        </a>

                    </div>

                </form>

            </div>
        </div>
    </div>

</x-app-layout>