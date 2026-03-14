<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\League; // Importante para asociar la categoría a una liga
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        // Cargamos la relación league para mostrar el nombre de la liga en la tabla
        $categories = Category::with('league')->get();
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        // Necesitamos enviar las ligas a la vista para el <select>
        $leagues = League::all();
        return view('categories.create', compact('leagues'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'league_id' => 'required|exists:leagues,id',
            'age_min'   => 'nullable|integer|min:0',
            'age_max'   => 'nullable|integer|min:0',
            'innings_standard' => 'nullable|integer|min:1',
        ]);

        Category::create($request->all());

        return redirect()->route('categories.index')
                         ->with('success', 'Categoría creada exitosamente.');
    }

    public function show($id)
    {
        $category = Category::with('league', 'teams')->findOrFail($id);
        return view('categories.show', compact('category'));
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        $leagues = League::all(); // También necesario para editar la liga
        return view('categories.edit', compact('category', 'leagues'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'league_id' => 'required|exists:leagues,id',
        ]);

        $category = Category::findOrFail($id);
        $category->update($request->all());

        return redirect()->route('categories.index')
                         ->with('success', 'Categoría actualizada correctamente.');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('categories.index')
                         ->with('success', 'Categoría eliminada.');
    }




}
