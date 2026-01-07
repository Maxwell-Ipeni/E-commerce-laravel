<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\CategoryCollection;
use App\Http\Resources\ProductCollection;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(): CategoryCollection
    {
        $categories = Category::active()
            ->withCount('products')
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'description', 'image']);

        return new CategoryCollection($categories);
    }

    public function show(Category $category): CategoryResource
    {
        if (!$category->is_active) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        $category->loadCount('products');

        return new CategoryResource($category);
    }

    public function products(Request $request, Category $category): ProductCollection
    {
        if (!$category->is_active) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        $query = $category->products()
            ->active()
            ->with(['categories' => function ($query) {
                $query->select('categories.id', 'categories.name', 'categories.slug');
            }])
            ->select([
                'products.id', 'products.name', 'products.slug', 'products.price', 
                'products.compare_price', 'products.stock_quantity', 'products.images', 
                'products.description', 'products.created_at'
            ]);

        // Apply product filters
        $this->applyProductFilters($query, $request);

        $products = $query->paginate($request->get('per_page', 12))
            ->withQueryString();

        return new ProductCollection($products);
    }

    protected function applyProductFilters($query, Request $request): void
    {
        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Price range
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Stock status
        if ($request->boolean('in_stock')) {
            $query->inStock();
        }

        // On sale
        if ($request->boolean('on_sale')) {
            $query->onSale();
        }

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
    }
}