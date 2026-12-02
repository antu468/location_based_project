<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;

class ProductSearchController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'radius' => ['nullable', 'numeric', 'min:1', 'max:500'],
        ]);

        $search = $request->input('search');
        $latitude = $request->input('latitude');
        $longitude = $request->input('longitude');
        $radius = (float) $request->input('radius', 10);

        $query = Inventory::with(['product', 'store'])
            ->where('stock', '>', 0)
            ->whereHas('store', function ($q) {
                $q->whereNotNull('latitude')
                  ->whereNotNull('longitude');
            });

        // Search by product name or category.
        if ($search) {
            $query->whereHas('product', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        // Calculate distance when the user shares their location.
        if ($latitude !== null && $longitude !== null) {
            $distanceFormula = "
                (6371 * ACOS(
                    LEAST(1, GREATEST(-1,
                        COS(RADIANS(?)) *
                        COS(RADIANS(stores.latitude)) *
                        COS(RADIANS(stores.longitude) - RADIANS(?)) +
                        SIN(RADIANS(?)) *
                        SIN(RADIANS(stores.latitude))
                    ))
                ))
            ";

            $query->join('stores', 'inventories.store_id', '=', 'stores.id')
                ->select('inventories.*')
                ->selectRaw("$distanceFormula AS distance_km", [
                    $latitude,
                    $longitude,
                    $latitude,
                ])
                ->havingRaw('distance_km <= ?', [$radius])
                ->orderBy('distance_km');
        } else {
            $query->orderBy('price');
        }

        $inventories = $query->paginate(15)->withQueryString();

        return view('product-search.index', compact(
            'inventories',
            'search',
            'latitude',
            'longitude',
            'radius'
        ));
    }
}