@extends('layouts.store')

@section('title', 'Shopping Cart')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Shopping Cart</h1>
        <p class="text-gray-600">Review and manage your items</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Cart Items -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md p-6">
                @if($cartItems && $cartItems->isNotEmpty())
                    <div class="space-y-4">
                        @foreach($cartItems as $item)
                            <div class="flex items-center space-x-4 p-4 border-b last:border-b-0">
                                <!-- Product Image -->
                                <div class="flex-shrink-0 w-20 h-20 bg-gray-100 rounded-md overflow-hidden">
                                    @if($item->product->main_image)
                                        <img src="{{ $item->product->main_image }}" 
                                             alt="{{ $item->product->name }}" 
                                             class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center">
                                            <i class="fas fa-image text-gray-300"></i>
                                        </div>
                                    @endif
                                </div>

                                <!-- Product Info -->
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-900">
                                        <a href="{{ route('products.show', $item->product) }}" 
                                           class="hover:text-blue-600 transition">
                                            {{ $item->product->name }}
                                        </a>
                                    </h3>
                                    <p class="text-gray-600 text-sm">{{ $item->formatted_price }}</p>
                                    @if(!$item->product->is_in_stock)
                                        <p class="text-red-600 text-sm">Out of stock</p>
                                    @endif
                                </div>

                                <!-- Quantity -->
                                <div class="flex items-center space-x-2">
                                    <button @click="updateQuantity({{ $item->id }}, {{ $item->quantity - 1 }})" 
                                            class="w-8 h-8 rounded border border-gray-300 flex items-center justify-center hover:bg-gray-100">
                                        <i class="fas fa-minus text-xs"></i>
                                    </button>
                                    <span class="w-12 text-center">{{ $item->quantity }}</span>
                                    <button @click="updateQuantity({{ $item->id }}, {{ $item->quantity + 1 }})" 
                                            class="w-8 h-8 rounded border border-gray-300 flex items-center justify-center hover:bg-gray-100">
                                        <i class="fas fa-plus text-xs"></i>
                                    </button>
                                </div>

                                <!-- Subtotal -->
                                <div class="text-right">
                                    <div class="font-semibold">{{ $item->formatted_subtotal }}</div>
                                    <button @click="removeItem({{ $item->id }})" 
                                            class="text-red-600 text-sm hover:text-red-800">
                                        Remove
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Clear Cart -->
                    <div class="mt-6 pt-6 border-t">
                        <button @click="clearCart()" 
                                class="text-red-600 hover:text-red-800 text-sm">
                            Clear Cart
                        </button>
                    </div>
                @else
                    <!-- Empty Cart -->
                    <div class="text-center py-12">
                        <i class="fas fa-shopping-cart text-gray-300 text-6xl mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Your cart is empty</h3>
                        <p class="text-gray-600 mb-6">Add some products to get started</p>
                        <a href="{{ route('products.index') }}" 
                           class="bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 transition">
                            Continue Shopping
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">Order Summary</h3>
                
                <div class="space-y-3 mb-4">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span>{{ $subtotal ?? '$0.00' }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Shipping</span>
                        <span>{{ $shippingCost ?? 'Free' }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Tax</span>
                        <span>{{ $tax ?? '$0.00' }}</span>
                    </div>
                </div>

                <div class="border-t pt-4 mb-6">
                    <div class="flex justify-between text-lg font-semibold">
                        <span>Total</span>
                        <span>{{ $total ?? '$0.00' }}</span>
                    </div>
                </div>

                @if($cartItems && $cartItems->isNotEmpty())
                    <a href="{{ route('checkout.index') }}" 
                       class="w-full bg-blue-600 text-white py-3 rounded-md hover:bg-blue-700 transition font-semibold text-center block mb-3">
                        Proceed to Checkout
                    </a>
                    
                    <a href="{{ route('products.index') }}" 
                       class="w-full bg-gray-200 text-gray-700 py-3 rounded-md hover:bg-gray-300 transition text-center block">
                        Continue Shopping
                    </a>
                @endif

                <!-- Promo Code -->
                <div class="mt-6 pt-6 border-t">
                    <form x-data="{ promoCode: '' }" @submit.prevent="applyPromoCode()">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Promo Code</label>
                        <div class="flex space-x-2">
                            <input type="text" 
                                   x-model="promoCode"
                                   placeholder="Enter code"
                                   class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                            <button type="submit" 
                                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition">
                                Apply
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Security Features -->
            <div class="bg-gray-50 rounded-lg p-4 mt-4">
                <div class="text-center text-sm text-gray-600">
                    <i class="fas fa-lock text-green-600 mb-2"></i>
                    <p>Secure Checkout</p>
                    <p class="text-xs mt-1">Your payment information is encrypted and secure</p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function updateQuantity(itemId, newQuantity) {
    fetch('{{ route("cart.update") }}', {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            item_id: itemId,
            quantity: newQuantity
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload(); // Reload to show updated cart
        } else {
            alert(data.message || 'Error updating cart');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error updating cart');
    });
}

function removeItem(itemId) {
    if (confirm('Are you sure you want to remove this item?')) {
        fetch('{{ route("cart.remove") }}', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                item_id: itemId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'Error removing item');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error removing item');
        });
    }
}

function clearCart() {
    if (confirm('Are you sure you want to clear your cart?')) {
        window.location.href = '{{ route("cart.clear") }}';
    }
}

function applyPromoCode() {
    const form = event.target;
    const promoCode = form.__x.$data.promoCode;
    
    fetch('{{ route("cart.coupon.apply") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            code: promoCode
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Invalid coupon code');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error applying coupon');
    });
}
</script>
@endpush