@extends('layouts.store')

@section('title', 'Order #' . $order->id . ' - ' . config('app.name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <a href="{{ route('orders.index') }}" class="text-blue-600 hover:text-blue-700 mb-4 inline-block">
            ← Back to Orders
        </a>
        <h1 class="text-3xl font-bold text-gray-900">Order #{{ $order->id }}</h1>
        <p class="text-gray-600 mt-2">Placed on {{ $order->created_at->format('M j, Y \a\t g:i A') }}</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Order Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Order Status -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Order Status</h2>
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                            {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : 
                               ($order->status === 'processing' ? 'bg-yellow-100 text-yellow-800' : 
                               ($order->status === 'cancelled' ? 'bg-red-100 text-red-800' : 
                               'bg-gray-100 text-gray-800')) }}">
                            {{ ucfirst($order->status) }}
                        </span>
                        <p class="text-sm text-gray-600 mt-1">
                            Payment: {{ ucfirst($order->payment_status) }}
                        </p>
                    </div>
                    @if($order->status === 'processing')
                        <form action="{{ route('orders.cancel', $order) }}" method="POST" class="mt-3 sm:mt-0">
                            @csrf
                            <button type="submit" 
                                    class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition"
                                    onclick="return confirm('Are you sure you want to cancel this order?')">
                                Cancel Order
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <!-- Order Items -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Order Items</h2>
                <div class="space-y-4">
                    @foreach($order->orderItems as $item)
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-4 border-b last:border-0 last:pb-0">
                            <div class="flex items-center space-x-4">
                                @if($item->product->main_image)
                                    <img src="{{ $item->product->main_image }}" alt="{{ $item->product->name }}" 
                                         class="w-16 h-16 object-cover rounded-lg">
                                @else
                                    <div class="w-16 h-16 bg-gray-200 rounded-lg"></div>
                                @endif
                                <div>
                                    <h4 class="font-medium text-gray-900">
                                        <a href="{{ route('products.show', $item->product) }}" class="hover:text-blue-600">
                                            {{ $item->product->name }}
                                        </a>
                                    </h4>
                                    <p class="text-sm text-gray-600">Quantity: {{ $item->quantity }}</p>
                                    <p class="text-sm text-gray-600">${{ number_format($item->price, 2) }} each</p>
                                </div>
                            </div>
                            <div class="mt-2 sm:mt-0 text-right">
                                <p class="font-semibold text-gray-900">
                                    ${{ number_format($item->subtotal, 2) }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Shipping & Billing Address -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Shipping Address</h2>
                    @if($order->shipping_address)
                        <div class="text-sm text-gray-600 space-y-1">
                            <p>{{ $order->shipping_address['first_name'] }} {{ $order->shipping_address['last_name'] }}</p>
                            <p>{{ $order->shipping_address['address'] }}</p>
                            @if($order->shipping_address['address_2'] ?? false)
                                <p>{{ $order->shipping_address['address_2'] }}</p>
                            @endif
                            <p>{{ $order->shipping_address['city'] }}, {{ $order->shipping_address['state'] }} {{ $order->shipping_address['postal_code'] }}</p>
                            <p>{{ $order->shipping_address['country'] }}</p>
                            <p>{{ $order->shipping_address['phone'] }}</p>
                        </div>
                    @else
                        <p class="text-gray-500">No shipping address</p>
                    @endif
                </div>

                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Billing Address</h2>
                    @if($order->billing_address)
                        <div class="text-sm text-gray-600 space-y-1">
                            <p>{{ $order->billing_address['first_name'] }} {{ $order->billing_address['last_name'] }}</p>
                            <p>{{ $order->billing_address['address'] }}</p>
                            @if($order->billing_address['address_2'] ?? false)
                                <p>{{ $order->billing_address['address_2'] }}</p>
                            @endif
                            <p>{{ $order->billing_address['city'] }}, {{ $order->billing_address['state'] }} {{ $order->billing_address['postal_code'] }}</p>
                            <p>{{ $order->billing_address['country'] }}</p>
                            <p>{{ $order->billing_address['phone'] }}</p>
                        </div>
                    @else
                        <p class="text-gray-500">No billing address</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-sm p-6 sticky top-4">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Order Summary</h2>
                <div class="space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="font-medium">${{ number_format($order->total_amount - $order->shipping - $order->tax, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Shipping</span>
                        <span class="font-medium">${{ number_format($order->shipping, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Tax</span>
                        <span class="font-medium">${{ number_format($order->tax, 2) }}</span>
                    </div>
                    @if($order->discount > 0)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Discount</span>
                            <span class="font-medium text-green-600">-${{ number_format($order->discount, 2) }}</span>
                        </div>
                    @endif
                    <div class="border-t pt-3">
                        <div class="flex justify-between">
                            <span class="font-semibold text-gray-900">Total</span>
                            <span class="font-bold text-lg text-gray-900">${{ number_format($order->total_amount, 2) }}</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-6 border-t">
                    <h3 class="font-semibold text-gray-900 mb-2">Payment Information</h3>
                    <p class="text-sm text-gray-600">
                        Method: {{ ucfirst($order->payment_method) }}
                    </p>
                    <p class="text-sm text-gray-600">
                        Status: {{ ucfirst($order->payment_status) }}
                    </p>
                </div>

                @if($order->notes)
                    <div class="mt-6 pt-6 border-t">
                        <h3 class="font-semibold text-gray-900 mb-2">Order Notes</h3>
                        <p class="text-sm text-gray-600">{{ $order->notes }}</p>
                    </div>
                @endif

                <div class="mt-6">
                    <a href="{{ route('products.index') }}" class="w-full bg-blue-600 text-white py-3 rounded-md hover:bg-blue-700 transition text-center block">
                        Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection