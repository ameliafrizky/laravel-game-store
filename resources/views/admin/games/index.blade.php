@extends('layouts.app')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header dengan Search -->
        <div class="bg-white rounded-2xl shadow-lg p-6 mb-8 border border-pink-100">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">🎮 Manage Games</h1>
                    <p class="text-gray-600">Add, edit, or remove games from your store</p>
                </div>
                <div class="flex flex-col md:flex-row gap-4 w-full md:w-auto">
                    <!-- Search Form -->
                    <form action="{{ route('admin.games.search') }}" method="GET" class="flex">
                        <input type="text" name="search" value="{{ request('search') }}" 
                               class="px-4 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-blue-500 w-full md:w-64"
                               placeholder="Search games...">
                        <button type="submit" 
                                class="bg-blue-600 text-white px-4 py-2 rounded-r-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                    
                    <a href="{{ route('admin.games.create') }}" 
                       class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 inline-flex items-center justify-center">
                        <i class="fas fa-plus mr-2"></i>Add Game
                    </a>
                </div>
            </div>
        </div>

        <!-- Search Results Info -->
        @if(request('search'))
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
            <p class="text-blue-700">
                🔍 Showing results for: <span class="font-semibold">"{{ request('search') }}"</span>
                - Found {{ $games->count() }} games
                <a href="{{ route('admin.games.index') }}" class="text-blue-600 hover:text-blue-800 ml-4">
                    <i class="fas fa-times"></i> Clear search
                </a>
            </p>
        </div>
        @endif

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-xl mb-6 shadow-sm">
                <div class="flex items-center">
                    <span class="text-lg mr-3">✅</span>
                    <span class="font-semibold">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        <!-- Games Table -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-pink-100">
            @if($games->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gradient-to-r from-pink-500 to-purple-500">
                        <tr>
                            <th class="py-4 px-6 text-left text-white font-semibold">🖼️ Image</th>
                            <th class="py-4 px-6 text-left text-white font-semibold">🎯 Title</th>
                            <th class="py-4 px-6 text-left text-white font-semibold">👨‍💻 Developer</th>
                            <th class="py-4 px-6 text-left text-white font-semibold">💰 Price</th>
                            <th class="py-4 px-6 text-left text-white font-semibold">📊 Status</th>
                            <th class="py-4 px-6 text-left text-white font-semibold">⚡ Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-pink-100">
                        @foreach($games as $game)
                        <tr class="table-row hover:bg-pink-50 transition duration-200">
                            <!-- Image -->
                            <td class="py-4 px-6">
                                @if($game->image)
                                    <img src="{{ asset('storage/' . $game->image) }}" alt="{{ $game->title }}" 
                                         class="w-16 h-16 object-cover rounded-lg shadow-sm border border-pink-200">
                                @else
                                    <div class="w-16 h-16 bg-gradient-to-br from-pink-400 to-purple-400 rounded-lg flex items-center justify-center text-white text-lg">
                                        🎮
                                    </div>
                                @endif
                            </td>
                            
                            <!-- Title -->
                            <td class="py-4 px-6">
                                <div class="font-semibold text-gray-800">{{ $game->title }}</div>
                                <div class="text-sm text-gray-500 mt-1">{{ $game->platform }}</div>
                            </td>
                            
                            <!-- Developer -->
                            <td class="py-4 px-6">
                                <span class="text-gray-700">{{ $game->developer }}</span>
                            </td>
                            
                            <!-- Price -->
                            <td class="py-4 px-6">
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-sm font-semibold">
                                    ${{ number_format($game->price, 2) }}
                                </span>
                            </td>
                            
                            <!-- Status -->
                            <td class="py-4 px-6">
                                @if($game->is_active)
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-sm font-semibold">✅ Active</span>
                                @else
                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-sm font-semibold">❌ Inactive</span>
                                @endif
                            </td>
                            
                            <!-- Actions -->
                            <td class="py-4 px-6">
                                <div class="flex space-x-2">
                                    <!-- View Button -->
                                    <a href="{{ route('games.show', $game->id) }}" 
                                       class="bg-blue-400 hover:bg-blue-500 text-white p-2 rounded-lg transition duration-300 transform hover:scale-105"
                                       title="View Game">
                                        👁️
                                    </a>
                                    
                                    <!-- Edit Button -->
                                    <a href="{{ route('admin.games.edit', $game->id) }}" 
                                       class="bg-yellow-400 hover:bg-yellow-500 text-white p-2 rounded-lg transition duration-300 transform hover:scale-105"
                                       title="Edit Game">
                                        ✏️
                                    </a>
                                    
                                    <!-- Delete Button -->
                                    <form action="{{ route('admin.games.destroy', $game->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="bg-red-400 hover:bg-red-500 text-white p-2 rounded-lg transition duration-300 transform hover:scale-105"
                                                title="Delete Game"
                                                onclick="return confirm('Are you sure you want to delete {{ $game->title }}?')">
                                            🗑️
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <!-- Empty State -->
            <div class="text-center py-16">
                <div class="text-6xl mb-4">🎮</div>
                <h3 class="text-2xl font-bold text-gray-700 mb-4">
                    @if(request('search'))
                        No Games Found
                    @else
                        No Games Yet
                    @endif
                </h3>
                <p class="text-gray-500 mb-8 max-w-md mx-auto">
                    @if(request('search'))
                        No games found matching "{{ request('search') }}". Try a different search term.
                    @else
                        You haven't added any games to your store yet. Start by adding your first game!
                    @endif
                </p>
                <a href="{{ route('admin.games.create') }}" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 inline-flex items-center">
                    <i class="fas fa-plus mr-2"></i>Add Your First Game
                </a>
            </div>
            @endif
        </div>

        <!-- Stats Cards -->
        @if($games->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
            <div class="bg-white rounded-2xl p-6 shadow-lg border border-pink-100 text-center">
                <div class="text-3xl font-bold text-pink-600 mb-2">{{ $games->count() }}</div>
                <div class="text-gray-600">Total Games</div>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-lg border border-green-100 text-center">
                <div class="text-3xl font-bold text-green-600 mb-2">{{ $games->where('is_active', true)->count() }}</div>
                <div class="text-gray-600">Active Games</div>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-lg border border-purple-100 text-center">
                <div class="text-3xl font-bold text-purple-600 mb-2">{{ $games->where('is_active', false)->count() }}</div>
                <div class="text-gray-600">Inactive Games</div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection