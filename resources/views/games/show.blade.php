@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto">
        <!-- Back Button -->
        <a href="{{ route('games.index') }}" class="inline-flex items-center text-pink-600 hover:text-pink-800 mb-6 transition duration-300">
            <span class="text-2xl mr-2">←</span>
            <span class="font-semibold">Back to Games</span>
        </a>

        <div class="game-detail-card fade-in">
            <!-- Game Image -->
            <div class="relative">
                <img src="{{ $game->image_url }}" alt="{{ $game->title }}" 
                     class="w-full h-96 object-cover image-frame-glow">
                <div class="absolute top-6 right-6">
                    <span class="price-tag text-lg">${{ number_format($game->price, 2) }}</span>
                </div>
            </div>
            
            <!-- Game Info -->
            <div class="p-8">
                <h1 class="text-4xl font-bold text-gray-800 mb-4 gradient-text">{{ $game->title }}</h1>
                
                <div class="game-info-grid">
                    <div class="game-info-item">
                        <h3 class="text-lg font-semibold text-pink-700 mb-3">👨‍💻 Developer</h3>
                        <p class="text-gray-700 text-xl">{{ $game->developer }}</p>
                    </div>
                    
                    <div class="game-info-item">
                        <h3 class="text-lg font-semibold text-pink-700 mb-3">🔄 Version</h3>
                        <p class="text-gray-700 text-xl">{{ $game->version }}</p>
                    </div>
                    
                    <div class="game-info-item">
                        <h3 class="text-lg font-semibold text-pink-700 mb-3">💰 Price</h3>
                        <p class="text-green-600 text-2xl font-bold">${{ number_format($game->price, 2) }}</p>
                    </div>
                    
                    <div class="game-info-item">
                        <h3 class="text-lg font-semibold text-pink-700 mb-3">📅 Release Info</h3>
                        <p class="text-gray-700">Added on {{ $game->created_at->format('M d, Y') }}</p>
                    </div>
                </div>

                <!-- Description -->
                <div class="mt-8 p-6 bg-gradient-to-r from-pink-50 to-purple-50 rounded-2xl border border-pink-200">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">🎮 About This Game</h2>
                    <p class="text-gray-700 leading-relaxed text-lg">{{ $game->description }}</p>
                </div>

                <!-- Action Buttons -->
                <div class="mt-8 flex space-x-4">
                    <a href="{{ route('games.index') }}" class="btn-secondary">
                        🎮 Browse More Games
                    </a>
                    
                    @auth
                        @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.games.edit', $game->id) }}" class="btn-edit">
                            ✏️ Edit Game
                        </a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection