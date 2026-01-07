<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductAttribute extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'type',
        'description',
        'options',
        'is_required',
        'is_filterable',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'options' => 'array',
        'is_required' => 'boolean',
        'is_filterable' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)
            ->withPivot('value')
            ->withTimestamps();
    }

    public function values(): HasMany
    {
        return $this->hasMany(ProductAttributeValue::class);
    }

    public function scopeActive($query): void
    {
        $query->where('is_active', true);
    }

    public function scopeFilterable($query): void
    {
        $query->where('is_filterable', true);
    }

    public function scopeByType($query, string $type): void
    {
        $query->where('type', $type);
    }

    public function scopeOrdered($query): void
    {
        $query->orderBy('sort_order')->orderBy('name');
    }

    public function getOptionsForSelect(): array
    {
        return $this->options ?? [];
    }

    public function isSelectType(): bool
    {
        return in_array($this->type, ['select', 'multiselect']);
    }

    public function isMultipleChoice(): bool
    {
        return $this->type === 'multiselect';
    }

    public function validateValue($value): bool
    {
        return match ($this->type) {
            'text' => is_string($value),
            'number' => is_numeric($value),
            'boolean' => is_bool($value) || in_array($value, [0, 1, '0', '1', 'true', 'false']),
            'select' => in_array($value, $this->options ?? []),
            'multiselect' => is_array($value) && empty(array_diff($value, $this->options ?? [])),
            'color' => preg_match('/^#[0-9A-Fa-f]{6}$/', $value) || preg_match('/^[0-9A-Fa-f]{6}$/', $value),
            'date' => strtotime($value) !== false,
            default => false,
        };
    }
}