@extends('layouts.store')

@section('title', 'Checkout')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Checkout</h1>
        <div class="flex items-center space-x-2 text-sm text-gray-600">
            <span>Cart</span>
            <i class="fas fa-chevron-right text-xs"></i>
            <span class="text-blue-600">Information</span>
            <i class="fas fa-chevron-right text-xs"></i>
            <span>Shipping</span>
            <i class="fas fa-chevron-right text-xs"></i>
            <span>Payment</span>
            <i class="fas fa-chevron-right text-xs"></i>
            <span>Complete</span>
        </div>
    </div>

    <form action="{{ route('checkout.process') }}" method="POST" x-data="{ 
        sameAddress: true,
        processing: false
    }">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Contact Information -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold mb-4">Contact Information</h3>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" 
                               name="shipping_address[email]"
                               value="{{ $user->email }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                               required>
                        @error('shipping_address.email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                        <input type="tel" 
                               name="shipping_address[phone]"
                               value="{{ $user->phone ?? '' }}"
                               placeholder="+1 (555) 123-4567"
                               class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                               required>
                        @error('shipping_address.phone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Shipping Address -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold mb-4">Shipping Address</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                            <input type="text" 
                                   name="shipping_address[first_name]"
                                   value="{{ old('shipping_address.first_name', $user->name) }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                   required>
                            @error('shipping_address.first_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                            <input type="text" 
                                   name="shipping_address[last_name]"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                   required>
                            @error('shipping_address.last_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                        <input type="text" 
                               name="shipping_address[address]"
                               placeholder="123 Main St"
                               class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                               required>
                        @error('shipping_address.address')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">City</label>
                            <input type="text" 
                                   name="shipping_address[city]"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                   required>
                            @error('shipping_address.city')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">State</label>
                            <input type="text" 
                                   name="shipping_address[state]"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                   required>
                            @error('shipping_address.state')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">ZIP Code</label>
                            <input type="text" 
                                   name="shipping_address[postal_code]"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                   required>
                            @error('shipping_address.postal_code')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Country</label>
                        <select name="shipping_address[country]" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                required>
                            <option value="US">United States</option>
                            <option value="CA">Canada</option>
                            <option value="UK">United Kingdom</option>
                            <!-- Add more countries as needed -->
                        </select>
                        @error('shipping_address.country')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Billing Address -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold">Billing Address</h3>
                        <label class="flex items-center">
                            <input type="checkbox" x-model="sameAddress" class="rounded border-gray-300 text-blue-600">
                            <span class="ml-2 text-sm text-gray-600">Same as shipping address</span>
                        </label>
                    </div>

                    <div x-show="!sameAddress" x-transition>
                        <!-- Same fields as shipping address but with billing prefix -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                                <input type="text" 
                                       name="billing_address[first_name]"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                                <input type="text" 
                                       name="billing_address[last_name]"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>

                        <!-- Add remaining billing fields... -->
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold mb-4">Payment Method</h3>
                    
                    <div class="space-y-3">
                        <label class="flex items-center p-4 border border-gray-300 rounded-md cursor-pointer hover:bg-gray-50">
                            <input type="radio" name="payment_method" value="stripe" class="mr-3" required>
                            <div class="flex-1">
                                <div class="font-medium">Credit Card</div>
                                <div class="text-sm text-gray-600">Visa, Mastercard, American Express</div>
                            </div>
                            <i class="fab fa-cc-stripe text-2xl text-blue-600"></i>
                        </label>

                        <label class="flex items-center p-4 border border-gray-300 rounded-md cursor-pointer hover:bg-gray-50">
                            <input type="radio" name="payment_method" value="paypal" class="mr-3" required>
                            <div class="flex-1">
                                <div class="font-medium">PayPal</div>
                                <div class="text-sm text-gray-600">Pay with your PayPal account</div>
                            </div>
                            <i class="fab fa-paypal text-2xl text-blue-600"></i>
                        </label>

                        <label class="flex items-center p-4 border border-gray-300 rounded-md cursor-pointer hover:bg-gray-50">
                            <input type="radio" name="payment_method" value="cod" class="mr-3" required>
                            <div class="flex-1">
                                <div class="font-medium">Cash on Delivery</div>
                                <div class="text-sm text-gray-600">Pay when you receive your order</div>
                            </div>
                            <i class="fas fa-money-bill-wave text-2xl text-green-600"></i>
                        </label>
                    </div>
                </div>

                <!-- Order Notes -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold mb-4">Order Notes (Optional)</h3>
                    <textarea name="notes" 
                              rows="3" 
                              placeholder="Special instructions for delivery..."
                              class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"></textarea>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-sm p-6 sticky top-24">
                    <h3 class="text-lg font-semibold mb-4">Order Summary</h3>
                    
                    <!-- Cart Items -->
                    <div class="space-y-3 mb-4">
                        @foreach($cartItems as $item)
                            <div class="flex items-center space-x-3">
                                <div class="flex-shrink-0 w-12 h-12 bg-gray-100 rounded overflow-hidden">
                                    @if($item->product->main_image)
                                        <img src="{{ $item->product->main_image }}" 
                                             alt="{{ $item->name }}" 
                                             class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center">
                                            <i class="fas fa-image text-gray-300 text-sm"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-sm font-medium text-gray-900 line-clamp-1">{{ $item->name }}</h4>
                                    <p class="text-xs text-gray-500">Qty: {{ $item->quantity }}</p>
                                </div>
                                <span class="text-sm font-medium">{{ $item->formatted_subtotal }}</span>
                            </div>
                        @endforeach
                    </div>

                    <!-- Summary -->
                    <div class="border-t pt-4 space-y-2">
                        <div class="flex justify-between text-sm">
                            <span>Subtotal</span>
                            <span>{{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span>Shipping</span>
                            <span>{{ $shipping > 0 ? number_format($shipping, 2) : 'FREE' }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span>Tax</span>
                            <span>{{ number_format($tax, 2) }}</span>
                        </div>
                        
                        <!-- Coupon Discount -->
                        @if($cart->discount)
                            <div class="flex justify-between text-sm text-green-600">
                                <span>Discount ({{ $cart->coupon_code }})</span>
                                <span>-{{ number_format($cart->discount, 2) }}</span>
                            </div>
                        @endif

                        <div class="border-t pt-3">
                            <div class="flex justify-between text-lg font-semibold">
                                <span>Total</span>
                                <span>{{ number_format($total, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Place Order Button -->
                    <button type="submit" 
                            :disabled="processing"
                            @click="processing = true"
                            class="w-full bg-blue-600 text-white py-3 rounded-md hover:bg-blue-700 transition disabled:bg-gray-400 disabled:cursor-not-allowed font-semibold mt-6">
                        <span x-show="!processing">Place Order</span>
                        <span x-show="processing">
                            <i class="fas fa-spinner fa-spin mr-2"></i>
                            Processing...
                        </span>
                    </button>

                    <!-- Security Notice -->
                    <div class="mt-4 text-center text-xs text-gray-600">
                        <i class="fas fa-lock text-green-600"></i>
                        <span>Your payment information is encrypted and secure</span>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
// Update billing address fields based on sameAddress checkbox
document.querySelector('input[x-model="sameAddress"]').addEventListener('change', function(e) {
    const billingSection = document.querySelector('[x-show="!sameAddress"]');
    const shippingAddress = {
        first_name: document.querySelector('[name="shipping_address[first_name]"]').value,
        last_name: document.querySelector('[name="shipping_address[last_name]"]').value,
        email: document.querySelector('[name="shipping_address[email]"]').value,
        phone: document.querySelector('[name="shipping_address[phone]"]').value,
        address: document.querySelector('[name="shipping_address[address]"]').value,
        city: document.querySelector('[name="shipping_address[city]"]').value,
        state: document.querySelector('[name="shipping_address[state]"]').value,
        postal_code: document.querySelector('[name="shipping_address[postal_code]"]').value,
        country: document.querySelector('[name="shipping_address[country]"]').value,
    };
    
    if (e.target.checked) {
        // Copy shipping to billing when sameAddress is checked
        Object.keys(shippingAddress).forEach(field => {
            const billingInput = document.querySelector(`[name="billing_address[${field}]"]`);
            if (billingInput) {
                billingInput.value = shippingAddress[field];
            }
        });
    }
});
</script>
@endpush