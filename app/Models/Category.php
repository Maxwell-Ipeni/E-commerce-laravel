<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Category extends Model
{
    /** @use HasFactory<\Database\Factories\CategoryFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)
            ->withTimestamps()
            ->withPivot('sort_order');
    }

    public function activeProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)
            ->withTimestamps()
            ->withPivot('sort_order')
            ->active();
    }

    public function inStockProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)
            ->withTimestamps()
            ->withPivot('sort_order')
            ->active()
            ->inStock();
    }

    public function featuredProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)
            ->withTimestamps()
            ->withPivot('sort_order')
            ->wherePivot('is_featured', true)
            ->active()
            ->inStock();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function scopeByName(Builder $query, string $name): Builder
    {
        return $query->where('name', 'LIKE', "%{$name}%");
    }

    public function scopeWithProducts(Builder $query): Builder
    {
        return $query->withCount('activeProducts');
    }

    public function scopeByProductCount(Builder $query, string $direction = 'desc'): Builder
    {
        return $query->withCount('activeProducts')
            ->orderBy("active_products_count", $direction);
    }

    public function getProductCountAttribute(): int
    {
        return $this->products()->count();
    }

    public function getActiveProductCountAttribute(): int
    {
        return $this->activeProducts()->count();
    }

    public function getInStockProductCountAttribute(): int
    {
        return $this->inStockProducts()->count();
    }

    public function getTotalProductValueAttribute(): float
    {
        return $this->activeProducts()->sum('price');
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/'.$this->image) : null;
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }
}
