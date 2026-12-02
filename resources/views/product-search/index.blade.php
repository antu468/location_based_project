<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Advanced Product Search
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Search and filters --}}
            <div class="bg-white p-6 shadow-sm sm:rounded-lg mb-6">

                @if($errors->any())
                    <div class="mb-4 rounded-md bg-red-50 p-4 text-red-700">
                        <ul class="list-disc pl-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="GET"
                      action="{{ route('product-search.index') }}"
                      id="searchForm">

                    <div class="mb-4 relative">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Search Product
                        </label>

                        <input
                            type="text"
                            name="search"
                            id="productSearch"
                            value="{{ $search }}"
                            autocomplete="off"
                            placeholder="Start typing a product name..."
                            class="w-full rounded-md border-gray-300"
                        >

                        <div id="suggestions"
                             class="absolute z-20 w-full bg-white border border-gray-200 rounded-md shadow-lg hidden">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Category
                            </label>

                            <select name="category"
                                    class="w-full rounded-md border-gray-300">

                                <option value="">All Categories</option>

                                @foreach($categories as $item)
                                    <option value="{{ $item }}"
                                        @selected($category === $item)>
                                        {{ $item }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Minimum Price (৳)
                            </label>

                            <input type="number"
                                   name="min_price"
                                   min="0"
                                   step="0.01"
                                   value="{{ $minPrice }}"
                                   placeholder="Minimum price"
                                   class="w-full rounded-md border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Maximum Price (৳)
                            </label>

                            <input type="number"
                                   name="max_price"
                                   min="0"
                                   step="0.01"
                                   value="{{ $maxPrice }}"
                                   placeholder="Maximum price"
                                   class="w-full rounded-md border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Maximum Distance
                            </label>

                            <select name="radius"
                                    class="w-full rounded-md border-gray-300">
                                <option value="5" @selected($radius == 5)>5 KM</option>
                                <option value="10" @selected($radius == 10)>10 KM</option>
                                <option value="20" @selected($radius == 20)>20 KM</option>
                                <option value="50" @selected($radius == 50)>50 KM</option>
                                <option value="100" @selected($radius == 100)>100 KM</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Sort By
                            </label>

                            <select name="sort"
                                    class="w-full rounded-md border-gray-300">

                                <option value="price_asc"
                                    @selected($sort === 'price_asc')>
                                    Lowest Price
                                </option>

                                <option value="price_desc"
                                    @selected($sort === 'price_desc')>
                                    Highest Price
                                </option>

                                <option value="distance"
                                    @selected($sort === 'distance')>
                                    Nearest Store
                                </option>

                            </select>
                        </div>

                    </div>

                    <input type="hidden" name="latitude"
                           id="latitude" value="{{ $latitude }}">

                    <input type="hidden" name="longitude"
                           id="longitude" value="{{ $longitude }}">

                    <div class="flex flex-wrap gap-3 mt-5">

                        <button type="submit"
                                class="bg-blue-600 text-white px-5 py-2 rounded-md hover:bg-blue-700">
                            Apply Filters
                        </button>

                        <button type="button"
                                id="locationButton"
                                class="bg-green-600 text-white px-5 py-2 rounded-md hover:bg-green-700">
                            Use My Location
                        </button>

                        <a href="{{ route('product-search.index') }}"
                           class="bg-gray-200 text-gray-800 px-5 py-2 rounded-md hover:bg-gray-300">
                            Reset Filters
                        </a>

                    </div>

                    <p id="locationMessage"
                       class="text-sm text-gray-600 mt-3"></p>

                </form>
            </div>

            {{-- Search results --}}
            <div class="bg-white p-6 shadow-sm sm:rounded-lg mb-6">

                <h3 class="text-lg font-semibold mb-4">
                    Search Results
                </h3>

                @if($inventories->isNotEmpty())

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
                                        <td class="px-4 py-3 font-medium">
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

                    <div class="mt-5">
                        {{ $inventories->links() }}
                    </div>

                @else

                    <p class="text-gray-600">
                        No products found. Try changing your search or filters.
                    </p>

                @endif

            </div>

            {{-- Popular products --}}
            <div class="bg-white p-6 shadow-sm sm:rounded-lg mb-6">

                <h3 class="text-lg font-semibold mb-4">
                    Popular Products
                </h3>

                @if($popularProducts->isNotEmpty())

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">

                        @foreach($popularProducts as $product)
                            <a href="{{ route('product-search.index', ['search' => $product->name]) }}"
                               class="border rounded-lg p-4 hover:bg-gray-50">

                                <h4 class="font-semibold text-gray-800">
                                    {{ $product->name }}
                                </h4>

                                <p class="text-sm text-gray-500 mt-1">
                                    {{ $product->category }}
                                </p>

                                <p class="text-xs text-gray-500 mt-2">
                                    {{ $product->searches_count }} searches
                                </p>

                            </a>
                        @endforeach

                    </div>

                @else

                    <p class="text-gray-600">
                        No search activity yet. Search for products to build popularity data.
                    </p>

                @endif

            </div>

            {{-- Recommended products --}}
            @if($recommendedProducts->isNotEmpty())

                <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                    <h3 class="text-lg font-semibold mb-4">
                        Recommended Products
                    </h3>

                    <p class="text-sm text-gray-500 mb-4">
                        Other available products in the selected category.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">

                        @foreach($recommendedProducts as $product)
                            <a href="{{ route('product-search.index', [
                                    'search' => $product->name,
                                    'category' => $product->category
                                ]) }}"
                               class="border rounded-lg p-4 hover:bg-gray-50">

                                <h4 class="font-semibold text-gray-800">
                                    {{ $product->name }}
                                </h4>

                                <p class="text-sm text-gray-500 mt-1">
                                    {{ $product->category }}
                                </p>

                                <p class="text-xs text-gray-500 mt-2">
                                    Available at {{ $product->inventories_count }} inventory records
                                </p>

                            </a>
                        @endforeach

                    </div>

                </div>

            @endif

        </div>
    </div>

    <script>
        const searchInput = document.getElementById('productSearch');
        const suggestions = document.getElementById('suggestions');

        let debounceTimer;

        searchInput.addEventListener('input', function () {
            clearTimeout(debounceTimer);

            const keyword = this.value.trim();

            if (keyword.length < 1) {
                suggestions.innerHTML = '';
                suggestions.classList.add('hidden');
                return;
            }

            debounceTimer = setTimeout(async function () {
                try {
                    const url = new URL(
                        @json(route('product-search.autocomplete')),
                        window.location.origin
                    );

                    url.searchParams.set('q', keyword);

                    const response = await fetch(url);

                    if (!response.ok) {
                        throw new Error('Autocomplete request failed');
                    }

                    const products = await response.json();

                    suggestions.innerHTML = '';

                    if (products.length === 0) {
                        suggestions.classList.add('hidden');
                        return;
                    }

                    products.forEach(function (product) {
                        const button = document.createElement('button');

                        button.type = 'button';
                        button.className =
                            'block w-full text-left px-4 py-3 hover:bg-gray-100';

                        const name = document.createElement('span');
                        name.textContent = product.name;
                        name.className = 'font-medium block';

                        const category = document.createElement('span');
                        category.textContent = product.category || '';
                        category.className = 'text-sm text-gray-500';

                        button.appendChild(name);
                        button.appendChild(category);

                        button.addEventListener('click', function () {
                            searchInput.value = product.name;
                            suggestions.classList.add('hidden');
                            document.getElementById('searchForm').submit();
                        });

                        suggestions.appendChild(button);
                    });

                    suggestions.classList.remove('hidden');

                } catch (error) {
                    suggestions.innerHTML = '';
                    suggestions.classList.add('hidden');
                }
            }, 300);
        });

        document.addEventListener('click', function (event) {
            if (!searchInput.contains(event.target) &&
                !suggestions.contains(event.target)) {
                suggestions.classList.add('hidden');
            }
        });

        document.getElementById('locationButton')
            .addEventListener('click', function () {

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
                            'Location found. Applying filters...';

                        document.getElementById('searchForm').submit();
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