<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Product Details
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-100 min-h-screen">

        <div class="max-w-3xl mx-auto px-4">

            <div class="bg-white rounded-xl shadow-sm p-8">

                <h1 class="text-2xl font-bold mb-6">
                    {{ $product->name }}
                </h1>

                <div class="space-y-4">

                    <p>
                        <strong>Product ID:</strong>
                        {{ $product->id }}
                    </p>

                    <p>
                        <strong>Category:</strong>
                        {{ $product->category }}
                    </p>

                    <p>
                        <strong>Description:</strong>
                        {{ $product->description ?? 'No description available.' }}
                    </p>

                    <p>
                        <strong>Created:</strong>
                        {{ $product->created_at->format('d M Y') }}
                    </p>

                </div>

                <div class="flex gap-3 mt-8">

                    <a href="{{ route('products.edit', $product) }}"
                       class="bg-blue-600 text-white px-5 py-2 rounded-lg">
                        Edit Product
                    </a>

                    <a href="{{ route('products.index') }}"
                       class="bg-gray-200 px-5 py-2 rounded-lg">
                        Back
                    </a>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>