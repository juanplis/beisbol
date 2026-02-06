<?php

namespace App\Http\Controllers;

use App\Models\League;
use Illuminate\Http\Request;

class LeagueController extends Controller
{
    public function index()
    {
        $leagues = League::all();
        return view('leagues.index', compact('leagues'));
    }

    // Mostrar formulario de creación
    public function create()
    {
        // Aquí no necesitas buscar las ligas, solo mostrar el form
        return view('leagues.create');
    }

    // GUARDAR LA LIGA (Aquí es donde suele estar el error)
    public function store(Request $request)
    {
        // 1. Validar
        $request->validate([
            'name' => 'required',
            'country' => 'required',
        ]);

        // 2. Crear
        League::create($request->all());

        // 3. REDIRECCIONAR (Esto es lo más importante)
        // Al redireccionar a 'index', el método index() se vuelve a ejecutar
        // y crea la variable $leagues correctamente.
        return redirect()->route('leagues.index')->with('success', 'Liga creada correctamente');
    }

    public function show($id)
    {
        $league = League::findOrFail($id);
        // Cambiamos el JSON por la vista de Blade
        return view('leagues.show', compact('league'));
    }

     public function edit($id)
    {
        // 1. Buscamos la liga por su ID
        $league = league::findOrFail($id);

        // 2. Retornamos la vista pasando la variable 'league'
        return view('leagues.edit', compact('league'));
    }

    /**
     * Actualiza la liga en la base de datos.
     */
    public function update(Request $request, $id)
    {
        // 1. Validamos los datos que vienen del formulario
        $request->validate([
            'name' => 'required|string|max:255',
            'country' => 'required|string|max:255',
        ]);

        // 2. Buscamos el registro original
        $league = League::findOrFail($id);

        // 3. Actualizamos con los nuevos datos
        $league->update($request->all());

        // 4. Redireccionamos al listado con un mensaje de éxito
        return redirect()->route('leagues.index')
                         ->with('success', '¡La liga se ha actualizado correctamente!');
    }


public function destroy($id)
{
    // Buscamos y eliminamos
    $league = League::findOrFail($id);
    $league->delete();

    // Redireccionamos con un mensaje de éxito
    return redirect()->route('leagues.index')
                     ->with('success', 'La liga ha sido eliminada correctamente.');
}
}
