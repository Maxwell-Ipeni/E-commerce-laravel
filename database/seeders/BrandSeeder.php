<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            [
                'name' => 'Apple',
                'slug' => 'apple',
                'description' => 'Technology company that designs, develops, and sells consumer electronics, computer software, and online services.',
                'website' => 'https://www.apple.com',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Samsung',
                'slug' => 'samsung',
                'description' => 'South Korean multinational conglomerate specializing in electronics and technology.',
                'website' => 'https://www.samsung.com',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Nike',
                'slug' => 'nike',
                'description' => 'American multinational corporation that designs, develops, manufactures, and markets footwear, apparel, equipment, and accessories.',
                'website' => 'https://www.nike.com',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Sony',
                'slug' => 'sony',
                'description' => 'Japanese multinational conglomerate corporation specializing in electronics and entertainment.',
                'website' => 'https://www.sony.com',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Dell',
                'slug' => 'dell',
                'description' => 'American technology company that develops, sells, repairs, and supports computers and related products and services.',
                'website' => 'https://www.dell.com',
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Adidas',
                'slug' => 'adidas',
                'description' => 'German multinational corporation, founded and headquartered in Herzogenaurach, that designs and manufactures shoes, clothing and accessories.',
                'website' => 'https://www.adidas.com',
                'is_active' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($brands as $brand) {
            Brand::create($brand);
        }
    }
}