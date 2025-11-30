@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="hero-section py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-5xl md:text-7xl font-bold text-gray-800 mb-6">
            🎮 Game<span class="text-purple-600">Store</span>
        </h1>
        <p class="text-xl md:text-2xl text-gray-600 mb-8 max-w-3xl mx-auto">
            Discover amazing games in our beautiful store! Find your next favorite adventure.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('games.index') }}" 
               class="bg-gradient-to-r from-purple-600 to-pink-500 text-white px-8 py-4 rounded-full font-semibold text-lg hover:shadow-lg transform hover:scale-105 transition duration-300">
                Browse Games
            </a>
            <a href="{{ route('register') }}" 
               class="border-2 border-purple-600 text-purple-600 px-8 py-4 rounded-full font-semibold text-lg hover:bg-purple-600 hover:text-white transition duration-300">
                Join Now
            </a>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-16 bg-white/80 backdrop-blur-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center text-gray-800 mb-4">Why Choose GameStore?</h2>
        <p class="text-lg text-center text-gray-600 mb-12 max-w-2xl mx-auto">
            The ultimate gaming destination with the best features for gamers
        </p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="bg-white p-8 rounded-2xl shadow-lg border border-purple-100 text-center hover:shadow-xl transition duration-300">
                <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-400 rounded-full flex items-center justify-center mx-auto mb-6">
                    <span class="text-2xl text-white">🎯</span>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-4">Premium Games</h3>
                <p class="text-gray-600 leading-relaxed">
                    Access to the latest and greatest games from top developers worldwide. Always updated with new releases.
                </p>
            </div>

            <!-- Feature 2 -->
            <div class="bg-white p-8 rounded-2xl shadow-lg border border-purple-100 text-center hover:shadow-xl transition duration-300">
                <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-cyan-400 rounded-full flex items-center justify-center mx-auto mb-6">
                    <span class="text-2xl text-white">⚡</span>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-4">Instant Access</h3>
                <p class="text-gray-600 leading-relaxed">
                    Download and play immediately after purchase. No waiting, no hassle. Instant digital delivery.
                </p>
            </div>

            <!-- Feature 3 -->
            <div class="bg-white p-8 rounded-2xl shadow-lg border border-purple-100 text-center hover:shadow-xl transition duration-300">
                <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-emerald-400 rounded-full flex items-center justify-center mx-auto mb-6">
                    <span class="text-2xl text-white">⭐</span>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-4">Top Ratings</h3>
                <p class="text-gray-600 leading-relaxed">
                    Curated collection of highly-rated games loved by millions of players. Quality guaranteed.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Games Preview -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center text-gray-800 mb-4">Featured Games</h2>
        <p class="text-lg text-center text-gray-600 mb-12">
            Check out some of our most popular titles
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Game Card 1 -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-purple-100 hover:shadow-xl transition duration-300 transform hover:-translate-y-2">
                <div class="h-48 bg-gradient-to-r from-purple-400 to-pink-400 flex items-center justify-center">
                    <span class="text-6xl">🎮</span>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Cyberpunk 2077</h3>
                    <p class="text-gray-600 text-sm mb-4">Open-world RPG adventure</p>
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-bold text-purple-600">Rp 499.000</span>
                        <button class="bg-purple-500 text-white px-4 py-2 rounded-lg hover:bg-purple-600 transition">
                            View Details
                        </button>
                    </div>
                </div>
            </div>

            <!-- Game Card 2 -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-purple-100 hover:shadow-xl transition duration-300 transform hover:-translate-y-2">
                <div class="h-48 bg-gradient-to-r from-blue-400 to-cyan-400 flex items-center justify-center">
                    <span class="text-6xl">⚔️</span>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">The Witcher 3</h3>
                    <p class="text-gray-600 text-sm mb-4">Epic fantasy RPG</p>
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-bold text-purple-600">Rp 299.000</span>
                        <button class="bg-purple-500 text-white px-4 py-2 rounded-lg hover:bg-purple-600 transition">
                            View Details
                        </button>
                    </div>
                </div>
            </div>

            <!-- Game Card 3 -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-purple-100 hover:shadow-xl transition duration-300 transform hover:-translate-y-2">
                <div class="h-48 bg-gradient-to-r from-green-400 to-emerald-400 flex items-center justify-center">
                    <span class="text-6xl">🔫</span>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Counter-Strike 2</h3>
                    <p class="text-gray-600 text-sm mb-4">Competitive FPS</p>
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-bold text-green-600">FREE</span>
                        <button class="bg-purple-500 text-white px-4 py-2 rounded-lg hover:bg-purple-600 transition">
                            View Details
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('games.index') }}" 
               class="inline-block bg-gradient-to-r from-purple-600 to-pink-500 text-white px-8 py-4 rounded-full font-semibold text-lg hover:shadow-lg transform hover:scale-105 transition duration-300">
                View All Games
            </a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-purple-600 to-pink-500 text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl md:text-5xl font-bold mb-6">Ready to Start Gaming?</h2>
        <p class="text-xl mb-8 opacity-90">
            Join thousands of gamers and discover your next favorite game today!
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('register') }}" 
               class="bg-white text-purple-600 px-8 py-4 rounded-full font-semibold text-lg hover:bg-gray-100 transform hover:scale-105 transition duration-300">
                Create Account
            </a>
            <a href="{{ route('games.index') }}" 
               class="border-2 border-white text-white px-8 py-4 rounded-full font-semibold text-lg hover:bg-white hover:text-purple-600 transition duration-300">
                Browse Games
            </a>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-gray-800 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div>
                <h3 class="text-2xl font-bold mb-4">🎮 GameStore</h3>
                <p class="text-gray-400">
                    Your ultimate destination for premium gaming experiences.
                </p>
            </div>
            <div>
                <h4 class="font-semibold mb-4">Quick Links</h4>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="{{ route('games.index') }}" class="hover:text-white transition">Browse Games</a></li>
                    <li><a href="#" class="hover:text-white transition">Featured</a></li>
                    <li><a href="#" class="hover:text-white transition">New Releases</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold mb-4">Support</h4>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="#" class="hover:text-white transition">Help Center</a></li>
                    <li><a href="#" class="hover:text-white transition">Contact Us</a></li>
                    <li><a href="#" class="hover:text-white transition">FAQ</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold mb-4">Legal</h4>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="#" class="hover:text-white transition">Privacy Policy</a></li>
                    <li><a href="#" class="hover:text-white transition">Terms of Service</a></li>
                    <li><a href="#" class="hover:text-white transition">Refund Policy</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
            <p>&copy; 2024 GameStore. Built with ❤️ using Laravel & Tailwind CSS</p>
        </div>
    </div>
</footer>
@endsection