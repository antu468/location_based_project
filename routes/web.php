<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ProductSearchController;
use App\Http\Controllers\PriceComparisonController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/products', function () {
        return 'Product Search Page';
    })->name('products.index');

    Route::get('/compare', function () {
        return 'Product Comparison Page';
    })->name('compare');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard',
        [DashboardController::class, 'index']
    )->name('dashboard');

});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard',
        [DashboardController::class, 'index']
    )->name('dashboard');

    Route::resource('products', ProductController::class);

});

Route::middleware(['auth'])->group(function () {

    // Store Management
    Route::resource('stores', StoreController::class);

    // Inventory Management
    Route::resource('inventories', InventoryController::class)
        ->except(['show']);

    Route::get('/product-search', [ProductSearchController::class, 'index'])
    ->name('product-search.index');

    Route::get('/price-comparison', [PriceComparisonController::class, 'index'])
        ->name('price-comparison.index');

    Route::get('/product-search', [ProductSearchController::class, 'index'])
        ->name('product-search.index');

    Route::get('/product-autocomplete', [ProductSearchController::class, 'autocomplete'])
        ->name('product-search.autocomplete');

});


