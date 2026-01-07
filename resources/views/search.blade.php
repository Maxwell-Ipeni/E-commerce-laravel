@extends('layouts.store')

@section('title', 'Search Results')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Search Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Search Results</h1>
        @if(request('q'))
            <p class="text-gray-600">
                Showing results for "<span class="font-semibold">{{ request('q') }}</span>"
                ({{ $products->total() }} products found)
            </p>
        @else
            <p class="text-gray-600">Browse all products</p>
        @endif
    </div>

    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Sidebar Filters -->
        <aside class="lg:w-1/4">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">Filters</h3>
                
                <!-- Search Box -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                    <form action="{{ route('search') }}" method="GET" class="flex">
                        <input type="text" 
                               name="q"
                               value="{{ request('q') }}"
                               placeholder="Search products..."
                               class="flex-1 px-3 py-2 border border-gray-300 rounded-l-md focus:ring-blue-500 focus:border-blue-500">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-r-md hover:bg-blue-700">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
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
                        <option value="relevance">Most Relevant</option>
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
        </aside>

        <!-- Search Results -->
        <main class="lg:w-3/4">
            <!-- Results Header -->
            <div class="flex justify-between items-center mb-6">
                <div>
                    <p class="text-gray-600">
                        Showing <span class="font-semibold">{{ $products->firstItem() }}-{{ $products->lastItem() }}</span> 
                        of <span class="font-semibold">{{ $products->total() }}</span> results
                    </p>
                </div>
                <div class="flex items-center space-x-2">
                    <label class="text-sm text-gray-600">View:</label>
                    <button @click="gridView = 'grid'" 
                            :class="gridView === 'grid' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700'"
                            class="p-2 rounded">
                        <i class="fas fa-th"></i>
                    </button>
                    <button @click="gridView = 'list'" 
                            :class="gridView === 'list' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700'"
                            class="p-2 rounded">
                        <i class="fas fa-list"></i>
                    </button>
                </div>
            </div>

            <!-- Products Grid -->
            <div x-data="{ 
                gridView: 'grid',
                filters: {
                    categories: [],
                    minPrice: '{{ request('min_price') ?? '' }}',
                    maxPrice: '{{ request('max_price') ?? '' }}',
                    inStock: {{ request('in_stock') ? 'true' : 'false' }},
                    onSale: {{ request('on_sale') ? 'true' : 'false' }},
                    sort: '{{ request('sort') ?? 'relevance' }}'
                },
                applyFilters() {
                    const params = new URLSearchParams();
                    
                    const currentQuery = new URLSearchParams(window.location.search);
                    if (currentQuery.get('q')) {
                        params.set('q', currentQuery.get('q'));
                    }
                    
                    if (this.filters.categories.length) params.set('categories', this.filters.categories.join(','));
                    if (this.filters.minPrice) params.set('min_price', this.filters.minPrice);
                    if (this.filters.maxPrice) params.set('max_price', this.filters.maxPrice);
                    if (this.filters.inStock) params.set('in_stock', '1');
                    if (this.filters.onSale) params.set('on_sale', '1');
                    if (this.filters.sort !== 'relevance') params.set('sort', this.filters.sort);
                    
                    window.location.href = `{{ route('search') }}?${params.toString()}`;
                },
                clearFilters() {
                    const params = new URLSearchParams();
                    const currentQuery = new URLSearchParams(window.location.search);
                    if (currentQuery.get('q')) {
                        params.set('q', currentQuery.get('q'));
                    }
                    window.location.href = `{{ route('search') }}?${params.toString()}`;
                }
            }">
                <div :class="gridView === 'grid' ? 'grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6' : 'space-y-4'">
                    @foreach($products as $product)
                        @include('components.product-card', ['product' => $product])
                    @endforeach
                </div>

                <!-- No Results -->
                @if($products->isEmpty())
                    <div class="text-center py-12">
                        <i class="fas fa-search text-gray-300 text-6xl mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">No products found</h3>
                        <p class="text-gray-600 mb-4">
                            @if(request('q'))
                                Try adjusting your search terms or filters
                            @else
                                Try adjusting your filters
                            @endif
                        </p>
                        <div class="space-x-4">
                            <button @click="clearFilters()" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                                Clear Filters
                            </button>
                            <a href="{{ route('products.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300">
                                Browse All Products
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Pagination -->
            @if($products->hasPages())
                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            @endif
        </main>
    </div>

    <!-- Search Suggestions -->
    @if(request('q') && $products->count() < 3)
        <div class="mt-12 bg-blue-50 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-3">Search Suggestions</h3>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('search') }}?q=electronics" class="bg-white text-blue-600 px-3 py-1 rounded-full text-sm hover:bg-blue-100">
                    Electronics
                </a>
                <a href="{{ route('search') }}?q=clothing" class="bg-white text-blue-600 px-3 py-1 rounded-full text-sm hover:bg-blue-100">
                    Clothing
                </a>
                <a href="{{ route('search') }}?q=books" class="bg-white text-blue-600 px-3 py-1 rounded-full text-sm hover:bg-blue-100">
                    Books
                </a>
                <a href="{{ route('search') }}?q=home" class="bg-white text-blue-600 px-3 py-1 rounded-full text-sm hover:bg-blue-100">
                    Home & Garden
                </a>
                <a href="{{ route('search') }}?q=sports" class="bg-white text-blue-600 px-3 py-1 rounded-full text-sm hover:bg-blue-100">
                    Sports & Outdoors
                </a>
            </div>
        </div>
    @endif
</div>
@endsection