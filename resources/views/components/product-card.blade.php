@props(['product'])

<div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300 overflow-hidden group">
    <a href="{{ route('products.show', $product) }}" class="block">
        <!-- Product Image -->
        <div class="relative h-48 bg-gray-100 overflow-hidden">
            @if($product->main_image)
                <img src="{{ $product->main_image }}" 
                     alt="{{ $product->name }}" 
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
            @else
                <div class="w-full h-full flex items-center justify-center">
                    <i class="fas fa-image text-gray-300 text-4xl"></i>
                </div>
            @endif
            
            @if($product->has_discount)
                <div class="absolute top-2 right-2 bg-red-500 text-white px-2 py-1 rounded-md text-sm font-semibold">
                    -{{ $product->discount_percentage }}%
                </div>
            @endif

            @if(!$product->is_in_stock)
                <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
                    <span class="text-white font-semibold">Out of Stock</span>
                </div>
            @endif
        </div>

        <!-- Product Info -->
        <div class="p-4">
            <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2 group-hover:text-blue-600 transition">
                {{ $product->name }}
            </h3>
            
            <p class="text-gray-600 text-sm mb-3 line-clamp-2">
                {{ $product->description ?? 'No description available' }}
            </p>

            <!-- Price -->
            <div class="flex items-center justify-between mb-3">
                <div>
                    <span class="text-xl font-bold text-gray-900">{{ $product->formatted_price }}</span>
                    @if($product->has_discount)
                        <span class="text-sm text-gray-500 line-through ml-2">{{ $product->formatted_compare_price }}</span>
                    @endif
                </div>
                
                @if($product->has_low_stock)
                    <span class="text-sm text-orange-600">Only {{ $product->stock_quantity }} left</span>
                @endif
            </div>

            <!-- Categories -->
            @if($product->categories->isNotEmpty())
                <div class="flex flex-wrap gap-1 mb-3">
                    @foreach($product->categories->take(2) as $category)
                        <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded">
                            {{ $category->name }}
                        </span>
                    @endforeach
                </div>
            @endif

            <!-- Action Button -->
            <button class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700 transition-colors disabled:bg-gray-300 disabled:cursor-not-allowed"
                    {{ !$product->is_in_stock ? 'disabled' : '' }}
                    onclick="event.preventDefault(); addToCart({{ $product->id }})">
                <i class="fas fa-shopping-cart mr-2"></i>
                {{ $product->is_in_stock ? 'Add to Cart' : 'Out of Stock' }}
            </button>
        </div>
    </a>
</div>

