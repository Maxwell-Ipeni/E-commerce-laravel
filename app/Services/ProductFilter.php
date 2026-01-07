<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductFilter
{
    protected Builder $query;
    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
        $this->query = Product::query();
    }

    public static function apply(Request $request): Builder
    {
        return (new static($request))->applyFilters();
    }

    protected function applyFilters(): Builder
    {
        $this->query->active()->with([
            'categories' => function ($query) {
                $query->select('categories.id', 'categories.name', 'categories.slug');
            },
            'brand' => function ($query) {
                $query->select('brands.id', 'brands.name', 'brands.slug');
            },
            'unit' => function ($query) {
                $query->select('units.id', 'units.name', 'units.code');
            }
        ]);

        $this->applySearchFilter()
            ->applyCategoryFilter()
            ->applyBrandFilter()
            ->applyUnitFilter()
            ->applyPriceRangeFilter()
            ->applyStockStatusFilter()
            ->applySaleFilter()
            ->applyFeaturedFilter()
            ->applyDigitalFilter()
            ->applyWeightFilter()
            ->applyFreeShippingFilter()
            ->applySorting();

        return $this->query;
    }

    protected function applySearchFilter(): self
    {
        if ($this->request->filled('search')) {
            $term = $this->request->input('search');
            $this->query->search($term);
        }

        return $this;
    }

    protected function applyCategoryFilter(): self
    {
        if ($this->request->filled('categories')) {
            $categoryIds = explode(',', $this->request->input('categories'));
            $this->query->byMultipleCategories($categoryIds);
        }

        return $this;
    }

    protected function applyBrandFilter(): self
    {
        if ($this->request->filled('brands')) {
            $brandIds = explode(',', $this->request->input('brands'));
            $this->query->byBrands($brandIds);
        }

        return $this;
    }

    protected function applyUnitFilter(): self
    {
        if ($this->request->filled('units')) {
            $unitIds = explode(',', $this->request->input('units'));
            $this->query->byUnits($unitIds);
        }

        return $this;
    }

    protected function applyPriceRangeFilter(): self
    {
        if ($this->request->filled('min_price')) {
            $minPrice = (float) $this->request->input('min_price');
            $this->query->where('price', '>=', $minPrice);
        }

        if ($this->request->filled('max_price')) {
            $maxPrice = (float) $this->request->input('max_price');
            $this->query->where('price', '<=', $maxPrice);
        }

        return $this;
    }

    protected function applyStockStatusFilter(): self
    {
        if ($this->request->boolean('in_stock')) {
            $this->query->inStock();
        }

        return $this;
    }

    protected function applySaleFilter(): self
    {
        if ($this->request->boolean('on_sale')) {
            $this->query->onSale();
        }

        return $this;
    }

    protected function applyFeaturedFilter(): self
    {
        if ($this->request->boolean('featured')) {
            $this->query->featured();
        }

        return $this;
    }

    protected function applyDigitalFilter(): self
    {
        if ($this->request->filled('type')) {
            if ($this->request->input('type') === 'digital') {
                $this->query->digital();
            } elseif ($this->request->input('type') === 'physical') {
                $this->query->physical();
            }
        }

        return $this;
    }

    protected function applyWeightFilter(): self
    {
        if ($this->request->filled('min_weight')) {
            $minWeight = (float) $this->request->input('min_weight');
            $this->query->where('weight', '>=', $minWeight);
        }

        if ($this->request->filled('max_weight')) {
            $maxWeight = (float) $this->request->input('max_weight');
            $this->query->where('weight', '<=', $maxWeight);
        }

        return $this;
    }

    protected function applyFreeShippingFilter(): self
    {
        if ($this->request->boolean('free_shipping')) {
            $this->query->freeShipping();
        }

        return $this;
    }

    protected function applySorting(): self
    {
        $sort = $this->request->get('sort', 'newest');

        return match ($sort) {
            'price-low' => $this->sortByPrice('asc'),
            'price-high' => $this->sortByPrice('desc'),
            'name' => $this->sortByName(),
            'popular' => $this->sortByPopularity(),
            'featured' => $this->sortByFeatured(),
            'oldest' => $this->sortByOldest(),
            'updated' => $this->sortByRecentlyUpdated(),
            default => $this->sortByNewest(),
        };
    }

    protected function sortByPrice(string $direction): self
    {
        $this->query->orderBy('price', $direction);
        return $this;
    }

    protected function sortByName(): self
    {
        $this->query->orderBy('name', 'asc');
        return $this;
    }

    protected function sortByPopularity(): self
    {
        $this->query->withCount('orderItems')
              ->orderByDesc('order_items_count');
        return $this;
    }

    protected function sortByFeatured(): self
    {
        $this->query->orderBy('is_featured', 'desc')
              ->orderByDesc('created_at');
        return $this;
    }

    protected function sortByOldest(): self
    {
        $this->query->orderBy('created_at', 'asc');
        return $this;
    }

    protected function sortByRecentlyUpdated(): self
    {
        $this->query->orderByDesc('updated_at');
        return $this;
    }

    protected function sortByNewest(): self
    {
        $this->query->orderByDesc('created_at');
        return $this;
    }

    public function getQuery(): Builder
    {
        return $this->query;
    }

    /**
     * Get available filter options for the current query context
     */
    public function getFilterOptions(): array
    {
        $baseQuery = clone $this->query;

        return [
            'categories' => $this->getCategoryOptions($baseQuery),
            'brands' => $this->getBrandOptions($baseQuery),
            'units' => $this->getUnitOptions($baseQuery),
            'price_ranges' => $this->getPriceRangeOptions($baseQuery),
            'attributes' => $this->getAttributeOptions($baseQuery),
            'stock_status' => $this->getStockStatusOptions(),
            'sorting' => $this->getSortingOptions(),
        ];
    }

    protected function getCategoryOptions(Builder $query): array
    {
        return \App\Models\Category::active()
            ->whereHas('activeProducts', function ($q) use ($query) {
                $q->where(function ($subQuery) use ($query) {
                    $this->applyQueryConditions($subQuery, $query);
                });
            })
            ->withCount(['activeProducts' => function ($q) use ($query) {
                $q->where(function ($subQuery) use ($query) {
                    $this->applyQueryConditions($subQuery, $query);
                });
            }])
            ->ordered()
            ->get(['id', 'name', 'slug'])
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'count' => $category->active_products_count,
                ];
            })
            ->toArray();
    }

    protected function getBrandOptions(Builder $query): array
    {
        return \App\Models\Brand::active()
            ->whereHas('activeProducts', function ($q) use ($query) {
                $q->where(function ($subQuery) use ($query) {
                    $this->applyQueryConditions($subQuery, $query);
                });
            })
            ->withCount(['activeProducts' => function ($q) use ($query) {
                $q->where(function ($subQuery) use ($query) {
                    $this->applyQueryConditions($subQuery, $query);
                });
            }])
            ->ordered()
            ->get(['id', 'name', 'slug'])
            ->map(function ($brand) {
                return [
                    'id' => $brand->id,
                    'name' => $brand->name,
                    'slug' => $brand->slug,
                    'count' => $brand->active_products_count,
                ];
            })
            ->toArray();
    }

    protected function getUnitOptions(Builder $query): array
    {
        return \App\Models\Unit::active()
            ->whereHas('products', function ($q) use ($query) {
                $q->where(function ($subQuery) use ($query) {
                    $this->applyQueryConditions($subQuery, $query);
                });
            })
            ->withCount(['products' => function ($q) use ($query) {
                $q->where(function ($subQuery) use ($query) {
                    $this->applyQueryConditions($subQuery, $query);
                });
            }])
            ->orderBy('name')
            ->get(['id', 'name', 'code'])
            ->map(function ($unit) {
                return [
                    'id' => $unit->id,
                    'name' => $unit->name,
                    'code' => $unit->code,
                    'count' => $unit->products_count,
                ];
            })
            ->toArray();
    }

    protected function getPriceRangeOptions(Builder $query): array
    {
        $minPrice = $query->min('price') ?? 0;
        $maxPrice = $query->max('price') ?? 0;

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
        ];
    }

    protected function getStockStatusOptions(): array
    {
        return [
            ['value' => 'in_stock', 'label' => 'In Stock', 'count' => Product::active()->inStock()->count()],
            ['value' => 'on_sale', 'label' => 'On Sale', 'count' => Product::active()->onSale()->count()],
            ['value' => 'featured', 'label' => 'Featured', 'count' => Product::active()->featured()->count()],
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
            ['value' => 'featured', 'label' => 'Featured'],
            ['value' => 'oldest', 'label' => 'Oldest First'],
            ['value' => 'updated', 'label' => 'Recently Updated'],
        ];
    }

    protected function applyQueryConditions(Builder $subQuery, Builder $originalQuery): void
    {
        $subQuery->whereRaw('1=1');
        
        if (isset($originalQuery->wheres)) {
            foreach ($originalQuery->wheres as $where) {
                if (isset($where['column']) && str_starts_with($where['column'], 'products.')) {
                    $subQuery->where($where['column'], $where['operator'] ?? '=', $where['value'] ?? null);
                }
            }
        }
    }
}