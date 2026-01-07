<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->admin = \App\Models\User::factory()->create([
            'is_admin' => true,
        ]);
        
        $this->category = \App\Models\Category::factory()->create();
    }

    /** @test */
    public function admin_can_view_products_index()
    {
        $product = \App\Models\Product::factory()->create();

        $response = $this->actingAs($this->admin)
            ->get('/admin/products');

        $response->assertOk();
        $response->assertSee($product->name);
    }

    /** @test */
    public function admin_can_create_product()
    {
        $productData = [
            'name' => 'Test Product',
            'description' => 'Test Description',
            'price' => 29.99,
            'category_id' => $this->category->id,
            'stock_quantity' => 10,
        ];

        $response = $this->actingAs($this->admin)
            ->post('/admin/products', $productData);

        $response->assertRedirect('/admin/products');
        
        $this->assertDatabaseHas('products', [
            'name' => 'Test Product',
            'price' => 29.99,
        ]);
    }

    /** @test */
    public function admin_can_edit_product()
    {
        $product = \App\Models\Product::factory()->create();

        $updateData = [
            'name' => 'Updated Product',
            'price' => 39.99,
            'category_id' => $this->category->id,
            'stock_quantity' => 15,
        ];

        $response = $this->actingAs($this->admin)
            ->put("/admin/products/{$product->id}", $updateData);

        $response->assertRedirect('/admin/products');
        
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Updated Product',
            'price' => 39.99,
        ]);
    }

    /** @test */
    public function admin_can_delete_product()
    {
        $product = \App\Models\Product::factory()->create();

        $response = $this->actingAs($this->admin)
            ->delete("/admin/products/{$product->id}");

        $response->assertRedirect('/admin/products');
        
        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }

    /** @test */
    public function non_admin_cannot_manage_products()
    {
        $user = \App\Models\User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)
            ->get('/admin/products');

        $response->assertForbidden();
    }

    /** @test */
    public function product_creation_validation_works()
    {
        $response = $this->actingAs($this->admin)
            ->post('/admin/products', []);

        $response->assertSessionHasErrors(['name', 'price', 'category_id', 'stock_quantity']);
    }
}