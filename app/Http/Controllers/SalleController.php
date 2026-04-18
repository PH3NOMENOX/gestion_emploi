<?php

namespace App\Http\Controllers;

use App\Models\Salle;
use Illuminate\Http\Request;

class SalleController extends Controller
{
    public function index()
    {
        $salles = Salle::all();
        return view('admin.salles.index', compact('salles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|unique:salles,code',
            'type' => 'required',
            'capacite' => 'nullable|integer',
        ]);
        Salle::create($validated);
        return redirect()->route('salles.index')->with('success', 'Salle ajoutée avec succès.');
    }

    public function update(Request $request, Salle $salle)
    {
        $validated = $request->validate([
            'code' => 'required|unique:salles,code,' . $salle->id,
            'type' => 'required',
            'capacite' => 'nullable|integer',
        ]);
        $salle->update($validated);
        return redirect()->route('salles.index')->with('success', 'Salle modifiée avec succès.');
    }

    public function destroy(Salle $salle)
    {
        $salle->delete();
        return redirect()->route('salles.index')->with('success', 'Salle supprimée avec succès.');
    }
}
