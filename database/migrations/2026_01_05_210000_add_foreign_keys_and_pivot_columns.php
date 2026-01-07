<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('category_product', function (Blueprint $table): void {
            $table->primary(['category_id', 'product_id']);
            $table->foreign('category_id')->references('id')->on('categories')->cascadeOnDelete();
            $table->foreign('product_id')->references('id')->on('products')->cascadeOnDelete();
            $table->integer('sort_order')->default(0)->after('product_id');
            $table->boolean('is_primary')->default(false)->after('sort_order');
            $table->boolean('is_featured')->default(false)->after('is_primary');
            $table->timestamps();
        });

        Schema::table('order_items', function (Blueprint $table): void {
            $table->foreign('order_id')->references('id')->on('orders')->cascadeOnDelete();
            $table->foreign('product_id')->references('id')->on('products')->restrictOnDelete();
        });

        Schema::table('orders', function (Blueprint $table): void {
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('category_product', function (Blueprint $table): void {
            $table->dropForeign(['category_id']);
            $table->dropForeign(['product_id']);
            $table->dropColumn(['sort_order', 'is_primary', 'is_featured']);
            $table->dropTimestamps();
            $table->dropPrimary(['category_id', 'product_id']);
        });

        Schema::table('order_items', function (Blueprint $table): void {
            $table->dropForeign(['order_id']);
            $table->dropForeign(['product_id']);
        });

        Schema::table('orders', function (Blueprint $table): void {
            $table->dropForeign(['user_id']);
        });
    }
};