<x-app-layout>
    <div class="container-fluid py-4 h-100">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h2 class="m-0 fw-bold display-6">Tableau de <span style="color: var(--cmc-cyan);">Bord</span></h2>
                <p class="text-muted small mb-0 mt-1">{{ $weekLabel }} · lun.–sam. · 4 créneaux / jour / salle</p>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="glass-filter-bar text-center">
                    <i class="bi bi-people fs-1 text-cmc mb-3"></i>
                    <h3 class="display-5 fw-bold text-white mb-0">{{ $kpiGroupes }}</h3>
                    <p class="text-muted text-uppercase small mt-2 fw-semibold">Groupes</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="glass-filter-bar text-center">
                    <i class="bi bi-person-badge fs-1 text-info mb-3"></i>
                    <h3 class="display-5 fw-bold text-white mb-0">{{ $kpiFormateurs }}</h3>
                    <p class="text-muted text-uppercase small mt-2 fw-semibold">Formateurs</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="glass-filter-bar text-center">
                    <i class="bi bi-door-open fs-1 text-warning mb-3"></i>
                    <h3 class="display-5 fw-bold text-white mb-0">{{ $kpiSalles }}</h3>
                    <p class="text-muted text-uppercase small mt-2 fw-semibold">Salles</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="glass-filter-bar text-center" style="border-left: 4px solid var(--cmc-cyan);">
                    <i class="bi bi-calendar-event fs-1 text-cmc mb-3"></i>
                    <h3 class="display-5 fw-bold text-white mb-0">{{ $kpiSeancesSemaine }}</h3>
                    <p class="text-muted text-uppercase small mt-2 fw-semibold">Séances cette semaine</p>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-lg-4">
                <div class="glass-filter-bar h-100">
                    <h4 class="text-white fw-bold mb-3"><i class="bi bi-door-closed-fill me-2 text-warning"></i>Salles</h4>
                    <p class="text-muted small mb-3">Saturation sur 24 créneaux possibles (6 j. × 4 créneaux).</p>

                    <p class="text-uppercase text-danger small fw-bold mb-2">&gt; 80 % occupée</p>
                    @forelse($sallesSaturees as $row)
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom border-secondary border-opacity-25">
                            <span class="text-white fw-semibold">{{ $row->salle->code }}</span>
                            <span class="badge bg-danger bg-opacity-25 text-danger">{{ $row->pct }} % · {{ $row->seances }} séances</span>
                        </div>
                    @empty
                        <p class="text-muted small mb-4">Aucune salle au-delà de 80 % cette semaine.</p>
                    @endforelse

                    <p class="text-uppercase text-info small fw-bold mb-2 mt-4">&lt; 25 % (sous-utilisée)</p>
                    @forelse($sallesSousUtilisees as $row)
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom border-secondary border-opacity-25">
                            <span class="text-white fw-semibold">{{ $row->salle->code }}</span>
                            <span class="badge bg-secondary bg-opacity-50 text-light">{{ $row->pct }} % · {{ $row->seances }} séances</span>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Aucune salle en dessous de 25 %.</p>
                    @endforelse
                </div>
            </div>

            <div class="col-lg-4">
                <div class="glass-filter-bar h-100">
                    <h4 class="text-white fw-bold mb-3"><i class="bi bi-person-workspace me-2 text-cmc"></i>Formateurs</h4>
                    <p class="text-muted small mb-3">Charge en heures (2,5 h / séance). Trou : ≥ 2 jours sans séance sur la semaine, avec au moins 3 séances au total.</p>

                    <p class="text-uppercase text-danger small fw-bold mb-2">&gt; 20 h équivalent / semaine</p>
                    @forelse($formateursSurcharge as $row)
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom border-secondary border-opacity-25">
                            <span class="text-white">{{ $row->formateur->prenom }} {{ $row->formateur->nom }}</span>
                            <span class="badge bg-danger bg-opacity-25 text-danger">{{ $row->heures }} h · {{ $row->seances }} séances</span>
                        </div>
                    @empty
                        <p class="text-muted small mb-4">Aucun formateur au-delà de 20 h cette semaine.</p>
                    @endforelse

                    <p class="text-uppercase text-warning small fw-bold mb-2 mt-4">Trous importants</p>
                    @forelse($formateursTrous as $row)
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom border-secondary border-opacity-25">
                            <span class="text-white">{{ $row->formateur->prenom }} {{ $row->formateur->nom }}</span>
                            <span class="badge bg-warning bg-opacity-25 text-warning">{{ $row->jours_vides }} j. vides · {{ $row->seances }} séances</span>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Aucun profil correspondant aux critères de « trous ».</p>
                    @endforelse
                </div>
            </div>

            <div class="col-lg-4">
                <div class="glass-filter-bar h-100">
                    <h4 class="text-white fw-bold mb-3"><i class="bi bi-people-fill me-2 text-info"></i>Groupes (règle 4 séances / jour)</h4>
                    <p class="text-muted small mb-3">Alerte si aucune séance un jour ouvré, ou moins de 4 séances sur un jour.</p>

                    @if(count($groupeAlertes) === 0)
                        <div class="alert alert-dark border-secondary text-light mb-0">
                            <strong>Aucune alerte.</strong> Pas de jour sans séance pour un groupe, ni de jour avec moins de 4 séances planifiées.
                        </div>
                    @else
                        <div class="table-responsive" style="max-height: 22rem; overflow-y: auto;">
                            <table class="table table-sm table-borderless align-middle mb-0">
                                <thead class="text-muted small text-uppercase">
                                    <tr>
                                        <th class="ps-0">Groupe</th>
                                        <th>Jour</th>
                                        <th class="text-end pe-0">Détail</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($groupeAlertes as $a)
                                        <tr class="border-bottom border-secondary border-opacity-25">
                                            <td class="ps-0 text-white fw-semibold small">{{ $a->groupe->code }}</td>
                                            <td class="text-light small">{{ $a->label }}</td>
                                            <td class="text-end pe-0 small">
                                                @if($a->type === 'sans_seance')
                                                    <span class="badge bg-danger bg-opacity-25 text-danger">Aucune séance</span>
                                                @else
                                                    <span class="badge bg-warning bg-opacity-25 text-warning">{{ $a->count }} / 4</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="glass-filter-bar">
                    <h4 class="text-white fw-bold mb-2"><i class="bi bi-info-circle me-2 text-cmc"></i>Lecture des indicateurs</h4>
                    <ul class="text-muted small mb-0 ps-3">
                        <li>Salles : le plafond théorique est de 4 créneaux × 6 jours = <strong>24 séances</strong> distinctes par salle et par semaine.</li>
                        <li>Formateurs : la surcharge utilise le même équivalent <strong>2,5 h par séance</strong>.</li>
                        <li>Groupes : les alertes « sous plafond » concernent uniquement les jours où il y a déjà au moins une séance mais moins de quatre.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
