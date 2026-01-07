<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('category_product', function (Blueprint $table) {
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_primary')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();

            $table->primary(['category_id', 'product_id']);
            $table->index(['category_id', 'sort_order']);
            $table->index(['product_id', 'sort_order']);
        });

        Schema::create('product_product_attribute', function (Blueprint $table) {
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_attribute_id')->constrained()->onDelete('cascade');
            $table->json('value')->nullable();
            $table->timestamps();

            $table->primary(['product_id', 'product_attribute_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_product_attribute');
        Schema::dropIfExists('category_product');
    }
};