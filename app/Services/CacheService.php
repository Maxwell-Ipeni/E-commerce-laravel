<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use App\Models\Product;
use App\Models\Category;

class CacheService
{
    protected const CACHE_TTL = 3600; // 1 hour
    protected const CACHE_TTL_LONG = 86400; // 24 hours

    public function getActiveProducts(): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::remember('products.active', self::CACHE_TTL, function () {
            return Product::active()
                ->inStock()
                ->with(['categories' => function ($query) {
                    $query->select('categories.id', 'categories.name', 'categories.slug');
                }])
                ->select([
                    'products.id', 
                    'products.name', 
                    'products.slug', 
                    'products.price', 
                    'products.compare_price', 
                    'products.stock_quantity',
                    'products.images',
                    'products.description'
                ])
                ->orderBy('products.created_at', 'desc')
                ->get();
        });
    }

    public function getFeaturedProducts(int $limit = 8): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::remember("products.featured.{$limit}", self::CACHE_TTL, function () use ($limit) {
            return Product::active()
                ->inStock()
                ->with('categories')
                ->select(['id', 'name', 'slug', 'price', 'compare_price', 'stock_quantity', 'images'])
                ->limit($limit)
                ->get();
        });
    }

    public function getPopularProducts(int $limit = 4): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::remember("products.popular.{$limit}", self::CACHE_TTL, function () use ($limit) {
            return Product::active()
                ->inStock()
                ->withCount('orderItems')
                ->with('categories')
                ->select(['id', 'name', 'slug', 'price', 'compare_price', 'stock_quantity', 'images'])
                ->orderBy('order_items_count', 'desc')
                ->limit($limit)
                ->get();
        });
    }

    public function getNewProducts(int $limit = 4): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::remember("products.new.{$limit}", self::CACHE_TTL, function () use ($limit) {
            return Product::active()
                ->inStock()
                ->with('categories')
                ->select(['id', 'name', 'slug', 'price', 'compare_price', 'stock_quantity', 'images'])
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get();
        });
    }

    public function getActiveCategories(): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::remember('categories.active', self::CACHE_TTL_LONG, function () {
            return Category::active()
                ->withCount(['activeProducts' => function ($query) {
                    $query->where('is_active', true)->where('stock_quantity', '>', 0);
                }])
                ->select(['id', 'name', 'slug', 'description', 'image', 'sort_order'])
                ->ordered()
                ->get();
        });
    }

    public function getProductBySlug(string $slug): ?Product
    {
        return Cache::remember("product.slug.{$slug}", self::CACHE_TTL, function () use ($slug) {
            return Product::where('slug', $slug)
                ->with(['categories', 'orderItems'])
                ->first();
        });
    }

    public function getCategoryBySlug(string $slug): ?Category
    {
        return Cache::remember("category.slug.{$slug}", self::CACHE_TTL_LONG, function () use ($slug) {
            return Category::where('slug', $slug)
                ->withCount('activeProducts')
                ->first();
        });
    }

    public function getRelatedProducts(Product $product, int $limit = 4): \Illuminate\Database\Eloquent\Collection
    {
        $cacheKey = "products.related.{$product->id}.{$limit}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($product, $limit) {
            return Product::active()
                ->inStock()
                ->whereHas('categories', function ($query) use ($product) {
                    $query->whereIn('categories.id', $product->categories->pluck('id'));
                })
                ->where('id', '!=', $product->id)
                ->with('categories')
                ->select(['id', 'name', 'slug', 'price', 'compare_price', 'stock_quantity', 'images'])
                ->limit($limit)
                ->get();
        });
    }

    public function getProductByCategory(Category $category, int $limit = 12): \Illuminate\Database\Eloquent\Collection
    {
        $cacheKey = "products.category.{$category->id}.{$limit}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($category, $limit) {
            return $category->activeProducts()
                ->with('categories')
                ->select(['id', 'name', 'slug', 'price', 'compare_price', 'stock_quantity', 'images'])
                ->limit($limit)
                ->get();
        });
    }

    public function clearProductCache(int $productId = null): void
    {
        if ($productId) {
            $product = Product::find($productId);
            if ($product) {
                // Clear pattern-based caches for filtered products
                $this->clearCacheByPattern('products.filtered.');
                $this->clearCacheByPattern('products.search.');
                
                $keys = [
                    'products.active',
                    'products.featured.8',
                    'products.popular.4',
                    'products.new.4',
                    "product.slug.{$product->slug}",
                ];

                foreach ($keys as $key) {
                    Cache::forget($key);
                }

                // Clear related products cache
                foreach ($product->categories as $category) {
                    Cache::forget("products.related.{$product->id}.4");
                    Cache::forget("products.category.{$category->id}.12");
                }
            }
        } else {
            // Clear all product-related caches
            $this->clearCacheByPattern('products.');
            Cache::forget('categories.active');
        }
    }

    public function clearCategoryCache(int $categoryId = null): void
    {
        if ($categoryId) {
            $category = Category::find($categoryId);
            if ($category) {
                Cache::forget("category.slug.{$category->slug}");
                Cache::forget('categories.active');
            }
        } else {
            Cache::forget('categories.active');
        }
    }

    public function clearAll(): void
    {
        Cache::flush();
    }

    public function warmUpCache(): void
    {
        $this->getActiveProducts();
        $this->getActiveCategories();
        $this->getFeaturedProducts();
        $this->getPopularProducts();
        $this->getNewProducts();
    }

    protected function clearCacheByPattern(string $pattern): void
    {
        if (function_exists('cache')) {
            $cacheStore = cache()->store();
            
            // For Redis, we can use pattern matching
            if (method_exists($cacheStore, 'getRedis')) {
                $redis = $cacheStore->getRedis();
                $keys = $redis->keys("*{$pattern}*");
                if (!empty($keys)) {
                    $redis->del($keys);
                }
            }
        }
    }

    public function getFilteredProducts(array $filters = [], int $page = 1): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $cacheKey = 'products.filtered.' . md5(json_encode([
            'filters' => $filters,
            'page' => $page
        ]));

        return Cache::remember($cacheKey, 600, function () use ($filters) {
            $query = Product::active()
                ->with(['categories' => function ($query) {
                    $query->select('categories.id', 'categories.name', 'categories.slug')
                          ->where('categories.is_active', true);
                }])
                ->select([
                    'id', 'name', 'slug', 'price', 'compare_price', 
                    'stock_quantity', 'images', 'description', 'created_at'
                ]);

            // Apply filters
            if (!empty($filters['search'])) {
                $query->search($filters['search']);
            }

            if (!empty($filters['categories'])) {
                $categoryIds = is_array($filters['categories']) ? $filters['categories'] : explode(',', $filters['categories']);
                $query->byMultipleCategories($categoryIds);
            }

            if (!empty($filters['min_price'])) {
                $query->where('price', '>=', (float) $filters['min_price']);
            }

            if (!empty($filters['max_price'])) {
                $query->where('price', '<=', (float) $filters['max_price']);
            }

            if (!empty($filters['in_stock'])) {
                $query->inStock();
            }

            if (!empty($filters['on_sale'])) {
                $query->onSale();
            }

            if (!empty($filters['featured'])) {
                $query->featured();
            }

            // Apply sorting
            $sortBy = $filters['sort'] ?? 'newest';
            switch ($sortBy) {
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
                    $query->withTotalSales()->orderByDesc('order_items_sum_quantity');
                    break;
                default:
                    $query->orderByDesc('created_at');
            }

            return $query->paginate(12);
        });
    }
}