<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Http\Resources\ProductCollection;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    public function index(Request $request): ProductCollection
    {
        $query = Product::active()
            ->with([
                'categories' => function ($query) {
                    $query->select('categories.id', 'categories.name', 'categories.slug');
                },
                'brand' => function ($query) {
                    $query->select('brands.id', 'brands.name', 'brands.slug');
                }
            ])
            ->select([
                'id', 'name', 'slug', 'price', 'compare_price', 
                'stock_quantity', 'images', 'description', 'created_at',
                'brand_id'
            ]);

        // Apply filters
        $this->applyFilters($query, $request);

        $products = $query->paginate($request->get('per_page', 12))
            ->withQueryString();

        return new ProductCollection($products);
    }

    public function show(Product $product): ProductResource|JsonResponse
    {
        if (!$product->is_active) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        $product->load([
            'categories' => function ($query) {
                $query->select('categories.id', 'categories.name', 'categories.slug');
            },
            'brand' => function ($query) {
                $query->select('brands.id', 'brands.name', 'brands.slug');
            },
            'variants' => function ($query) {
                $query->active();
            }
        ]);

        return new ProductResource($product);
    }

    public function search(Request $request): AnonymousResourceCollection
    {
        $request->validate([
            'q' => 'required|string|max:255'
        ]);

        $products = Product::active()
            ->search($request->q)
            ->with([
                'categories' => function ($query) {
                    $query->select('categories.id', 'categories.name', 'categories.slug');
                },
                'brand' => function ($query) {
                    $query->select('brands.id', 'brands.name', 'brands.slug');
                }
            ])
            ->select([
                'id', 'name', 'slug', 'price', 'compare_price', 
                'stock_quantity', 'images', 'description', 'brand_id'
            ])
            ->paginate($request->get('per_page', 12))
            ->withQueryString();

        return ProductResource::collection($products);
    }

    public function featured(Request $request): AnonymousResourceCollection
    {
        $products = Product::active()
            ->inStock()
            ->with([
                'categories' => function ($query) {
                    $query->select('categories.id', 'categories.name', 'categories.slug');
                },
            ])
            ->select([
                'id', 'name', 'slug', 'price', 'compare_price', 
                'stock_quantity', 'images', 'description'
            ])
            ->latest()
            ->take($request->get('limit', 8))
            ->get();

        return ProductResource::collection($products);
    }

    protected function applyFilters($query, Request $request): void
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

        // Brand filter
        if ($request->filled('brands')) {
            $brandIds = explode(',', $request->brands);
            $query->whereIn('brand_id', $brandIds);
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