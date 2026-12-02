<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Store Management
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
                    <h1 class="text-2xl font-bold">All Stores</h1>
                    <p class="text-gray-500">Manage your registered stores.</p>
                </div>

                <a href="{{ route('stores.create') }}"
                   class="bg-blue-600 text-white px-5 py-3 rounded-lg">
                    + Add Store
                </a>
            </div>

            <div class="bg-white rounded-xl shadow-sm overflow-x-auto">

                <table class="w-full text-left">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="p-4">ID</th>
                            <th class="p-4">Store Name</th>
                            <th class="p-4">Address</th>
                            <th class="p-4">Location</th>
                            <th class="p-4">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($stores as $store)
                            <tr class="border-t">
                                <td class="p-4">{{ $store->id }}</td>

                                <td class="p-4 font-semibold">
                                    {{ $store->name }}
                                </td>

                                <td class="p-4">
                                    {{ $store->address }}
                                </td>

                                <td class="p-4 text-sm">
                                    {{ $store->latitude ?? 'N/A' }},
                                    {{ $store->longitude ?? 'N/A' }}
                                </td>

                                <td class="p-4">
                                    <div class="flex gap-3">
                                        <a href="{{ route('stores.show', $store) }}"
                                           class="text-green-600">
                                            View
                                        </a>

                                        <a href="{{ route('stores.edit', $store) }}"
                                           class="text-blue-600">
                                            Edit
                                        </a>

                                        <form action="{{ route('stores.destroy', $store) }}"
                                              method="POST"
                                              onsubmit="return confirm('Delete this store?')">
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
                                <td colspan="5" class="p-8 text-center text-gray-500">
                                    No stores found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="p-5">
                    {{ $stores->links() }}
                </div>
            </div>

        </div>
    </div>

</x-app-layout>