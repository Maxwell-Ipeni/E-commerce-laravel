<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\CacheService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    protected CacheService $cacheService;

    public function __construct(CacheService $cacheService)
    {
        $this->cacheService = $cacheService;
        $this->middleware('throttle:60,1')->only(['index']);
    }

    public function index(): View
    {
        $categories = $this->cacheService->getActiveCategories();

        return view('categories.index', compact('categories'));
    }

    public function show(Request $request, string $slug): View
    {
        $category = $this->cacheService->getCategoryBySlug($slug);
        
        if (!$category || !$category->is_active) {
            abort(404);
        }

        $cacheKey = "category.products.{$category->id}." . md5($request->getQueryString());
        
        $products = Cache::remember($cacheKey, 300, function () use ($request, $category) {
            $query = $category->activeProducts()
                ->with(['categories' => function ($query) {
                    $query->select('categories.id', 'categories.name', 'categories.slug');
                }])
                ->select([
                    'id', 'name', 'slug', 'price', 'compare_price', 
                    'stock_quantity', 'images', 'description'
                ]);

            // Apply sorting
            switch ($request->get('sort', 'newest')) {
                case 'price-low':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price-high':
                    $query->orderBy('price', 'desc');
                    break;
                case 'name':
                    $query->orderBy('name', 'asc');
                    break;
                case 'popular':
                    $query->withCount('orderItems')->orderBy('order_items_count', 'desc');
                    break;
                default:
                    $query->orderBy('created_at', 'desc');
            }

            return $query->paginate(12)->withQueryString();
        });
        
        return view('categories.show', compact('category', 'products'));
    }
}