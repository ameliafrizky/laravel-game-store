@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Hero Section -->
    <div class="hero-section rounded-2xl p-8 mb-12 text-center shadow-lg">
        <h1 class="text-5xl font-bold text-gray-800 mb-6">🎮 Game Store</h1>
        <p class="text-xl text-gray-700 max-w-2xl mx-auto mb-8">
            Discover amazing games in our beautiful lavender-themed store! 
            Find your next favorite adventure.
        </p>
        <div class="flex justify-center space-x-4">
            <span class="bg-white bg-opacity-80 px-4 py-2 rounded-full text-pink-600 font-semibold">🎯 Premium Games</span>
            <span class="bg-white bg-opacity-80 px-4 py-2 rounded-full text-purple-600 font-semibold">🚀 Instant Access</span>
            <span class="bg-white bg-opacity-80 px-4 py-2 rounded-full text-pink-600 font-semibold">⭐ Top Ratings</span>
        </div>
    </div>

    <!-- Games Grid -->
    <div class="mb-8 text-center">
        <h2 class="text-4xl font-bold text-gray-800 mb-4">Featured Games</h2>
        <p class="text-gray-600 text-lg">Curated collection of amazing games just for you</p>
    </div>
    
    @if($games->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
        @foreach($games as $game)
        <div class="game-card">
            <div class="relative">
                <img src="{{ $game->image_url }}" alt="{{ $game->title }}" 
                     class="w-full h-40 object-cover"> <!-- DIKECILKAN dari h-56 ke h-40 -->
                <div class="absolute top-2 right-2"> <!-- posisi disesuaikan -->
                    <span class="price-tag text-sm">${{ number_format($game->price, 2) }}</span>
                </div>
            </div>
            <div class="p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $game->title }}</h3>
                <p class="text-gray-600 mb-3 text-sm">by <span class="font-semibold text-purple-600">{{ $game->developer }}</span></p>
                <p class="text-gray-500 text-xs mb-4">Version {{ $game->version }}</p>
                <a href="{{ route('games.show', $game->id) }}" 
                   class="btn-primary w-full text-center block">
                    🎮 View Details
                </a>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="text-center py-16 bg-white rounded-2xl shadow-lg">
        <div class="text-6xl mb-4">🎮</div>
        <h3 class="text-2xl font-bold text-gray-700 mb-4">No Games Available Yet</h3>
        <p class="text-gray-500 mb-6">We're working on adding amazing games to our store!</p>
        <div class="text-4xl animate-bounce">👇</div>
        <p class="text-gray-400 mt-4">Check back soon for updates</p>
    </div>
    @endif

    <!-- Admin Stats -->
    @auth
        @if(Auth::user()->isAdmin())
        <div class="mt-16 bg-white rounded-2xl p-8 shadow-lg border border-purple-100">
            <h3 class="text-2xl font-bold text-gray-800 mb-6 text-center">📊 Admin Dashboard</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="text-center bg-pink-50 rounded-xl p-6">
                    <p class="text-3xl font-bold text-pink-600">{{ $games->count() }}</p>
                    <p class="text-sm text-gray-600 mt-2">Total Games</p>
                </div>
                <div class="text-center bg-green-50 rounded-xl p-6">
                    <p class="text-3xl font-bold text-green-600">{{ $games->where('is_active', true)->count() }}</p>
                    <p class="text-sm text-gray-600 mt-2">Active Games</p>
                </div>
                <div class="text-center bg-purple-50 rounded-xl p-6">
                    <p class="text-3xl font-bold text-purple-600">{{ $games->where('is_active', false)->count() }}</p>
                    <p class="text-sm text-gray-600 mt-2">Inactive Games</p>
                </div>
                <div class="text-center bg-blue-50 rounded-xl p-6">
                    <p class="text-3xl font-bold text-blue-600">🎯</p>
                    <p class="text-sm text-gray-600 mt-2">Manage Store</p>
                </div>
            </div>
            <div class="text-center mt-6">
                <a href="{{ route('admin.games.index') }}" class="btn-secondary inline-flex items-center">
                    🛠️ Go to Admin Panel 
                    <span class="ml-2">→</span>
                </a>
            </div>
        </div>
        @endif
    @endauth
</div>
@endsection