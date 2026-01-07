<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:products,slug'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'compare_price' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'purchase_price' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'sku' => ['nullable', 'string', 'max:100', 'unique:products,sku'],
            'barcode' => ['nullable', 'string', 'max:100', 'unique:products,barcode'],
            'images' => ['nullable', 'array', 'max:10'],
            'images.*' => ['required', 'url', 'max:2048'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['required', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'unit_id' => ['nullable', 'exists:units,id'],
            'weight' => ['nullable', 'numeric', 'min:0', 'max:9999.999'],
            'length' => ['nullable', 'numeric', 'min:0', 'max:99999.99'],
            'width' => ['nullable', 'numeric', 'min:0', 'max:99999.99'],
            'height' => ['nullable', 'numeric', 'min:0', 'max:99999.99'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'technical_specifications' => ['nullable', 'array'],
            'attributes' => ['nullable', 'array'],
            'is_active' => ['boolean'],
            'is_featured' => ['boolean'],
            'is_digital' => ['boolean'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Product name is required.',
            'name.max' => 'Product name must not exceed 255 characters.',
            'slug.required' => 'Product slug is required.',
            'slug.unique' => 'This slug is already in use.',
            'slug.max' => 'Product slug must not exceed 255 characters.',
            'price.required' => 'Product price is required.',
            'price.min' => 'Price must be at least 0.',
            'price.max' => 'Price must not exceed 999,999.99.',
            'compare_price.min' => 'Compare price must be at least 0.',
            'compare_price.max' => 'Compare price must not exceed 999,999.99.',
            'purchase_price.min' => 'Purchase price must be at least 0.',
            'purchase_price.max' => 'Purchase price must not exceed 999,999.99.',
            'stock_quantity.required' => 'Stock quantity is required.',
            'stock_quantity.min' => 'Stock quantity must be at least 0.',
            'sku.unique' => 'This SKU is already in use.',
            'sku.max' => 'SKU must not exceed 100 characters.',
            'barcode.unique' => 'This barcode is already in use.',
            'barcode.max' => 'Barcode must not exceed 100 characters.',
            'images.array' => 'Images must be an array.',
            'images.max' => 'Maximum 10 images allowed.',
            'images.*.required' => 'Each image URL is required.',
            'images.*.url' => 'Each image must be a valid URL.',
            'images.*.max' => 'Image URL must not exceed 2048 characters.',
            'category_id.exists' => 'Selected category does not exist.',
            'categories.array' => 'Categories must be an array.',
            'categories.*.exists' => 'One or more selected categories do not exist.',
            'brand_id.exists' => 'Selected brand does not exist.',
            'unit_id.exists' => 'Selected unit does not exist.',
            'weight.min' => 'Weight must be at least 0.',
            'weight.max' => 'Weight must not exceed 9,999.999.',
            'length.min' => 'Length must be at least 0.',
            'length.max' => 'Length must not exceed 99,999.99.',
            'width.min' => 'Width must be at least 0.',
            'width.max' => 'Width must not exceed 99,999.99.',
            'height.min' => 'Height must be at least 0.',
            'height.max' => 'Height must not exceed 99,999.99.',
            'short_description.max' => 'Short description must not exceed 500 characters.',
            'meta_title.max' => 'Meta title must not exceed 255 characters.',
            'meta_description.max' => 'Meta description must not exceed 500 characters.',
            'meta_keywords.max' => 'Meta keywords must not exceed 255 characters.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'is_featured' => $this->boolean('is_featured'),
            'is_digital' => $this->boolean('is_digital'),
        ]);
    }

    public function getCategories(): array
    {
        return $this->input('categories', $this->filled('category_id') ? [$this->input('category_id')] : []);
    }

    public function getImages(): array
    {
        return $this->input('images', []);
    }

    public function getTechnicalSpecifications(): array
    {
        return $this->input('technical_specifications', []);
    }

    public function getAttributes(): array
    {
        return $this->input('attributes', []);
    }
}