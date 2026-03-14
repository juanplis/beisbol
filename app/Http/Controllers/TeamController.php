<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\League;    // Importante para los selectores
use App\Models\Category;  // Importante para los selectores
use Illuminate\Http\Request;

class TeamController extends Controller
{
    /**
     * Muestra el listado de equipos.
     */
  public function index(Request $request)
{
    // Iniciamos la consulta con las relaciones para evitar problemas de N+1
    $query = Team::with(['category', 'league']);

    // Si en la URL viene ?league_id=... filtramos
    if ($request->has('league_id')) {
        $query->where('league_id', $request->league_id);
    }

    $teams = $query->get();

    // También buscamos la liga si se filtró, para mostrar el nombre en el título
    $filterLeague = $request->has('league_id') 
        ? League::find($request->league_id) 
        : null;

    return view('teams.index', compact('teams', 'filterLeague'));
}
    

    /**
     * Muestra el formulario para crear un equipo.
     */
    public function create()
    {
        $categories = Category::all();
        $leagues = League::all();
        return view('teams.create', compact('categories', 'leagues'));
    }

    /**
     * Almacena un nuevo equipo.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'league_id' => 'required|exists:leagues,id',
        ]);

        Team::create($request->all());

        return redirect()->route('teams.index')
                         ->with('success', 'Equipo registrado exitosamente.');
    }

    /**
     * Muestra el detalle de un equipo.
     */
    public function show($id)
    {
        $team = Team::with(['category', 'league', 'players'])->findOrFail($id);
        return view('teams.show', compact('team'));
    }

    /**
     * Muestra el formulario de edición.
     */
    public function edit($id)
    {
        $team = Team::findOrFail($id);
        $categories = Category::all();
        $leagues = League::all();

        return view('teams.edit', compact('team', 'categories', 'leagues'));
    }

    /**
     * Actualiza el equipo en la base de datos.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'league_id' => 'required|exists:leagues,id',
        ]);

        $team = Team::findOrFail($id);
        $team->update($request->all());

        return redirect()->route('teams.index')
                         ->with('success', 'Equipo actualizado correctamente.');
    }

    /**
     * Elimina el equipo.
     */
    public function destroy($id)
    {
        $team = Team::findOrFail($id);
        $team->delete();

        return redirect()->route('teams.index')
                         ->with('success', 'El equipo ha sido eliminado.');
    }
}   
