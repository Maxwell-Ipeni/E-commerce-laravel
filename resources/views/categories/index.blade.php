@extends('layouts.store')

@section('title', 'Categories')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Shop by Category</h1>
        <p class="text-gray-600">Browse our wide range of product categories</p>
    </div>

    <!-- Categories Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($categories as $category)
            <a href="{{ route('categories.show', $category) }}" 
               class="group bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300 overflow-hidden">
                <!-- Category Image -->
                <div class="relative h-48 bg-gray-100 overflow-hidden">
                    @if($category->image_url)
                        <img src="{{ $category->image_url }}" 
                             alt="{{ $category->name }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <i class="fas fa-th-large text-gray-300 text-4xl"></i>
                        </div>
                    @endif
                </div>

                <!-- Category Info -->
                <div class="p-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2 group-hover:text-blue-600 transition">
                        {{ $category->name }}
                    </h3>
                    
                    @if($category->description)
                        <p class="text-gray-600 text-sm mb-3 line-clamp-2">
                            {{ $category->description }}
                        </p>
                    @endif

                    <!-- Product Count -->
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">
                            {{ $category->active_product_count }} products
                        </span>
                        <i class="fas fa-arrow-right text-blue-600 group-hover:translate-x-1 transition-transform"></i>
                    </div>
                </div>
            </a>
        @endforeach
    </div>

    <!-- No Categories -->
    @if($categories->isEmpty())
        <div class="text-center py-12">
            <i class="fas fa-th-large text-gray-300 text-6xl mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">No categories found</h3>
            <p class="text-gray-600">Check back later for new product categories</p>
        </div>
    @endif
</div>
@endsection