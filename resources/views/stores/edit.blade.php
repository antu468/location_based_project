<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Store
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-100 min-h-screen">
        <div class="max-w-3xl mx-auto px-4">

            <div class="bg-white p-8 rounded-xl shadow-sm">

                <form method="POST"
                      action="{{ route('stores.update', $store) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-5">
                        <label class="block font-medium mb-2">
                            Store Name
                        </label>

                        <input type="text" name="name"
                               value="{{ old('name', $store->name) }}"
                               class="w-full border-gray-300 rounded-lg">

                        @error('name')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label class="block font-medium mb-2">
                            Address
                        </label>

                        <textarea name="address" rows="3"
                                  class="w-full border-gray-300 rounded-lg">{{ old('address', $store->address) }}</textarea>

                        @error('address')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">

                        <div class="mb-5">
                            <label class="block font-medium mb-2">
                                Latitude
                            </label>

                            <input type="number" step="any"
                                   name="latitude"
                                   value="{{ old('latitude', $store->latitude) }}"
                                   class="w-full border-gray-300 rounded-lg">

                            @error('latitude')
                                <p class="text-red-500 text-sm">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-5">
                            <label class="block font-medium mb-2">
                                Longitude
                            </label>

                            <input type="number" step="any"
                                   name="longitude"
                                   value="{{ old('longitude', $store->longitude) }}"
                                   class="w-full border-gray-300 rounded-lg">

                            @error('longitude')
                                <p class="text-red-500 text-sm">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                                class="bg-blue-600 text-white px-6 py-3 rounded-lg">
                            Update Store
                        </button>

                        <a href="{{ route('stores.index') }}"
                           class="bg-gray-200 px-6 py-3 rounded-lg">
                            Cancel
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>

</x-app-layout>