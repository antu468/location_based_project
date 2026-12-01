<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Product Management
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-100 min-h-screen">

        <div class="max-w-7xl mx-auto px-4">

            {{-- Success Message --}}
            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-5">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Header --}}
            <div class="flex justify-between items-center mb-6">

                <div>
                    <h1 class="text-2xl font-bold text-gray-800">
                        All Products
                    </h1>

                    <p class="text-gray-500">
                        Manage your product collection.
                    </p>
                </div>

                <a href="{{ route('products.create') }}"
                   class="bg-blue-600 text-white px-5 py-3 rounded-lg hover:bg-blue-700">
                    + Add Product
                </a>

            </div>

            {{-- Search and Filter --}}
            <div class="bg-white p-5 rounded-xl shadow-sm mb-6">

                <form method="GET"
                      action="{{ route('products.index') }}"
                      class="grid grid-cols-1 md:grid-cols-3 gap-4">

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search product name..."
                        class="border-gray-300 rounded-lg w-full">

                    <select name="category"
                            class="border-gray-300 rounded-lg w-full">

                        <option value="">All Categories</option>

                        @foreach($categories as $category)
                            <option value="{{ $category }}"
                                {{ request('category') == $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach

                    </select>

                    <div class="flex gap-2">

                        <button type="submit"
                                class="bg-blue-600 text-white px-5 py-2 rounded-lg">
                            Search
                        </button>

                        <a href="{{ route('products.index') }}"
                           class="bg-gray-200 px-5 py-2 rounded-lg">
                            Reset
                        </a>

                    </div>

                </form>

            </div>

            {{-- Products Table --}}
            <div class="bg-white rounded-xl shadow-sm overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-gray-50">

                        <tr>
                            <th class="p-4">ID</th>
                            <th class="p-4">Product Name</th>
                            <th class="p-4">Category</th>
                            <th class="p-4">Description</th>
                            <th class="p-4">Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($products as $product)

                            <tr class="border-t">

                                <td class="p-4">
                                    {{ $product->id }}
                                </td>

                                <td class="p-4 font-semibold">
                                    {{ $product->name }}
                                </td>

                                <td class="p-4">
                                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">
                                        {{ $product->category }}
                                    </span>
                                </td>

                                <td class="p-4">
                                    {{ Str::limit($product->description, 50) }}
                                </td>

                                <td class="p-4">

                                    <div class="flex gap-3">

                                        <a href="{{ route('products.show', $product) }}"
                                           class="text-green-600">
                                            View
                                        </a>

                                        <a href="{{ route('products.edit', $product) }}"
                                           class="text-blue-600">
                                            Edit
                                        </a>

                                        <form action="{{ route('products.destroy', $product) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this product?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="text-red-600">
                                                Delete
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5"
                                    class="text-center p-8 text-gray-500">
                                    No products found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

                <div class="p-5">
                    {{ $products->links() }}
                </div>

            </div>

        </div>

    </div>

</x-app-layout>