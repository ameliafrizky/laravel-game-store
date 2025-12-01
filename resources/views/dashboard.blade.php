@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<div class="gradient-bg text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-5xl md:text-6xl font-bold mb-6 animate-pulse">🎮 GameStore</h1>
        <p class="text-xl md:text-2xl mb-8 text-pink-100 max-w-3xl mx-auto">
            Discover amazing games in our premium game store! Find your next favorite adventure.
        </p>
        
        <!-- Search Section -->
        <div class="max-w-2xl mx-auto mb-8">
            <form action="{{ route('games.search') }}" method="GET" class="flex gap-4">
                <input type="text" name="search" 
                       class="flex-1 px-6 py-4 rounded-2xl border-none focus:outline-none focus:ring-4 focus:ring-pink-300 text-gray-800 placeholder-gray-500 text-lg shadow-lg"
                       placeholder="What game are you looking for?">
                <button type="submit" 
                        class="bg-white text-pink-600 px-8 py-4 rounded-2xl font-bold hover:bg-pink-50 focus:outline-none focus:ring-4 focus:ring-white transition duration-300 shadow-lg hover:shadow-xl hover-lift">
                    <i class="fas fa-search mr-2"></i>Search
                </button>
            </form>
        </div>

        <!-- Feature Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-12">
            <a href="{{ route('premium.games') }}" class="glass-effect rounded-2xl p-6 text-center hover-lift group">
                <div class="text-4xl mb-4 group-hover:scale-110 transition duration-300">🎯</div>
                <h3 class="text-xl font-bold mb-2">Premium Games</h3>
                <p class="text-pink-200">High-quality premium games</p>
            </a>
            <a href="{{ route('new.releases') }}" class="glass-effect rounded-2xl p-6 text-center hover-lift group">
                <div class="text-4xl mb-4 group-hover:scale-110 transition duration-300">🚀</div>
                <h3 class="text-xl font-bold mb-2">New Releases</h3>
                <p class="text-pink-200">Freshly released games</p>
            </a>
            <a href="{{ route('top.rated') }}" class="glass-effect rounded-2xl p-6 text-center hover-lift group">
                <div class="text-4xl mb-4 group-hover:scale-110 transition duration-300">⭐</div>
                <h3 class="text-xl font-bold mb-2">Top Rated</h3>
                <p class="text-pink-200">Highest rated games</p>
            </a>
        </div>
    </div>
</div>

<!-- Featured Games -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center mb-12">
        <h2 class="text-4xl font-bold text-gray-800 mb-4">Featured Games</h2>
        <p class="text-gray-600 text-lg max-w-2xl mx-auto">Curated collection of amazing games just for you</p>
    </div>
    
    @if($games->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
        @foreach($games as $game)
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border-2 border-white hover:border-pink-300 transition duration-300 hover-lift group">
            <div class="relative overflow-hidden">
                @if($game->image)
                    <img src="{{ asset('storage/' . $game->image) }}" alt="{{ $game->title }}" 
                         class="w-full h-48 object-cover group-hover:scale-110 transition duration-500">
                @else
                    <div class="w-full h-48 bg-gradient-to-br from-pink-500 to-rose-500 flex items-center justify-center">
                        <span class="text-white text-4xl">🎮</span>
                    </div>
                @endif
                <div class="absolute top-3 right-3">
                    <span class="bg-gradient-to-r from-pink-500 to-rose-600 text-white px-3 py-1 rounded-full text-sm font-bold shadow-lg">
                        @if($game->price == 0)
                            FREE
                        @else
                            ${{ number_format($game->price, 2) }}
                        @endif
                    </span>
                </div>
                @if($game->is_featured)
                <div class="absolute top-3 left-3">
                    <span class="bg-gradient-to-r from-amber-500 to-orange-500 text-white px-2 py-1 rounded-full text-xs font-bold shadow-lg">
                        ⭐ FEATURED
                    </span>
                </div>
                @endif
            </div>
            <div class="p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-pink-600 transition">{{ $game->title }}</h3>
                <p class="text-gray-600 mb-3 text-sm">by <span class="font-semibold text-pink-600">{{ $game->developer }}</span></p>
                
                <p class="text-gray-500 text-sm mb-4 line-clamp-2">{{ Str::limit($game->description, 100) }}</p>

                <a href="{{ route('games.show', $game) }}" 
                   class="w-full bg-gradient-to-r from-pink-600 to-rose-600 hover:from-pink-700 hover:to-rose-700 text-white font-bold py-3 px-4 rounded-xl text-center block transition duration-300 shadow-lg hover:shadow-xl group-hover:scale-105">
                    🎮 View Details
                </a>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <!-- Empty State -->
    <div class="text-center py-16 bg-white rounded-3xl shadow-2xl border-2 border-pink-100">
        <div class="text-6xl mb-4">🎮</div>
        <h3 class="text-2xl font-bold text-gray-700 mb-4">No Games Available Yet</h3>
        <p class="text-gray-500 mb-6">We're working on adding amazing games to our store!</p>
        @auth
            @if(Auth::user()->isAdmin())
            <a href="{{ route('admin.games.create') }}" class="bg-gradient-to-r from-pink-500 to-rose-600 hover:from-pink-600 hover:to-rose-700 text-white font-bold py-3 px-6 rounded-xl inline-flex items-center shadow-lg hover:shadow-xl transition duration-300 hover-lift">
                <i class="fas fa-plus mr-2"></i>
                Add First Game
            </a>
            @endif
        @endauth
    </div>
    @endif

    <!-- Quick Stats -->
    @if($games->count() > 0)
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-12">
        <div class="bg-white rounded-2xl p-6 shadow-lg border-2 border-pink-100 text-center hover-lift">
            <div class="text-2xl font-bold text-pink-600 mb-2">{{ $games->count() }}</div>
            <div class="text-gray-600">Total Games</div>
        </div>
        <div class="bg-white rounded-2xl p-6 shadow-lg border-2 border-green-100 text-center hover-lift">
            <div class="text-2xl font-bold text-green-600 mb-2">{{ $games->where('is_active', true)->count() }}</div>
            <div class="text-gray-600">Active Games</div>
        </div>
        <div class="bg-white rounded-2xl p-6 shadow-lg border-2 border-amber-100 text-center hover-lift">
            <div class="text-2xl font-bold text-amber-600 mb-2">{{ $games->where('is_featured', true)->count() }}</div>
            <div class="text-gray-600">Featured</div>
        </div>
        <div class="bg-white rounded-2xl p-6 shadow-lg border-2 border-purple-100 text-center hover-lift">
            <div class="text-2xl font-bold text-purple-600 mb-2">{{ $games->where('price', 0)->count() }}</div>
            <div class="text-gray-600">Free Games</div>
        </div>
    </div>
    @endif
</div>

<!-- Admin Dashboard -->
@auth
    @if(Auth::user()->isAdmin())
    <div class="bg-gradient-to-r from-pink-600 to-rose-600 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold mb-4">🚀 Admin Dashboard</h2>
                <p class="text-pink-100">Manage your game store efficiently</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="glass-effect rounded-2xl p-6 text-center">
                    <div class="text-3xl font-bold mb-2">{{ $games->count() }}</div>
                    <div class="text-pink-200">Total Games</div>
                </div>
                <div class="glass-effect rounded-2xl p-6 text-center">
                    <div class="text-3xl font-bold mb-2">{{ $games->where('is_active', true)->count() }}</div>
                    <div class="text-pink-200">Active Games</div>
                </div>
                <div class="glass-effect rounded-2xl p-6 text-center">
                    <div class="text-3xl font-bold mb-2">{{ $games->where('is_featured', true)->count() }}</div>
                    <div class="text-pink-200">Featured</div>
                </div>
                <div class="glass-effect rounded-2xl p-6 text-center">
                    <div class="text-3xl font-bold mb-2">🎯</div>
                    <div class="text-pink-200">Manage Store</div>
                </div>
            </div>
            
            <div class="text-center">
                <a href="{{ route('admin.games.index') }}" 
                   class="bg-white text-pink-600 px-8 py-4 rounded-2xl font-bold hover:bg-pink-50 focus:outline-none focus:ring-4 focus:ring-white transition duration-300 shadow-lg hover:shadow-xl hover-lift inline-flex items-center">
                    <i class="fas fa-cog mr-2"></i>Go to Admin Panel 
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </div>
    @endif
@endauth

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.animate-pulse {
    animation: pulse 2s infinite;
}
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.8; }
}
</style>
@endsection