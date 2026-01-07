<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ProductComparison extends Model
{
    /** @use HasFactory<\Database\Factories\ProductComparisonFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
        'name',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)
            ->withTimestamps()
            ->orderBy('name');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeForSession($query, $sessionId)
    {
        return $query->where('session_id', $sessionId);
    }

    public function addProduct(Product $product): void
    {
        $this->products()->syncWithoutDetaching([$product->id]);
    }

    public function removeProduct(Product $product): void
    {
        $this->products()->detach($product->id);
    }

    public function hasProduct(Product $product): bool
    {
        return $this->products()->where('products.id', $product->id)->exists();
    }

    public function getProductCount(): int
    {
        return $this->products()->count();
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($comparison) {
            $comparison->products()->detach();
        });
    }
}