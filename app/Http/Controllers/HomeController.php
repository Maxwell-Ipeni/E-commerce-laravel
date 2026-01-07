<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Services\CacheService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    protected CacheService $cacheService;

    public function __construct(CacheService $cacheService)
    {
        $this->cacheService = $cacheService;
    }

    public function index(): View
    {
        // Use cached data for better performance
        $featuredProducts = $this->cacheService->getFeaturedProducts(8);
        $newProducts = $this->cacheService->getNewProducts(4);
        $categories = $this->cacheService->getActiveCategories()->take(6);
        $popularProducts = $this->cacheService->getPopularProducts(4);

        return view('home', compact(
            'featuredProducts',
            'newProducts', 
            'categories',
            'popularProducts'
        ));
    }
}