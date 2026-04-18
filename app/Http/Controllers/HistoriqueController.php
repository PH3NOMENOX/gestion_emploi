<?php

namespace App\Http\Controllers;

use App\Models\Seance;
use App\Models\Groupe;
use App\Models\Formateur;
use App\Models\Salle;
use App\Models\Filiere;
use Illuminate\Http\Request;

class HistoriqueController extends Controller
{
    public function index(Request $request)
    {
        $query = Seance::with(['groupe.filiere', 'formateur', 'salle'])
            ->where('date_seance', '<', now()->format('Y-m-d'))
            ->orderBy('date_seance', 'desc')
            ->orderBy('heure_debut', 'desc');

        // Filters
        if ($request->filled('filiere_id')) {
            $query->whereHas('groupe', function($q) use ($request) {
                $q->where('filiere_id', $request->filiere_id);
            });
        }
        if ($request->filled('groupe_id')) {
            $query->where('groupe_id', $request->groupe_id);
        }
        if ($request->filled('formateur_id')) {
            $query->where('formateur_id', $request->formateur_id);
        }
        if ($request->filled('date_start')) {
            $query->where('date_seance', '>=', $request->date_start);
        }
        if ($request->filled('date_end')) {
            $query->where('date_seance', '<=', $request->date_end);
        }

        $seances = $query->paginate(15);
        $groupes = Groupe::all();
        $formateurs = Formateur::all();
        $salles = Salle::all();
        $filieres = Filiere::all();

        return view('admin.historique.index', compact('seances', 'groupes', 'formateurs', 'salles', 'filieres'));
    }
}
