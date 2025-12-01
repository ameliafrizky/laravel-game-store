@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">🎯 Premium Games</h1>
            <p class="text-gray-600 mt-2">Koleksi game premium dengan kualitas terbaik</p>
        </div>
        
        @if($games->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($games as $game)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-300">
                    <img src="{{ asset('storage/' . $game->image) }}" alt="{{ $game->title }}" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h3 class="font-bold text-lg mb-2">{{ $game->title }}</h3>
                        <p class="text-gray-600 text-sm mb-3">{{ Str::limit($game->description, 100) }}</p>
                        <div class="flex justify-between items-center">
                            <span class="text-green-600 font-bold">${{ $game->price }}</span>
                            <a href="{{ route('games.show', $game) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition duration-200">View Details</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <p class="text-gray-500 text-lg">Belum ada game premium tersedia.</p>
            </div>
        @endif
    </div>
</div>
@endsection