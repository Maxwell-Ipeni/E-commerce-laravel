<footer class="bg-gray-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Company Info -->
            <div class="col-span-1 md:col-span-2">
                <div class="flex items-center mb-4">
                    <i class="fas fa-store text-2xl text-blue-400 mr-2"></i>
                    <span class="text-xl font-bold">{{ config('app.name') }}</span>
                </div>
                <p class="text-gray-300 mb-4">Your trusted e-commerce partner for quality products and excellent service.</p>
                <div class="flex space-x-4">
                    <a href="#" class="text-gray-300 hover:text-white transition"><i class="fab fa-facebook text-lg"></i></a>
                    <a href="#" class="text-gray-300 hover:text-white transition"><i class="fab fa-twitter text-lg"></i></a>
                    <a href="#" class="text-gray-300 hover:text-white transition"><i class="fab fa-instagram text-lg"></i></a>
                    <a href="#" class="text-gray-300 hover:text-white transition"><i class="fab fa-linkedin text-lg"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                <ul class="space-y-2">
                    <li><a href="{{ route('products.index') }}" class="text-gray-300 hover:text-white transition">Products</a></li>
                    <li><a href="{{ route('categories.index') }}" class="text-gray-300 hover:text-white transition">Categories</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-white transition">About Us</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-white transition">Contact</a></li>
                </ul>
            </div>

            <!-- Customer Service -->
            <div>
                <h3 class="text-lg font-semibold mb-4">Customer Service</h3>
                <ul class="space-y-2">
                    <li><a href="#" class="text-gray-300 hover:text-white transition">Shipping Info</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-white transition">Returns</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-white transition">FAQ</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-white transition">Support</a></li>
                </ul>
            </div>
        </div>

        <div class="border-t border-gray-700 mt-8 pt-8 text-center">
            <p class="text-gray-300">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</footer>