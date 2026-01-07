<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Unit>
 */
class UnitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $units = [
            ['name' => 'Piece', 'code' => 'PC', 'description' => 'Individual piece'],
            ['name' => 'Kilogram', 'code' => 'KG', 'description' => 'Weight in kilograms'],
            ['name' => 'Gram', 'code' => 'G', 'description' => 'Weight in grams'],
            ['name' => 'Liter', 'code' => 'L', 'description' => 'Volume in liters'],
            ['name' => 'Milliliter', 'code' => 'ML', 'description' => 'Volume in milliliters'],
            ['name' => 'Meter', 'code' => 'M', 'description' => 'Length in meters'],
            ['name' => 'Centimeter', 'code' => 'CM', 'description' => 'Length in centimeters'],
            ['name' => 'Box', 'code' => 'BOX', 'description' => 'Packaged box'],
            ['name' => 'Pack', 'code' => 'PACK', 'description' => 'Packaged set'],
            ['name' => 'Set', 'code' => 'SET', 'description' => 'Set of items'],
        ];

        $unit = $this->faker->unique()->randomElement($units);

        return [
            'name' => $unit['name'],
            'code' => $unit['code'],
            'description' => $unit['description'],
            'is_active' => true,
        ];
    }
}