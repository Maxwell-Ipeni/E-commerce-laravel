<?php

namespace Database\Seeders;

use App\Models\ProductAttribute;
use App\Models\ProductAttributeValue;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductAttributeValueSeeder extends Seeder
{
    public function run(): void
    {
        $attributes = ProductAttribute::all()->keyBy('slug');

        $values = [
            'size' => ['XS', 'S', 'M', 'L', 'XL', 'XXL', '3XL'],
            'color' => [
                ['value' => 'FF0000', 'display_value' => 'Red'],
                ['value' => '00FF00', 'display_value' => 'Green'],
                ['value' => '0000FF', 'display_value' => 'Blue'],
                ['value' => '000000', 'display_value' => 'Black'],
                ['value' => 'FFFFFF', 'display_value' => 'White'],
                ['value' => '808080', 'display_value' => 'Gray'],
                ['value' => 'FFC0CB', 'display_value' => 'Pink'],
                ['value' => 'FFFF00', 'display_value' => 'Yellow'],
                ['value' => '800080', 'display_value' => 'Purple'],
                ['value' => 'FFA500', 'display_value' => 'Orange'],
            ],
            'material' => ['Cotton', 'Polyester', 'Wool', 'Silk', 'Denim', 'Leather', 'Synthetic', 'Canvas', 'Nylon', 'Linen'],
            'weight' => [
                ['value' => '100', 'display_value' => '100g'],
                ['value' => '250', 'display_value' => '250g'],
                ['value' => '500', 'display_value' => '500g'],
                ['value' => '1000', 'display_value' => '1kg'],
                ['value' => '2000', 'display_value' => '2kg'],
            ],
            'dimensions' => [
                ['value' => '10x10x5', 'display_value' => '10cm x 10cm x 5cm'],
                ['value' => '20x15x10', 'display_value' => '20cm x 15cm x 10cm'],
                ['value' => '30x25x15', 'display_value' => '30cm x 25cm x 15cm'],
                ['value' => '50x40x30', 'display_value' => '50cm x 40cm x 30cm'],
            ],
            'warranty' => ['No Warranty', '30 Days', '90 Days', '1 Year', '2 Years', 'Lifetime'],
            'brand-authenticity' => [
                ['value' => '1', 'display_value' => 'Guaranteed Authentic'],
                ['value' => '0', 'display_value' => 'Not Specified'],
            ],
            'features' => [
                'Waterproof', 'Wireless', 'Bluetooth', 'Touchscreen',
                'GPS', 'Camera', 'Voice Control', 'Fast Charging',
                'Foldable', 'Portable', 'Eco-Friendly', 'Organic',
                'Water-Resistant', 'Rechargeable', 'Smart', 'LED Display'
            ],
        ];

        foreach ($values as $attributeSlug => $attributeValues) {
            if (!$attributes->has($attributeSlug)) {
                continue;
            }

            $attribute = $attributes->get($attributeSlug);
            $sortOrder = 0;

            foreach ($attributeValues as $valueData) {
                if (is_array($valueData)) {
                    ProductAttributeValue::create([
                        'product_attribute_id' => $attribute->id,
                        'value' => $valueData['value'],
                        'display_value' => $valueData['display_value'] ?? null,
                        'sort_order' => $sortOrder++,
                        'is_active' => true,
                    ]);
                } else {
                    ProductAttributeValue::create([
                        'product_attribute_id' => $attribute->id,
                        'value' => $valueData,
                        'display_value' => null,
                        'sort_order' => $sortOrder++,
                        'is_active' => true,
                    ]);
                }
            }
        }
    }
}