<?php

use App\Models\Product;
use App\Models\Category;

it('displays the product index page with filters', function () {
    // Create test data
    $category = Category::factory()->create(['is_active' => true]);
    $products = Product::factory()->count(15)->active()->create();
    
    // Attach products to category
    $products->each(fn($product) => $product->categories()->attach($category->id));

    $response = $this->get('/products');

    $response->assertStatus(200)
        ->assertViewIs('products.index')
        ->assertViewHas('products')
        ->assertViewHas('categories');
});

it('filters products by search term', function () {
    $product1 = Product::factory()->create(['name' => 'Wireless Headphones']);
    $product2 = Product::factory()->create(['name' => 'Bluetooth Speaker']);
    $product3 = Product::factory()->create(['name' => 'USB Cable']);

    $response = $this->get('/products?search=Wireless');

    $response->assertStatus(200)
        ->assertViewHas('products', fn($products) => $products->contains($product1))
        ->assertViewHas('products', fn($products) => !$products->contains($product2))
        ->assertViewHas('products', fn($products) => !$products->contains($product3));
});

it('filters products by category', function () {
    $category1 = Category::factory()->create(['is_active' => true]);
    $category2 = Category::factory()->create(['is_active' => true]);
    
    $product1 = Product::factory()->create();
    $product2 = Product::factory()->create();
    
    $product1->categories()->attach($category1->id);
    $product2->categories()->attach($category2->id);

    $response = $this->get("/products?categories={$category1->id}");

    $response->assertStatus(200)
        ->assertViewHas('products', fn($products) => $products->contains($product1))
        ->assertViewHas('products', fn($products) => !$products->contains($product2));
});

it('filters products by price range', function () {
    $product1 = Product::factory()->create(['price' => 50]);
    $product2 = Product::factory()->create(['price' => 150]);
    $product3 = Product::factory()->create(['price' => 250]);

    $response = $this->get('/products?min_price=100&max_price=200');

    $response->assertStatus(200)
        ->assertViewHas('products', fn($products) => !$products->contains($product1))
        ->assertViewHas('products', fn($products) => $products->contains($product2))
        ->assertViewHas('products', fn($products) => !$products->contains($product3));
});

it('filters products by stock status', function () {
    $inStockProduct = Product::factory()->create(['stock_quantity' => 10]);
    $outOfStockProduct = Product::factory()->create(['stock_quantity' => 0]);

    $response = $this->get('/products?in_stock=1');

    $response->assertStatus(200)
        ->assertViewHas('products', fn($products) => $products->contains($inStockProduct))
        ->assertViewHas('products', fn($products) => !$products->contains($outOfStockProduct));
});

it('filters products on sale', function () {
    $onSaleProduct = Product::factory()->create([
        'price' => 100,
        'compare_price' => 150
    ]);
    $regularProduct = Product::factory()->create([
        'price' => 100,
        'compare_price' => null
    ]);

    $response = $this->get('/products?on_sale=1');

    $response->assertStatus(200)
        ->assertViewHas('products', fn($products) => $products->contains($onSaleProduct))
        ->assertViewHas('products', fn($products) => !$products->contains($regularProduct));
});

it('sorts products by price low to high', function () {
    $product1 = Product::factory()->create(['price' => 100]);
    $product2 = Product::factory()->create(['price' => 50]);
    $product3 = Product::factory()->create(['price' => 150]);

    $response = $this->get('/products?sort=price-low');

    $response->assertStatus(200);
    $products = $response->viewData('products')->items();
    
    expect($products[0]->id)->toBe($product2->id);
    expect($products[1]->id)->toBe($product1->id);
    expect($products[2]->id)->toBe($product3->id);
});

it('sorts products by price high to low', function () {
    $product1 = Product::factory()->create(['price' => 100]);
    $product2 = Product::factory()->create(['price' => 50]);
    $product3 = Product::factory()->create(['price' => 150]);

    $response = $this->get('/products?sort=price-high');

    $response->assertStatus(200);
    $products = $response->viewData('products')->items();
    
    expect($products[0]->id)->toBe($product3->id);
    expect($products[1]->id)->toBe($product1->id);
    expect($products[2]->id)->toBe($product2->id);
});

it('sorts products by name', function () {
    $product1 = Product::factory()->create(['name' => 'Zebra Print']);
    $product2 = Product::factory()->create(['name' => 'Apple iPhone']);
    $product3 = Product::factory()->create(['name' => 'Banana Case']);

    $response = $this->get('/products?sort=name');

    $response->assertStatus(200);
    $products = $response->viewData('products')->items();
    
    expect($products[0]->id)->toBe($product2->id); // Apple
    expect($products[1]->id)->toBe($product3->id); // Banana
    expect($products[2]->id)->toBe($product1->id); // Zebra
});

it('paginates products correctly', function () {
    Product::factory()->count(25)->active()->create();

    $response = $this->get('/products?per_page=10');

    $response->assertStatus(200)
        ->assertViewHas('products', fn($products) => $products->perPage() === 10)
        ->assertViewHas('products', fn($products) => $products->currentPage() === 1);
});

it('shows individual product page', function () {
    $product = Product::factory()->active()->create(['slug' => 'test-product']);

    $response = $this->get("/products/{$product->slug}");

    $response->assertStatus(200)
        ->assertViewIs('products.show')
        ->assertViewHas('product', fn($product) => $product->slug === 'test-product')
        ->assertViewHas('relatedProducts');
});

it('handles invalid sort parameter gracefully', function () {
    Product::factory()->count(5)->create();

    $response = $this->get('/products?sort=invalid-sort');

    $response->assertStatus(200); // Should not throw error
});

it('validates per_page parameter bounds', function () {
    Product::factory()->count(5)->create();

    // Test minimum bound
    $response = $this->get('/products?per_page=0');
    $response->assertStatus(200);

    // Test maximum bound
    $response = $this->get('/products?per_page=101');
    $response->assertStatus(200);
});