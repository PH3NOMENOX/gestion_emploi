<?php

namespace App\Http\Controllers;

use App\Models\Seance;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class FormateurPortalController extends Controller
{
    public function dashboard()
    {
        \Carbon\Carbon::setLocale('fr');

        $formateur = auth()->user()->formateur;
        abort_if(! $formateur, 403, 'Profil formateur introuvable. Contactez l\'administration.');

        $start = Carbon::now()->startOfWeek(Carbon::MONDAY);
        $end = Carbon::now()->endOfWeek(Carbon::SATURDAY);

        $seancesThisWeek = Seance::where('formateur_id', $formateur->id)
            ->whereBetween('date_seance', [$start->format('Y-m-d'), $end->format('Y-m-d')])
            ->count();

        $nextSeances = Seance::with(['groupe.filiere', 'salle'])
            ->where('formateur_id', $formateur->id)
            ->whereDate('date_seance', '>=', Carbon::today())
            ->orderBy('date_seance')
            ->orderBy('heure_debut')
            ->limit(8)
            ->get();

        return view('formateur.dashboard', compact('formateur', 'seancesThisWeek', 'nextSeances'));
    }

    public function calendrier(Request $request)
    {
        $formateur = auth()->user()->formateur;
        abort_if(! $formateur, 403);

        $query = array_merge($request->query->all(), ['formateur_id' => (string) $formateur->id]);

        return app(CalendrierController::class)->index($request->duplicate($query));
    }

    public function seances()
    {
        \Carbon\Carbon::setLocale('fr');

        $formateur = auth()->user()->formateur;
        abort_if(! $formateur, 403);

        $seances = Seance::with(['groupe.filiere', 'salle'])
            ->where('formateur_id', $formateur->id)
            ->orderByDesc('date_seance')
            ->orderByDesc('heure_debut')
            ->paginate(20);

        return view('formateur.seances', compact('formateur', 'seances'));
    }
}
