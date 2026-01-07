<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            // Additional performance indexes for catalog operations
            $table->index(['is_active', 'created_at'], 'products_active_created_index');
            $table->index(['is_active', 'price'], 'products_active_price_index');
            $table->index(['is_active', 'is_featured'], 'products_active_featured_index');
            $table->index(['price', 'is_active', 'created_at'], 'products_price_active_created_index');
            $table->index(['stock_quantity', 'is_active'], 'products_stock_active_index');
            $table->index(['brand_id', 'is_active'], 'products_brand_active_index');
            $table->index(['compare_price', 'price'], 'products_sale_price_index');
            
            // Full-text search indexes (if supported)
            if (config('database.default') === 'mysql') {
                $table->rawIndex('(name, description, short_description)', 'products_fulltext_search');
            }
            
            // Compound indexes for common filter combinations
            $table->index(['is_active', 'stock_quantity', 'price'], 'products_active_stock_price_index');
            $table->index(['is_active', 'is_featured', 'created_at'], 'products_active_featured_created_index');
        });

        Schema::table('categories', function (Blueprint $table): void {
            // Additional indexes for category filtering
            $table->index(['is_active', 'created_at'], 'categories_active_created_index');
            $table->index(['sort_order', 'is_active'], 'categories_sort_active_index');
        });

        Schema::table('category_product', function (Blueprint $table): void {
            // Better composite indexes for category filtering
            $table->index(['category_id', 'product_id', 'sort_order'], 'category_product_composite_sort_index');
            $table->dropIndex('category_product_composite_index');
        });

        // Add indexes for reviews (if they exist)
        if (Schema::hasTable('reviews')) {
            Schema::table('reviews', function (Blueprint $table): void {
                $table->index(['product_id', 'rating'], 'reviews_product_rating_index');
                $table->index(['product_id', 'created_at'], 'reviews_product_created_index');
                $table->index(['is_approved', 'created_at'], 'reviews_approved_created_index');
            });
        }

        // Add indexes for brands (if they exist)
        if (Schema::hasTable('brands')) {
            Schema::table('brands', function (Blueprint $table): void {
                $table->index(['is_active', 'sort_order'], 'brands_active_sort_index');
                $table->index(['name'], 'brands_name_index');
            });
        }

        // Optimize order_items indexes for popular products calculation
        Schema::table('order_items', function (Blueprint $table): void {
            $table->dropIndex('order_items_product_index');
            $table->index(['product_id', 'quantity'], 'order_items_product_quantity_index');
            $table->index(['product_id', 'created_at'], 'order_items_product_created_index');
            $table->index(['created_at', 'quantity'], 'order_items_created_quantity_index');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->dropIndex('products_active_created_index');
            $table->dropIndex('products_active_price_index');
            $table->dropIndex('products_active_featured_index');
            $table->dropIndex('products_price_active_created_index');
            $table->dropIndex('products_stock_active_index');
            $table->dropIndex('products_brand_active_index');
            $table->dropIndex('products_sale_price_index');
            
            if (config('database.default') === 'mysql') {
                $table->dropIndex('products_fulltext_search');
            }
            
            $table->dropIndex('products_active_stock_price_index');
            $table->dropIndex('products_active_featured_created_index');
        });

        Schema::table('categories', function (Blueprint $table): void {
            $table->dropIndex('categories_active_created_index');
            $table->dropIndex('categories_sort_active_index');
        });

        Schema::table('category_product', function (Blueprint $table): void {
            $table->index(['category_id', 'product_id'], 'category_product_composite_index');
            $table->dropIndex('category_product_composite_sort_index');
        });

        if (Schema::hasTable('reviews')) {
            Schema::table('reviews', function (Blueprint $table): void {
                $table->dropIndex('reviews_product_rating_index');
                $table->dropIndex('reviews_product_created_index');
                $table->dropIndex('reviews_approved_created_index');
            });
        }

        if (Schema::hasTable('brands')) {
            Schema::table('brands', function (Blueprint $table): void {
                $table->dropIndex('brands_active_sort_index');
                $table->dropIndex('brands_name_index');
            });
        }

        Schema::table('order_items', function (Blueprint $table): void {
            $table->dropIndex('order_items_product_quantity_index');
            $table->dropIndex('order_items_product_created_index');
            $table->dropIndex('order_items_created_quantity_index');
            $table->index(['product_id'], 'order_items_product_index');
        });
    }
};