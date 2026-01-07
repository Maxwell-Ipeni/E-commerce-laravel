<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electronics',
                'slug' => 'electronics',
                'description' => 'Electronic devices, gadgets, and accessories',
                'is_active' => true,
                'sort_order' => 1,
                'children' => [
                    [
                        'name' => 'Smartphones',
                        'slug' => 'smartphones',
                        'description' => 'Mobile phones and accessories',
                        'is_active' => true,
                        'sort_order' => 1,
                    ],
                    [
                        'name' => 'Laptops',
                        'slug' => 'laptops',
                        'description' => 'Portable computers and accessories',
                        'is_active' => true,
                        'sort_order' => 2,
                    ],
                    [
                        'name' => 'Audio',
                        'slug' => 'audio',
                        'description' => 'Headphones, speakers, and audio equipment',
                        'is_active' => true,
                        'sort_order' => 3,
                    ],
                ],
            ],
            [
                'name' => 'Clothing',
                'slug' => 'clothing',
                'description' => 'Fashion and apparel for all ages',
                'is_active' => true,
                'sort_order' => 2,
                'children' => [
                    [
                        'name' => 'Men',
                        'slug' => 'men-clothing',
                        'description' => 'Men\'s clothing and accessories',
                        'is_active' => true,
                        'sort_order' => 1,
                    ],
                    [
                        'name' => 'Women',
                        'slug' => 'women-clothing',
                        'description' => 'Women\'s clothing and accessories',
                        'is_active' => true,
                        'sort_order' => 2,
                    ],
                    [
                        'name' => 'Kids',
                        'slug' => 'kids-clothing',
                        'description' => 'Children\'s clothing and accessories',
                        'is_active' => true,
                        'sort_order' => 3,
                    ],
                ],
            ],
            [
                'name' => 'Home & Garden',
                'slug' => 'home-garden',
                'description' => 'Home improvement, furniture, and garden supplies',
                'is_active' => true,
                'sort_order' => 3,
                'children' => [
                    [
                        'name' => 'Furniture',
                        'slug' => 'furniture',
                        'description' => 'Indoor and outdoor furniture',
                        'is_active' => true,
                        'sort_order' => 1,
                    ],
                    [
                        'name' => 'Garden',
                        'slug' => 'garden',
                        'description' => 'Garden tools and supplies',
                        'is_active' => true,
                        'sort_order' => 2,
                    ],
                ],
            ],
        ];

        foreach ($categories as $categoryData) {
            $children = $categoryData['children'] ?? [];
            unset($categoryData['children']);

            $category = Category::create($categoryData);

            foreach ($children as $childData) {
                $category->children()->create($childData);
            }
        }
    }
}