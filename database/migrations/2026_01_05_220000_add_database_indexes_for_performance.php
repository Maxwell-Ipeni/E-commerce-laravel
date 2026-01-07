<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->index(['is_active', 'stock_quantity'], 'products_active_stock_index');
            $table->index(['price'], 'products_price_index');
            $table->index(['created_at'], 'products_created_at_index');
            $table->index(['name'], 'products_name_index');
            $table->index(['slug'], 'products_slug_index');
            $table->index(['price', 'is_active'], 'products_price_active_index');
        });

        Schema::table('categories', function (Blueprint $table): void {
            $table->index(['is_active', 'sort_order'], 'categories_active_sort_index');
            $table->index(['slug'], 'categories_slug_index');
        });

        Schema::table('category_product', function (Blueprint $table): void {
            $table->index(['category_id', 'product_id'], 'category_product_composite_index');
        });

        Schema::table('order_items', function (Blueprint $table): void {
            $table->index(['product_id'], 'order_items_product_index');
            $table->index(['order_id'], 'order_items_order_index');
            $table->index(['created_at'], 'order_items_created_at_index');
        });

        Schema::table('orders', function (Blueprint $table): void {
            $table->index(['user_id'], 'orders_user_index');
            $table->index(['status'], 'orders_status_index');
            $table->index(['payment_status'], 'orders_payment_status_index');
            $table->index(['created_at'], 'orders_created_at_index');
            $table->index(['status', 'created_at'], 'orders_status_created_index');
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->index(['email'], 'users_email_index');
            $table->index(['is_admin'], 'users_admin_index');
        });

        Schema::table('carts', function (Blueprint $table): void {
            $table->index(['session_id'], 'carts_session_index');
            $table->index(['user_id'], 'carts_user_index');
            $table->index(['created_at'], 'carts_created_at_index');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->dropIndex('products_active_stock_index');
            $table->dropIndex('products_price_index');
            $table->dropIndex('products_created_at_index');
            $table->dropIndex('products_name_index');
            $table->dropIndex('products_slug_index');
            $table->dropIndex('products_price_active_index');
        });

        Schema::table('categories', function (Blueprint $table): void {
            $table->dropIndex('categories_active_sort_index');
            $table->dropIndex('categories_slug_index');
        });

        Schema::table('category_product', function (Blueprint $table): void {
            $table->dropIndex('category_product_composite_index');
        });

        Schema::table('order_items', function (Blueprint $table): void {
            $table->dropIndex('order_items_product_index');
            $table->dropIndex('order_items_order_index');
            $table->dropIndex('order_items_created_at_index');
        });

        Schema::table('orders', function (Blueprint $table): void {
            $table->dropIndex('orders_user_index');
            $table->dropIndex('orders_status_index');
            $table->dropIndex('orders_payment_status_index');
            $table->dropIndex('orders_created_at_index');
            $table->dropIndex('orders_status_created_index');
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->dropIndex('users_email_index');
            $table->dropIndex('users_admin_index');
        });

        Schema::table('carts', function (Blueprint $table): void {
            $table->dropIndex('carts_session_index');
            $table->dropIndex('carts_user_index');
            $table->dropIndex('carts_created_at_index');
        });
    }
};