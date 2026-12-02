<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-100 min-h-screen">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Welcome Section --}}
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6">

                <h1 class="text-2xl font-bold text-gray-800">
                    Welcome, {{ $user->name }}!
                </h1>

                <p class="text-gray-500 mt-2">
                    Welcome to Multiple Search Comparing.
                    Find nearby stores and compare product prices easily.
                </p>

            </div>


            {{-- Dashboard Statistics --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="text-gray-500 text-sm">
                        Saved Searches
                    </div>

                    <div class="text-3xl font-bold text-blue-600 mt-2">
                        0
                    </div>
                </div>


                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="text-gray-500 text-sm">
                        Product Comparisons
                    </div>

                    <div class="text-3xl font-bold text-green-600 mt-2">
                        0
                    </div>
                </div>


                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="text-gray-500 text-sm">
                        My Reviews
                    </div>

                    <div class="text-3xl font-bold text-purple-600 mt-2">
                        0
                    </div>
                </div>

            </div>


            {{-- Main Dashboard Actions --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Product Search --}}
                <div class="bg-white rounded-xl shadow-sm p-6">

                    <h3 class="text-lg font-bold text-gray-800">
                        Search Products
                    </h3>

                    <p class="text-gray-500 mt-2 mb-4">
                        Search for products and discover nearby stores.
                    </p>

                    <a href="{{ route('products.index') }}"
                        class="inline-block bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
                        Search Products
                    </a>

                </div>


                {{-- Product Comparison --}}
                <div class="bg-white rounded-xl shadow-sm p-6">

                    <h3 class="text-lg font-bold text-gray-800">
                        Compare Products
                    </h3>

                    <p class="text-gray-500 mt-2 mb-4">
                        Compare product prices, store distances and ratings.
                    </p>

                    <a href="#"
                       class="inline-block bg-green-600 text-white px-5 py-2 rounded-lg hover:bg-green-700">
                        Compare Products
                    </a>

                </div>


                {{-- Saved Searches --}}
                <div class="bg-white rounded-xl shadow-sm p-6">

                    <h3 class="text-lg font-bold text-gray-800">
                        Saved Searches
                    </h3>

                    <p class="text-gray-500 mt-2 mb-4">
                        Access your previously saved product searches.
                    </p>

                    <a href="#"
                       class="inline-block bg-purple-600 text-white px-5 py-2 rounded-lg hover:bg-purple-700">
                        View Saved Searches
                    </a>

                </div>


                {{-- User Reviews --}}
                <div class="bg-white rounded-xl shadow-sm p-6">

                    <h3 class="text-lg font-bold text-gray-800">
                        My Reviews
                    </h3>

                    <p class="text-gray-500 mt-2 mb-4">
                        View and manage your store reviews.
                    </p>

                    <a href="#"
                       class="inline-block bg-orange-500 text-white px-5 py-2 rounded-lg hover:bg-orange-600">
                        View Reviews
                    </a>

                </div>

            </div>


            {{-- User Information --}}
            <div class="bg-white rounded-xl shadow-sm p-6 mt-6">

                <h3 class="text-lg font-bold text-gray-800 mb-4">
                    Account Information
                </h3>

                <div class="space-y-3">

                    <p>
                        <strong>Name:</strong>
                        {{ $user->name }}
                    </p>

                    <p>
                        <strong>Email:</strong>
                        {{ $user->email }}
                    </p>

                    <p>
                        <strong>Account Created:</strong>
                        {{ $user->created_at->format('d M Y') }}
                    </p>

                </div>

                <a href="{{ route('profile.edit') }}"
                   class="inline-block mt-5 bg-gray-800 text-white px-5 py-2 rounded-lg hover:bg-gray-900">
                    Edit Profile
                </a>

            </div>
            <div class="bg-white rounded-xl shadow-sm p-6">

                <h3 class="text-lg font-bold text-gray-800">
                    Store Management
                </h3>

                <p class="text-gray-500 mt-2 mb-4">
                    Manage store names, addresses and locations.
                </p>

                <a href="{{ route('stores.index') }}"
                    class="inline-block bg-blue-600 text-white px-5 py-2 rounded-lg">
                    Manage Stores
                </a>

            </div>
            <div class="bg-white rounded-xl shadow-sm p-6">

                <h3 class="text-lg font-bold text-gray-800">
                    Inventory Management
                </h3>

                <p class="text-gray-500 mt-2 mb-4">
                    Manage product prices and stock across stores.
                </p>

                <a href="{{ route('inventories.index') }}"
                    class="inline-block bg-blue-600 text-white px-5 py-2 rounded-lg">
                    Manage Inventory
                </a>

                <a href="{{ route('product-search.index') }}"
                    class="block bg-white p-6 rounded-lg shadow hover:bg-gray-50">

                    <h3 class="text-lg font-semibold text-gray-800">
                        Location-Based Product Search
                    </h3>

                    <p class="text-gray-600 mt-2">
                        Find products and compare prices at nearby stores.
                    </p>

                </a>
                <a href="{{ route('price-comparison.index') }}"
                    class="block bg-white p-6 rounded-lg shadow hover:bg-gray-50">

                    <h3 class="text-lg font-semibold text-gray-800">
                        Price Comparison
                    </h3>

                    <p class="text-gray-600 mt-2">
                        Compare product prices and find the best deals across stores.
                    </p>

                </a>

            </div>

        </div>

    </div>

</x-app-layout>