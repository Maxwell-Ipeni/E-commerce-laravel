<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            ['name' => 'Piece', 'code' => 'PC', 'description' => 'Individual piece', 'is_active' => true],
            ['name' => 'Kilogram', 'code' => 'KG', 'description' => 'Weight in kilograms', 'is_active' => true],
            ['name' => 'Gram', 'code' => 'G', 'description' => 'Weight in grams', 'is_active' => true],
            ['name' => 'Liter', 'code' => 'L', 'description' => 'Volume in liters', 'is_active' => true],
            ['name' => 'Milliliter', 'code' => 'ML', 'description' => 'Volume in milliliters', 'is_active' => true],
            ['name' => 'Meter', 'code' => 'M', 'description' => 'Length in meters', 'is_active' => true],
            ['name' => 'Centimeter', 'code' => 'CM', 'description' => 'Length in centimeters', 'is_active' => true],
            ['name' => 'Box', 'code' => 'BOX', 'description' => 'Packaged box', 'is_active' => true],
            ['name' => 'Pack', 'code' => 'PACK', 'description' => 'Packaged set', 'is_active' => true],
            ['name' => 'Set', 'code' => 'SET', 'description' => 'Set of items', 'is_active' => true],
        ];

        foreach ($units as $unit) {
            Unit::create($unit);
        }
    }
}