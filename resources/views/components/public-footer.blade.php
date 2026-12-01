<footer class="bg-gray-800 text-white mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <div class="flex items-center space-x-2 mb-4">
                    <svg class="h-6 w-6 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    <span class="text-lg font-bold">BookStore</span>
                </div>
                <p class="text-gray-400 text-sm">
                    Your one-stop destination for buying and renting books. Discover, read, and grow with our extensive collection.
                </p>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-gray-300 uppercase tracking-wider mb-4">Quick Links</h3>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('home') }}" class="text-gray-400 hover:text-white text-sm transition-colors duration-150">
                            Home
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('books.index') }}" class="text-gray-400 hover:text-white text-sm transition-colors duration-150">
                            Browse Books
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('login') }}" class="text-gray-400 hover:text-white text-sm transition-colors duration-150">
                            Login
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('register') }}" class="text-gray-400 hover:text-white text-sm transition-colors duration-150">
                            Register
                        </a>
                    </li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-gray-300 uppercase tracking-wider mb-4">Contact</h3>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li>support@bookstore.com</li>
                    <li>+1 (555) 123-4567</li>
                    <li>123 Book Street, Reading City</li>
                </ul>
            </div>
        </div>

        <div class="border-t border-gray-700 mt-8 pt-8 text-center">
            <p class="text-gray-400 text-sm">
                &copy; {{ date('Y') }} BookStore. All rights reserved.
            </p>
        </div>
    </div>
</footer>
