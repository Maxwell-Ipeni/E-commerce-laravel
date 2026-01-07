<?php

use Tests\TestCase;

class ProductTest extends TestCase
{
    /** @test */
    public function can_view_homepage()
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Welcome to');
    }

    /** @test */
    public function can_view_products_page()
    {
        $response = $this->get('/products');

        $response->assertOk();
        $response->assertSee('Products');
    }

    /** @test */
    public function can_view_product_details()
    {
        $product = \App\Models\Product::factory()->create([
            'is_active' => true,
            'stock_quantity' => 10,
        ]);

        $response = $this->get("/products/{$product->slug}");

        $response->assertOk();
        $response->assertSee($product->name);
        $response->assertSee($product->formatted_price);
    }

    /** @test */
    public function cannot_view_inactive_product()
    {
        $product = \App\Models\Product::factory()->create([
            'is_active' => false,
        ]);

        $response = $this->get("/products/{$product->slug}");

        $response->assertNotFound();
    }

    /** @test */
    public function can_view_categories_page()
    {
        $response = $this->get('/categories');

        $response->assertOk();
        $response->assertSee('Shop by Category');
    }

    /** @test */
    public function can_view_category_products()
    {
        $category = \App\Models\Category::factory()->create(['is_active' => true]);
        $product = \App\Models\Product::factory()->create(['is_active' => true]);
        $category->products()->attach($product->id);

        $response = $this->get("/categories/{$category->slug}");

        $response->assertOk();
        $response->assertSee($category->name);
        $response->assertSee($product->name);
    }

    /** @test */
    public function search_works_correctly()
    {
        $product = \App\Models\Product::factory()->create([
            'name' => 'Unique Product Name',
            'is_active' => true,
        ]);

        $response = $this->get('/search?q=Unique+Product');

        $response->assertOk();
        $response->assertSee('Unique Product Name');
    }

    /** @test */
    public function can_filter_products_by_price()
    {
        \App\Models\Product::factory()->create([
            'name' => 'Cheap Product',
            'price' => 10.00,
            'is_active' => true,
        ]);

        \App\Models\Product::factory()->create([
            'name' => 'Expensive Product',
            'price' => 100.00,
            'is_active' => true,
        ]);

        $response = $this->get('/products?min_price=5&max_price=50');

        $response->assertOk();
        $response->assertSee('Cheap Product');
        $response->assertDontSee('Expensive Product');
    }

    /** @test */
    public function can_filter_products_by_category()
    {
        $category = \App\Models\Category::factory()->create(['is_active' => true]);
        $product = \App\Models\Product::factory()->create(['is_active' => true]);
        $category->products()->attach($product->id);

        $response = $this->get("/products?categories={$category->id}");

        $response->assertOk();
        $response->assertSee($product->name);
    }

    /** @test */
    public function pagination_works_on_products_page()
    {
        // Create 15 products
        \App\Models\Product::factory()->count(15)->create(['is_active' => true]);

        $response = $this->get('/products');

        $response->assertOk();
        $response->assertViewHas('products');
        
        // Check pagination links are present
        $response->assertSee('Next');
    }
}