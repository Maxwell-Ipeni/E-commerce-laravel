<?php

use App\Http\Resources\ProductResource;
use App\Http\Resources\ProductCollection;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('can fetch products via api', function () {
    Product::factory()->count(5)->create(['is_active' => true]);

    $response = $this->getJson('/api/v1/products');

    $response->assertOk();
    $response->assertJsonStructure([
        'data' => [
            '*' => [
                'id',
                'name',
                'slug',
                'description',
                'price',
                'formatted_price',
                'compare_price',
                'formatted_compare_price',
                'has_discount',
                'discount_percentage',
                'stock_quantity',
                'is_in_stock',
                'sku',
                'images',
                'main_image',
                'categories',
                'created_at',
                'updated_at'
            ]
        ],
        'links' => [
            'first',
            'last',
            'prev',
            'next'
        ],
        'meta' => [
            'current_page',
            'last_page',
            'per_page',
            'total',
            'from',
            'to'
        ]
    ]);
});

it('can filter products by price range via api', function () {
    Product::factory()->create([
        'name' => 'Cheap Product',
        'price' => 10.00,
        'is_active' => true,
    ]);

    Product::factory()->create([
        'name' => 'Expensive Product',
        'price' => 100.00,
        'is_active' => true,
    ]);

    $response = $this->getJson('/api/v1/products?min_price=5&max_price=50');

    $response->assertOk();
    $response->assertJsonCount(1, 'data');
    $response->assertJsonFragment(['name' => 'Cheap Product']);
    $response->assertJsonMissing(['name' => 'Expensive Product']);
});

it('can filter products by category via api', function () {
    $category = Category::factory()->create(['is_active' => true]);
    $product = Product::factory()->create(['is_active' => true]);
    $category->products()->attach($product->id);

    Product::factory()->create(['is_active' => true]); // Product without category

    $response = $this->getJson("/api/v1/products?categories={$category->id}");

    $response->assertOk();
    $response->assertJsonCount(1, 'data');
    $response->assertJsonFragment(['name' => $product->name]);
});

it('can search products via api', function () {
    Product::factory()->create([
        'name' => 'Amazing Widget',
        'is_active' => true,
    ]);

    Product::factory()->create([
        'name' => 'Boring Gadget',
        'is_active' => true,
    ]);

    $response = $this->getJson('/api/v1/products/search?q=Amazing');

    $response->assertOk();
    $response->assertJsonCount(1, 'data');
    $response->assertJsonFragment(['name' => 'Amazing Widget']);
});

it('can sort products by price low to high via api', function () {
    $expensive = Product::factory()->create([
        'name' => 'Expensive Product',
        'price' => 100.00,
        'is_active' => true,
    ]);

    $cheap = Product::factory()->create([
        'name' => 'Cheap Product',
        'price' => 10.00,
        'is_active' => true,
    ]);

    $response = $this->getJson('/api/v1/products?sort=price-low');

    $response->assertOk();
    $data = $response->json('data');
    expect($data[0]['name'])->toBe('Cheap Product');
    expect($data[1]['name'])->toBe('Expensive Product');
});

it('can sort products by price high to low via api', function () {
    $expensive = Product::factory()->create([
        'name' => 'Expensive Product',
        'price' => 100.00,
        'is_active' => true,
    ]);

    $cheap = Product::factory()->create([
        'name' => 'Cheap Product',
        'price' => 10.00,
        'is_active' => true,
    ]);

    $response = $this->getJson('/api/v1/products?sort=price-high');

    $response->assertOk();
    $data = $response->json('data');
    expect($data[0]['name'])->toBe('Expensive Product');
    expect($data[1]['name'])->toBe('Cheap Product');
});

it('can show single product via api', function () {
    $product = Product::factory()->create(['is_active' => true]);
    $category = Category::factory()->create(['is_active' => true]);
    $product->categories()->attach($category->id);

    $response = $this->getJson("/api/v1/products/{$product->slug}");

    $response->assertOk();
    $response->assertJsonStructure([
        'id',
        'name',
        'slug',
        'description',
        'price',
        'formatted_price',
        'compare_price',
        'formatted_compare_price',
        'has_discount',
        'discount_percentage',
        'stock_quantity',
        'is_in_stock',
        'sku',
        'images',
        'main_image',
        'categories',
        'created_at',
        'updated_at'
    ]);
    $response->assertJsonFragment(['name' => $product->name]);
});

it('cannot show inactive product via api', function () {
    $product = Product::factory()->create(['is_active' => false]);

    $response = $this->getJson("/api/v1/products/{$product->slug}");

    $response->assertNotFound();
    $response->assertJson(['message' => 'Product not found']);
});

it('can filter products that are in stock via api', function () {
    Product::factory()->create([
        'name' => 'In Stock Product',
        'stock_quantity' => 10,
        'is_active' => true,
    ]);

    Product::factory()->create([
        'name' => 'Out of Stock Product',
        'stock_quantity' => 0,
        'is_active' => true,
    ]);

    $response = $this->getJson('/api/v1/products?in_stock=1');

    $response->assertOk();
    $response->assertJsonCount(1, 'data');
    $response->assertJsonFragment(['name' => 'In Stock Product']);
});

it('can filter products that are on sale via api', function () {
    Product::factory()->create([
        'name' => 'Sale Product',
        'price' => 50.00,
        'compare_price' => 100.00,
        'is_active' => true,
    ]);

    Product::factory()->create([
        'name' => 'Regular Product',
        'price' => 50.00,
        'compare_price' => null,
        'is_active' => true,
    ]);

    $response = $this->getJson('/api/v1/products?on_sale=1');

    $response->assertOk();
    $response->assertJsonCount(1, 'data');
    $response->assertJsonFragment(['name' => 'Sale Product']);
});

it('can paginate products via api', function () {
    Product::factory()->count(25)->create(['is_active' => true]);

    $response = $this->getJson('/api/v1/products?per_page=10');

    $response->assertOk();
    $response->assertJsonCount(10, 'data');
    $response->assertJsonFragment(['total' => 25]);
    $response->assertJsonFragment(['per_page' => 10]);
    $response->assertJsonFragment(['current_page' => 1]);
});

it('can fetch categories via api', function () {
    Category::factory()->count(3)->create(['is_active' => true]);

    $response = $this->getJson('/api/v1/categories');

    $response->assertOk();
    $response->assertJsonStructure([
        'data' => [
            '*' => [
                'id',
                'name',
                'slug',
                'description',
                'image',
                'products_count',
                'created_at',
                'updated_at'
            ]
        ]
    ]);
    $response->assertJsonCount(3, 'data');
});

it('can fetch products by category via api', function () {
    $category = Category::factory()->create(['is_active' => true]);
    $product = Product::factory()->create(['is_active' => true]);
    $category->products()->attach($product->id);

    $response = $this->getJson("/api/v1/categories/{$category->slug}/products");

    $response->assertOk();
    $response->assertJsonCount(1, 'data');
    $response->assertJsonFragment(['name' => $product->name]);
});

it('cannot fetch products for inactive category via api', function () {
    $category = Category::factory()->create(['is_active' => false]);

    $response = $this->getJson("/api/v1/categories/{$category->slug}/products");

    $response->assertNotFound();
    $response->assertJson(['message' => 'Category not found']);
});