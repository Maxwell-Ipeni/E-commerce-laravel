@extends('layouts.store')

@section('title', 'Create Product Comparison')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Create Product Comparison</h1>
        <p class="text-gray-600 mt-2">Select 2-6 products to compare side by side.</p>
    </div>

    <form action="{{ route('comparisons.store') }}" method="POST" x-data="{ selectedProducts: [] }">
        @csrf
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    Comparison Name (Optional)
                </label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       value="{{ old('name') }}"
                       placeholder="e.g., Laptop Comparison 2024"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <div class="flex justify-between items-center mb-2">
                    <label class="block text-sm font-medium text-gray-700">
                        Select Products
                    </label>
                    <span class="text-sm text-gray-500" x-text="`${selectedProducts.length} selected (2-6 required)`"></span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                    @foreach($products as $product)
                        <div class="border border-gray-200 rounded-lg p-3 cursor-pointer hover:border-blue-500 transition"
                             x-on:click="toggleProduct({{ $product->id }})"
                             :class="{ 'border-blue-500 bg-blue-50': selectedProducts.includes({{ $product->id }}) }">
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0">
                                    <div class="w-16 h-16 bg-gray-100 rounded overflow-hidden">
                                        @if($product->main_image)
                                            <img src="{{ $product->main_image }}" 
                                                 alt="{{ $product->name }}" 
                                                 class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <i class="fas fa-image text-gray-300 text-xl"></i>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-sm font-medium text-gray-900 truncate">{{ $product->name }}</h4>
                                    <p class="text-sm text-gray-500">{{ $product->formatted_price }}</p>
                                    @if($product->has_discount)
                                        <p class="text-xs text-red-600">
                                            <span class="font-semibold">-{{ $product->discount_percentage }}%</span>
                                        </p>
                                    @endif
                                    @if(!$product->is_in_stock)
                                        <p class="text-xs text-red-600">Out of Stock</p>
                                    @endif
                                </div>
                            </div>
                            
                            <input type="checkbox" 
                                   name="products[]" 
                                   value="{{ $product->id }}"
                                   x-model="selectedProducts"
                                   class="hidden">
                            
                            <div class="mt-2" x-show="selectedProducts.includes({{ $product->id }})">
                                <span class="inline-flex items-center text-xs text-blue-600">
                                    <i class="fas fa-check-circle mr-1"></i> Selected
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>

                @error('products')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex justify-between items-center">
            <a href="{{ route('comparisons.index') }}" class="text-gray-600 hover:text-gray-800">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Comparisons
            </a>
            
            <button type="submit" 
                    :disabled="selectedProducts.length < 2 || selectedProducts.length > 6"
                    :class="{ 'opacity-50 cursor-not-allowed': selectedProducts.length < 2 || selectedProducts.length > 6 }"
                    class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition disabled:bg-gray-300">
                <i class="fas fa-balance-scale mr-2"></i>
                Create Comparison
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function toggleProduct(productId) {
    const products = this.selectedProducts;
    const index = products.indexOf(productId);
    
    if (index > -1) {
        products.splice(index, 1);
    } else {
        if (products.length < 6) {
            products.push(productId);
        }
    }
}
</script>
@endpush