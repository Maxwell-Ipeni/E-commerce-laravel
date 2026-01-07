<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductVariant>
 */
class ProductVariantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $attributes = [];
        $attributeTypes = ['color', 'size', 'material'];
        
        // Randomly add 1-3 attributes
        $numAttributes = $this->faker->numberBetween(1, 3);
        $selectedTypes = $this->faker->randomElements($attributeTypes, $numAttributes);
        
        foreach ($selectedTypes as $type) {
            switch ($type) {
                case 'color':
                    $attributes[$type] = $this->faker->colorName();
                    break;
                case 'size':
                    $attributes[$type] = $this->faker->randomElement(['XS', 'S', 'M', 'L', 'XL', 'XXL']);
                    break;
                case 'material':
                    $attributes[$type] = $this->faker->randomElement(['Cotton', 'Polyester', 'Wool', 'Silk', 'Linen']);
                    break;
            }
        }

        $basePrice = $this->faker->numberBetween(10, 200);
        $hasDiscount = $this->faker->boolean(30);
        
        return [
            'product_id' => Product::factory(),
            'sku' => $this->faker->unique()->ean13(),
            'name' => $this->faker->words(3, true),
            'price' => $basePrice,
            'compare_price' => $hasDiscount ? $basePrice * 1.2 : null,
            'stock_quantity' => $this->faker->numberBetween(0, 100),
            'image' => $this->faker->optional(0.6)->imageUrl(300, 300, 'products'),
            'attributes' => $attributes,
            'is_active' => true,
        ];
    }
}