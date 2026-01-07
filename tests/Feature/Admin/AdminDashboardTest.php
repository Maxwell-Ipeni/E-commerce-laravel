<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create admin user
        $this->admin = \App\Models\User::factory()->create([
            'is_admin' => true,
        ]);
        
        // Create regular user
        $this->user = \App\Models\User::factory()->create([
            'is_admin' => false,
        ]);
    }

    /** @test */
    public function admin_can_access_dashboard()
    {
        $response = $this->actingAs($this->admin)
            ->get('/admin');

        $response->assertOk();
        $response->assertSee('Admin Panel');
    }

    /** @test */
    public function non_admin_cannot_access_dashboard()
    {
        $response = $this->actingAs($this->user)
            ->get('/admin');

        $response->assertForbidden();
    }

    /** @test */
    public function guest_cannot_access_dashboard()
    {
        $response = $this->get('/admin');

        $response->assertRedirect('/login');
    }

    /** @test */
    public function dashboard_shows_correct_statistics()
    {
        // Create test data
        $order = \App\Models\Order::factory()->create([
            'user_id' => $this->user->id,
            'total_amount' => 100.00,
            'status' => 'completed',
            'payment_status' => 'paid',
        ]);

        $product = \App\Models\Product::factory()->create();

        $response = $this->actingAs($this->admin)
            ->get('/admin');

        $response->assertSee('1'); // Total orders
        $response->assertSee('1'); // Total products
        $response->assertSee('2'); // Total users (admin + regular user)
        $response->assertSee($order->formatted_total);
    }
}