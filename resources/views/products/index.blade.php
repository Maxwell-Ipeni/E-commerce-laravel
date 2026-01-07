@extends('layouts.store')

@section('title', 'Products')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Products</h1>
        <p class="text-gray-600">Discover our wide range of quality products</p>
    </div>

    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Sidebar Filters -->
        <aside class="lg:w-1/4">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">Filters</h3>
                
                <!-- Search -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                    <input type="text" 
                           x-model="filters.search"
                           @input.debounce.300ms="applyFilters()"
                           placeholder="Search products..."
                           minlength="2"
                           maxlength="255"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                    <p class="text-xs text-gray-500 mt-1">Enter at least 2 characters to search</p>
                </div>

                <!-- Categories -->
                <div class="mb-6">
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Categories</h4>
                    <div class="space-y-2">
                        @foreach($categories as $category)
                            <label class="flex items-center">
                                <input type="checkbox" 
                                       value="{{ $category->id }}"
                                       x-model="filters.categories"
                                       @change="applyFilters()"
                                       class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-2 text-sm text-gray-600">{{ $category->name }} ({{ $category->active_product_count }})</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Price Range -->
                <div class="mb-6">
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Price Range</h4>
                    <div class="flex items-center space-x-2">
                        <input type="number" 
                               x-model="filters.minPrice"
                               @input.debounce.300ms="applyFilters()"
                               placeholder="Min"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                        <span class="text-gray-500">-</span>
                        <input type="number" 
                               x-model="filters.maxPrice"
                               @input.debounce.300ms="applyFilters()"
                               placeholder="Max"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <!-- Stock Status -->
                <div class="mb-6">
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Stock Status</h4>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input type="checkbox" 
                                   x-model="filters.inStock"
                                   @change="applyFilters()"
                                   class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-600">In Stock Only</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" 
                                   x-model="filters.onSale"
                                   @change="applyFilters()"
                                   class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-600">On Sale</span>
                        </label>
                    </div>
                </div>

                <!-- Sort -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Sort By</label>
                    <select x-model="filters.sort" 
                            @change="applyFilters()"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                        <option value="newest">Newest First</option>
                        <option value="price-low">Price: Low to High</option>
                        <option value="price-high">Price: High to Low</option>
                        <option value="name">Name: A to Z</option>
                        <option value="popular">Most Popular</option>
                    </select>
                </div>

                <!-- Clear Filters -->
                <button @click="clearFilters()" 
                        class="w-full bg-gray-200 text-gray-700 py-2 rounded-md hover:bg-gray-300 transition">
                    Clear Filters
                </button>
                </div>
            </div>

            <!-- Results Summary -->
            <div x-show="!loading" x-cloak class="mt-6 text-center text-gray-600">
                <span x-show="products.length > 0">
                    Showing <span x-text="Math.min(products.length, 12)"></span> of 
                    <span>{{ $products->total() }}</span> products
                    <span x-show="products.currentPage > 1">(Page {{ $products->currentPage() }} of {{ $products->lastPage() }})</span>
                </span>
            </div>

            <!-- Pagination -->
            @if($products->hasPages())
                <div class="mt-8" x-show="!loading" x-cloak>
                    {{ $products->links() }}
                </div>
            @endif
        </main>
    </div>
</div>
@endsection