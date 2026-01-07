<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->admin = \App\Models\User::factory()->create(['is_admin' => true]);
        $this->user = \App\Models\User::factory()->create(['is_admin' => false]);
    }

    /** @test */
    public function admin_can_view_orders()
    {
        $order = \App\Models\Order::factory()->create([
            'user_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->admin)
            ->get('/admin/orders');

        $response->assertOk();
        $response->assertSee('#' . $order->id);
    }

    /** @test */
    public function admin_can_view_order_details()
    {
        $order = \App\Models\Order::factory()
            ->has(\App\Models\OrderItem::factory()->count(2))
            ->create(['user_id' => $this->user->id]);

        $response = $this->actingAs($this->admin)
            ->get("/admin/orders/{$order->id}");

        $response->assertOk();
        $response->assertSee($order->user->name);
        $response->assertSee($order->formatted_total);
    }

    /** @test */
    public function admin_can_update_order_status()
    {
        $order = \App\Models\Order::factory()->create([
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)
            ->patch("/admin/orders/{$order->id}/status", [
                'status' => 'processing',
            ]);

        $response->assertRedirect("/admin/orders/{$order->id}");
        
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'processing',
        ]);
    }

    /** @test */
    public function admin_can_update_payment_status()
    {
        $order = \App\Models\Order::factory()->create([
            'payment_status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)
            ->patch("/admin/orders/{$order->id}/payment-status", [
                'payment_status' => 'paid',
            ]);

        $response->assertRedirect("/admin/orders/{$order->id}");
        
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'paid',
        ]);
    }

    /** @test */
    public function admin_can_delete_cancelled_order()
    {
        $order = \App\Models\Order::factory()->create([
            'status' => 'cancelled',
        ]);

        $response = $this->actingAs($this->admin)
            ->delete("/admin/orders/{$order->id}");

        $response->assertRedirect('/admin/orders');
        
        $this->assertDatabaseMissing('orders', [
            'id' => $order->id,
        ]);
    }

    /** @test */
    public function admin_cannot_delete_completed_order()
    {
        $order = \App\Models\Order::factory()->create([
            'status' => 'completed',
        ]);

        $response = $this->actingAs($this->admin)
            ->delete("/admin/orders/{$order->id}");

        $response->assertRedirect("/admin/orders/{$order->id}");
        $response->assertSessionHas('error');
        
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
        ]);
    }
}