<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->admin = \App\Models\User::factory()->create(['is_admin' => true]);
    }

    /** @test */
    public function admin_can_view_categories()
    {
        $category = \App\Models\Category::factory()->create();

        $response = $this->actingAs($this->admin)
            ->get('/admin/categories');

        $response->assertOk();
        $response->assertSee($category->name);
    }

    /** @test */
    public function admin_can_create_category()
    {
        $categoryData = [
            'name' => 'Electronics',
            'description' => 'Electronic devices and gadgets',
        ];

        $response = $this->actingAs($this->admin)
            ->post('/admin/categories', $categoryData);

        $response->assertRedirect('/admin/categories');
        
        $this->assertDatabaseHas('categories', [
            'name' => 'Electronics',
            'description' => 'Electronic devices and gadgets',
        ]);
    }

    /** @test */
    public function admin_can_edit_category()
    {
        $category = \App\Models\Category::factory()->create();

        $updateData = [
            'name' => 'Updated Category',
            'description' => 'Updated description',
        ];

        $response = $this->actingAs($this->admin)
            ->put("/admin/categories/{$category->id}", $updateData);

        $response->assertRedirect('/admin/categories');
        
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Updated Category',
        ]);
    }

    /** @test */
    public function admin_cannot_delete_category_with_products()
    {
        $category = \App\Models\Category::factory()->create();
        $product = \App\Models\Product::factory()->create();
        $category->products()->attach($product->id);

        $response = $this->actingAs($this->admin)
            ->delete("/admin/categories/{$category->id}");

        $response->assertRedirect('/admin/categories');
        $response->assertSessionHas('error');
        
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
        ]);
    }

    /** @test */
    public function admin_can_delete_empty_category()
    {
        $category = \App\Models\Category::factory()->create();

        $response = $this->actingAs($this->admin)
            ->delete("/admin/categories/{$category->id}");

        $response->assertRedirect('/admin/categories');
        
        $this->assertDatabaseMissing('categories', [
            'id' => $category->id,
        ]);
    }

    /** @test */
    public function category_name_must_be_unique()
    {
        \App\Models\Category::factory()->create(['name' => 'Electronics']);

        $response = $this->actingAs($this->admin)
            ->post('/admin/categories', [
                'name' => 'Electronics',
                'description' => 'Duplicate category',
            ]);

        $response->assertSessionHasErrors(['name']);
    }
}