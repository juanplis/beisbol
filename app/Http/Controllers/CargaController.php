<?php

namespace App\Http\Controllers;

use App\Models\Carga;
use Illuminate\Http\Request;

class CargaController extends Controller
{


    public function index()
{
    $carga = Carga::all(); // O Carga::paginate(10);
    return view('carga.index', compact('carga'));
}





    public function show($id)
    {
        $Carga = Carga::findOrFail($id);
        return response()->json($Carga);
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

        $Carga = Carga::create($request->all());
        return response()->json($Carga, 201);
    }

    public function edit($id)
{
    $Carga = Carga::findOrFail($id);
    return view('carga.edit', compact('Carga'));
}

// Recibe los datos nuevos y los guarda en la BD
public function update(Request $request, $id)
{
    $Carga = Carga::findOrFail($id);
    $Carga->update($request->all());

    // Después de guardar, lo ideal es redirigir al índice con un mensaje de éxito
    return redirect()->route('carga.index')->with('success', 'Categoría actualizada');
}

    public function destroy($id)
    {
        Carga::destroy($id);
        return response()->json(null, 204);
    }
}
