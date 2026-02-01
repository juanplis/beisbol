<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{


    public function index()
{
    $categories = Category::all(); // O Category::paginate(10);
    return view('categories.index', compact('categories'));
}





    public function show($id)
    {
        $category = Category::findOrFail($id);
        return response()->json($category);
    }

    public function store(Request $request)
    {
        $request->validate([
            'league_id' => 'required|integer',
            'name' => 'required|string|max:50',
            'age_min' => 'nullable|integer',
            'age_max' => 'nullable|integer',
            'innings_standard' => 'nullable|integer',
        ]);

        $category = Category::create($request->all());
        return response()->json($category, 201);
    }

    public function edit($id)
{
    $category = Category::findOrFail($id);
    return view('categories.edit', compact('category'));
}

// Recibe los datos nuevos y los guarda en la BD
public function update(Request $request, $id)
{
    $category = Category::findOrFail($id);
    $category->update($request->all());

    // Después de guardar, lo ideal es redirigir al índice con un mensaje de éxito
    return redirect()->route('categories.index')->with('success', 'Categoría actualizada');
}

    public function destroy($id)
    {
        Category::destroy($id);
        return response()->json(null, 204);
    }
}
