<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductComparison>
 */
class ProductComparisonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => null,
            'session_id' => $this->faker->optional(0.7)->sha256(),
            'name' => $this->faker->optional(0.5)->words(3, true),
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the comparison belongs to a user.
     */
    public function forUser(int $userId): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => $userId,
            'session_id' => null,
        ]);
    }

    /**
     * Indicate that the comparison is for a guest session.
     */
    public function forGuest(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => null,
            'session_id' => $this->faker->sha256(),
        ]);
    }

    /**
     * Add products to the comparison.
     */
    public function withProducts(array $productIds): static
    {
        return $this->afterCreating(function ($comparison) use ($productIds) {
            $comparison->products()->attach($productIds);
        });
    }

    /**
     * Add random products to the comparison.
     */
    public function withRandomProducts(int $count = 2): static
    {
        return $this->afterCreating(function ($comparison) use ($count) {
            $productIds = Product::active()->inRandomOrder()->limit($count)->pluck('id');
            $comparison->products()->attach($productIds);
        });
    }
}