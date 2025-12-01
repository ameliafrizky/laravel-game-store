<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GameController extends Controller
{
    // UNTUK USER BIASA - lihat game active saja
    public function index()
    {
        $games = Game::where('is_active', true)->latest()->get();
        return view('games.index', compact('games'));
    }

    // UNTUK ADMIN - lihat semua game (active & inactive)
    public function adminIndex()
    {
        $games = Game::latest()->get();
        return view('admin.games.index', compact('games'));
    }

    public function show(Game $game)
    {
        if (!$game->is_active) {
            abort(404);
        }
        return view('games.show', compact('game'));
    }

    // 🔍 SEARCH UNTUK USER - HAPUS GENRES
    public function search(Request $request)
    {
        $search = $request->input('search');
        
        $games = Game::where('is_active', true)
                    ->where(function($query) use ($search) {
                        $query->where('title', 'LIKE', "%{$search}%")
                              ->orWhere('developer', 'LIKE', "%{$search}%")
                              ->orWhere('description', 'LIKE', "%{$search}%");
                        // HAPUS: ->orWhere('genres', 'LIKE', "%{$search}%");
                    })
                    ->latest()
                    ->get();

        return view('games.search', compact('games', 'search'));
    }

    // 🔍 SEARCH UNTUK ADMIN - HAPUS GENRES
    public function adminSearch(Request $request)
    {
        $search = $request->input('search');
        
        $games = Game::where('title', 'LIKE', "%{$search}%")
                    ->orWhere('developer', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%")
                    // HAPUS: ->orWhere('genres', 'LIKE', "%{$search}%")
                    ->latest()
                    ->get();

        return view('admin.games.index', compact('games', 'search'));
    }

    // TAMPILKAN FORM TAMBAH GAME
    public function create()
    {
        return view('admin.games.create');
    }

    // SIMPAN GAME BARU - HAPUS GENRES
    public function store(Request $request)
    {
        // VALIDASI SIMPLE DULU BUAT DEMO
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'developer' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // UPLOAD GAMBAR
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('games', 'public');
        }

        // BUAT GAME DENGAN DATA LENGKAP + DEFAULT VALUE
        Game::create([
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'developer' => $request->developer,
            'publisher' => 'Default Publisher',
            'release_date' => now(),
            'platform' => 'PC',
            'image' => $imagePath,
            // HAPUS: 'genres' => json_encode(['Action']),
            'system_requirements' => 'Minimum Requirements',
            'trailer_url' => null,
            'is_active' => $request->has('is_active') ? true : false,
            'is_featured' => false,
        ]);

        return redirect()->route('admin.games.index')->with('success', 'Game berhasil ditambahkan!');
    }

    // TAMPILKAN FORM EDIT GAME
    public function edit(Game $game)
    {
        return view('admin.games.edit', compact('game'));
    }

    // UPDATE GAME - HAPUS GENRES
    public function update(Request $request, Game $game)
    {
        // VALIDASI SIMPLE DULU BUAT DEMO
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'developer' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'developer' => $request->developer,
            'publisher' => 'Default Publisher',
            'platform' => 'PC',
            // HAPUS: 'genres' => json_encode(['Action']),
            'is_active' => $request->has('is_active') ? true : false,
        ];

        // Handle image update
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($game->image) {
                Storage::disk('public')->delete($game->image);
            }
            $data['image'] = $request->file('image')->store('games', 'public');
        }

        $game->update($data);

        return redirect()->route('admin.games.index')->with('success', 'Game berhasil diupdate!');
    }

    // HAPUS GAME
    public function destroy(Game $game)
    {
        // Hapus gambar jika ada
        if ($game->image) {
            Storage::disk('public')->delete($game->image);
        }
        
        $game->delete();

        return redirect()->route('admin.games.index')->with('success', 'Game berhasil dihapus!');
    }
}