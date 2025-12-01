@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Search Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">🔍 Search Results</h1>
            
            <!-- Search Form -->
            <form action="{{ route('games.search') }}" method="GET" class="max-w-2xl mx-auto">
                <div class="flex gap-4">
                    <input type="text" name="search" value="{{ $search }}" 
                           class="flex-1 px-6 py-4 border border-gray-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-lg"
                           placeholder="Search games by title, developer, or genre...">
                    <button type="submit" 
                            class="bg-blue-600 text-white px-8 py-4 rounded-2xl hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200 font-semibold">
                        Search
                    </button>
                </div>
            </form>
            
            @if($search)
            <p class="text-gray-600 mt-4">
                Found <span class="font-bold text-blue-600">{{ $games->count() }}</span> 
                results for "<span class="font-semibold">{{ $search }}</span>"
            </p>
            @endif
        </div>

        <!-- Search Results -->
        @if($games->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @foreach($games as $game)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-2 border-purple-100 hover:shadow-2xl transition duration-300 transform hover:-translate-y-2">
                <div class="relative">
                    @if($game->image)
                        <img src="{{ asset('storage/' . $game->image) }}" alt="{{ $game->title }}" 
                             class="w-full h-40 object-cover">
                    @else
                        <div class="w-full h-40 bg-gradient-to-br from-purple-500 to-blue-500 flex items-center justify-center">
                            <span class="text-white text-4xl">🎮</span>
                        </div>
                    @endif
                    <div class="absolute top-2 right-2">
                        <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm font-bold shadow-lg">
                            @if($game->price == 0)
                                FREE
                            @else
                                ${{ number_format($game->price, 2) }}
                            @endif
                        </span>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $game->title }}</h3>
                    <p class="text-gray-600 mb-3 text-sm">by <span class="font-semibold text-purple-600">{{ $game->developer }}</span></p>
                    
                    @if($game->genres)
                    <div class="mb-4">
                        <div class="flex flex-wrap gap-1">
                            @foreach(json_decode($game->genres) as $genre)
                            <span class="bg-purple-100 text-purple-700 text-xs font-medium px-2 py-1 rounded border border-purple-200">
                                {{ $genre }}
                            </span>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <a href="{{ route('games.show', $game) }}" 
                       class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded-lg w-full text-center block transition duration-300 shadow-md hover:shadow-lg">
                        🎮 View Details
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @elseif($search)
        <div class="text-center py-16 bg-white rounded-2xl shadow-lg border-2 border-purple-100">
            <div class="text-6xl mb-4">🔍</div>
            <h3 class="text-2xl font-bold text-gray-700 mb-4">No Games Found</h3>
            <p class="text-gray-500 mb-6">We couldn't find any games matching "{{ $search }}"</p>
            <a href="{{ route('games.index') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg inline-flex items-center shadow-md hover:shadow-lg transition duration-300">
                ← Back to All Games
            </a>
        </div>
        @endif
    </div>
</div>
@endsection