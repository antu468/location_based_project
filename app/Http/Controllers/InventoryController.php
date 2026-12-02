<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InventoryController extends Controller
{
    // Display inventory
    public function index()
    {
        $inventories = Inventory::with(['store', 'product'])
            ->latest()
            ->paginate(10);

        return view('inventories.index', compact('inventories'));
    }

    // Create inventory form
    public function create()
    {
        $stores = Store::orderBy('name')->get();
        $products = Product::orderBy('name')->get();

        return view('inventories.create', compact(
            'stores',
            'products'
        ));
    }

    // Save inventory
    public function store(Request $request)
    {
        $validated = $request->validate([
            'store_id' => 'required|exists:stores,id',
            'product_id' => [
                'required',
                'exists:products,id',
                Rule::unique('inventories', 'product_id')
                    ->where('store_id', $request->store_id),
            ],
            'price' => 'required|numeric|min:0|max:99999999.99',
            'stock' => 'required|integer|min:0',
        ]);

        Inventory::create($validated);

        return redirect()
            ->route('inventories.index')
            ->with('success', 'Inventory added successfully!');
    }

    // Edit inventory
    public function edit(Inventory $inventory)
    {
        $stores = Store::orderBy('name')->get();
        $products = Product::orderBy('name')->get();

        return view('inventories.edit', compact(
            'inventory',
            'stores',
            'products'
        ));
    }

    // Update inventory
    public function update(Request $request, Inventory $inventory)
    {
        $validated = $request->validate([
            'store_id' => 'required|exists:stores,id',
            'product_id' => [
                'required',
                'exists:products,id',
                Rule::unique('inventories', 'product_id')
                    ->where('store_id', $request->store_id)
                    ->ignore($inventory->id),
            ],
            'price' => 'required|numeric|min:0|max:99999999.99',
            'stock' => 'required|integer|min:0',
        ]);

        $inventory->update($validated);

        return redirect()
            ->route('inventories.index')
            ->with('success', 'Inventory updated successfully!');
    }

    // Delete inventory
    public function destroy(Inventory $inventory)
    {
        $inventory->delete();

        return redirect()
            ->route('inventories.index')
            ->with('success', 'Inventory deleted successfully!');
    }
}