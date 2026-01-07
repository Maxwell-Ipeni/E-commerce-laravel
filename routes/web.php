<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductComparisonController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');

Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{category:slug}', [CategoryController::class, 'show'])->name('categories.show');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon.apply');
Route::delete('/cart/coupon', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');
Route::get('/cart/count', [CartController::class, 'getCount'])->name('cart.count');

// Product comparison routes
Route::get('/compare', [ProductComparisonController::class, 'index'])->name('comparisons.index');
Route::get('/compare/create', [ProductComparisonController::class, 'create'])->name('comparisons.create');
Route::post('/compare', [ProductComparisonController::class, 'store'])->name('comparisons.store');
Route::get('/compare/{comparison}', [ProductComparisonController::class, 'show'])->name('comparisons.show');
Route::get('/compare/{comparison}/edit', [ProductComparisonController::class, 'edit'])->name('comparisons.edit');
Route::patch('/compare/{comparison}', [ProductComparisonController::class, 'update'])->name('comparisons.update');
Route::delete('/compare/{comparison}', [ProductComparisonController::class, 'destroy'])->name('comparisons.destroy');

// AJAX comparison routes (accessible for guests too)
Route::post('/compare/add', [ProductComparisonController::class, 'addToComparison'])->name('compare.add');
Route::delete('/compare/remove', [ProductComparisonController::class, 'removeFromComparison'])->name('compare.remove');
Route::get('/compare/status', [ProductComparisonController::class, 'getComparisonStatus'])->name('compare.status');

// Rate limiting for sensitive operations
Route::middleware('throttle:30,1')->group(function (): void {
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon.apply');
});

Route::get('/search', [ProductController::class, 'search'])->name('search');

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth'])->group(function (): void {
    Route::middleware('throttle:5,1')->group(function (): void {
        Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
        Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    });
    
    Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::get('/checkout/cancel', [CheckoutController::class, 'cancel'])->name('checkout.cancel');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
});
