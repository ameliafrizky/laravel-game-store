@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">⭐ Top Rated Games</h1>
            <p class="text-gray-600 mt-2">Game-game dengan rating tertinggi</p>
        </div>
        
        @if($games->count() > 0)
            <div class="space-y-6">
                @foreach($games as $index => $game)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-300">
                    <div class="flex">
                        <img src="{{ asset('storage/' . $game->image) }}" alt="{{ $game->title }}" class="w-32 h-32 object-cover">
                        <div class="p-4 flex-1">
                            <div class="flex items-start justify-between">
                                <div>
                                    <h3 class="font-bold text-lg mb-1">{{ $index + 1 }}. {{ $game->title }}</h3>
                                    <p class="text-gray-600 text-sm mb-2">{{ $game->developer }}</p>
                                    <div class="flex items-center mb-2">
                                        <div class="flex text-yellow-400">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star{{ $i <= ($game->rating ?? 4) ? '' : '-o' }}"></i>
                                            @endfor
                                        </div>
                                        <span class="ml-2 text-gray-600 text-sm">({{ $game->rating ?? 4 }}/5)</span>
                                    </div>
                                </div>
                                <span class="text-green-600 font-bold text-lg">${{ $game->price }}</span>
                            </div>
                            <a href="{{ route('games.show', $game) }}" class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition duration-200 mt-2">View Game</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <p class="text-gray-500 text-lg">Belum ada data rating game.</p>
            </div>
        @endif
    </div>
</div>
@endsection