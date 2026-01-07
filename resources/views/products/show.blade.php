@extends('layouts.store')

@section('title', $product->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Product Images -->
        <div class="space-y-4">
            <div class="aspect-w-1 aspect-h-1 bg-gray-100 rounded-lg overflow-hidden">
                @if($product->main_image)
                    <img src="{{ $product->main_image }}" 
                         alt="{{ $product->name }}" 
                         class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center">
                        <i class="fas fa-image text-gray-300 text-6xl"></i>
                    </div>
                @endif
            </div>
            
            @if($product->images && count($product->images) > 1)
                <div class="grid grid-cols-4 gap-2">
                    @foreach($product->images as $image)
                        <div class="aspect-w-1 aspect-h-1 bg-gray-100 rounded cursor-pointer hover:opacity-75">
                            <img src="{{ $image }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Product Details -->
        <div class="space-y-6">
            <!-- Header -->
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $product->name }}</h1>
                
                <!-- Categories -->
                @if($product->categories->isNotEmpty())
                    <div class="flex flex-wrap gap-2 mb-4">
                        @foreach($product->categories as $category)
                            <a href="{{ route('categories.show', $category) }}" 
                               class="text-sm text-blue-600 hover:text-blue-800">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Price -->
            <div class="flex items-center space-x-4">
                <span class="text-3xl font-bold text-gray-900">{{ $product->formatted_price }}</span>
                @if($product->has_discount)
                    <span class="text-xl text-gray-500 line-through">{{ $product->formatted_compare_price }}</span>
                    <span class="bg-red-500 text-white px-2 py-1 rounded-md text-sm font-semibold">
                        -{{ $product->discount_percentage }}%
                    </span>
                @endif
            </div>

            <!-- Stock Status -->
            <div class="flex items-center space-x-2">
                @if($product->is_in_stock)
                    @if($product->has_low_stock)
                        <span class="text-orange-600">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            Only {{ $product->stock_quantity }} left in stock
                        </span>
                    @else
                        <span class="text-green-600">
                            <i class="fas fa-check-circle mr-1"></i>
                            In Stock ({{ $product->stock_quantity }} available)
                        </span>
                    @endif
                @else
                    <span class="text-red-600">
                        <i class="fas fa-times-circle mr-1"></i>
                        Out of Stock
                    </span>
                @endif
            </div>

            <!-- Description -->
            <div>
                <h3 class="text-lg font-semibold mb-2">Description</h3>
                <p class="text-gray-600 leading-relaxed">
                    {{ $product->description ?? 'No description available for this product.' }}
                </p>
            </div>

            <!-- Add to Cart Form -->
            <div x-data="{ quantity: 1 }">
                <form action="{{ route('cart.add') }}" method="POST" x-on:submit.prevent="addToCart({{ $product->id }})">
                    @csrf
                    <div class="flex items-center space-x-4 mb-4">
                        <label for="quantity" class="text-sm font-medium text-gray-700">Quantity:</label>
                        <div class="flex items-center border border-gray-300 rounded-md">
                            <button type="button" 
                                    x-on:click="quantity = Math.max(1, quantity - 1)"
                                    class="px-3 py-2 text-gray-600 hover:bg-gray-100">
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="number" 
                                   id="quantity"
                                   name="quantity" 
                                   x-model="quantity"
                                   min="1" 
                                   max="{{ $product->stock_quantity }}"
                                   class="w-16 text-center border-0 focus:ring-0">
                            <button type="button" 
                                    x-on:click="quantity = Math.min({{ $product->stock_quantity }}, quantity + 1)"
                                    class="px-3 py-2 text-gray-600 hover:bg-gray-100">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                    
                    <button type="submit" 
                            {{ !$product->is_in_stock ? 'disabled' : '' }}
                            class="w-full bg-blue-600 text-white py-3 rounded-md hover:bg-blue-700 transition-colors disabled:bg-gray-300 disabled:cursor-not-allowed font-semibold">
                        <i class="fas fa-shopping-cart mr-2"></i>
                        {{ $product->is_in_stock ? 'Add to Cart' : 'Out of Stock' }}
                    </button>
                </form>
            </div>

            <!-- Features -->
            <div class="border-t pt-6">
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-truck mr-2 text-blue-600"></i>
                        Free shipping on orders over $50
                    </div>
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-undo mr-2 text-blue-600"></i>
                        30-day return policy
                    </div>
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-shield-alt mr-2 text-blue-600"></i>
                        1-year warranty
                    </div>
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-lock mr-2 text-blue-600"></i>
                        Secure payment
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts && $relatedProducts->isNotEmpty())
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Related Products</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $relatedProduct)
                    @include('components.product-card', ['product' => $relatedProduct])
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
function addToCart(productId) {
    const form = document.querySelector('form[x-data]');
    const quantity = form.__x.$data.quantity;
    
    fetch('{{ route("cart.add") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: quantity
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update cart count in header
            const cartCount = document.querySelector('[x-text="cartCount"]');
            if (cartCount) {
                cartCount.textContent = data.cart_count;
            }
            
            // Show success message
            showNotification('Product added to cart!', 'success');
            
            // Reset quantity
            form.__x.$data.quantity = 1;
        } else {
            showNotification(data.message || 'Error adding to cart', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error adding to cart', 'error');
    });
}

function showNotification(message, type = 'info') {
    // Simple notification implementation
    const notification = document.createElement('div');
    notification.className = `fixed top-20 right-4 z-50 p-4 rounded-md text-white ${
        type === 'success' ? 'bg-green-500' : 
        type === 'error' ? 'bg-red-500' : 'bg-blue-500'
    }`;
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}
</script>
@endpush