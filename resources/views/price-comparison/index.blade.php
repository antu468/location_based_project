<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Price Comparison & Best Deal Finder
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Search Form --}}
            <div class="bg-white p-6 shadow-sm sm:rounded-lg mb-6">

                <form method="GET"
                      action="{{ route('price-comparison.index') }}"
                      id="comparisonForm">

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Select Product
                            </label>

                            <select name="product_id"
                                    class="w-full rounded-md border-gray-300"
                                    required>

                                <option value="">Choose a product</option>

                                @foreach($products as $product)
                                    <option value="{{ $product->id }}"
                                        @selected(
                                            $selectedProduct &&
                                            $selectedProduct->id == $product->id
                                        )>
                                        {{ $product->name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Sort Results
                            </label>

                            <select name="sort"
                                    class="w-full rounded-md border-gray-300">

                                <option value="price_asc"
                                    @selected($sort === 'price_asc')>
                                    Lowest Price First
                                </option>

                                <option value="price_desc"
                                    @selected($sort === 'price_desc')>
                                    Highest Price First
                                </option>

                                <option value="distance"
                                    @selected($sort === 'distance')>
                                    Nearest Store First
                                </option>

                            </select>
                        </div>

                        <div class="flex items-end">
                            <button type="submit"
                                    class="w-full bg-blue-600 text-white px-5 py-2 rounded-md hover:bg-blue-700">
                                Compare Prices
                            </button>
                        </div>

                    </div>

                    <input type="hidden"
                           name="latitude"
                           id="latitude"
                           value="{{ $latitude }}">

                    <input type="hidden"
                           name="longitude"
                           id="longitude"
                           value="{{ $longitude }}">

                    <div class="mt-4">
                        <button type="button"
                                id="locationButton"
                                class="bg-green-600 text-white px-5 py-2 rounded-md hover:bg-green-700">
                            Use My Location
                        </button>

                        <p id="locationMessage"
                           class="text-sm text-gray-600 mt-2"></p>
                    </div>

                </form>
            </div>

            @if($selectedProduct)

                {{-- Product Heading --}}
                <div class="mb-5">
                    <h3 class="text-xl font-bold text-gray-800">
                        Price comparison: {{ $selectedProduct->name }}
                    </h3>

                    <p class="text-gray-600">
                        Compare available prices across different stores.
                    </p>
                </div>

                @if($inventories->isNotEmpty())

                    {{-- Summary Cards --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">

                        <div class="bg-white p-6 rounded-lg shadow-sm">
                            <p class="text-sm text-gray-500">
                                Lowest Price
                            </p>

                            <h3 class="text-2xl font-bold text-green-600 mt-2">
                                ৳{{ number_format($lowestPrice, 2) }}
                            </h3>
                        </div>

                        <div class="bg-white p-6 rounded-lg shadow-sm">
                            <p class="text-sm text-gray-500">
                                Highest Price
                            </p>

                            <h3 class="text-2xl font-bold text-red-600 mt-2">
                                ৳{{ number_format($highestPrice, 2) }}
                            </h3>
                        </div>

                        <div class="bg-white p-6 rounded-lg shadow-sm">
                            <p class="text-sm text-gray-500">
                                Potential Savings
                            </p>

                            <h3 class="text-2xl font-bold text-blue-600 mt-2">
                                ৳{{ number_format($savings, 2) }}
                            </h3>
                        </div>

                    </div>

                    {{-- Comparison Table --}}
                    <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                        <h3 class="text-lg font-semibold mb-4">
                            Store Price Comparison
                        </h3>

                        <div class="overflow-x-auto">

                            <table class="min-w-full divide-y divide-gray-200">

                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-3 text-left">Store</th>
                                        <th class="px-4 py-3 text-left">Price</th>
                                        <th class="px-4 py-3 text-left">Stock</th>
                                        <th class="px-4 py-3 text-left">Distance</th>
                                        <th class="px-4 py-3 text-left">Address</th>
                                        <th class="px-4 py-3 text-left">Map</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-200">

                                    @foreach($inventories as $inventory)

                                        <tr class="{{ (float) $inventory->price === (float) $lowestPrice ? 'bg-green-50' : '' }}">

                                            <td class="px-4 py-4 font-medium">
                                                {{ $inventory->store->name }}

                                                @if((float) $inventory->price === (float) $lowestPrice)
                                                    <span class="block text-xs text-green-700 font-semibold mt-1">
                                                        Best Deal
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="px-4 py-4 font-bold">
                                                ৳{{ number_format($inventory->price, 2) }}
                                            </td>

                                            <td class="px-4 py-4">
                                                {{ $inventory->stock }}
                                            </td>

                                            <td class="px-4 py-4">
                                                @if(isset($inventory->distance_km))
                                                    {{ number_format($inventory->distance_km, 2) }} KM
                                                @else
                                                    Not calculated
                                                @endif
                                            </td>

                                            <td class="px-4 py-4">
                                                {{ $inventory->store->address }}
                                            </td>

                                            <td class="px-4 py-4">
                                                @if($inventory->store->latitude !== null &&
                                                    $inventory->store->longitude !== null)

                                                    <a
                                                        href="https://www.openstreetmap.org/?mlat={{ $inventory->store->latitude }}&mlon={{ $inventory->store->longitude }}#map=16/{{ $inventory->store->latitude }}/{{ $inventory->store->longitude }}"
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        class="text-blue-600 hover:underline">
                                                        View Map
                                                    </a>

                                                @else
                                                    Not available
                                                @endif
                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>
                            </table>
                        </div>

                        <p class="text-sm text-gray-500 mt-4">
                            Potential savings are calculated by subtracting
                            the lowest available price from the highest
                            available price.
                        </p>

                    </div>

                @else

                    <div class="bg-white p-6 rounded-lg shadow-sm">
                        <p class="text-gray-600">
                            This product is currently unavailable in stores
                            with recorded stock. Try another product.
                        </p>
                    </div>

                @endif

            @else

                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <p class="text-gray-600">
                        Select a product above to compare prices across stores.
                    </p>
                </div>

            @endif

        </div>
    </div>

    <script>
        document.getElementById('locationButton').addEventListener('click', function () {
            const button = this;
            const message = document.getElementById('locationMessage');

            if (!navigator.geolocation) {
                message.textContent =
                    'Geolocation is not supported by your browser.';
                return;
            }

            button.disabled = true;
            message.textContent = 'Getting your location...';

            navigator.geolocation.getCurrentPosition(
                function (position) {

                    document.getElementById('latitude').value =
                        position.coords.latitude;

                    document.getElementById('longitude').value =
                        position.coords.longitude;

                    message.textContent =
                        'Location found. Updating comparison...';

                    document.getElementById('comparisonForm').submit();
                },

                function (error) {

                    const errors = {
                        1: 'Location permission was denied.',
                        2: 'Your location is unavailable.',
                        3: 'Location request timed out.'
                    };

                    message.textContent =
                        errors[error.code] || 'Unable to get your location.';

                    button.disabled = false;
                },

                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 60000
                }
            );
        });
    </script>

</x-app-layout>