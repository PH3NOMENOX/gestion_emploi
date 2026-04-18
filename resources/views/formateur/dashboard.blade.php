<x-app-layout>
    <div class="container-fluid py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-5">
            <div>
                <h2 class="m-0 fw-bold display-6">Portail <span style="color: var(--cmc-cyan);">Formateur</span></h2>
                <p class="text-muted small mb-0 mt-2">
                    {{ $formateur->prenom }} {{ $formateur->nom }} · {{ $formateur->specialite }}
                </p>
            </div>
            <a href="{{ route('portail.calendrier') }}" class="btn btn-modern">
                <i class="bi bi-calendar3 me-2"></i>Mon calendrier
            </a>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="glass-filter-bar text-center">
                    <i class="bi bi-calendar-week fs-1 text-cmc mb-3"></i>
                    <h3 class="display-5 fw-bold text-white mb-0">{{ $seancesThisWeek }}</h3>
                    <p class="text-muted text-uppercase small mt-2 fw-semibold">Séances cette semaine</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-filter-bar text-center">
                    <i class="bi bi-door-open fs-1 text-warning mb-3"></i>
                    <h3 class="display-6 fw-bold text-white mb-0 text-truncate">
                        {{ $formateur->preferredSalle?->code ?? '—' }}
                    </h3>
                    <p class="text-muted text-uppercase small mt-2 fw-semibold">Salle préférée</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-filter-bar text-center">
                    <i class="bi bi-mortarboard fs-1 text-info mb-3"></i>
                    <h3 class="display-6 fw-bold text-white mb-0 text-truncate">{{ $formateur->matricule }}</h3>
                    <p class="text-muted text-uppercase small mt-2 fw-semibold">Matricule</p>
                </div>
            </div>
        </div>

        <div class="glass-filter-bar">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <h4 class="text-white fw-bold m-0"><i class="bi bi-clock-history me-2 text-cmc"></i>Prochaines séances</h4>
                <a href="{{ route('portail.seances') }}" class="btn btn-outline-light btn-sm rounded-pill px-3">Tout voir</a>
            </div>
            @if($nextSeances->isEmpty())
                <div class="text-center text-muted py-5">
                    <i class="bi bi-calendar-x display-1 opacity-25"></i>
                    <p class="mt-3 mb-0">Aucune séance à venir.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-darker">
                            <tr>
                                <th class="ps-4 py-2 text-muted small fw-bold">Date</th>
                                <th class="py-2 text-muted small fw-bold">Créneau</th>
                                <th class="py-2 text-muted small fw-bold">Groupe</th>
                                <th class="py-2 text-muted small fw-bold">Salle</th>
                                <th class="pe-4 py-2 text-muted small fw-bold">Filière</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($nextSeances as $seance)
                                <tr class="border-bottom border-secondary border-opacity-10">
                                    <td class="ps-4 text-white fw-semibold">
                                        {{ $seance->date_seance->translatedFormat('D d M') }}
                                    </td>
                                    <td class="text-light small">
                                        {{ \Illuminate\Support\Str::substr($seance->heure_debut, 0, 5) }}
                                        – {{ \Illuminate\Support\Str::substr($seance->heure_fin, 0, 5) }}
                                    </td>
                                    <td>
                                        <span class="badge bg-dark border border-secondary text-light">{{ $seance->groupe->code }}</span>
                                    </td>
                                    <td class="text-light">{{ $seance->salle->code }}</td>
                                    <td class="pe-4 text-muted small">{{ $seance->groupe->filiere->nom }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
