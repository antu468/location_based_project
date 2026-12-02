<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Location-Based Product Search
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg mb-6">

                <form method="GET"
                      action="{{ route('product-search.index') }}"
                      id="searchForm">

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">
                            Product Name or Category
                        </label>

                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Search rice, milk, electronics..."
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                        >
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">
                            Search Radius
                        </label>

                        <select name="radius"
                                class="mt-1 block w-full rounded-md border-gray-300">
                            <option value="5" @selected($radius == 5)>5 KM</option>
                            <option value="10" @selected($radius == 10)>10 KM</option>
                            <option value="20" @selected($radius == 20)>20 KM</option>
                            <option value="50" @selected($radius == 50)>50 KM</option>
                            <option value="100" @selected($radius == 100)>100 KM</option>
                        </select>
                    </div>

                    <input type="hidden" name="latitude"
                           id="latitude" value="{{ $latitude }}">

                    <input type="hidden" name="longitude"
                           id="longitude" value="{{ $longitude }}">

                    <div class="flex flex-wrap gap-3">

                        <button type="submit"
                                class="bg-blue-600 text-white px-5 py-2 rounded-md hover:bg-blue-700">
                            Search Products
                        </button>

                        <button type="button"
                                id="locationButton"
                                class="bg-green-600 text-white px-5 py-2 rounded-md hover:bg-green-700">
                            Use My Location
                        </button>

                    </div>

                    <p id="locationMessage"
                       class="text-sm text-gray-600 mt-3"></p>

                </form>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <h3 class="text-lg font-semibold mb-4">
                    Available Products
                </h3>

                @if($inventories->count() > 0)

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-4 py-3 text-left">Product</th>
                                    <th class="px-4 py-3 text-left">Category</th>
                                    <th class="px-4 py-3 text-left">Store</th>
                                    <th class="px-4 py-3 text-left">Price</th>
                                    <th class="px-4 py-3 text-left">Stock</th>
                                    <th class="px-4 py-3 text-left">Distance</th>
                                    <th class="px-4 py-3 text-left">Location</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200">

                                @foreach($inventories as $inventory)
                                    <tr>
                                        <td class="px-4 py-3">
                                            {{ $inventory->product->name }}
                                        </td>

                                        <td class="px-4 py-3">
                                            {{ $inventory->product->category }}
                                        </td>

                                        <td class="px-4 py-3">
                                            {{ $inventory->store->name }}
                                        </td>

                                        <td class="px-4 py-3 font-semibold">
                                            ৳{{ number_format($inventory->price, 2) }}
                                        </td>

                                        <td class="px-4 py-3">
                                            {{ $inventory->stock }}
                                        </td>

                                        <td class="px-4 py-3">
                                            @if(isset($inventory->distance_km))
                                                {{ number_format($inventory->distance_km, 2) }} KM
                                            @else
                                                Not calculated
                                            @endif
                                        </td>

                                        <td class="px-4 py-3">
                                            @if($inventory->store->latitude && $inventory->store->longitude)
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

                    <div class="mt-5">
                        {{ $inventories->links() }}
                    </div>

                @else

                    <p class="text-gray-600">
                        No available products found. Try another product or increase the search radius.
                    </p>

                @endif

            </div>
        </div>
    </div>

    <script>
        document.getElementById('locationButton').addEventListener('click', function () {
            const message = document.getElementById('locationMessage');
            const button = this;

            if (!navigator.geolocation) {
                message.textContent = 'Geolocation is not supported by your browser.';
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

                    message.textContent = 'Location found. Searching nearby stores...';

                    document.getElementById('searchForm').submit();
                },
                function (error) {
                    const messages = {
                        1: 'Location permission was denied. Please allow location access.',
                        2: 'Your location is currently unavailable.',
                        3: 'Location request timed out.'
                    };

                    message.textContent =
                        messages[error.code] || 'Unable to get your location.';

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