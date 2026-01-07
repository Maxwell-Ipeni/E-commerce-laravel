<?php

use Tests\TestCase;

class ProductModelTest extends TestCase
{
    /** @test */
    public function product_belongs_to_categories()
    {
        $product = \App\Models\Product::factory()->create();
        $category = \App\Models\Category::factory()->create();
        
        $product->categories()->attach($category->id);
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsToMany::class, $product->categories());
        $this->assertTrue($product->categories->contains($category));
    }

    /** @test */
    public function product_has_many_order_items()
    {
        $product = \App\Models\Product::factory()->create();
        $orderItem = \App\Models\OrderItem::factory()->create([
            'product_id' => $product->id,
        ]);
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $product->orderItems());
        $this->assertTrue($product->orderItems->contains($orderItem));
    }

    /** @test */
    public function formatted_price_returns_correct_format()
    {
        $product = \App\Models\Product::factory()->create(['price' => 29.99]);
        
        $this->assertEquals('$29.99', $product->formatted_price);
    }

    /** @test */
    public function is_in_stock_works_correctly()
    {
        $inStockProduct = \App\Models\Product::factory()->create(['stock_quantity' => 10]);
        $outOfStockProduct = \App\Models\Product::factory()->create(['stock_quantity' => 0]);
        
        $this->assertTrue($inStockProduct->isInStock());
        $this->assertFalse($outOfStockProduct->isInStock());
    }

    /** @test */
    public function has_low_stock_works_correctly()
    {
        $normalStockProduct = \App\Models\Product::factory()->create(['stock_quantity' => 10]);
        $lowStockProduct = \App\Models\Product::factory()->create(['stock_quantity' => 3]);
        
        $this->assertFalse($normalStockProduct->hasLowStock());
        $this->assertTrue($lowStockProduct->hasLowStock(5));
    }

    /** @test */
    public function decrement_stock_works_correctly()
    {
        $product = \App\Models\Product::factory()->create(['stock_quantity' => 10]);
        
        $result = $product->decrementStock(3);
        
        $this->assertTrue($result);
        $this->assertEquals(7, $product->fresh()->stock_quantity);
    }

    /** @test */
    public function decrement_stock_fails_with_insufficient_stock()
    {
        $product = \App\Models\Product::factory()->create(['stock_quantity' => 5]);
        
        $result = $product->decrementStock(10);
        
        $this->assertFalse($result);
        $this->assertEquals(5, $product->fresh()->stock_quantity);
    }

    /** @test */
    public function increment_stock_works_correctly()
    {
        $product = \App\Models\Product::factory()->create(['stock_quantity' => 5, 'is_active' => false]);
        
        $product->incrementStock(3);
        
        $this->assertEquals(8, $product->fresh()->stock_quantity);
        $this->assertTrue($product->fresh()->is_active);
    }
}