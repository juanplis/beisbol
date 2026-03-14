<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Team;
use App\Models\Player;
use App\Models\Stats;
use App\Models\League;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GameController extends Controller
{
    public function index()
    {
        // Cargamos todas las relaciones para mostrar una tabla completa
        $games = Game::with(['league', 'category', 'homeTeam', 'visitorTeam'])->get();
        return view('games.index', compact('games'));
    }

    public function create()
    {
        $leagues = League::all();
        $categories = Category::all();
        $teams = Team::all();
        return view('games.create', compact('leagues', 'categories', 'teams'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'game_number'     => 'required|integer',
            'league_id'       => 'required|exists:leagues,id',
            'category_id'     => 'required|exists:categories,id',
            'game_date'       => 'required|date',
            'game_time'       => 'required',
            'field'           => 'required|string|max:255',
            'home_team_id'    => 'required|exists:teams,id',
            'visitor_team_id' => 'required|exists:teams,id|different:home_team_id',
        ], [
            'visitor_team_id.different' => 'El equipo visitante debe ser diferente al local.'
        ]);

        // Creamos el juego asignando el user_id del usuario autenticado
        $data = $request->all();
        $data['user_id'] = Auth::id();

        Game::create($data);

        return redirect()->route('games.index')->with('success', 'Partido programado exitosamente.');
    }

    public function edit($id)
    {
        $game = Game::findOrFail($id);
        $leagues = League::all();
        $categories = Category::all();
        $teams = Team::all();
        return view('games.edit', compact('game', 'leagues', 'categories', 'teams'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'game_number'     => 'required|integer',
            'league_id'       => 'required|exists:leagues,id',
            'category_id'     => 'required|exists:categories,id',
            'game_date'       => 'required|date',
            'game_time'       => 'required',
            'field'           => 'required|string|max:255',
            'home_team_id'    => 'required|exists:teams,id',
            'visitor_team_id' => 'required|exists:teams,id|different:home_team_id',
        ]);

        $game = Game::findOrFail($id);
        $game->update($request->all());

        return redirect()->route('games.index')->with('success', 'Partido actualizado.');
    }
 public function show($id)
{/*
    $game = Game::with([
        'homeTeam', 
        'visitorTeam', 
        'stats.player', 
        'pitchingStats.player' // Usando el nombre corregido
    ])->findOrFail($id);




*/
    // En GameController.php
$game = Game::with([
    'homeTeam', 
    'visitorTeam', 
    'stats.player.team', // <-- Agregamos .team aquí
    'pitchingStats.player.team' // <-- Agregamos .team aquí
])->findOrFail($id);
    return view('games.show', compact('game'));
}
 }
