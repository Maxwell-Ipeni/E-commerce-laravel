<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class ProductProductAttribute extends Pivot
{
    protected $table = 'product_product_attribute';

    protected $fillable = [
        'product_id',
        'product_attribute_id',
        'value',
    ];

    protected $casts = [
        'value' => 'array',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function attribute()
    {
        return $this->belongsTo(ProductAttribute::class, 'product_attribute_id');
    }

    public function getDisplayValueAttribute(): string
    {
        if (!$this->attribute || !$this->value) {
            return '';
        }

        return match ($this->attribute->type) {
            'boolean' => $this->value ? 'Yes' : 'No',
            'color' => '#' . ltrim($this->value, '#'),
            'date' => \Carbon\Carbon::parse($this->value)->format('M d, Y'),
            'number' => number_format($this->value),
            'multiselect' => is_array($this->value) ? implode(', ', $this->value) : $this->value,
            'select' => $this->value,
            default => (string) $this->value,
        };
    }

    public function isValid(): bool
    {
        if (!$this->attribute) {
            return false;
        }

        return $this->attribute->validateValue($this->value);
    }
}