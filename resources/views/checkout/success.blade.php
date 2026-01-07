@extends('layouts.store')

@section('title', 'Order Confirmation')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Success Message -->
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mb-4">
            <i class="fas fa-check text-green-600 text-2xl"></i>
        </div>
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Order Placed Successfully!</h1>
        <p class="text-gray-600">Thank you for your purchase. We've received your order and will begin processing it right away.</p>
    </div>

    <!-- Order Details -->
    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
        <div class="border-b pb-4 mb-4">
            <div class="flex justify-between items-start">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900 mb-2">Order #{{ $order->id }}</h2>
                    <p class="text-gray-600">Placed on {{ $order->created_at->format('F j, Y \a\t g:i A') }}</p>
                </div>
                <div class="text-right">
                    <span class="inline-flex px-3 py-1 text-sm font-medium rounded-full {{ $order->status_badge }}">
                        {{ ucfirst($order->status) }}
                    </span>
                    <div class="mt-2">
                        <span class="text-sm text-gray-600">Payment: {{ ucfirst($order->payment_status) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customer Information -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <h3 class="font-semibold text-gray-900 mb-3">Shipping Address</h3>
                <div class="text-sm text-gray-600">
                    <p>{{ $order->shipping_address['first_name'] }} {{ $order->shipping_address['last_name'] }}</p>
                    <p>{{ $order->shipping_address['address'] }}</p>
                    <p>{{ $order->shipping_address['city'] }}, {{ $order->shipping_address['state'] }} {{ $order->shipping_address['postal_code'] }}</p>
                    <p>{{ $order->shipping_address['country'] }}</p>
                    <p class="mt-2">{{ $order->shipping_address['email'] }}</p>
                    <p>{{ $order->shipping_address['phone'] }}</p>
                </div>
            </div>

            <div>
                <h3 class="font-semibold text-gray-900 mb-3">Payment Method</h3>
                <div class="text-sm text-gray-600">
                    @switch($order->payment_method)
                        @case('stripe')
                            <p><i class="fab fa-cc-stripe mr-2"></i>Credit Card (Stripe)</p>
                            @break
                        @case('paypal')
                            <p><i class="fab fa-paypal mr-2"></i>PayPal</p>
                            @break
                        @case('cod')
                            <p><i class="fas fa-money-bill-wave mr-2"></i>Cash on Delivery</p>
                            @break
                        @default
                            <p>{{ ucfirst($order->payment_method) }}</p>
                    @endswitch
                </div>

                @if($order->notes)
                    <div class="mt-4">
                        <h4 class="font-semibold text-gray-900 mb-2">Order Notes</h4>
                        <p class="text-sm text-gray-600">{{ $order->notes }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Order Items -->
        <div class="border-t pt-4">
            <h3 class="font-semibold text-gray-900 mb-4">Order Items</h3>
            <div class="space-y-4">
                @foreach($order->orderItems as $item)
                    <div class="flex items-center space-x-4">
                        <div class="flex-shrink-0 w-16 h-16 bg-gray-100 rounded overflow-hidden">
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
                        <div class="flex-1">
                            <h4 class="font-medium text-gray-900">{{ $item->product->name }}</h4>
                            <p class="text-sm text-gray-600">Qty: {{ $item->quantity }} × {{ $item->formatted_price }}</p>
                        </div>
                        <div class="text-right">
                            <span class="font-medium">{{ $item->formatted_subtotal }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Order Summary -->
        <div class="border-t pt-4 mt-6">
            <div class="space-y-2">
                <div class="flex justify-between text-sm">
                    <span>Subtotal</span>
                    <span>{{ $order->formatted_total }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span>Shipping</span>
                    <span>{{ $order->shipping_cost > 0 ? '$' . number_format($order->shipping_cost, 2) : 'FREE' }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span>Tax</span>
                    <span>${{ number_format($order->total_amount * 0.08, 2) }}</span>
                </div>
                <div class="border-t pt-2 mt-2">
                    <div class="flex justify-between text-lg font-semibold">
                        <span>Total</span>
                        <span>{{ $order->formatted_total }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Next Steps -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
        <h3 class="font-semibold text-blue-900 mb-3">What happens next?</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
            <div class="flex items-start space-x-3">
                <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-semibold">1</div>
                <div>
                    <h4 class="font-medium text-blue-900">Order Processing</h4>
                    <p class="text-blue-700">We'll confirm your order and prepare it for shipping within 1-2 business days.</p>
                </div>
            </div>
            <div class="flex items-start space-x-3">
                <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-semibold">2</div>
                <div>
                    <h4 class="font-medium text-blue-900">Shipping</h4>
                    <p class="text-blue-700">You'll receive tracking information once your order ships.</p>
                </div>
            </div>
            <div class="flex items-start space-x-3">
                <div class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-semibold">3</div>
                <div>
                    <h4 class="font-medium text-blue-900">Delivery</h4>
                    <p class="text-blue-700">Your order will arrive within 3-5 business days after shipping.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="flex flex-col sm:flex-row gap-4">
        <a href="{{ route('home') }}" class="flex-1 bg-blue-600 text-white py-3 rounded-md hover:bg-blue-700 transition font-semibold text-center">
            Continue Shopping
        </a>
        <a href="{{ route('orders.index') }}" class="flex-1 bg-gray-200 text-gray-700 py-3 rounded-md hover:bg-gray-300 transition font-semibold text-center">
            View My Orders
        </a>
    </div>

    <!-- Help Section -->
    <div class="text-center mt-8">
        <p class="text-gray-600 mb-4">Questions about your order?</p>
        <div class="flex justify-center space-x-6">
            <a href="#" class="text-blue-600 hover:text-blue-700">
                <i class="fas fa-envelope mr-2"></i>Email Support
            </a>
            <a href="#" class="text-blue-600 hover:text-blue-700">
                <i class="fas fa-phone mr-2"></i>Call Us
            </a>
            <a href="#" class="text-blue-600 hover:text-blue-700">
                <i class="fas fa-comments mr-2"></i>Live Chat
            </a>
        </div>
    </div>
</div>
@endsection