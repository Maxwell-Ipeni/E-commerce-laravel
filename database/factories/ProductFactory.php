<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $images = [];
        $imageCount = $this->faker->numberBetween(1, 3);
        for ($i = 0; $i < $imageCount; $i++) {
            $images[] = $this->faker->imageUrl(400, 400, 'products');
        }

        return [
            'name' => $this->faker->words(3, true),
            'slug' => $this->faker->unique()->slug,
            'description' => $this->faker->paragraphs(3, true),
            'price' => $this->faker->randomFloat(2, 10, 500),
            'compare_price' => $this->faker->optional(0.3)->randomFloat(2, 100, 600),
            'stock_quantity' => $this->faker->numberBetween(0, 100),
            'is_active' => true,
            'sku' => $this->faker->unique()->ean13,
            'images' => $images,
        ];
    }
}
