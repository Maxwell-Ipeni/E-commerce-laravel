<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductFilterRequest;
use App\Http\Resources\ProductIndexResource;
use App\Http\Resources\ProductShowResource;
use App\Models\Product;
use App\Models\Category;
use App\Services\CacheService;
use App\Services\ProductFilter;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{
    protected CacheService $cacheService;

    public function __construct(CacheService $cacheService)
    {
        $this->cacheService = $cacheService;
        $this->middleware('throttle:60,1')->only(['search', 'index']);
    }

    public function index(ProductFilterRequest $request): View
    {
        // Generate cache key based on all relevant filters and pagination
        $cacheKey = 'products.filtered.' . md5(json_encode([
            'query' => $request->getQueryString(),
            'page' => $request->get('page', 1)
        ]));
        
        $products = Cache::remember($cacheKey, 600, function () use ($request) {
            $query = ProductFilter::apply($request);

            return $query->select([
                'id', 'name', 'slug', 'price', 'compare_price', 
                'stock_quantity', 'images', 'description', 'created_at', 'updated_at',
                'is_featured', 'is_digital', 'brand_id', 'unit_id', 'weight'
            ])->paginate($request->getValidatedPerPage())->withQueryString();
        });

        $categories = $this->cacheService->getActiveCategories();

        return view('products.index', compact('products', 'categories'));
    }

    public function show(string $slug): View
    {
        // Use cached product data
        $product = $this->cacheService->getProductBySlug($slug);
        
        if (!$product || !$product->is_active) {
            abort(404);
        }

        // Get related products
        $relatedProducts = $this->cacheService->getRelatedProducts($product, 4);

        return view('products.show', compact('product', 'relatedProducts'));
    }

    public function search(ProductFilterRequest $request): View
    {
        $cacheKey = 'products.search.' . md5(json_encode([
            'query' => $request->input('search', ''),
            'page' => $request->get('page', 1)
        ]));
        
        $products = Cache::remember($cacheKey, 600, function () use ($request) {
            $query = ProductFilter::apply($request);

            return $query->select([
                'id', 'name', 'slug', 'price', 'compare_price', 
                'stock_quantity', 'images', 'description', 'created_at', 'updated_at',
                'is_featured', 'is_digital', 'brand_id', 'unit_id', 'weight'
            ])->paginate($request->getValidatedPerPage())->withQueryString();
        });

        return view('search', [
            'products' => $products,
            'categories' => $this->cacheService->getActiveCategories()
        ]);
    }



    /**
     * API endpoint for product filtering
     */
    public function apiIndex(ProductFilterRequest $request): JsonResponse
    {
        $query = ProductFilter::apply($request);

        $products = $query->paginate($request->getValidatedPerPage());

        return response()->json([
            'data' => ProductIndexResource::collection($products->items()),
            'meta' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
                'from' => $products->firstItem(),
                'to' => $products->lastItem(),
            ],
            'links' => [
                'first' => $products->url(1),
                'last' => $products->url($products->lastPage()),
                'prev' => $products->previousPageUrl(),
                'next' => $products->nextPageUrl(),
            ],
        ]);
    }

    /**
     * API endpoint for single product
     */
    public function apiShow(string $slug): JsonResponse
    {
        $product = Product::with(['categories', 'brand', 'unit'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return response()->json([
            'data' => new ProductShowResource($product),
        ]);
    }
}