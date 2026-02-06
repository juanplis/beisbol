<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Team; // Asegúrate de importar el modelo Team
use Illuminate\Http\Request;

class PlayerController extends Controller
{
    public function index()
    {
        $players = Player::all();
        return view('players.index', compact('players'));
    }

    public function create()
    {
        $teams = Team::all(); // Obtener equipos para el select
        return view('players.create', compact('teams'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'team_id' => 'required|integer',
            'name' => 'required|string',
            'jersey_number' => 'nullable|integer',
        ]);

        $player = Player::create($request->all());
        return redirect()->route('players.index')->with('success', 'Jugador creado exitosamente.');
    }

    public function show($id)
    {
        $player = Player::findOrFail($id);
        return response()->json($player);
    }

    public function edit($id)
    {
        $player = Player::findOrFail($id);
        $teams = Team::all(); // Obtener equipos para el select
        return view('players.edit', compact('player', 'teams'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'team_id' => 'required|integer',
            'name' => 'required|string',
            'jersey_number' => 'nullable|integer',
        ]);

        $player = Player::findOrFail($id);
        $player->update($request->all());
        return redirect()->route('players.index')->with('success', 'Jugador actualizado exitosamente.');
    }

    public function destroy($id)
    {
        Player::destroy($id);
        return redirect()->route('players.index')->with('success', 'Jugador eliminado exitosamente.');
    }
}
