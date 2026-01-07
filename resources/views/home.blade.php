@extends('layouts.store')

@section('title', 'Welcome to ' . config('app.name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-lg text-white p-12 mb-12">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Welcome to {{ config('app.name') }}</h1>
            <p class="text-xl mb-8 opacity-90">Discover amazing products at great prices</p>
            <a href="{{ route('products.index') }}" 
               class="bg-white text-blue-600 px-8 py-3 rounded-md font-semibold hover:bg-gray-100 transition">
                Shop Now
            </a>
        </div>
    </section>

    <!-- Featured Categories -->
    @if($categories->isNotEmpty())
        <section class="mb-12">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-900">Shop by Category</h2>
                <a href="{{ route('categories.index') }}" class="text-blue-600 hover:text-blue-700">
                    View All →
                </a>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                @foreach($categories as $category)
                    <a href="{{ route('categories.show', $category) }}" 
                       class="group text-center p-4 bg-white rounded-lg shadow-sm hover:shadow-md transition">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-2 group-hover:bg-blue-100 transition">
                            @if($category->image_url)
                                <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="w-full h-full object-cover rounded-full">
                            @else
                                <i class="fas fa-th-large text-gray-400 text-xl"></i>
                            @endif
                        </div>
                        <h3 class="text-sm font-medium text-gray-900 group-hover:text-blue-600">
                            {{ $category->name }}
                        </h3>
                        <p class="text-xs text-gray-500">{{ $category->active_product_count }} items</p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Featured Products -->
    @if($featuredProducts->isNotEmpty())
        <section class="mb-12">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-900">Featured Products</h2>
                <a href="{{ route('products.index') }}" class="text-blue-600 hover:text-blue-700">
                    View All →
                </a>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($featuredProducts as $product)
                    @include('components.product-card')
                @endforeach
            </div>
        </section>
    @endif

    <!-- Popular Products -->
    @if($popularProducts->isNotEmpty())
        <section class="mb-12">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-900">Popular Products</h2>
                <a href="{{ route('products.index', ['sort' => 'popular']) }}" class="text-blue-600 hover:text-blue-700">
                    View All →
                </a>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($popularProducts as $product)
                    @include('components.product-card')
                @endforeach
            </div>
        </section>
    @endif

    <!-- New Arrivals -->
    @if($newProducts->isNotEmpty())
        <section class="mb-12">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-900">New Arrivals</h2>
                <a href="{{ route('products.index', ['sort' => 'newest']) }}" class="text-blue-600 hover:text-blue-700">
                    View All →
                </a>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($newProducts as $product)
                    @include('components.product-card')
                @endforeach
            </div>
        </section>
    @endif

    <!-- Features Section -->
    <section class="bg-gray-50 rounded-lg p-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
            <div>
                <i class="fas fa-shipping-fast text-3xl text-blue-600 mb-4"></i>
                <h3 class="font-semibold text-gray-900 mb-2">Free Shipping</h3>
                <p class="text-sm text-gray-600">On orders over $50</p>
            </div>
            <div>
                <i class="fas fa-undo text-3xl text-blue-600 mb-4"></i>
                <h3 class="font-semibold text-gray-900 mb-2">Easy Returns</h3>
                <p class="text-sm text-gray-600">30-day return policy</p>
            </div>
            <div>
                <i class="fas fa-lock text-3xl text-blue-600 mb-4"></i>
                <h3 class="font-semibold text-gray-900 mb-2">Secure Payment</h3>
                <p class="text-sm text-gray-600">100% secure transactions</p>
            </div>
            <div>
                <i class="fas fa-headset text-3xl text-blue-600 mb-4"></i>
                <h3 class="font-semibold text-gray-900 mb-2">24/7 Support</h3>
                <p class="text-sm text-gray-600">Dedicated customer service</p>
            </div>
        </div>
    </section>
</div>
@endsection