<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Inventory;
use App\Models\ProductSearch;
use Illuminate\Http\Request;

class ProductSearchController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0', 'gte:min_price'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'radius' => ['nullable', 'numeric', 'min:1', 'max:500'],
            'sort' => ['nullable', 'in:price_asc,price_desc,distance'],
        ]);

        $search = $request->input('search');
        $category = $request->input('category');
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
        $latitude = $request->input('latitude');
        $longitude = $request->input('longitude');
        $radius = (float) $request->input('radius', 10);
        $sort = $request->input('sort', 'price_asc');

        $hasLocation = $latitude !== null && $longitude !== null;

        // Get available categories.
        $categories = Product::query()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        // Main inventory search.
        $query = Inventory::with(['product', 'store'])
            ->where('inventories.stock', '>', 0)
            ->whereHas('store', function ($q) {
                $q->whereNotNull('latitude')
                  ->whereNotNull('longitude');
            });

        if ($search) {
            $query->whereHas('product', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        if ($category) {
            $query->whereHas('product', function ($q) use ($category) {
                $q->where('category', $category);
            });
        }

        if ($minPrice !== null) {
            $query->where('inventories.price', '>=', $minPrice);
        }

        if ($maxPrice !== null) {
            $query->where('inventories.price', '<=', $maxPrice);
        }

        // Calculate distance and apply radius when location is provided.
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
            ->select('inventories.*')
            ->selectRaw(
                "$distanceFormula AS distance_km",
                [$latitude, $longitude, $latitude]
            )
            ->havingRaw('distance_km <= ?', [$radius]);
        }

        // Sort the results.
        if ($sort === 'price_desc') {
            $query->orderBy('inventories.price', 'desc');
        } elseif ($sort === 'distance' && $hasLocation) {
            $query->orderBy('distance_km');
        } else {
            $query->orderBy('inventories.price');
        }

        $inventories = $query->paginate(15)->withQueryString();

        // Record a search only when the entered name exactly matches
        // one product. Partial searches are not logged.
        if ($search && $request->query('page', 1) == 1) {
            $matchedProduct = Product::whereRaw(
                'LOWER(name) = ?',
                [mb_strtolower(trim($search))]
            )->first();

            if ($matchedProduct) {
                ProductSearch::create([
                    'product_id' => $matchedProduct->id,
                    'user_id' => $request->user()->id,
                ]);
            }
        }

        // Frequently searched products.
        $popularProducts = Product::withCount('searches')
            ->whereHas('inventories', function ($q) {
                $q->where('stock', '>', 0);
            })
            ->orderByDesc('searches_count')
            ->orderBy('name')
            ->take(5)
            ->get();

        // Recommend available products in the same category.
        $recommendedProducts = collect();

        if ($category) {
            $recommendedProducts = Product::where('category', $category)
                ->whereHas('inventories', function ($q) {
                    $q->where('stock', '>', 0);
                })
                ->when($search, function ($q) use ($search) {
                    $q->where('name', 'not like', "%{$search}%");
                })
                ->withCount('inventories')
                ->orderByDesc('inventories_count')
                ->take(5)
                ->get();
        }

        return view('product-search.index', compact(
            'inventories',
            'categories',
            'popularProducts',
            'recommendedProducts',
            'search',
            'category',
            'minPrice',
            'maxPrice',
            'latitude',
            'longitude',
            'radius',
            'sort',
            'hasLocation'
        ));
    }

    // Autocomplete endpoint.
    public function autocomplete(Request $request)
    {
        $request->validate([
            'q' => ['required', 'string', 'min:1', 'max:100'],
        ]);

        $products = Product::where('name', 'like', '%' . $request->q . '%')
            ->orderBy('name')
            ->limit(8)
            ->get(['id', 'name', 'category']);

        return response()->json($products);
    }
}