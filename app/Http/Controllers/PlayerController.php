<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Team; // Asegúrate de importar el modelo Team
use Illuminate\Http\Request;

class PlayerController extends Controller
{
   public function index(Request $request)
{
    $query = Player::with('team');

    // Filtro dinámico por equipo
    if ($request->has('team_id')) {
        $query->where('team_id', $request->team_id);
    }

    $players = $query->get();

    // Obtenemos el nombre del equipo para el título si existe el filtro
    $filterTeam = $request->has('team_id') 
        ? \App\Models\Team::find($request->team_id) 
        : null;

    return view('players.index', compact('players', 'filterTeam'));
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
    // Cargamos al jugador con su equipo, liga y categoría
    $player = Player::with(['team.league', 'team.category', 'stats', 'pitchingStats'])
                    ->findOrFail($id);

    // Calculamos totales de Bateo
    $battingTotals = [
        'vb' => $player->stats->sum('vb'),
        'h'  => $player->stats->sum('h'),
        'ca' => $player->stats->sum('ca'),
        'hr' => $player->stats->sum('hr'),
        'ci' => $player->stats->sum('ci'),
        'bb' => $player->stats->sum('bb'),
        'k'  => $player->stats->sum('k'),
        'avg'=> $player->stats->sum('vb') > 0 ? $player->stats->sum('h') / $player->stats->sum('vb') : 0,
    ];

    // Calculamos totales de Pitcheo (si tiene)
    $pitchingTotals = [
        'ip' => $player->pitchingStats->sum('ip'),
        'cl' => $player->pitchingStats->sum('cl'),
        'k'  => $player->pitchingStats->sum('k'),
        'bb' => $player->pitchingStats->sum('bb'),
        'lan'=> $player->pitchingStats->sum('lan'),
    ];

    return view('players.show', compact('player', 'battingTotals', 'pitchingTotals'));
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
