<?php

namespace Database\Factories;

use App\Models\ProductAttribute;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductAttributeFactory extends Factory
{
    protected $model = ProductAttribute::class;

    public function definition(): array
    {
        $types = ['text', 'number', 'boolean', 'select', 'multiselect', 'color', 'date'];
        $type = $this->faker->randomElement($types);
        
        $attribute = [
            'name' => $this->faker->words(2, true),
            'slug' => $this->faker->unique()->slug,
            'type' => $type,
            'description' => $this->faker->sentence(),
            'is_required' => $this->faker->boolean(30),
            'is_filterable' => $this->faker->boolean(80),
            'is_active' => true,
            'sort_order' => $this->faker->numberBetween(0, 100),
        ];

        if (in_array($type, ['select', 'multiselect'])) {
            $attribute['options'] = $this->faker->words(5);
        }

        return $attribute;
    }

    public function text(): static
    {
        return $this->state(fn (array $attributes) => ['type' => 'text']);
    }

    public function number(): static
    {
        return $this->state(fn (array $attributes) => ['type' => 'number']);
    }

    public function boolean(): static
    {
        return $this->state(fn (array $attributes) => ['type' => 'boolean']);
    }

    public function select(array $options = null): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'select',
            'options' => $options ?? $this->faker->words(5),
        ]);
    }

    public function multiselect(array $options = null): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'multiselect',
            'options' => $options ?? $this->faker->words(5),
        ]);
    }

    public function color(): static
    {
        return $this->state(fn (array $attributes) => ['type' => 'color']);
    }

    public function date(): static
    {
        return $this->state(fn (array $attributes) => ['type' => 'date']);
    }

    public function required(): static
    {
        return $this->state(fn (array $attributes) => ['is_required' => true]);
    }

    public function notFilterable(): static
    {
        return $this->state(fn (array $attributes) => ['is_filterable' => false]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => ['is_active' => false]);
    }
}