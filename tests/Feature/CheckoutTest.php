<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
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
    public function guest_cannot_access_checkout()
    {
        $response = $this->get('/checkout');

        $response->assertRedirect('/login');
    }

    /** @test */
    public function user_can_access_checkout_with_items()
    {
        // Add item to cart
        $this->actingAs($this->user)
            ->post('/cart/add', [
                'product_id' => $this->product->id,
                'quantity' => 2,
            ]);

        $response = $this->actingAs($this->user)
            ->get('/checkout');

        $response->assertOk();
        $response->assertSee('Checkout');
    }

    /** @test */
    public function user_cannot_access_checkout_with_empty_cart()
    {
        $response = $this->actingAs($this->user)
            ->get('/checkout');

        $response->assertRedirect('/cart');
        $response->assertSessionHas('error');
    }

    /** @test */
    public function can_process_checkout_successfully()
    {
        // Add item to cart
        $this->actingAs($this->user)
            ->post('/cart/add', [
                'product_id' => $this->product->id,
                'quantity' => 2,
            ]);

        $checkoutData = [
            'shipping_address' => [
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'john@example.com',
                'phone' => '123-456-7890',
                'address' => '123 Main St',
                'city' => 'Anytown',
                'state' => 'CA',
                'postal_code' => '12345',
                'country' => 'US',
            ],
            'billing_address' => [
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'john@example.com',
                'phone' => '123-456-7890',
                'address' => '123 Main St',
                'city' => 'Anytown',
                'state' => 'CA',
                'postal_code' => '12345',
                'country' => 'US',
            ],
            'payment_method' => 'cod',
        ];

        $response = $this->actingAs($this->user)
            ->post('/checkout/process', $checkoutData);

        $response->assertRedirectContains('/checkout/success/');
        
        $this->assertDatabaseHas('orders', [
            'user_id' => $this->user->id,
            'payment_method' => 'cod',
            'status' => 'processing',
            'payment_status' => 'pending',
        ]);

        // Check order items were created
        $order = \App\Models\Order::where('user_id', $this->user->id)->first();
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $this->product->id,
            'quantity' => 2,
        ]);

        // Check product stock was decremented
        $this->assertDatabaseHas('products', [
            'id' => $this->product->id,
            'stock_quantity' => 8, // 10 - 2
        ]);
    }

    /** @test */
    public function checkout_validates_required_fields()
    {
        $response = $this->actingAs($this->user)
            ->post('/checkout/process', []);

        $response->assertSessionHasErrors([
            'shipping_address.first_name',
            'shipping_address.last_name',
            'shipping_address.email',
            'payment_method',
        ]);
    }

    /** @test */
    public function checkout_fails_with_invalid_payment_method()
    {
        // Add item to cart
        $this->actingAs($this->user)
            ->post('/cart/add', [
                'product_id' => $this->product->id,
                'quantity' => 1,
            ]);

        $response = $this->actingAs($this->user)
            ->post('/checkout/process', [
                'shipping_address' => [
                    'first_name' => 'John',
                    'last_name' => 'Doe',
                    'email' => 'john@example.com',
                    'phone' => '123-456-7890',
                    'address' => '123 Main St',
                    'city' => 'Anytown',
                    'state' => 'CA',
                    'postal_code' => '12345',
                    'country' => 'US',
                ],
                'billing_address' => [
                    'first_name' => 'John',
                    'last_name' => 'Doe',
                    'email' => 'john@example.com',
                    'phone' => '123-456-7890',
                    'address' => '123 Main St',
                    'city' => 'Anytown',
                    'state' => 'CA',
                    'postal_code' => '12345',
                    'country' => 'US',
                ],
                'payment_method' => 'invalid_method',
            ]);

        $response->assertSessionHasErrors(['payment_method']);
    }

    /** @test */
    public function cannot_checkout_with_out_of_stock_items()
    {
        // Add item to cart
        $this->actingAs($this->user)
            ->post('/cart/add', [
                'product_id' => $this->product->id,
                'quantity' => 1,
            ]);

        // Make product out of stock
        $this->product->update(['stock_quantity' => 0]);

        $response = $this->actingAs($this->user)
            ->post('/checkout/process', [
                'shipping_address' => [
                    'first_name' => 'John',
                    'last_name' => 'Doe',
                    'email' => 'john@example.com',
                    'phone' => '123-456-7890',
                    'address' => '123 Main St',
                    'city' => 'Anytown',
                    'state' => 'CA',
                    'postal_code' => '12345',
                    'country' => 'US',
                ],
                'billing_address' => [
                    'first_name' => 'John',
                    'last_name' => 'Doe',
                    'email' => 'john@example.com',
                    'phone' => '123-456-7890',
                    'address' => '123 Main St',
                    'city' => 'Anytown',
                    'state' => 'CA',
                    'postal_code' => '12345',
                    'country' => 'US',
                ],
                'payment_method' => 'cod',
            ]);

        $response->assertRedirect('/cart');
        $response->assertSessionHas('error');
    }
}