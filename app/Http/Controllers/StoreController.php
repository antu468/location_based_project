<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    // Display stores
    public function index()
    {
        $stores = Store::latest()->paginate(10);

        return view('stores.index', compact('stores'));
    }

    // Create form
    public function create()
    {
        return view('stores.create');
    }

    // Save store
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        Store::create($validated);

        return redirect()
            ->route('stores.index')
            ->with('success', 'Store added successfully!');
    }

    // View store
    public function show(Store $store)
    {
        $store->load('inventories.product');

        return view('stores.show', compact('store'));
    }

    // Edit form
    public function edit(Store $store)
    {
        return view('stores.edit', compact('store'));
    }

    // Update store
    public function update(Request $request, Store $store)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        $store->update($validated);

        return redirect()
            ->route('stores.index')
            ->with('success', 'Store updated successfully!');
    }

    // Delete store
    public function destroy(Store $store)
    {
        $store->delete();

        return redirect()
            ->route('stores.index')
            ->with('success', 'Store deleted successfully!');
    }
}