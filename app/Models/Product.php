<?php

namespace App\Models;

use Illuminate\Support\Number;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'compare_price',
        'stock_quantity',
        'is_active',
        'sku',
        'images',
        'category_id',
        'brand_id',
        'unit_id',
        'barcode',
        'purchase_price',
        'weight',
        'length',
        'width',
        'height',
        'short_description',
        'technical_specifications',
        'attributes',
        'is_featured',
        'is_digital',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'compare_price' => 'decimal:2',
            'purchase_price' => 'decimal:2',
            'stock_quantity' => 'integer',
            'weight' => 'decimal:3',
            'length' => 'decimal:2',
            'width' => 'decimal:2',
            'height' => 'decimal:2',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'is_digital' => 'boolean',
            'images' => 'array',
            'attributes' => 'array',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class)
            ->withTimestamps()
            ->withPivot('sort_order');
    }

    public function activeCategories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class)
            ->withTimestamps()
            ->withPivot('sort_order')
            ->where('categories.is_active', true);
    }

    public function primaryCategory(): BelongsToMany
    {
        return $this->belongsToMany(Category::class)
            ->withTimestamps()
            ->withPivot('sort_order')
            ->wherePivot('is_primary', true)
            ->limit(1);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function activeVariants(): HasMany
    {
        return $this->variants()->active();
    }

    public function inStockVariants(): HasMany
    {
        return $this->variants()->active()->inStock();
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_items')
            ->withPivot(['quantity', 'price', 'subtotal'])
            ->withTimestamps();
    }

    public function productAttributes(): BelongsToMany
    {
        return $this->belongsToMany(ProductAttribute::class, 'product_product_attribute')
            ->withPivot('value')
            ->withTimestamps();
    }

    public function attributes(): BelongsToMany
    {
        return $this->productAttributes();
    }

    public function getProductAttributeValue(string $attributeSlug): mixed
    {
        $attribute = $this->productAttributes()->where('slug', $attributeSlug)->first();
        return $attribute?->pivot->value;
    }

    public function hasProductAttribute(string $attributeSlug): bool
    {
        return $this->productAttributes()->where('slug', $attributeSlug)->exists();
    }

    public function setProductAttribute(string $attributeSlug, mixed $value): void
    {
        $attribute = ProductAttribute::where('slug', $attributeSlug)->first();
        if (!$attribute) {
            return;
        }

        $this->productAttributes()->syncWithoutDetaching([
            $attribute->id => ['value' => $value]
        ]);
    }

    public function removeProductAttribute(string $attributeSlug): void
{
    $attribute = ProductAttribute::where('slug', $attributeSlug)->first();
    if (!$attribute) {
        return;
    }

    $this->productAttributes()->detach($attribute->id);
}

    public function scopeByAttribute(Builder $query, string $attributeSlug, mixed $value): Builder
    {
        return $query->whereHas('productAttributes', function ($q) use ($attributeSlug, $value) {
            $q->where('slug', $attributeSlug)
              ->where('product_product_attribute.value', 'like', "%{$value}%");
        });
    }

    public function scopeByAttributes(Builder $query, array $attributes): Builder
    {
        foreach ($attributes as $slug => $value) {
            $query->whereHas('productAttributes', function ($q) use ($slug, $value) {
                $q->where('slug', $slug)
                  ->where('product_product_attribute.value', $value);
            });
        }

        return $query;
    }



    public function getTotalSoldAttribute(): int
    {
        return $this->orderItems()->sum('quantity');
    }

    public function getTotalRevenueAttribute(): float
    {
        return $this->orderItems()->sum('subtotal');
    }

    public function getAverageOrderQuantityAttribute(): float
    {
        return $this->orderItems()->avg('quantity') ?? 0;
    }

    public function isInOrders(): bool
    {
        return $this->orderItems()->exists();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeInStock(Builder $query): Builder
    {
        return $query->where('stock_quantity', '>', 0);
    }

    public function scopeByCategory(Builder $query, $categoryId): Builder
    {
        return $query->whereHas('categories', function ($q) use ($categoryId) {
            $q->where('categories.id', $categoryId)
              ->where('categories.is_active', true);
        });
    }

    public function scopePriceRange(Builder $query, $min, $max): Builder
    {
        return $query->whereBetween('price', [$min, $max]);
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        return $query->where(function ($q) use ($term) {
            $q->where('name', 'LIKE', "%{$term}%")
              ->orWhere('description', 'LIKE', "%{$term}%")
              ->orWhere('sku', 'LIKE', "%{$term}%")
              ->orWhere('short_description', 'LIKE', "%{$term}%");
        });
    }

    public function scopeByPriceRange(Builder $query, $min, $max): Builder
    {
        return $query->whereBetween('price', [$min, $max]);
    }

    public function scopeOnSale(Builder $query): Builder
    {
        return $query->whereNotNull('compare_price')
            ->whereColumn('compare_price', '>', 'price');
    }

    public function scopePopular(Builder $query): Builder
    {
        return $query->withCount(['orderItems' => function ($q) {
            $q->selectRaw('SUM(quantity)');
        }])->orderByDesc('order_items_count');
    }

    public function scopeNewest(Builder $query): Builder
    {
        return $query->orderByDesc('created_at');
    }

    public function scopeLowStock(Builder $query, int $threshold = 5): Builder
    {
        return $query->where('stock_quantity', '>', 0)
            ->where('stock_quantity', '<=', $threshold);
    }

    public function scopeOutOfStock(Builder $query): Builder
    {
        return $query->where('stock_quantity', 0);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeByBrand(Builder $query, $brandId): Builder
    {
        return $query->where('brand_id', $brandId);
    }

    public function scopeByMultipleCategories(Builder $query, array $categoryIds): Builder
    {
        return $query->whereHas('categories', function ($q) use ($categoryIds) {
            $q->whereIn('categories.id', $categoryIds)
              ->where('categories.is_active', true);
        });
    }

    public function scopeByBrands(Builder $query, array $brandIds): Builder
    {
        return $query->whereIn('brand_id', $brandIds);
    }

    public function scopeByUnit(Builder $query, $unitId): Builder
    {
        return $query->where('unit_id', $unitId);
    }

    public function scopeByUnits(Builder $query, array $unitIds): Builder
    {
        return $query->whereIn('unit_id', $unitIds);
    }

    public function scopeDigital(Builder $query): Builder
    {
        return $query->where('is_digital', true);
    }

    public function scopePhysical(Builder $query): Builder
    {
        return $query->where('is_digital', false);
    }

    public function scopeByWeight(Builder $query, $min = null, $max = null): Builder
    {
        return $query->when($min, function ($q, $min) {
                return $q->where('weight', '>=', $min);
            })
            ->when($max, function ($q, $max) {
                return $q->where('weight', '<=', $max);
            });
    }

    public function scopeFreeShipping(Builder $query, $threshold = 100): Builder
    {
        return $query->where('price', '>=', $threshold);
    }

    public function scopeRecentlyUpdated(Builder $query, $days = 30): Builder
    {
        return $query->where('updated_at', '>=', now()->subDays($days));
    }

    public function scopeBySku(Builder $query, string $sku): Builder
    {
        return $query->where('sku', 'LIKE', "%{$sku}%");
    }

    public function scopeByBarcode(Builder $query, string $barcode): Builder
    {
        return $query->where('barcode', 'LIKE', "%{$barcode}%");
    }

    public function scopeWithTotalSales(Builder $query): Builder
    {
        return $query->withSum('orderItems', 'quantity');
    }

    public function getFormattedPriceAttribute(): string
{
    return Number::currency($this->price ?? 0, 'USD');
}

public function getFormattedComparePriceAttribute(): string
{
    // Only format if it's a valid number and > 0
    if (is_numeric($this->compare_price) && $this->compare_price > 0) {
        return Number::currency($this->compare_price, 'USD');
    }

    return '';
}

    public function getHasDiscountAttribute(): bool
    {
        return $this->compare_price && $this->compare_price > $this->price;
    }

    public function getDiscountPercentageAttribute(): ?int
    {
        if (! $this->has_discount) {
            return null;
        }

        return round((($this->compare_price - $this->price) / $this->compare_price) * 100);
    }

    public function getMainImageAttribute(): ?string
    {
        return $this->images[0] ?? null;
    }

    public function getIsInStockAttribute(): bool
    {
        return $this->stock_quantity > 0;
    }

    public function isInStock(): bool
    {
        return $this->is_in_stock;
    }

    public function hasLowStock(int $threshold = 5): bool
    {
        return $this->stock_quantity > 0 && $this->stock_quantity <= $threshold;
    }

    public function decrementStock(int $quantity): bool
    {
        if ($this->stock_quantity < $quantity) {
            return false;
        }

        $this->decrement('stock_quantity', $quantity);

        if ($this->stock_quantity === 0) {
            $this->update(['is_active' => false]);
        }

        return true;
    }

    public function incrementStock(int $quantity): void
    {
        $this->increment('stock_quantity', $quantity);

        if (! $this->is_active && $this->stock_quantity > 0) {
            $this->update(['is_active' => true]);
        }
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($product) {
            if ($product->isDirty('stock_quantity')) {
                $product->is_active = $product->stock_quantity > 0;
            }
        });

        static::deleted(function ($product) {
            $product->categories()->detach();
            $product->orderItems()->delete();
        });
    }
}
