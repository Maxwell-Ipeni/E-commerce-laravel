@extends('layouts.store')

@section('title', $category->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb -->
    <nav class="flex items-center space-x-2 text-sm text-gray-600 mb-6">
        <a href="{{ route('home') }}" class="hover:text-blue-600">Home</a>
        <span>/</span>
        <a href="{{ route('categories.index') }}" class="hover:text-blue-600">Categories</a>
        <span>/</span>
        <span class="text-gray-900">{{ $category->name }}</span>
    </nav>

    <!-- Category Header -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <div class="flex flex-col md:flex-row items-center md:items-start space-y-4 md:space-y-0 md:space-x-6">
            <!-- Category Image -->
            @if($category->image_url)
                <div class="flex-shrink-0">
                    <img src="{{ $category->image_url }}" 
                         alt="{{ $category->name }}" 
                         class="w-32 h-32 object-cover rounded-lg">
                </div>
            @endif

            <!-- Category Info -->
            <div class="flex-1 text-center md:text-left">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $category->name }}</h1>
                @if($category->description)
                    <p class="text-gray-600 mb-4">{{ $category->description }}</p>
                @endif
                <div class="flex flex-wrap gap-4 text-sm text-gray-500">
                    <span>{{ $category->active_product_count }} products available</span>
                    <span>•</span>
                    <span>Updated {{ $category->updated_at->diffForHumans() }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Subcategories (if any) -->
    @if(isset($subcategories) && $subcategories->isNotEmpty())
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Subcategories</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($subcategories as $subcategory)
                    <a href="#" class="bg-white rounded-md shadow-sm p-4 hover:shadow-md transition-shadow text-center">
                        <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-2">
                            <i class="fas fa-folder text-gray-400"></i>
                        </div>
                        <span class="text-sm text-gray-700">{{ $subcategory->name }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Products Section -->
    <div>
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Products in {{ $category->name }}</h2>
            
            <!-- Sort Options -->
            <div class="flex items-center space-x-4">
                <label class="text-sm text-gray-600">Sort by:</label>
                <select x-model="sortBy" @change="applySort()" 
                        class="px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                    <option value="newest">Newest First</option>
                    <option value="price-low">Price: Low to High</option>
                    <option value="price-high">Price: High to Low</option>
                    <option value="name">Name: A to Z</option>
                    <option value="popular">Most Popular</option>
                </select>
            </div>
        </div>

        <!-- Products Grid -->
        <div x-data="{ 
            sortBy: '{{ request('sort') ?? 'newest' }}',
            applySort() {
                const params = new URLSearchParams(window.location.search);
                if (this.sortBy !== 'newest') {
                    params.set('sort', this.sortBy);
                } else {
                    params.delete('sort');
                }
                window.location.href = `${window.location.pathname}?${params.toString()}`;
            }
        }">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($products as $product)
                    @include('components.product-card')
                @endforeach
            </div>

            <!-- No Products -->
            @if($products->isEmpty())
                <div class="text-center py-12">
                    <i class="fas fa-box-open text-gray-300 text-6xl mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">No products in this category</h3>
                    <p class="text-gray-600 mb-4">Check back later for new products or browse other categories</p>
                    <a href="{{ route('categories.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                        Browse All Categories
                    </a>
                </div>
            @endif
        </div>

        <!-- Pagination -->
        @if($products->hasPages())
            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>
@endsection