<?php

use App\Http\Controllers\GameController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $games = \App\Models\Game::where('is_active', true)->get();
    return view('dashboard', compact('games'));
});

Route::get('/dashboard', function () {
    $games = \App\Models\Game::where('is_active', true)->get();
    return view('dashboard', compact('games'));
})->middleware(['auth', 'verified'])->name('dashboard');

// 🎯 ROUTES UNTUK FITUR PREMIUM, INSTANT ACCESS, TOP RATINGS
Route::get('/premium-games', function () {
    $games = \App\Models\Game::where('price', '>', 30)
                            ->where('is_active', true)
                            ->latest()
                            ->get();
    return view('premium-games', compact('games'));
})->name('premium.games');

Route::get('/new-releases', function () {
    $games = \App\Models\Game::where('created_at', '>=', now()->subDays(30))
                            ->where('is_active', true)
                            ->latest()
                            ->get();
    return view('new-releases', compact('games'));
})->name('new.releases');

Route::get('/top-rated', function () {
    // PERBAIKI INI - HAPUS ORDER BY RATING
    $games = \App\Models\Game::where('is_active', true)
                            ->orderBy('created_at', 'desc') // GANTI DENGAN ORDER BY CREATED_AT
                            ->take(10)
                            ->get();
    return view('top-rated', compact('games'));
})->name('top.rated');

// 🔍 SEARCH ROUTES
Route::get('/search', [GameController::class, 'search'])->name('games.search');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Routes untuk semua user (lihat game)
    Route::get('/games', [GameController::class, 'index'])->name('games.index');
    Route::get('/games/{game}', [GameController::class, 'show'])->name('games.show');
});

// 🔥 ROUTES KHUSUS ADMIN - HARUS DITARUH DI LUAR
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/games', [GameController::class, 'adminIndex'])->name('games.index');
    Route::get('/games/search', [GameController::class, 'adminSearch'])->name('games.search');
    Route::get('/games/create', [GameController::class, 'create'])->name('games.create');
    Route::post('/games', [GameController::class, 'store'])->name('games.store');
    Route::get('/games/{game}/edit', [GameController::class, 'edit'])->name('games.edit');
    Route::put('/games/{game}', [GameController::class, 'update'])->name('games.update');
    Route::delete('/games/{game}', [GameController::class, 'destroy'])->name('games.destroy');
});

require __DIR__.'/auth.php';