<?php

use Tests\TestCase;

class OrderModelTest extends TestCase
{
    /** @test */
    public function order_belongs_to_user()
    {
        $user = \App\Models\User::factory()->create();
        $order = \App\Models\Order::factory()->create(['user_id' => $user->id]);
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $order->user());
        $this->assertEquals($user->id, $order->user->id);
    }

    /** @test */
    public function order_has_many_order_items()
    {
        $order = \App\Models\Order::factory()->create();
        $orderItem = \App\Models\OrderItem::factory()->create(['order_id' => $order->id]);
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $order->orderItems());
        $this->assertTrue($order->orderItems->contains($orderItem));
    }

    /** @test */
    public function formatted_total_returns_correct_format()
    {
        $order = \App\Models\Order::factory()->create(['total_amount' => 129.99]);
        
        $this->assertEquals('$129.99', $order->formatted_total);
    }

    /** @test */
    public function status_badge_returns_correct_classes()
    {
        $pendingOrder = \App\Models\Order::factory()->create(['status' => 'pending']);
        $processingOrder = \App\Models\Order::factory()->create(['status' => 'processing']);
        $completedOrder = \App\Models\Order::factory()->create(['status' => 'completed']);
        
        $this->assertEquals('bg-yellow-100 text-yellow-800', $pendingOrder->status_badge);
        $this->assertEquals('bg-blue-100 text-blue-800', $processingOrder->status_badge);
        $this->assertEquals('bg-green-100 text-green-800', $completedOrder->status_badge);
    }

    /** @test */
    public function is_paid_works_correctly()
    {
        $paidOrder = \App\Models\Order::factory()->create(['payment_status' => 'paid']);
        $unpaidOrder = \App\Models\Order::factory()->create(['payment_status' => 'pending']);
        
        $this->assertTrue($paidOrder->isPaid());
        $this->assertFalse($unpaidOrder->isPaid());
    }

    /** @test */
    public function can_be_cancelled_works_correctly()
    {
        $pendingOrder = \App\Models\Order::factory()->create(['status' => 'pending']);
        $processingOrder = \App\Models\Order::factory()->create(['status' => 'processing']);
        $completedOrder = \App\Models\Order::factory()->create(['status' => 'completed']);
        
        $this->assertTrue($pendingOrder->canBeCancelled());
        $this->assertTrue($processingOrder->canBeCancelled());
        $this->assertFalse($completedOrder->canBeCancelled());
    }

    /** @test */
    public function recalculate_total_works_correctly()
    {
        $order = \App\Models\Order::factory()->create(['total_amount' => 100.00]);
        
        // Add some order items
        \App\Models\OrderItem::factory()->create([
            'order_id' => $order->id,
            'quantity' => 2,
            'price' => 25.00,
            'subtotal' => 50.00,
        ]);
        
        \App\Models\OrderItem::factory()->create([
            'order_id' => $order->id,
            'quantity' => 1,
            'price' => 30.00,
            'subtotal' => 30.00,
        ]);
        
        $order->recalculateTotal();
        
        $this->assertEquals(80.00, $order->fresh()->total_amount);
    }
}