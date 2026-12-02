<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Inventory;
use Illuminate\Http\Request;

class PriceComparisonController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'sort' => ['nullable', 'in:price_asc,price_desc,distance'],
        ]);

        $products = Product::orderBy('name')->get();

        $selectedProduct = null;
        $inventories = collect();

        $lowestPrice = null;
        $highestPrice = null;
        $savings = null;

        $latitude = $request->input('latitude');
        $longitude = $request->input('longitude');

        $hasLocation = $latitude !== null && $longitude !== null;

        $sort = $request->input('sort', 'price_asc');

        if ($request->filled('product_id')) {

            $selectedProduct = Product::findOrFail(
                $request->product_id
            );

            $query = Inventory::with('store')
                ->where('inventories.product_id', $selectedProduct->id)
                ->where('inventories.stock', '>', 0);

            // Calculate distance from the user's location.
            if ($hasLocation) {

                $distanceFormula = "
                    (
                        6371 * ACOS(
                            LEAST(1, GREATEST(-1,
                                COS(RADIANS(?)) *
                                COS(RADIANS(stores.latitude)) *
                                COS(RADIANS(stores.longitude) - RADIANS(?)) +
                                SIN(RADIANS(?)) *
                                SIN(RADIANS(stores.latitude))
                            ))
                        )
                    )
                ";

                $query->join(
                    'stores',
                    'inventories.store_id',
                    '=',
                    'stores.id'
                )
                ->whereNotNull('stores.latitude')
                ->whereNotNull('stores.longitude')
                ->select('inventories.*')
                ->selectRaw(
                    "$distanceFormula AS distance_km",
                    [$latitude, $longitude, $latitude]
                );
            }

            // Sort comparison results.
            if ($sort === 'price_desc') {
                $query->orderBy('inventories.price', 'desc');
            } elseif ($sort === 'distance' && $hasLocation) {
                $query->orderBy('distance_km');
            } else {
                $query->orderBy('inventories.price', 'asc');
            }

            $inventories = $query->get();

            // Find the lowest and highest prices.
            if ($inventories->isNotEmpty()) {

                $lowestPrice = $inventories->min('price');
                $highestPrice = $inventories->max('price');

                $savings = $highestPrice - $lowestPrice;
            }
        }

        return view('price-comparison.index', compact(
            'products',
            'selectedProduct',
            'inventories',
            'lowestPrice',
            'highestPrice',
            'savings',
            'latitude',
            'longitude',
            'hasLocation',
            'sort'
        ));
    }
}