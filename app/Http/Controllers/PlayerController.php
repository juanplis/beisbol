<?php

namespace App\Http\Controllers;

use App\Models\Player;
use Illuminate\Http\Request;

class PlayerController extends Controller
{
    public function index()
    {
        $players = Player::all();
        return view ('players.index', compact('players'));
    }

    public function show($id)
    {
        $player = Player::findOrFail($id);
        return response()->json($player);
    }

    public function store(Request $request)
    {
        $request->validate([
            'team_id' => 'required|integer',
            'name' => 'required|string',
            'jersey_number' => 'nullable|integer',
        ]);

        $player = Player::create($request->all());
        return response()->json($player, 201);
    }

    public function update(Request $request, $id)
    {
        $player = Player::findOrFail($id);
        $player->update($request->all());
        return response()->json($player);
    }

    public function destroy($id)
    {
        Player::destroy($id);
        return response()->json(null, 204);
    }
}
