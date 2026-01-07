<?php

namespace Database\Factories;

use App\Models\ProductAttribute;
use App\Models\ProductAttributeValue;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductAttributeValueFactory extends Factory
{
    protected $model = ProductAttributeValue::class;

    public function definition(): array
    {
        return [
            'product_attribute_id' => ProductAttribute::factory(),
            'value' => $this->faker->word(),
            'display_value' => $this->faker->optional(0.3)->words(2, true),
            'sort_order' => $this->faker->numberBetween(0, 100),
            'is_active' => true,
        ];
    }

    public function forAttribute(ProductAttribute $attribute): static
    {
        return $this->state(fn (array $attributes) => [
            'product_attribute_id' => $attribute->id,
            'value' => $this->getValueForAttributeType($attribute),
        ]);
    }

    private function getValueForAttributeType(ProductAttribute $attribute): string
    {
        return match ($attribute->type) {
            'boolean' => $this->faker->boolean() ? '1' : '0',
            'color' => $this->faker->hexColor(),
            'date' => $this->faker->date(),
            'number' => (string) $this->faker->numberBetween(1, 1000),
            'select' => $this->faker->randomElement($attribute->options ?? [$this->faker->word()]),
            'multiselect' => json_encode([$this->faker->randomElement($attribute->options ?? [$this->faker->word()])]),
            default => $this->faker->word(),
        };
    }

    public function textValue(string $value): static
    {
        return $this->state(fn (array $attributes) => ['value' => $value]);
    }

    public function numericValue(float|int $value): static
    {
        return $this->state(fn (array $attributes) => ['value' => (string) $value]);
    }

    public function booleanValue(bool $value): static
    {
        return $this->state(fn (array $attributes) => ['value' => $value ? '1' : '0']);
    }

    public function colorValue(string $color): static
    {
        return $this->state(fn (array $attributes) => ['value' => ltrim($color, '#')]);
    }

    public function withDisplayValue(string $displayValue): static
    {
        return $this->state(fn (array $attributes) => ['display_value' => $displayValue]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => ['is_active' => false]);
    }
}