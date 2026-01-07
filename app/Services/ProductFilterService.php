<?php

namespace App\Services;

use App\Http\Requests\ProductFilterRequest;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class ProductFilterService
{
    protected array $filterOptions = [];
    protected array $activeFilters = [];

    public function getFilteredProducts(ProductFilterRequest $request): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $cacheKey = 'products.filtered.' . md5($request->getQueryString());
        
        return Cache::remember($cacheKey, 300, function () use ($request) {
            $query = Product::active()
                ->with(['categories' => function ($query) {
                    $query->select('categories.id', 'categories.name', 'categories.slug');
                }])
                ->with(['brand:id,name,slug', 'unit:id,name,code'])
                ->select([
                    'id', 'name', 'slug', 'price', 'compare_price', 
                    'stock_quantity', 'images', 'description', 'created_at',
                    'brand_id', 'unit_id', 'weight', 'attributes', 'is_featured', 'is_digital'
                ]);

            $this->applyFilters($query, $request);
            $this->setActiveFilters($request);

            return $query->paginate($request->getValidatedPerPage())->withQueryString();
        });
    }

    public function getFilterOptions(Request $request): array
    {
        $cacheKey = 'filter.options.' . md5($request->getQueryString());
        
        return Cache::remember($cacheKey, 600, function () use ($request) {
            $baseQuery = Product::active();

            // Apply existing filters to get contextual filter options
            $this->applyContextualFilters($baseQuery, $request);

            return [
                'categories' => $this->getCategoryOptions($baseQuery),
                'price_ranges' => $this->getPriceRangeOptions($baseQuery),
                'attributes' => $this->getAttributeOptions($baseQuery),
                'stock_status' => $this->getStockStatusOptions(),
                'sorting' => $this->getSortingOptions(),
            ];
        });
    }

    public function getActiveFilters(): array
    {
        return $this->activeFilters;
    }

    protected function applyFilters(Builder $query, ProductFilterRequest $request): void
    {
        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Category filter
        if ($request->filled('categories')) {
            $categoryIds = $request->getValidatedCategories();
            if (!empty($categoryIds)) {
                $query->whereHas('categories', function ($q) use ($categoryIds) {
                    $q->whereIn('categories.id', $categoryIds);
                });
            }
        }

        // Brand filter
        if ($request->filled('brands')) {
            $brandIds = $request->getValidatedBrands();
            if (!empty($brandIds)) {
                $query->whereIn('brand_id', $brandIds);
            }
        }

        // Unit filter
        if ($request->filled('units')) {
            $unitIds = $request->getValidatedUnits();
            if (!empty($unitIds)) {
                $query->whereIn('unit_id', $unitIds);
            }
        }

        // Price range
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Weight range
        if ($request->filled('min_weight')) {
            $query->where('weight', '>=', $request->min_weight);
        }
        if ($request->filled('max_weight')) {
            $query->where('weight', '<=', $request->max_weight);
        }

        // Stock status
        if ($request->boolean('in_stock')) {
            $query->inStock();
        }

        // Featured products
        if ($request->boolean('featured')) {
            $query->featured();
        }

        // On sale
        if ($request->boolean('on_sale')) {
            $query->onSale();
        }

        // Digital products
        if ($request->boolean('digital')) {
            $query->digital();
        }

        // Free shipping (assuming threshold of $100)
        if ($request->boolean('free_shipping')) {
            $query->freeShipping();
        }

        // Rating filter
        if ($request->filled('rating')) {
            $query->where('rating', '>=', $request->rating);
        }

        // Product attributes (sizes, colors, materials)
        $this->applyAttributeFilters($query, $request);

        // Apply sorting
        $this->applySorting($query, $request);
    }

    protected function applyContextualFilters(Builder $query, Request $request): void
    {
        // Apply filters except the one we're getting options for
        // This ensures filter options are contextual to current selection

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('categories')) {
            $categoryIds = explode(',', $request->categories);
            $query->whereHas('categories', function ($q) use ($categoryIds) {
                $q->whereIn('categories.id', $categoryIds);
            });
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->boolean('in_stock')) {
            $query->inStock();
        }

        if ($request->boolean('on_sale')) {
            $query->onSale();
        }

        $this->applyAttributeFilters($query, $request);
    }

    protected function applyAttributeFilters(Builder $query, ProductFilterRequest $request): void
    {
        // Size filter
        if ($request->filled('sizes')) {
            $sizes = $request->getValidatedSizes();
            if (!empty($sizes)) {
                $query->where(function ($q) use ($sizes) {
                    foreach ($sizes as $size) {
                        $q->orWhereJsonContains('attributes->sizes', $size);
                    }
                });
            }
        }

        // Color filter
        if ($request->filled('colors')) {
            $colors = $request->getValidatedColors();
            if (!empty($colors)) {
                $query->where(function ($q) use ($colors) {
                    foreach ($colors as $color) {
                        $q->orWhereJsonContains('attributes->colors', $color);
                    }
                });
            }
        }

        // Material filter
        if ($request->filled('materials')) {
            $materials = $request->getValidatedMaterials();
            if (!empty($materials)) {
                $query->where(function ($q) use ($materials) {
                    foreach ($materials as $material) {
                        $q->orWhereJsonContains('attributes->materials', $material);
                    }
                });
            }
        }
    }

    protected function applySorting(Builder $query, ProductFilterRequest $request): void
    {
        switch ($request->getValidatedSort()) {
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
                $query->withCount(['orderItems' => function ($q) {
                    $q->selectRaw('SUM(quantity)');
                }])->orderBy('order_items_count', 'desc');
                break;
            case 'rating':
                $query->orderBy('rating', 'desc')->orderBy('review_count', 'desc');
                break;
            case 'discount':
                $query->whereNotNull('compare_price')
                    ->orderByRaw('(compare_price - price) / compare_price DESC');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }
    }

    protected function getCategoryOptions(Builder $query): Collection
    {
        return Category::active()
            ->whereHas('activeProducts', function ($q) use ($query) {
                // Apply the same filters as the main query
                $q->where(function ($subQuery) use ($query) {
                    $subQuery->whereRaw('1=1'); // Start with always true condition
                    
                    if ($query->wheres) {
                        foreach ($query->wheres as $where) {
                            if (isset($where['column']) && str_starts_with($where['column'], 'products.')) {
                                $subQuery->where($where['column'], $where['operator'] ?? '=', $where['value'] ?? null);
                            }
                        }
                    }
                });
            })
            ->withCount(['activeProducts' => function ($q) use ($query) {
                $q->where(function ($subQuery) use ($query) {
                    $subQuery->whereRaw('1=1');
                    
                    if ($query->wheres) {
                        foreach ($query->wheres as $where) {
                            if (isset($where['column']) && str_starts_with($where['column'], 'products.')) {
                                $subQuery->where($where['column'], $where['operator'] ?? '=', $where['value'] ?? null);
                            }
                        }
                    }
                });
            }])
            ->ordered()
            ->get(['id', 'name', 'slug']);
    }

    protected function getPriceRangeOptions(Builder $query): array
    {
        $minPrice = $query->min('price');
        $maxPrice = $query->max('price');

        $ranges = [
            ['min' => 0, 'max' => 25, 'label' => 'Under $25'],
            ['min' => 25, 'max' => 50, 'label' => '$25 - $50'],
            ['min' => 50, 'max' => 100, 'label' => '$50 - $100'],
            ['min' => 100, 'max' => 200, 'label' => '$100 - $200'],
            ['min' => 200, 'max' => 500, 'label' => '$200 - $500'],
            ['min' => 500, 'max' => null, 'label' => 'Over $500'],
        ];

        return [
            'min' => $minPrice,
            'max' => $maxPrice,
            'ranges' => array_filter($ranges, function ($range) use ($minPrice, $maxPrice) {
                return ($range['max'] === null || $range['max'] >= $minPrice) && 
                       ($range['min'] <= $maxPrice);
            }),
        ];
    }

    protected function getAttributeOptions(Builder $query): array
    {
        // Get all possible attribute values from the JSON column
        $products = $query->get(['attributes']);
        
        $sizes = collect();
        $colors = collect();
        $materials = collect();

        foreach ($products as $product) {
            $attributes = $product->attributes ?? [];
            
            if (isset($attributes['sizes']) && is_array($attributes['sizes'])) {
                $sizes = $sizes->merge($attributes['sizes']);
            }
            
            if (isset($attributes['colors']) && is_array($attributes['colors'])) {
                $colors = $colors->merge($attributes['colors']);
            }
            
            if (isset($attributes['materials']) && is_array($attributes['materials'])) {
                $materials = $materials->merge($attributes['materials']);
            }
        }

        return [
            'sizes' => $sizes->unique()->sort()->values(),
            'colors' => $colors->unique()->sort()->values(),
            'materials' => $materials->unique()->sort()->values(),
            'brands' => Brand::active()
                ->whereHas('activeProducts', function ($q) use ($query) {
                    $q->where(function ($subQuery) use ($query) {
                        $subQuery->whereRaw('1=1');
                        
                        if ($query->wheres) {
                            foreach ($query->wheres as $where) {
                                if (isset($where['column']) && str_starts_with($where['column'], 'products.')) {
                                    $subQuery->where($where['column'], $where['operator'] ?? '=', $where['value'] ?? null);
                                }
                            }
                        }
                    });
                })
                ->withCount(['activeProducts' => function ($q) use ($query) {
                    $q->where(function ($subQuery) use ($query) {
                        $subQuery->whereRaw('1=1');
                        
                        if ($query->wheres) {
                            foreach ($query->wheres as $where) {
                                if (isset($where['column']) && str_starts_with($where['column'], 'products.')) {
                                    $subQuery->where($where['column'], $where['operator'] ?? '=', $where['value'] ?? null);
                                }
                            }
                        }
                    });
                }])
                ->ordered()
                ->get(['id', 'name', 'slug']),
            'units' => Unit::active()
                ->whereHas('products', function ($q) use ($query) {
                    $q->where(function ($subQuery) use ($query) {
                        $subQuery->whereRaw('1=1');
                        
                        if ($query->wheres) {
                            foreach ($query->wheres as $where) {
                                if (isset($where['column']) && str_starts_with($where['column'], 'products.')) {
                                    $subQuery->where($where['column'], $where['operator'] ?? '=', $where['value'] ?? null);
                                }
                            }
                        }
                    });
                })
                ->withCount(['products' => function ($q) use ($query) {
                    $q->where(function ($subQuery) use ($query) {
                        $subQuery->whereRaw('1=1');
                        
                        if ($query->wheres) {
                            foreach ($query->wheres as $where) {
                                if (isset($where['column']) && str_starts_with($where['column'], 'products.')) {
                                    $subQuery->where($where['column'], $where['operator'] ?? '=', $where['value'] ?? null);
                                }
                            }
                        }
                    });
                }])
                ->orderBy('name')
                ->get(['id', 'name', 'code']),
        ];
    }

    protected function getStockStatusOptions(): array
    {
        return [
            ['value' => 'in_stock', 'label' => 'In Stock', 'count' => Product::active()->inStock()->count()],
            ['value' => 'on_sale', 'label' => 'On Sale', 'count' => Product::active()->onSale()->count()],
        ];
    }

    protected function getSortingOptions(): array
    {
        return [
            ['value' => 'newest', 'label' => 'Newest First'],
            ['value' => 'price-low', 'label' => 'Price: Low to High'],
            ['value' => 'price-high', 'label' => 'Price: High to Low'],
            ['value' => 'name', 'label' => 'Name: A to Z'],
            ['value' => 'popular', 'label' => 'Most Popular'],
            ['value' => 'rating', 'label' => 'Highest Rated'],
            ['value' => 'discount', 'label' => 'Biggest Discount'],
        ];
    }

    protected function setActiveFilters(ProductFilterRequest $request): void
    {
        $this->activeFilters = [];

        if ($request->filled('search')) {
            $this->activeFilters['search'] = $request->search;
        }

        if ($request->filled('categories')) {
            $this->activeFilters['categories'] = $request->getValidatedCategories();
        }

        if ($request->filled('brands')) {
            $this->activeFilters['brands'] = $request->getValidatedBrands();
        }

        if ($request->filled('units')) {
            $this->activeFilters['units'] = $request->getValidatedUnits();
        }

        if ($request->filled('min_price') || $request->filled('max_price')) {
            $this->activeFilters['price_range'] = [
                'min' => $request->min_price,
                'max' => $request->max_price,
            ];
        }

        if ($request->filled('min_weight') || $request->filled('max_weight')) {
            $this->activeFilters['weight_range'] = [
                'min' => $request->min_weight,
                'max' => $request->max_weight,
            ];
        }

        if ($request->boolean('in_stock')) {
            $this->activeFilters['in_stock'] = true;
        }

        if ($request->boolean('on_sale')) {
            $this->activeFilters['on_sale'] = true;
        }

        if ($request->boolean('featured')) {
            $this->activeFilters['featured'] = true;
        }

        if ($request->boolean('digital')) {
            $this->activeFilters['digital'] = true;
        }

        if ($request->boolean('free_shipping')) {
            $this->activeFilters['free_shipping'] = true;
        }

        if ($request->filled('rating')) {
            $this->activeFilters['rating'] = $request->rating;
        }

        foreach (['sizes', 'colors', 'materials'] as $attribute) {
            if ($request->filled($attribute)) {
                $method = 'getValidated' . ucfirst($attribute);
                $this->activeFilters[$attribute] = $request->$method();
            }
        }

        if ($request->filled('sort') && $request->getValidatedSort() !== 'newest') {
            $this->activeFilters['sort'] = $request->getValidatedSort();
        }
    }

    public function clearAllFilters(): array
    {
        $this->activeFilters = [];
        return [
            'message' => 'All filters cleared',
            'filters' => $this->activeFilters,
        ];
    }
}