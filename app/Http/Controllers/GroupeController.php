<?php

namespace App\Http\Controllers;

use App\Models\Groupe;
use App\Models\Filiere;
use Illuminate\Http\Request;

class GroupeController extends Controller
{
    public function index()
    {
        $groupes = Groupe::with('filiere')->get();
        $filieres = Filiere::all();
        return view('admin.groupes.index', compact('groupes', 'filieres'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|unique:groupes,code',
            'filiere_id' => 'required|exists:filieres,id',
            'annee' => 'required|in:1ere annee,2eme annee',
        ]);
        Groupe::create($validated);
        return redirect()->route('groupes.index')->with('success', 'Groupe ajouté avec succès.');
    }

    public function update(Request $request, Groupe $groupe)
    {
        $validated = $request->validate([
            'code' => 'required|unique:groupes,code,' . $groupe->id,
            'filiere_id' => 'required|exists:filieres,id',
            'annee' => 'required|in:1ere annee,2eme annee',
        ]);
        $groupe->update($validated);
        return redirect()->route('groupes.index')->with('success', 'Groupe modifié avec succès.');
    }

    public function destroy(Groupe $groupe)
    {
        $groupe->delete();
        return redirect()->route('groupes.index')->with('success', 'Groupe supprimé avec succès.');
    }
}
