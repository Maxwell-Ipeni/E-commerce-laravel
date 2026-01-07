<?php

use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\OrderController;
use Illuminate\Support\Facades\Route;

// API Routes for Product Catalog
Route::prefix('v1')->group(function () {
    // Products
    Route::get('/products', [ProductController::class, 'index'])->name('api.products.index');
    Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('api.products.show');
    Route::get('/products/featured', [ProductController::class, 'featured'])->name('api.products.featured');
    Route::get('/products/search', [ProductController::class, 'search'])->name('api.products.search');
    
    // Categories
    Route::get('/categories', [CategoryController::class, 'index'])->name('api.categories.index');
    Route::get('/categories/{category:slug}', [CategoryController::class, 'show'])->name('api.categories.show');
    Route::get('/categories/{category:slug}/products', [CategoryController::class, 'products'])->name('api.categories.products');

    // Brands
    Route::get('/brands', [BrandController::class, 'index'])->name('api.brands.index');
    Route::get('/brands/{brand:slug}', [BrandController::class, 'show'])->name('api.brands.show');
    Route::get('/brands/{brand:slug}/products', [BrandController::class, 'products'])->name('api.brands.products');

    // Protected order routes (require authentication)
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/orders', [OrderController::class, 'index'])->name('api.orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('api.orders.show');
        Route::post('/orders', [OrderController::class, 'store'])->name('api.orders.store');
    });
});

// Fallback API route
Route::fallback(function () {
    return response()->json([
        'message' => 'API endpoint not found'
    ], 404);
});