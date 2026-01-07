@extends('layouts.store')

@section('title', $comparison->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $comparison->name }}</h1>
            <p class="text-gray-600 mt-1">
                Created {{ $comparison->created_at->diffForHumans() }} • 
                {{ $comparison->products->count() }} products
            </p>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('comparisons.edit', $comparison) }}" 
               class="bg-gray-100 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-200 transition">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
            <form action="{{ route('comparisons.destroy', $comparison) }}" method="POST" 
                  onsubmit="return confirm('Are you sure you want to delete this comparison?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-100 text-red-700 px-4 py-2 rounded-md hover:bg-red-200 transition">
                    <i class="fas fa-trash mr-2"></i>Delete
                </button>
            </form>
        </div>
    </div>

    @if($comparison->products->isNotEmpty())
        <!-- Comparison Table -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <!-- Product Headers -->
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="text-left p-4 font-medium text-gray-900 w-48">Feature</th>
                            @foreach($comparison->products as $product)
                                <th class="text-center p-4 font-medium text-gray-900 min-w-[200px]">
                                    <div class="space-y-3">
                                        <div class="w-24 h-24 mx-auto bg-gray-100 rounded-lg overflow-hidden">
                                            @if($product->main_image)
                                                <img src="{{ $product->main_image }}" 
                                                     alt="{{ $product->name }}" 
                                                     class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center">
                                                    <i class="fas fa-image text-gray-300 text-2xl"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <h3 class="text-sm font-semibold text-gray-900 mb-1">{{ $product->name }}</h3>
                                            <div class="space-y-1">
                                                <p class="text-lg font-bold text-blue-600">{{ $product->formatted_price }}</p>
                                                @if($product->has_discount)
                                                    <p class="text-sm text-gray-500 line-through">{{ $product->formatted_compare_price }}</p>
                                                    <span class="inline-block bg-red-500 text-white text-xs px-2 py-1 rounded font-semibold">
                                                        -{{ $product->discount_percentage }}%
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="space-x-1">
                                            <a href="{{ route('products.show', $product->slug) }}" 
                                               class="inline-block text-xs bg-blue-600 text-white px-2 py-1 rounded hover:bg-blue-700 transition">
                                                View Details
                                            </a>
                                            <button type="button" 
                                                    onclick="addToCart({{ $product->id }})"
                                                    {{ !$product->is_in_stock ? 'disabled' : '' }}
                                                    class="inline-block text-xs bg-green-600 text-white px-2 py-1 rounded hover:bg-green-700 transition disabled:bg-gray-300">
                                                Add to Cart
                                            </button>
                                            <button type="button" 
                                                    onclick="removeFromComparison({{ $product->id }})"
                                                    class="inline-block text-xs bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700 transition">
                                                Remove
                                            </button>
                                        </div>
                                    </div>
                                </th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody>
                        <!-- Price -->
                        <tr class="border-b">
                            <td class="p-4 font-medium text-gray-900">Price</td>
                            @foreach($comparison->products as $product)
                                <td class="p-4 text-center">
                                    <div>
                                        <p class="font-semibold text-lg">{{ $product->formatted_price }}</p>
                                        @if($product->has_discount)
                                            <p class="text-sm text-gray-500 line-through">{{ $product->formatted_compare_price }}</p>
                                            <p class="text-sm text-green-600 font-semibold">Save {{ $product->discount_percentage }}%</p>
                                        @endif
                                    </div>
                                </td>
                            @endforeach
                        </tr>

                        <!-- Stock Status -->
                        <tr class="border-b bg-gray-50">
                            <td class="p-4 font-medium text-gray-900">Availability</td>
                            @foreach($comparison->products as $product)
                                <td class="p-4 text-center">
                                    @if($product->is_in_stock)
                                        @if($product->has_low_stock)
                                            <span class="text-orange-600">
                                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                                Only {{ $product->stock_quantity }} left
                                            </span>
                                        @else
                                            <span class="text-green-600">
                                                <i class="fas fa-check-circle mr-1"></i>
                                                In Stock
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-red-600">
                                            <i class="fas fa-times-circle mr-1"></i>
                                            Out of Stock
                                        </span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>

                        <!-- SKU -->
                        <tr class="border-b">
                            <td class="p-4 font-medium text-gray-900">SKU</td>
                            @foreach($comparison->products as $product)
                                <td class="p-4 text-center text-sm">{{ $product->sku }}</td>
                            @endforeach
                        </tr>

                        <!-- Categories -->
                        <tr class="border-b bg-gray-50">
                            <td class="p-4 font-medium text-gray-900">Categories</td>
                            @foreach($comparison->products as $product)
                                <td class="p-4 text-center">
                                    <div class="space-y-1">
                                        @if($product->categories->isNotEmpty())
                                            @foreach($product->categories as $category)
                                                <a href="{{ route('categories.show', $category) }}" 
                                                   class="inline-block text-xs bg-gray-200 text-gray-700 px-2 py-1 rounded hover:bg-gray-300 transition">
                                                    {{ $category->name }}
                                                </a>
                                            @endforeach
                                        @else
                                            <span class="text-gray-400 text-sm">No categories</span>
                                        @endif
                                    </div>
                                </td>
                            @endforeach
                        </tr>

                        <!-- Description -->
                        <tr class="border-b">
                            <td class="p-4 font-medium text-gray-900">Description</td>
                            @foreach($comparison->products as $product)
                                <td class="p-4 text-center">
                                    <p class="text-sm text-gray-600 line-clamp-3">
                                        {{ $product->description ? Str::limit($product->description, 150) : 'No description available' }}
                                    </p>
                                </td>
                            @endforeach
                        </tr>

                        <!-- Images -->
                        <tr class="border-b bg-gray-50">
                            <td class="p-4 font-medium text-gray-900">Images</td>
                            @foreach($comparison->products as $product)
                                <td class="p-4 text-center">
                                    @if($product->images && count($product->images) > 0)
                                        <div class="flex justify-center space-x-1">
                                            @foreach(array_slice($product->images, 0, 3) as $image)
                                                <div class="w-12 h-12 bg-gray-100 rounded overflow-hidden">
                                                    <img src="{{ $image }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                                </div>
                                            @endforeach
                                            @if(count($product->images) > 3)
                                                <div class="w-12 h-12 bg-gray-200 rounded flex items-center justify-center">
                                                    <span class="text-xs text-gray-600">+{{ count($product->images) - 3 }}</span>
                                                </div>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-gray-400 text-sm">No images</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>

                        <!-- Added Date -->
                        <tr class="border-b">
                            <td class="p-4 font-medium text-gray-900">Added Date</td>
                            @foreach($comparison->products as $product)
                                <td class="p-4 text-center text-sm">{{ $product->created_at->format('M j, Y') }}</td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Winner Highlight -->
        <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
            <h3 class="text-lg font-semibold text-blue-900 mb-2">
                <i class="fas fa-trophy mr-2"></i>Best Value
            </h3>
            <p class="text-blue-800">
                Based on price and availability, the <strong>{{ $comparison->products->sortBy('price')->first()->name }}</strong> 
                offers the best value at {{ $comparison->products->sortBy('price')->first()->formatted_price }}.
            </p>
        </div>
    @else
        <div class="text-center py-12">
            <i class="fas fa-balance-scale text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-600 mb-2">No products to compare</h3>
            <p class="text-gray-500 mb-6">This comparison is currently empty.</p>
            <a href="{{ route('comparisons.edit', $comparison) }}" class="bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 transition">
                Add Products to Compare
            </a>
        </div>
    @endif

    <!-- Back Button -->
    <div class="mt-6">
        <a href="{{ route('comparisons.index') }}" class="text-gray-600 hover:text-gray-800">
            <i class="fas fa-arrow-left mr-2"></i>
            Back to All Comparisons
        </a>
    </div>
</div>
@endsection

@push('scripts')
<script>
function addToCart(productId) {
    fetch('{{ route("cart.add") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: 1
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
            
            showNotification('Product added to cart!', 'success');
        } else {
            showNotification(data.message || 'Error adding to cart', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error adding to cart', 'error');
    });
}

function removeFromComparison(productId) {
    if (!confirm('Remove this product from the comparison?')) {
        return;
    }

    fetch('{{ route("compare.remove") }}', {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            product_id: productId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (data.comparison_count === 0) {
                // Redirect to index if comparison is empty
                window.location.href = '{{ route("comparisons.index") }}';
            } else {
                // Reload page to update the comparison
                window.location.reload();
            }
        } else {
            showNotification(data.message || 'Error removing from comparison', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error removing from comparison', 'error');
    });
}

function showNotification(message, type = 'info') {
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