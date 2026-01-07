<?php

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('user has many orders', function () {
    $user = User::factory()->create();
    $order = Order::factory()->create(['user_id' => $user->id]);

    expect($user->orders)->toHaveCount(1);
    expect($user->orders->first()->id)->toBe($order->id);
});

test('order belongs to user', function () {
    $user = User::factory()->create();
    $order = Order::factory()->create(['user_id' => $user->id]);

    expect($order->user->id)->toBe($user->id);
});

test('order has many order items', function () {
    $order = Order::factory()->create();
    $orderItem1 = OrderItem::factory()->create(['order_id' => $order->id]);
    $orderItem2 = OrderItem::factory()->create(['order_id' => $order->id]);

    expect($order->orderItems)->toHaveCount(2);
});

test('order item belongs to order', function () {
    $order = Order::factory()->create();
    $orderItem = OrderItem::factory()->create(['order_id' => $order->id]);

    expect($orderItem->order->id)->toBe($order->id);
});

test('order item belongs to product', function () {
    $product = Product::factory()->create();
    $orderItem = OrderItem::factory()->create(['product_id' => $product->id]);

    expect($orderItem->product->id)->toBe($product->id);
});

test('product has many order items', function () {
    $product = Product::factory()->create();
    $orderItem1 = OrderItem::factory()->create(['product_id' => $product->id]);
    $orderItem2 = OrderItem::factory()->create(['product_id' => $product->id]);

    expect($product->orderItems)->toHaveCount(2);
});

test('product belongs to many categories', function () {
    $product = Product::factory()->create();
    $category1 = Category::factory()->create();
    $category2 = Category::factory()->create();

    $product->categories()->attach([$category1->id, $category2->id]);

    expect($product->categories)->toHaveCount(2);
    expect($product->categories->pluck('id'))->toContain($category1->id, $category2->id);
});

test('category has many products', function () {
    $category = Category::factory()->create();
    $product1 = Product::factory()->create();
    $product2 = Product::factory()->create();

    $category->products()->attach([$product1->id, $product2->id]);

    expect($category->products)->toHaveCount(2);
    expect($category->products->pluck('id'))->toContain($product1->id, $product2->id);
});

test('product scopes work correctly', function () {
    Product::factory()->create(['is_active' => false, 'stock_quantity' => 0]);
    Product::factory()->create(['is_active' => true, 'stock_quantity' => 5]);
    Product::factory()->create(['is_active' => true, 'stock_quantity' => 0]);

    expect(Product::active()->count())->toBe(2);
    expect(Product::inStock()->count())->toBe(1);
    expect(Product::active()->inStock()->count())->toBe(1);
});

test('category scopes work correctly', function () {
    Category::factory()->create(['is_active' => false]);
    Category::factory()->create(['is_active' => true]);
    Category::factory()->create(['is_active' => true]);

    expect(Category::active()->count())->toBe(2);
});
