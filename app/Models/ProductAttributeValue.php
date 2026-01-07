<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductAttributeValue extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_attribute_id',
        'value',
        'display_value',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function attribute(): BelongsTo
    {
        return $this->belongsTo(ProductAttribute::class, 'product_attribute_id');
    }

    public function productAttributes(): HasMany
    {
        return $this->hasMany(ProductProductAttribute::class);
    }

    public function scopeActive($query): void
    {
        $query->where('is_active', true);
    }

    public function scopeOrdered($query): void
    {
        $query->orderBy('sort_order')->orderBy('value');
    }

    public function getDisplayValueAttribute(): string
    {
        return $this->attributes['display_value'] ?? $this->value;
    }

    public function getFormattedValueAttribute(): string
    {
        return match ($this->attribute?->type) {
            'boolean' => $this->value ? 'Yes' : 'No',
            'color' => '#' . ltrim($this->value, '#'),
            'date' => \Carbon\Carbon::parse($this->value)->format('M d, Y'),
            'number' => number_format($this->value),
            default => $this->getDisplayValueAttribute(),
        };
    }

    public function scopeByAttribute($query, ProductAttribute $attribute): void
    {
        $query->where('product_attribute_id', $attribute->id);
    }

    public function scopeSearchByValue($query, string $search): void
    {
        $query->where('value', 'LIKE', "%{$search}%")
            ->orWhere('display_value', 'LIKE', "%{$search}%");
    }
}