<?php

namespace Database\Seeders;

use App\Models\ProductAttribute;
use Illuminate\Database\Seeder;

class ProductAttributeSeeder extends Seeder
{
    public function run(): void
    {
        $attributes = [
            [
                'name' => 'Size',
                'slug' => 'size',
                'type' => 'select',
                'description' => 'Product size options',
                'options' => ['XS', 'S', 'M', 'L', 'XL', 'XXL'],
                'is_required' => true,
                'is_filterable' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Color',
                'slug' => 'color',
                'type' => 'color',
                'description' => 'Product color variations',
                'is_required' => false,
                'is_filterable' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Material',
                'slug' => 'material',
                'type' => 'select',
                'description' => 'Product material composition',
                'options' => ['Cotton', 'Polyester', 'Wool', 'Silk', 'Denim', 'Leather', 'Synthetic'],
                'is_required' => false,
                'is_filterable' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Weight',
                'slug' => 'weight',
                'type' => 'number',
                'description' => 'Product weight in grams',
                'is_required' => false,
                'is_filterable' => false,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Dimensions',
                'slug' => 'dimensions',
                'type' => 'text',
                'description' => 'Product dimensions (L x W x H)',
                'is_required' => false,
                'is_filterable' => false,
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Warranty',
                'slug' => 'warranty',
                'type' => 'select',
                'description' => 'Product warranty period',
                'options' => ['No Warranty', '30 Days', '90 Days', '1 Year', '2 Years', 'Lifetime'],
                'is_required' => false,
                'is_filterable' => true,
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'Brand Authenticity',
                'slug' => 'brand-authenticity',
                'type' => 'boolean',
                'description' => 'Guaranteed authentic brand product',
                'is_required' => false,
                'is_filterable' => false,
                'is_active' => true,
                'sort_order' => 7,
            ],
            [
                'name' => 'Features',
                'slug' => 'features',
                'type' => 'multiselect',
                'description' => 'Product features and specifications',
                'options' => [
                    'Waterproof', 'Wireless', 'Bluetooth', 'Touchscreen', 
                    'GPS', 'Camera', 'Voice Control', 'Fast Charging',
                    'Foldable', 'Portable', 'Eco-Friendly', 'Organic'
                ],
                'is_required' => false,
                'is_filterable' => true,
                'is_active' => true,
                'sort_order' => 8,
            ],
            [
                'name' => 'Release Date',
                'slug' => 'release-date',
                'type' => 'date',
                'description' => 'Product release date',
                'is_required' => false,
                'is_filterable' => false,
                'is_active' => true,
                'sort_order' => 9,
            ],
        ];

        foreach ($attributes as $attribute) {
            ProductAttribute::create($attribute);
        }
    }
}