<x-guest-layout :narrow="false" :show-brand="false">
    <style>
        .public-planning-page .calendar-grid {
            display: grid;
            grid-template-columns: 80px repeat(6, 1fr);
            gap: 0.5rem;
            margin-top: 1.5rem;
        }
        .public-planning-page .grid-header {
            text-align: center;
            padding: 0.5rem;
            background: var(--bg-card);
            border-radius: 12px;
            font-weight: 700;
            letter-spacing: 0.5px;
            border: 1px solid var(--border-color);
            text-transform: uppercase;
            font-size: 0.75rem;
            color: var(--text-muted);
        }
        .public-planning-page .time-slot {
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--bg-island);
            border-radius: 12px;
            color: var(--cmc-cyan);
            font-weight: 600;
            font-size: 0.75rem;
            border: 1px solid var(--border-color);
            text-align: center;
            white-space: pre-line;
        }
        .public-planning-page .calendar-cell {
            background: var(--input-bg);
            border-radius: 12px;
            min-height: 110px;
            border: 1px solid var(--border-color);
            position: relative;
            padding: 0.25rem;
        }
        .public-planning-page .session-card {
            background: var(--bg-card);
            border-radius: 10px;
            padding: 0.6rem;
            position: relative;
            overflow: hidden;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid var(--border-color);
            border-left: 4px solid var(--cmc-cyan);
            margin-bottom: 0.5rem;
        }
        .public-planning-page .session-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px var(--cmc-cyan-glow);
            border-color: var(--cmc-cyan);
        }
    </style>

    <div class="public-planning-page advanced-calendar-wrapper w-100">
        <nav class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 pb-3 border-bottom border-secondary border-opacity-25">
            <div>
                <a href="{{ route('home') }}" class="text-muted small text-decoration-none"><i class="bi bi-arrow-left me-1"></i> Accueil</a>
                <h1 class="h4 fw-bold text-white mt-2 mb-0">Emploi du <span class="text-cmc">temps</span> <span class="text-muted fw-normal fs-6">· consultation stagiaires</span></h1>
            </div>
            <a href="{{ route('login') }}" class="btn btn-modern btn-sm rounded-pill px-3">
                <i class="bi bi-box-arrow-in-right me-1"></i> Connexion
            </a>
        </nav>

        @if ($errors->any())
            <div class="alert alert-danger border-0 rounded-4 mb-4" style="background: rgba(220, 38, 38, 0.12); color: #fecaca;">
                <ul class="mb-0 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="glass-filter-bar mb-4" :style="(filiereOpen || groupeOpen) ? 'z-index: 1000' : 'z-index: 10'" x-data="{
            filiereId: '{{ $filiereId }}',
            groupeId: '{{ $groupeId }}',
            filiereOpen: false,
            groupeOpen: false,
            filieres: {{ $filieres->map(fn($f) => ['id' => $f->id, 'nom' => $f->nom])->toJson() }},
            allGroupes: {{ $groupes->map(fn($g) => ['id' => $g->id, 'code' => $g->code, 'filiere_id' => $g->filiere_id])->toJson() }},
            get selectedFiliereLabel() {
                const f = this.filieres.find(x => String(x.id) === String(this.filiereId));
                return f ? f.nom : 'Toutes les filières';
            },
            get selectedGroupeLabel() {
                const g = this.allGroupes.find(x => String(x.id) === String(this.groupeId));
                return g ? g.code : '— Choisir un groupe —';
            },
            get filteredGroupes() {
                if (!this.filiereId) return this.allGroupes;
                return this.allGroupes.filter(g => String(g.filiere_id) === String(this.filiereId));
            },
            selectFiliere(id) {
                this.filiereId = id;
                this.filiereOpen = false;
                // Si on change de filière, on vérifie si le groupe actuel est toujours valide
                const g = this.allGroupes.find(x => String(x.id) === String(this.groupeId));
                if (g && id && String(g.filiere_id) !== String(id)) {
                    this.groupeId = '';
                }
            },
            selectGroupe(id) {
                this.groupeId = id;
                this.groupeOpen = false;
            }
        }">
            <form action="{{ route('public.emploi') }}" method="GET" class="row g-3 align-items-end">
                <input type="hidden" name="week" value="{{ $requestedDate }}">
                <input type="hidden" name="filiere_id" :value="filiereId">
                <input type="hidden" name="groupe_id" :value="groupeId">

                <div class="col-12 col-md-4">
                    <label class="form-label text-muted small text-uppercase fw-bold">Filière</label>
                    <div class="custom-select-container" @click.outside="filiereOpen = false" :style="filiereOpen ? 'z-index: 1000' : 'z-index: 1'">
                        <button type="button" class="custom-select-trigger" @click="filiereOpen = !filiereOpen">
                            <span x-text="selectedFiliereLabel"></span>
                            <i class="bi bi-chevron-down opacity-50"></i>
                        </button>
                        <div class="glass-dropdown" x-show="filiereOpen" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100" style="display: none;">
                            <div class="dropdown-item-custom" :class="!filiereId ? 'selected' : ''" @click="selectFiliere('')">
                                Toutes les filières
                                <i class="bi bi-check2" x-show="!filiereId"></i>
                            </div>
                            <template x-for="f in filieres" :key="f.id">
                                <div class="dropdown-item-custom" :class="String(filiereId) === String(f.id) ? 'selected' : ''" @click="selectFiliere(f.id)">
                                    <span x-text="f.nom"></span>
                                    <i class="bi bi-check2" x-show="String(filiereId) === String(f.id)"></i>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label text-muted small text-uppercase fw-bold">Groupe</label>
                    <div class="custom-select-container" @click.outside="groupeOpen = false" :style="groupeOpen ? 'z-index: 1000' : 'z-index: 1'">
                        <button type="button" class="custom-select-trigger" @click="groupeOpen = !groupeOpen">
                            <span x-text="selectedGroupeLabel"></span>
                            <i class="bi bi-chevron-down opacity-50"></i>
                        </button>
                        <div class="glass-dropdown" x-show="groupeOpen" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100" style="display: none;">
                            <div class="dropdown-item-custom" :class="!groupeId ? 'selected' : ''" @click="selectGroupe('')">
                                — Choisir un groupe —
                                <i class="bi bi-check2" x-show="!groupeId"></i>
                            </div>
                            <template x-for="g in filteredGroupes" :key="g.id">
                                <div class="dropdown-item-custom" :class="String(groupeId) === String(g.id) ? 'selected' : ''" @click="selectGroupe(g.id)">
                                    <span x-text="g.code"></span>
                                    <i class="bi bi-check2" x-show="String(groupeId) === String(g.id)"></i>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4 d-grid d-md-flex gap-2">
                    <button type="submit" class="btn btn-modern flex-grow-1 rounded-4 fw-bold py-2">
                        <i class="bi bi-search me-2"></i>Afficher
                    </button>
                    <a href="{{ route('public.emploi') }}" class="btn btn-outline-secondary rounded-4 fw-semibold py-2" title="Effacer les filtres">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>

            @if ($selectedGroupe)
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mt-4 pt-3 border-top border-secondary border-opacity-25">
                    <div class="text-white fw-semibold">
                        <i class="bi bi-people-fill text-cmc me-2"></i>{{ $selectedGroupe->code }}
                        <span class="text-muted small fw-normal ms-2">{{ $selectedGroupe->filiere->nom }}</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('public.emploi', array_merge(request()->query(), ['week' => $prevWeek])) }}" class="btn btn-outline-secondary rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                        <div class="fw-bold px-3 py-2 rounded-pill small" style="background: var(--bg-darker); border: 1px solid var(--border-color); color: var(--text-primary);">
                            {{ $currentWeekLabel }}
                        </div>
                        <a href="{{ route('public.emploi', array_merge(request()->query(), ['week' => $nextWeek])) }}" class="btn btn-outline-secondary rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                </div>
            @endif
        </div>

        @if (! $selectedGroupe)
            <div class="glass-filter-bar text-center py-5 px-3">
                <i class="bi bi-calendar2-x display-4 text-muted opacity-50 d-block mb-3"></i>
                <p class="text-white fw-semibold mb-1">Aucun groupe sélectionné</p>
                <p class="text-muted small mb-0">Choisissez une <strong class="text-light">filière</strong> (optionnel), un <strong class="text-light">groupe</strong>, puis cliquez sur <strong class="text-light">Afficher</strong>.</p>
            </div>
        @else
            <div class="calendar-grid">
                <div class="grid-header d-flex align-items-center justify-content-center" style="background: transparent; border: none;">
                    <i class="bi bi-clock-history fs-3 text-cmc"></i>
                </div>
                @foreach ($jours as $dateKey => $label)
                    <div class="grid-header">{{ $label }}</div>
                @endforeach

                @foreach ($creneaux as $debut => $cLabel)
                    <div class="time-slot shadow-sm">{{ str_replace(' - ', "\n", $cLabel) }}</div>
                    @foreach ($jours as $dateKey => $label)
                        <div class="calendar-cell">
                            @if (count($timetable[$dateKey][$debut]) > 0)
                                @foreach ($timetable[$dateKey][$debut] as $seance)
                                    <div
                                        class="session-card"
                                        role="button"
                                        tabindex="0"
                                        onclick="openPublicSessionDetails(
                                            {{ \Illuminate\Support\Js::from($seance->groupe->code) }},
                                            {{ \Illuminate\Support\Js::from(trim($seance->formateur->prenom.' '.$seance->formateur->nom)) }},
                                            {{ \Illuminate\Support\Js::from($seance->salle->code) }},
                                            {{ \Illuminate\Support\Js::from($label) }},
                                            {{ \Illuminate\Support\Js::from($cLabel) }}
                                        )"
                                    >
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <span class="badge rounded-pill" style="background-color: rgba(49, 172, 193, 0.2); color: #31acc1; font-size: 0.75rem; border: 1px solid rgba(49, 172, 193, 0.3);">
                                                {{ $seance->groupe->code }}
                                            </span>
                                            <span class="badge bg-dark border border-secondary text-light" style="font-size: 0.7rem;">
                                                <i class="bi bi-door-open me-1"></i>{{ $seance->salle->code }}
                                            </span>
                                        </div>
                                        <div class="d-flex align-items-center text-light" style="font-size: 0.75rem;">
                                            <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 24px; height: 24px; background: linear-gradient(45deg, #31acc1, #207583); font-weight: bold; font-size: 0.65rem;">
                                                {{ substr($seance->formateur->prenom, 0, 1) }}{{ substr($seance->formateur->nom, 0, 1) }}
                                            </div>
                                            <span class="text-truncate">Pr. {{ $seance->formateur->nom }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    @endforeach
                @endforeach
            </div>
        @endif
    </div>

    @push('modals')
    <div class="modal fade" id="publicSessionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content glass-filter-bar p-0" style="border-radius: 20px;">
                <div class="modal-header border-0 pb-0 pt-3">
                    <h5 class="modal-title fw-bold text-white">Détail de la <span class="text-cmc">séance</span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body pt-3">
                    <div class="p-3 rounded-4 mb-3" style="background: var(--bg-darker); border-left: 4px solid var(--cmc-cyan);">
                        <div class="row g-3">
                            <div class="col-6">
                                <p class="text-muted small mb-1 text-uppercase">Groupe</p>
                                <p class="fs-6 fw-bold text-white m-0" id="pubModalGroupe"></p>
                            </div>
                            <div class="col-6">
                                <p class="text-muted small mb-1 text-uppercase">Salle</p>
                                <p class="fs-6 fw-bold text-white m-0" id="pubModalSalle"></p>
                            </div>
                            <div class="col-12">
                                <p class="text-muted small mb-1 text-uppercase">Formateur</p>
                                <p class="fw-bold text-white m-0" id="pubModalFormateur"></p>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center p-3 rounded-4" style="background: var(--cmc-cyan-glow); border: 1px solid var(--cmc-cyan);">
                        <i class="bi bi-calendar-event fs-4 me-3 text-cmc"></i>
                        <div>
                            <p class="m-0 fw-bold text-white" id="pubModalJour"></p>
                            <p class="m-0 small text-cmc" id="pubModalHeure"></p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>
    @endpush

    <script>
        function openPublicSessionDetails(groupe, formateur, salle, jour, heure) {
            document.getElementById('pubModalGroupe').textContent = groupe;
            document.getElementById('pubModalFormateur').textContent = formateur;
            document.getElementById('pubModalSalle').textContent = salle;
            document.getElementById('pubModalJour').textContent = jour;
            document.getElementById('pubModalHeure').textContent = heure;
            new bootstrap.Modal(document.getElementById('publicSessionModal')).show();
        }
    </script>
</x-guest-layout>
