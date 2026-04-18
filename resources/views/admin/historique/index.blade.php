<x-app-layout>
    <div class="container-fluid py-3">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="m-0 fw-bold display-6">Historique des <span style="color: var(--cmc-cyan);">Séances</span></h2>
        </div>

        <!-- Filtres Historique -->
        <div class="glass-filter-bar mb-4">
            <form action="{{ route('historique.index') }}" method="GET" id="historyFilterForm" class="row g-3 align-items-end">
                <div class="col-12 col-sm-6 col-xl-3">
                    <label class="form-label text-muted small text-uppercase fw-bold">Filière</label>
                    <select name="filiere_id" class="form-select modern-select">
                        <option value="">Toutes les filières</option>
                        @foreach($filieres as $f)
                            <option value="{{ $f->id }}" {{ request('filiere_id') == $f->id ? 'selected' : '' }}>{{ $f->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <label class="form-label text-muted small text-uppercase fw-bold">Groupe</label>
                    <select name="groupe_id" class="form-select modern-select">
                        <option value="">Tous les groupes</option>
                        @foreach($groupes as $g)
                            <option value="{{ $g->id }}" {{ request('groupe_id') == $g->id ? 'selected' : '' }}>{{ $g->code }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <label class="form-label text-muted small text-uppercase fw-bold">Formateur</label>
                    <select name="formateur_id" class="form-select modern-select">
                        <option value="">Tous les formateurs</option>
                        @foreach($formateurs as $f)
                            <option value="{{ $f->id }}" {{ request('formateur_id') == $f->id ? 'selected' : '' }}>{{ $f->nom }} {{ $f->prenom }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-xl-3 historique-filter-period">
                    <label class="form-label text-muted small text-uppercase fw-bold">Période</label>
                    <div class="historique-period-inputs d-flex gap-2 align-items-stretch">
                        <input type="date" name="date_start" class="form-control modern-select" value="{{ request('date_start') }}">
                        <input type="date" name="date_end" class="form-control modern-select" value="{{ request('date_end') }}">
                    </div>
                </div>
                <div class="col-12 text-end mt-3">
                    <a href="{{ route('historique.index') }}" class="btn btn-outline-secondary rounded-pill px-4 me-2">Réinitialiser</a>
                    <button type="submit" class="btn btn-modern rounded-pill px-4">Filtrer</button>
                </div>
            </form>
        </div>

        <div class="island-card overflow-hidden">
            <div class="table-responsive p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-darker">
                        <tr>
                            <th class="ps-4 py-2 text-muted small fw-bold">Date & Horaire</th>
                            <th class="py-2 text-muted small fw-bold">Groupe</th>
                            <th class="py-2 text-muted small fw-bold">Formateur</th>
                            <th class="py-2 text-muted small fw-bold">Salle</th>
                            <th class="py-2 text-muted small fw-bold">Statut</th>
                            <th class="pe-4 py-2 text-muted small fw-bold text-end">Masse Horaire</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($seances as $seance)
                            <tr class="border-bottom border-secondary border-opacity-10">
                                <td class="ps-4 py-2">
                                    <div class="fw-bold text-white fs-6">
                                        {{ ucfirst($seance->date_seance->translatedFormat('l d M Y')) }}
                                    </div>
                                    <div class="small fw-mono" style="color: var(--cmc-cyan);">
                                        {{ substr($seance->heure_debut, 0, 5) }} - {{ substr($seance->heure_fin, 0, 5) }}
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="text-white fw-bold">{{ $seance->groupe->code }}</span>
                                        <span class="text-muted small">{{ $seance->groupe->filiere->nom }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center me-2" 
                                             style="width: 30px; height: 30px; background: rgba(49, 172, 193, 0.1); border: 1px solid rgba(49, 172, 193, 0.2); color: var(--cmc-cyan); font-weight: bold; font-size: 0.75rem;">
                                            {{ substr($seance->formateur->prenom, 0, 1) }}{{ substr($seance->formateur->nom, 0, 1) }}
                                        </div>
                                        <span class="text-white">Prof. {{ $seance->formateur->nom }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-dark border border-secondary text-light px-3">
                                        <i class="bi bi-door-open me-1 opacity-50"></i> {{ $seance->salle->code }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3">
                                        <i class="bi bi-check-all me-1"></i> Terminée
                                    </span>
                                </td>
                                <td class="pe-4 text-end">
                                    <span class="fw-bold text-white">2.5 H</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted opacity-50">
                                    <i class="bi bi-clock-history fs-1 d-block mb-3"></i>
                                    Aucun historique disponible pour cette sélection.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($seances->hasPages())
                <div class="p-4 border-t border-secondary border-opacity-10">
                    {{ $seances->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>

    <style>
        /* Deux champs date dans une colonne étroite : éviter le débordement (dernier input) */
        #historyFilterForm .historique-filter-period {
            min-width: 0;
        }
        #historyFilterForm .historique-period-inputs {
            min-width: 0;
        }
        #historyFilterForm .historique-period-inputs input[type="date"] {
            flex: 1 1 0;
            min-width: 0;
            width: 0;
            max-width: 100%;
        }

        .pagination {
            margin-bottom: 0;
            gap: 5px;
        }
        .page-link {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            border-radius: 8px !important;
            padding: 0.5rem 1rem;
        }
        .page-item.active .page-link {
            background: var(--cmc-cyan);
            border-color: var(--cmc-cyan);
            color: white;
        }
        .page-item.disabled .page-link {
            background: var(--bg-darker);
            opacity: 0.5;
        }
    </style>
</x-app-layout>
