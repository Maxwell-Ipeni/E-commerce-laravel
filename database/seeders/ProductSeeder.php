<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key checks temporarily
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Clear existing data
        Product::query()->delete();
        DB::table('category_product')->delete();
        
        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $categories = Category::where('is_active', true)->get();
        
        if ($categories->isEmpty()) {
            $this->command->warn('No active categories found. Please run CategorySeeder first.');
            return;
        }

        $products = $this->getRealisticProducts();
        
        foreach ($products as $productData) {
            $product = Product::create([
                'name' => $productData['name'],
                'slug' => Str::slug($productData['name']),
                'description' => $productData['description'],
                'short_description' => $productData['short_description'],
                'price' => $productData['price'],
                'compare_price' => $productData['compare_price'] ?? null,
                'stock_quantity' => $productData['stock_quantity'],
                'sku' => $productData['sku'],
                'barcode' => $productData['barcode'] ?? null,
                'weight' => $productData['weight'] ?? null,
                'length' => $productData['dimensions']['length'] ?? null,
                'width' => $productData['dimensions']['width'] ?? null,
                'height' => $productData['dimensions']['height'] ?? null,
                'images' => $productData['images'],
                'attributes' => $productData['attributes'] ?? [],
                'is_featured' => $productData['is_featured'] ?? false,
                'is_digital' => $productData['is_digital'] ?? false,
                'meta_title' => $productData['name'],
                'meta_description' => $productData['short_description'],
                'is_active' => true,
            ]);

            // Attach to categories
            $categoryIds = $productData['category_ids'];
            foreach ($categoryIds as $index => $categoryId) {
                $product->categories()->attach($categoryId, [
                    'sort_order' => $index,
                    'is_primary' => $index === 0,
                ]);
            }
        }

        $this->command->info('Seeded ' . count($products) . ' realistic products.');
    }

    private function getRealisticProducts(): array
    {
        return [
            [
                'name' => 'Wireless Bluetooth Headphones Pro',
                'short_description' => 'Premium noise-cancelling wireless headphones with 30-hour battery life.',
                'description' => 'Experience superior sound quality with our Wireless Bluetooth Headphones Pro. Featuring active noise cancellation, premium comfort padding, and exceptional battery life, these headphones are perfect for music lovers and professionals alike.',
                'price' => 299.99,
                'compare_price' => 399.99,
                'stock_quantity' => 45,
                'sku' => 'WHP-001-PRO',
                'barcode' => '1234567890123',
                'weight' => 0.350,
                'dimensions' => ['length' => 20.0, 'width' => 18.0, 'height' => 8.0],
                'images' => [
                    'https://picsum.photos/seed/headphones1/400/400.jpg',
                    'https://picsum.photos/seed/headphones2/400/400.jpg',
                    'https://picsum.photos/seed/headphones3/400/400.jpg',
                ],
                'category_ids' => [1, 2],
                'is_featured' => true,
                'attributes' => [
                    'color' => ['Black', 'Silver', 'Blue'],
                    'warranty' => '2 Years',
                    'battery_life' => '30 hours',
                    'bluetooth_version' => '5.0'
                ]
            ],
            [
                'name' => 'Smart Watch Ultra',
                'short_description' => 'Advanced fitness tracking and health monitoring smartwatch.',
                'description' => 'Stay connected and monitor your health with the Smart Watch Ultra. Features include heart rate monitoring, GPS tracking, water resistance, and a vibrant AMOLED display.',
                'price' => 449.99,
                'compare_price' => null,
                'stock_quantity' => 32,
                'sku' => 'SWU-002-ULTRA',
                'barcode' => '1234567890124',
                'weight' => 0.068,
                'dimensions' => ['length' => 4.4, 'width' => 3.8, 'height' => 1.1],
                'images' => [
                    'https://picsum.photos/seed/smartwatch1/400/400.jpg',
                    'https://picsum.photos/seed/smartwatch2/400/400.jpg',
                ],
                'category_ids' => [1, 3],
                'is_featured' => true,
                'attributes' => [
                    'color' => ['Space Gray', 'Silver', 'Gold'],
                    'screen_size' => '1.4 inches',
                    'water_resistance' => '5ATM',
                    'battery_life' => '7 days'
                ]
            ],
            [
                'name' => '4K Webcam Pro',
                'short_description' => 'Professional 4K webcam with auto-focus and noise reduction.',
                'description' => 'Elevate your video calls and streaming with the 4K Webcam Pro. Crystal clear video quality, automatic low-light correction, and built-in dual microphones.',
                'price' => 179.99,
                'compare_price' => 229.99,
                'stock_quantity' => 68,
                'sku' => 'WC4K-003-PRO',
                'barcode' => '1234567890125',
                'weight' => 0.420,
                'dimensions' => ['length' => 10.5, 'width' => 10.5, 'height' => 4.5],
                'images' => [
                    'https://picsum.photos/seed/webcam1/400/400.jpg',
                    'https://picsum.photos/seed/webcam2/400/400.jpg',
                ],
                'category_ids' => [1, 4],
                'is_featured' => false,
                'attributes' => [
                    'resolution' => '4K @ 30fps',
                    'field_of_view' => '90 degrees',
                    'microphone' => 'Dual Stereo',
                    'compatibility' => 'Windows, Mac, Linux'
                ]
            ],
            [
                'name' => 'Mechanical Gaming Keyboard RGB',
                'short_description' => 'Premium mechanical gaming keyboard with customizable RGB lighting.',
                'description' => 'Dominate your games with our Mechanical Gaming Keyboard RGB. Featuring customizable per-key RGB lighting, tactile mechanical switches, and programmable macro keys.',
                'price' => 159.99,
                'compare_price' => null,
                'stock_quantity' => 89,
                'sku' => 'MGK-004-RGB',
                'barcode' => '1234567890126',
                'weight' => 1.200,
                'dimensions' => ['length' => 45.0, 'width' => 15.0, 'height' => 4.0],
                'images' => [
                    'https://picsum.photos/seed/keyboard1/400/400.jpg',
                    'https://picsum.photos/seed/keyboard2/400/400.jpg',
                    'https://picsum.photos/seed/keyboard3/400/400.jpg',
                ],
                'category_ids' => [1, 5],
                'is_featured' => false,
                'attributes' => [
                    'switch_type' => 'Mechanical Blue',
                    'backlighting' => 'Per-Key RGB',
                    'connection' => 'USB-C Wired',
                    'key_rollover' => 'N-Key Rollover'
                ]
            ],
            [
                'name' => 'Portable SSD 1TB',
                'short_description' => 'Ultra-fast portable SSD with 1TB capacity and USB-C connectivity.',
                'description' => 'Take your data anywhere with our Portable SSD 1TB. Lightning-fast transfer speeds, durable aluminum construction, and compact design make it perfect for professionals on the go.',
                'price' => 129.99,
                'compare_price' => 179.99,
                'stock_quantity' => 156,
                'sku' => 'PSSD-005-1TB',
                'barcode' => '1234567890127',
                'weight' => 0.089,
                'dimensions' => ['length' => 9.0, 'width' => 5.5, 'height' => 1.0],
                'images' => [
                    'https://picsum.photos/seed/ssd1/400/400.jpg',
                    'https://picsum.photos/seed/ssd2/400/400.jpg',
                ],
                'category_ids' => [1, 6],
                'is_featured' => true,
                'attributes' => [
                    'capacity' => '1TB',
                    'interface' => 'USB 3.2 Gen 2',
                    'read_speed' => 'Up to 1050 MB/s',
                    'write_speed' => 'Up to 1000 MB/s'
                ]
            ],
            [
                'name' => 'Wireless Gaming Mouse',
                'short_description' => 'High-precision wireless gaming mouse with customizable DPI.',
                'description' => 'Gain the competitive edge with our Wireless Gaming Mouse. Features include customizable DPI settings, programmable buttons, and lag-free 2.4GHz wireless connectivity.',
                'price' => 79.99,
                'compare_price' => null,
                'stock_quantity' => 234,
                'sku' => 'WGM-006-WIRELESS',
                'barcode' => '1234567890128',
                'weight' => 0.095,
                'dimensions' => ['length' => 12.5, 'width' => 6.5, 'height' => 4.0],
                'images' => [
                    'https://picsum.photos/seed/mouse1/400/400.jpg',
                    'https://picsum.photos/seed/mouse2/400/400.jpg',
                ],
                'category_ids' => [1, 5],
                'is_featured' => false,
                'attributes' => [
                    'dpi' => '100-16000',
                    'buttons' => '7 Programmable',
                    'battery_life' => '70 hours',
                    'connection' => '2.4GHz Wireless'
                ]
            ],
            [
                'name' => 'USB-C Hub 7-in-1',
                'short_description' => 'Versatile USB-C hub with multiple connectivity options.',
                'description' => 'Expand your laptop\'s connectivity with our 7-in-1 USB-C Hub. Includes HDMI 4K, USB 3.0 ports, SD card readers, and power delivery support.',
                'price' => 49.99,
                'compare_price' => 69.99,
                'stock_quantity' => 445,
                'sku' => 'UCH-007-7IN1',
                'barcode' => '1234567890129',
                'weight' => 0.067,
                'dimensions' => ['length' => 12.0, 'width' => 4.5, 'height' => 1.8],
                'images' => [
                    'https://picsum.photos/seed/usbhub1/400/400.jpg',
                    'https://picsum.photos/seed/usbhub2/400/400.jpg',
                ],
                'category_ids' => [1, 6],
                'is_featured' => false,
                'attributes' => [
                    'ports' => '7 Ports',
                    'hdmi_output' => '4K @ 30Hz',
                    'usb_ports' => '3x USB 3.0',
                    'card_readers' => 'SD/MicroSD'
                ]
            ],
            [
                'name' => 'Laptop Stand Adjustable',
                'short_description' => 'Ergonomic aluminum laptop stand with height adjustment.',
                'description' => 'Improve your posture and productivity with our Adjustable Laptop Stand. Sturdy aluminum construction, multiple height settings, and improved cooling for your laptop.',
                'price' => 39.99,
                'compare_price' => null,
                'stock_quantity' => 178,
                'sku' => 'LSA-008-ALUM',
                'barcode' => '1234567890130',
                'weight' => 0.850,
                'dimensions' => ['length' => 28.0, 'width' => 24.0, 'height' => 15.0],
                'images' => [
                    'https://picsum.photos/seed/laptopstand1/400/400.jpg',
                    'https://picsum.photos/seed/laptopstand2/400/400.jpg',
                ],
                'category_ids' => [1, 7],
                'is_featured' => false,
                'attributes' => [
                    'material' => 'Aluminum Alloy',
                    'adjustability' => '6 Height Levels',
                    'compatibility' => '10-17 inch laptops',
                    'max_load' => '10kg'
                ]
            ],
            [
                'name' => 'Wireless Charging Pad 15W',
                'short_description' => 'Fast wireless charging pad for smartphones and earbuds.',
                'description' => 'Charge your devices effortlessly with our 15W Wireless Charging Pad. Compatible with all Qi-enabled devices, features LED indicators and overcharge protection.',
                'price' => 29.99,
                'compare_price' => 39.99,
                'stock_quantity' => 289,
                'sku' => 'WCP-009-15W',
                'barcode' => '1234567890131',
                'weight' => 0.120,
                'dimensions' => ['length' => 10.0, 'width' => 10.0, 'height' => 0.8],
                'images' => [
                    'https://picsum.photos/seed/charger1/400/400.jpg',
                    'https://picsum.photos/seed/charger2/400/400.jpg',
                ],
                'category_ids' => [1, 8],
                'is_featured' => false,
                'attributes' => [
                    'power_output' => '15W Max',
                    'compatibility' => 'Qi-enabled devices',
                    'safety_features' => 'Overcharge Protection',
                    'indicator' => 'LED Status Light'
                ]
            ],
            [
                'name' => 'Bluetooth Speaker Waterproof',
                'short_description' => 'Portable waterproof Bluetooth speaker with 360° sound.',
                'description' => 'Take your music anywhere with our Waterproof Bluetooth Speaker. IPX7 water resistance, 360-degree surround sound, and 24-hour battery life.',
                'price' => 89.99,
                'compare_price' => null,
                'stock_quantity' => 167,
                'sku' => 'BSP-010-WP',
                'barcode' => '1234567890132',
                'weight' => 0.450,
                'dimensions' => ['length' => 9.0, 'width' => 9.0, 'height' => 22.0],
                'images' => [
                    'https://picsum.photos/seed/speaker1/400/400.jpg',
                    'https://picsum.photos/seed/speaker2/400/400.jpg',
                    'https://picsum.photos/seed/speaker3/400/400.jpg',
                ],
                'category_ids' => [1, 2, 8],
                'is_featured' => true,
                'attributes' => [
                    'water_resistance' => 'IPX7',
                    'battery_life' => '24 hours',
                    'bluetooth_range' => '30 feet',
                    'sound' => '360° Surround'
                ]
            ]
        ];
    }
}