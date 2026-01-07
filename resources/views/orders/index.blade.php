@extends('layouts.store')

@section('title', 'Orders - ' . config('app.name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">My Orders</h1>
        <p class="text-gray-600 mt-2">Track and manage your orders</p>
    </div>

    @if($orders->isEmpty())
        <div class="bg-white rounded-lg shadow-sm p-8 text-center">
            <i class="fas fa-box text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">No orders yet</h3>
            <p class="text-gray-600 mb-6">Start shopping to see your orders here</p>
            <a href="{{ route('products.index') }}" class="bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 transition">
                Start Shopping
            </a>
        </div>
    @else
        <div class="space-y-6">
            @foreach($orders as $order)
                <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition">
                    <div class="p-6">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">
                                    Order #{{ $order->id }}
                                </h3>
                                <p class="text-sm text-gray-600">
                                    Placed on {{ $order->created_at->format('M j, Y') }}
                                </p>
                            </div>
                            <div class="flex flex-col md:items-end mt-2 md:mt-0">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                                    {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : 
                                       ($order->status === 'processing' ? 'bg-yellow-100 text-yellow-800' : 
                                       ($order->status === 'cancelled' ? 'bg-red-100 text-red-800' : 
                                       'bg-gray-100 text-gray-800')) }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                                <span class="text-lg font-semibold text-gray-900 mt-2">
                                    ${{ number_format($order->total_amount, 2) }}
                                </span>
                            </div>
                        </div>

                        <div class="border-t pt-4">
                            <div class="flex flex-wrap gap-2 mb-4">
                                @foreach($order->orderItems->take(3) as $item)
                                    <div class="flex items-center space-x-2">
                                        @if($item->product->main_image)
                                            <img src="{{ $item->product->main_image }}" alt="{{ $item->product->name }}" 
                                                 class="w-8 h-8 object-cover rounded">
                                        @else
                                            <div class="w-8 h-8 bg-gray-200 rounded"></div>
                                        @endif
                                        <span class="text-sm text-gray-600">{{ $item->product->name }} × {{ $item->quantity }}</span>
                                    </div>
                                @endforeach
                                @if($order->orderItems->count() > 3)
                                    <span class="text-sm text-gray-500">+{{ $order->orderItems->count() - 3 }} more</span>
                                @endif
                            </div>

                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                                <div class="text-sm text-gray-600 mb-2 sm:mb-0">
                                    Payment Method: {{ ucfirst($order->payment_method) }}
                                </div>
                                <div class="flex space-x-3">
                                    <a href="{{ route('orders.show', $order) }}" 
                                       class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                                        View Details
                                    </a>
                                    @if($order->status === 'processing')
                                        <form action="{{ route('orders.cancel', $order) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" 
                                                    class="text-red-600 hover:text-red-700 text-sm font-medium"
                                                    onclick="return confirm('Are you sure you want to cancel this order?')">
                                                Cancel Order
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection