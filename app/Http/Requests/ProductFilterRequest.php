<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:255'],
            'categories' => ['nullable', 'string'],
            'brands' => ['nullable', 'string'],
            'units' => ['nullable', 'string'],
            'min_price' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'max_price' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'min_weight' => ['nullable', 'numeric', 'min:0', 'max:9999.999'],
            'max_weight' => ['nullable', 'numeric', 'min:0', 'max:9999.999'],
            'in_stock' => ['nullable', 'boolean'],
            'on_sale' => ['nullable', 'boolean'],
            'featured' => ['nullable', 'boolean'],
            'digital' => ['nullable', 'boolean'],
            'free_shipping' => ['nullable', 'boolean'],
            'sizes' => ['nullable', 'string'],
            'colors' => ['nullable', 'string'],
            'materials' => ['nullable', 'string'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'sort' => ['nullable', 'string', Rule::in([
                'newest', 'price-low', 'price-high', 'name', 'popular', 'rating', 'discount'
            ])],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'search.max' => 'Search term must not exceed 255 characters.',
            'min_price.min' => 'Minimum price must be at least 0.',
            'max_price.min' => 'Maximum price must be at least 0.',
            'max_price.max' => 'Maximum price must not exceed 999,999.99.',
            'min_weight.min' => 'Minimum weight must be at least 0.',
            'min_weight.max' => 'Minimum weight must not exceed 9,999.999.',
            'max_weight.min' => 'Maximum weight must be at least 0.',
            'max_weight.max' => 'Maximum weight must not exceed 9,999.999.',
            'rating.integer' => 'Rating must be an integer.',
            'rating.min' => 'Rating must be at least 1.',
            'rating.max' => 'Rating must not exceed 5.',
            'per_page.min' => 'Items per page must be at least 1.',
            'per_page.max' => 'Items per page must not exceed 100.',
            'sort.in' => 'Invalid sort option selected.',
        ];
    }

    public function getValidatedCategories(): array
    {
        if (!$this->filled('categories')) {
            return [];
        }

        return array_filter(
            array_map('intval', explode(',', $this->input('categories'))),
            fn($id) => $id > 0
        );
    }

    public function getValidatedBrands(): array
    {
        if (!$this->filled('brands')) {
            return [];
        }

        return array_filter(
            array_map('intval', explode(',', $this->input('brands'))),
            fn($id) => $id > 0
        );
    }

    public function getValidatedUnits(): array
    {
        if (!$this->filled('units')) {
            return [];
        }

        return array_filter(
            array_map('intval', explode(',', $this->input('units'))),
            fn($id) => $id > 0
        );
    }

    public function getValidatedSizes(): array
    {
        if (!$this->filled('sizes')) {
            return [];
        }

        return array_filter(
            array_map('trim', explode(',', $this->input('sizes'))),
            fn($size) => !empty($size)
        );
    }

    public function getValidatedColors(): array
    {
        if (!$this->filled('colors')) {
            return [];
        }

        return array_filter(
            array_map('trim', explode(',', $this->input('colors'))),
            fn($color) => !empty($color)
        );
    }

    public function getValidatedMaterials(): array
    {
        if (!$this->filled('materials')) {
            return [];
        }

        return array_filter(
            array_map('trim', explode(',', $this->input('materials'))),
            fn($material) => !empty($material)
        );
    }

    public function getValidatedPerPage(): int
    {
        return $this->input('per_page', 12);
    }

    public function getValidatedSort(): string
    {
        return $this->input('sort', 'newest');
    }

    public function hasAnyFilters(): bool
    {
        $filters = [
            'search', 'categories', 'brands', 'units', 'min_price', 'max_price',
            'min_weight', 'max_weight', 'in_stock', 'on_sale', 'featured',
            'digital', 'free_shipping', 'sizes', 'colors', 'materials', 'rating'
        ];

        foreach ($filters as $filter) {
            if ($this->filled($filter)) {
                return true;
            }
        }

        return false;
    }

    public function getActiveFiltersCount(): int
    {
        $count = 0;
        $filters = [
            'search', 'categories', 'brands', 'units', 'min_price', 'max_price',
            'min_weight', 'max_weight', 'in_stock', 'on_sale', 'featured',
            'digital', 'free_shipping', 'sizes', 'colors', 'materials', 'rating'
        ];

        foreach ($filters as $filter) {
            if ($this->filled($filter)) {
                $count++;
            }
        }

        return $count;
    }
}