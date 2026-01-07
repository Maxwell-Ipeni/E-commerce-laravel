@extends('layouts.store')

@section('title', 'Product Comparisons')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">My Product Comparisons</h1>
        <a href="{{ route('comparisons.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
            <i class="fas fa-plus mr-2"></i>Create New Comparison
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if($comparisons->isEmpty())
        <div class="text-center py-12">
            <i class="fas fa-balance-scale text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-600 mb-2">No comparisons yet</h3>
            <p class="text-gray-500 mb-6">Start comparing products to make better purchasing decisions.</p>
            <a href="{{ route('comparisons.create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 transition">
                Create Your First Comparison
            </a>
        </div>
    @else
        <div class="grid gap-6">
            @foreach($comparisons as $comparison)
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">
                                    {{ $comparison->name }}
                                </h3>
                                <p class="text-sm text-gray-500">
                                    Created {{ $comparison->created_at->diffForHumans() }}
                                </p>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">
                                    {{ $comparison->products->count() }} products
                                </span>
                                <a href="{{ route('comparisons.edit', $comparison) }}" 
                                   class="text-blue-600 hover:text-blue-800 text-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('comparisons.destroy', $comparison) }}" method="POST" 
                                      onsubmit="return confirm('Are you sure you want to delete this comparison?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        @if($comparison->products->isNotEmpty())
                            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                                @foreach($comparison->products as $product)
                                    <div class="text-center">
                                        <div class="aspect-w-1 aspect-h-1 bg-gray-100 rounded-lg mb-2 overflow-hidden">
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
                                        <h4 class="text-sm font-medium text-gray-900 truncate">{{ $product->name }}</h4>
                                        <p class="text-sm text-gray-500">{{ $product->formatted_price }}</p>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-4 pt-4 border-t">
                                <a href="{{ route('comparisons.show', $comparison) }}" 
                                   class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                                    <i class="fas fa-balance-scale mr-2"></i>
                                    View Full Comparison
                                    <i class="fas fa-arrow-right ml-2"></i>
                                </a>
                            </div>
                        @else
                            <p class="text-gray-500 text-sm">No products in this comparison.</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $comparisons->links() }}
        </div>
    @endif
</div>
@endsection