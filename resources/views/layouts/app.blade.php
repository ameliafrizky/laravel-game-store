<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - Game Store</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- AlpineJS -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <style>
            .gradient-bg {
                background: linear-gradient(135deg, #ec4899 0%, #db2777 100%);
            }
            .hover-lift:hover {
                transform: translateY(-5px);
                transition: all 0.3s ease;
            }
            .glass-effect {
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.2);
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-gradient-to-br from-pink-50 via-rose-50 to-fuchsia-50 min-h-screen">
        <div class="min-h-screen flex flex-col">
            <!-- Navigation -->
            @include('layouts.navigation')

            <!-- Page Content -->
            <main class="flex-1">
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="bg-gradient-to-r from-pink-600 to-rose-600 text-white py-8 mt-16">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div>
                            <h3 class="text-xl font-bold mb-4">🎮 GameStore</h3>
                            <p class="text-pink-100">Tempat terbaik untuk menemukan game-game berkualitas dengan harga terbaik.</p>
                        </div>
                        <div>
                            <h4 class="font-semibold mb-4">Quick Links</h4>
                            <ul class="space-y-2 text-pink-100">
                                <li><a href="{{ route('games.index') }}" class="hover:text-white transition">All Games</a></li>
                                <li><a href="{{ route('premium.games') }}" class="hover:text-white transition">Premium Games</a></li>
                                <li><a href="{{ route('new.releases') }}" class="hover:text-white transition">New Releases</a></li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-semibold mb-4">Connect With Us</h4>
                            <div class="flex space-x-4">
                                <a href="#" class="text-pink-100 hover:text-white transition"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="text-pink-100 hover:text-white transition"><i class="fab fa-facebook"></i></a>
                                <a href="#" class="text-pink-100 hover:text-white transition"><i class="fab fa-instagram"></i></a>
                                <a href="#" class="text-pink-100 hover:text-white transition"><i class="fab fa-discord"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="border-t border-pink-400 mt-8 pt-6 text-center text-pink-200">
                        <p>&copy; 2024 GameStore. All rights reserved.</p>
                    </div>
                </div>
            </footer>
        </div>

        <!-- Loading Spinner -->
        <div id="loading" class="fixed inset-0 bg-white bg-opacity-80 flex items-center justify-center hidden z-50">
            <div class="text-center">
                <div class="w-16 h-16 border-4 border-pink-600 border-t-transparent rounded-full animate-spin mx-auto mb-4"></div>
                <p class="text-gray-600 font-semibold">Loading...</p>
            </div>
        </div>

        <script>
            // Global loading indicator
            document.addEventListener('DOMContentLoaded', function() {
                const links = document.querySelectorAll('a, button[type="submit"]');
                const loading = document.getElementById('loading');
                
                links.forEach(link => {
                    link.addEventListener('click', function() {
                        if (this.getAttribute('href') || this.type === 'submit') {
                            loading.classList.remove('hidden');
                        }
                    });
                });
                
                // Hide loading after page load
                window.addEventListener('load', function() {
                    loading.classList.add('hidden');
                });
            });
        </script>
    </body>
</html>