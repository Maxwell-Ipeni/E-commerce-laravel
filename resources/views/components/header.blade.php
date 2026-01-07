<header class="bg-white shadow-sm sticky top-0 z-50" x-data="{ mobileMenuOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="flex items-center">
                    <i class="fas fa-store text-2xl text-blue-600 mr-2"></i>
                    <span class="text-xl font-bold text-gray-900">{{ config('app.name') }}</span>
                </a>
            </div>

            <!-- Desktop Navigation -->
            <nav class="hidden md:flex items-center space-x-8">
                <a href="{{ route('products.index') }}" class="text-gray-700 hover:text-blue-600 transition">Products</a>
                <a href="{{ route('categories.index') }}" class="text-gray-700 hover:text-blue-600 transition">Categories</a>
                <a href="#" class="text-gray-700 hover:text-blue-600 transition">About</a>
                <a href="#" class="text-gray-700 hover:text-blue-600 transition">Contact</a>
            </nav>

            <!-- Right side actions -->
            <div class="flex items-center space-x-4">
                <!-- Search -->
                <div class="relative" x-data="{ searchOpen: false, searchQuery: '' }">
                    <button @click="searchOpen = !searchOpen" class="text-gray-700 hover:text-blue-600 transition">
                        <i class="fas fa-search text-lg"></i>
                    </button>
                    
                    <div x-show="searchOpen" 
                         @click.away="searchOpen = false"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg p-4 z-50">
                        <form action="{{ route('search') }}" method="GET" class="flex">
                            <input type="text" 
                                   name="q"
                                   x-model="searchQuery"
                                   @keyup.enter="$el.closest('form').submit()"
                                   placeholder="Search products..."
                                   class="flex-1 px-3 py-2 border border-gray-300 rounded-l-md focus:ring-blue-500 focus:border-blue-500">
                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-r-md hover:bg-blue-700">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Cart -->
                <a href="{{ route('cart.index') }}" class="relative text-gray-700 hover:text-blue-600 transition" x-data="{ cartCount: {{ session('cart_count', 0) } }" x-init="fetchCartCount()">
                    <i class="fas fa-shopping-cart text-lg"></i>
                    <span class="absolute -top-2 -right-2 bg-blue-600 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center" x-text="cartCount">0</span>
                </a>

                <!-- User Menu -->
                @guest
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 transition">Login</a>
                    <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">Register</a>
                @else
                    <div class="relative" x-data="{ userMenuOpen: false }">
                        <button @click="userMenuOpen = !userMenuOpen" class="flex items-center text-gray-700 hover:text-blue-600 transition">
                            <i class="fas fa-user-circle text-lg"></i>
                            <span class="ml-2 hidden sm:inline">{{ auth()->user()->name }}</span>
                            <i class="fas fa-chevron-down ml-1 text-xs"></i>
                        </button>
                        
                        <div x-show="userMenuOpen" @click.away="userMenuOpen = false" 
                             x-transition:enter="transition ease-out duration-200" 
                             x-transition:enter-start="opacity-0 scale-95" 
                             x-transition:enter-end="opacity-100 scale-100"
                             class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                             <a href="{{ route('orders.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Orders</a>
                             @if(auth()->user()->is_admin)
                                 <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Admin Panel</a>
                             @endif
                            <form action="{{ route('logout') }}" method="POST" class="block">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Logout</button>
                            </form>
                        </div>
                    </div>
                @endguest

                <!-- Mobile menu button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-gray-700">
                    <i class="fas fa-bars text-lg"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation -->
    <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-200" 
         x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         class="md:hidden border-t">
        <div class="px-2 pt-2 pb-3 space-y-1">
            <a href="{{ route('products.index') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-md">Products</a>
            <a href="{{ route('categories.index') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-md">Categories</a>
            <a href="#" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-md">About</a>
            <a href="#" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-md">Contact</a>
        </div>
    </div>
</header>

<script>
function fetchCartCount() {
    fetch('{{ route("cart.count") }}')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                this.cartCount = data.count;
            }
        })
        .catch(error => console.error('Error fetching cart count:', error));
}

function updateCartCount() {
    fetchCartCount.call(document.querySelector('[x-data*="cartCount"]'));
}
</script>