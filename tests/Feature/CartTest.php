<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = \App\Models\User::factory()->create();
        $this->product = \App\Models\Product::factory()->create([
            'stock_quantity' => 10,
            'price' => 29.99,
        ]);
    }

    /** @test */
    public function guest_can_view_cart()
    {
        $response = $this->get('/cart');

        $response->assertOk();
    }

    /** @test */
    public function user_can_add_product_to_cart()
    {
        $response = $this->post('/cart/add', [
            'product_id' => $this->product->id,
            'quantity' => 2,
        ]);

        $response->assertJson([
            'success' => true,
            'cart_count' => 2,
        ]);
    }

    /** @test */
    public function cannot_add_out_of_stock_product()
    {
        $outOfStockProduct = \App\Models\Product::factory()->create([
            'stock_quantity' => 0,
        ]);

        $response = $this->post('/cart/add', [
            'product_id' => $outOfStockProduct->id,
            'quantity' => 1,
        ]);

        $response->assertJsonValidationErrors(['product_id']);
    }

    /** @test */
    public function cannot_add_more_than_available_stock()
    {
        $response = $this->post('/cart/add', [
            'product_id' => $this->product->id,
            'quantity' => 15, // More than available stock (10)
        ]);

        $response->assertJson([
            'success' => false,
        ]);
    }

    /** @test */
    public function can_update_cart_item_quantity()
    {
        // Add item to cart first
        $this->post('/cart/add', [
            'product_id' => $this->product->id,
            'quantity' => 2,
        ]);

        // Update quantity
        $response = $this->patch('/cart/update', [
            'item_id' => (string)$this->product->id,
            'quantity' => 5,
        ]);

        $response->assertJson([
            'success' => true,
            'cart_count' => 5,
        ]);
    }

    /** @test */
    public function can_remove_cart_item()
    {
        // Add item to cart first
        $this->post('/cart/add', [
            'product_id' => $this->product->id,
            'quantity' => 2,
        ]);

        $response = $this->delete('/cart/remove', [
            'item_id' => (string)$this->product->id,
        ]);

        $response->assertJson([
            'success' => true,
            'cart_count' => 0,
        ]);
    }

    /** @test */
    public function can_clear_cart()
    {
        // Add items to cart first
        $this->post('/cart/add', [
            'product_id' => $this->product->id,
            'quantity' => 2,
        ]);

        $response = $this->delete('/cart/clear');

        $response->assertRedirect('/cart');
        $response->assertSessionHas('success');
    }

    /** @test */
    public function cart_add_validates_required_fields()
    {
        $response = $this->post('/cart/add', []);

        $response->assertJsonValidationErrors(['product_id', 'quantity']);
    }

    /** @test */
    public function cart_count_endpoint_works()
    {
        // Add item to cart first
        $this->post('/cart/add', [
            'product_id' => $this->product->id,
            'quantity' => 3,
        ]);

        $response = $this->get('/cart/count');

        $response->assertJson([
            'success' => true,
            'count' => 3,
        ]);
    }
}