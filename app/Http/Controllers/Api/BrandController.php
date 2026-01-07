<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BrandResource;
use App\Http\Resources\ProductCollection;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class BrandController extends Controller
{
    public function index(): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        $brands = Brand::active()
            ->withCount('products')
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'description', 'logo', 'website']);

        return BrandResource::collection($brands);
    }

    public function show(Brand $brand): BrandResource|JsonResponse
    {
        if (!$brand->is_active) {
            return response()->json(['message' => 'Brand not found'], 404);
        }

        $brand->loadCount(['products', 'activeProducts']);

        return new BrandResource($brand);
    }

    public function products(Request $request, Brand $brand): ProductCollection
    {
        if (!$brand->is_active) {
            return response()->json(['message' => 'Brand not found'], 404);
        }

        $query = $brand->products()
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

        // Category filter
        if ($request->filled('categories')) {
            $categoryIds = explode(',', $request->categories);
            $query->whereHas('categories', function ($q) use ($categoryIds) {
                $q->whereIn('categories.id', $categoryIds);
            });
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