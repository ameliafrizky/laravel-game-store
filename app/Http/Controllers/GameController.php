<?php
namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index()
    {
        $games = Game::where('is_active', true)->latest()->get();
        return view('games.index', compact('games'));
    }

    public function show(Game $game)
    {
        if (!$game->is_active) {
            abort(404);
        }
        return view('games.show', compact('game'));
    }
}