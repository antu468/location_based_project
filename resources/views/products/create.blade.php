<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Add New Product
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-100 min-h-screen">

        <div class="max-w-3xl mx-auto px-4">

            <div class="bg-white p-8 rounded-xl shadow-sm">

                <form method="POST" action="{{ route('products.store') }}">

                    @csrf

                    {{-- Product Name --}}
                    <div class="mb-5">

                        <label class="block font-medium mb-2">
                            Product Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Enter product name"
                            class="w-full border-gray-300 rounded-lg">

                        @error('name')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    {{-- Category --}}
                    <div class="mb-5">

                        <label class="block font-medium mb-2">
                            Category
                        </label>

                        <input
                            type="text"
                            name="category"
                            value="{{ old('category') }}"
                            placeholder="Example: Electronics, Grocery"
                            class="w-full border-gray-300 rounded-lg">

                        @error('category')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    {{-- Description --}}
                    <div class="mb-6">

                        <label class="block font-medium mb-2">
                            Description
                        </label>

                        <textarea
                            name="description"
                            rows="5"
                            placeholder="Enter product description"
                            class="w-full border-gray-300 rounded-lg">{{ old('description') }}</textarea>

                        @error('description')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    <div class="flex gap-3">

                        <button type="submit"
                                class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
                            Save Product
                        </button>

                        <a href="{{ route('products.index') }}"
                           class="bg-gray-200 px-6 py-3 rounded-lg">
                            Cancel
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>