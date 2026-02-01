<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index()
    {
        $games = Game::all();
        return  view ('games.index', compact('games'));
    }

    public function show($id)
    {
        $game = Game::findOrFail($id);
        return response()->json($game);
    }

    public function store(Request $request)
    {
        $request->validate([
            'game_number' => 'nullable|string|max:50',
            'league_id' => 'required|integer',
            'category_id' => 'required|integer',
            'game_date' => 'required|date',
            'game_time' => 'nullable|date_format:H:i:s',
            'field' => 'nullable|string|max:255',
            'home_team_id' => 'required|integer',
            'visitor_team_id' => 'required|integer',
            'user_id' => 'nullable|integer',
        ]);

        $game = Game::create($request->all());
        return response()->json($game, 201);
    }

    public function update(Request $request, $id)
    {
        $game = Game::findOrFail($id);
        $game->update($request->all());
        return response()->json($game);
    }

    public function destroy($id)
    {
        Game::destroy($id);
        return response()->json(null, 204);
    }
}

