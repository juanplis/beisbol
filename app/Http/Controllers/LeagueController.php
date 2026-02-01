<?php

namespace App\Http\Controllers;

use App\Models\League;
use Illuminate\Http\Request;

class LeagueController extends Controller
{
    public function index()
    {
        $leagues = League::all();
        return view('leagues.index' , compact('leagues'));
            }

    public function show($id)
    {
        $league = League::findOrFail($id);
        return response()->json($league);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'country' => 'nullable|string|max:100',
        ]);

        $league = League::create($request->all());
        return response()->json($league, 201);
    }

    public function update(Request $request, $id)
    {
        $league = League::findOrFail($id);
        $league->update($request->all());
        return response()->json($league);
    }

    public function destroy($id)
    {
        League::destroy($id);
        return response()->json(null, 204);
    }
}
