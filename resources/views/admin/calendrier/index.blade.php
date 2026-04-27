<x-app-layout>
    <style>
        /* CSS Moderne & Glassmorphism Reactif */
        .advanced-calendar-wrapper {
            font-family: 'Inter', system-ui, sans-serif;
            color: var(--text-primary);
        }

        /* Modern CSS Grid Calendar */
        .calendar-grid {
            display: grid;
            grid-template-columns: 80px repeat(6, 1fr);
            gap: 0.5rem;
            margin-top: 1.5rem;
        }

        .grid-header {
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

        .time-slot {
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--bg-island);
            border-radius: 12px;
            font-family: 'JetBrains Mono', monospace;
            color: var(--cmc-cyan);
            font-weight: 600;
            font-size: 0.75rem;
            border: 1px solid var(--border-color);
            text-align: center;
            white-space: pre-line;
        }

        .day-column {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .calendar-cell {
            background: var(--input-bg);
            border-radius: 12px;
            min-height: 110px;
            border: 1px dashed var(--border-color);
            position: relative;
            padding: 0.25rem;
            transition: background 0.3s;
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
        }

        .calendar-cell.drag-over {
            background: var(--cmc-cyan-glow);
            border: 1px dashed var(--cmc-cyan);
        }

        /* Hover Hint for Empty Cells */
        .calendar-cell:empty::after {
            content: '+ Planifier';
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            color: var(--cmc-cyan);
            font-weight: bold;
            font-size: 0.8rem;
            opacity: 0;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            pointer-events: none;
        }

        .calendar-cell:empty:hover {
            background: var(--cmc-cyan-glow);
            border: 1px dashed var(--cmc-cyan);
            cursor: copy;
        }

        .calendar-cell:empty:hover::after {
            opacity: 0.7;
            transform: translate(-50%, -50%) scale(1.1);
        }

        /* Silhouette effect for cells with session-cards (only show when no card exists) */
        /* Note: :empty depends on whitespace, so ensure no whitespace in Blade if using :empty */
        .calendar-cell:not(:has(.session-card)):hover {
             background: var(--cmc-cyan-glow);
             border-style: solid;
             border-color: var(--cmc-cyan);
        }
        
        .calendar-cell:not(:has(.session-card))::after {
            content: '+';
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            color: var(--cmc-cyan);
            font-size: 2rem;
            font-weight: 300;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .calendar-cell:not(:has(.session-card)):hover::after {
            opacity: 0.4;
        }


        /* Advanced Session Card */
        .session-card {
            background: var(--bg-card);
            border-radius: 10px;
            padding: 0.6rem;
            position: relative;
            overflow: hidden;
            cursor: pointer;
            user-select: none;
            -webkit-user-select: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid var(--border-color);
            border-left: 4px solid var(--cmc-cyan);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            animation: slideUpFade 0.6s ease-out forwards;
            opacity: 0;
            transform: translateY(20px);
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .session-card::before {
            content: '';
            position: absolute;
            top: 0; left: -100%; width: 50%; height: 100%;
            background: linear-gradient(to right, transparent, rgba(255,255,255,0.05), transparent);
            transform: skewX(-20deg);
            transition: all 0.5s ease;
            pointer-events: none;
        }

        .session-card-drag-hint {
            flex: 0 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            align-self: stretch;
            margin: -0.15rem 0.35rem -0.15rem -0.35rem;
            padding: 0 0.2rem;
            border-radius: 6px;
            color: rgba(49, 172, 193, 0.85);
            cursor: grab;
            line-height: 1;
        }
        .session-card-drag-hint:hover {
            background: rgba(49, 172, 193, 0.12);
            color: var(--cmc-cyan);
        }
        .session-card-drag-hint:active {
            cursor: grabbing;
        }
        .session-card-row-top {
            display: flex;
            align-items: flex-start;
            gap: 0.25rem;
            margin-bottom: 0.35rem;
        }
        .session-card-row-top .session-card-top-badges {
            flex: 1;
            min-width: 0;
        }

        .session-card:active {
            cursor: pointer;
        }

        .session-card:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 15px 30px var(--cmc-cyan-glow);
            border-color: var(--cmc-cyan);
            z-index: 10;
        }

        .session-card:hover::before {
            left: 200%;
        }

        /* Animations */
        @keyframes slideUpFade {
            to { opacity: 1; transform: translateY(0); }
        }

        /* Staggered animation delays for cards */
        .session-card:nth-child(1) { animation-delay: 0.1s; }
        .session-card:nth-child(2) { animation-delay: 0.2s; }
        .session-card:nth-child(3) { animation-delay: 0.3s; }

        /* Custom Scrollbar for JS Modal */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: var(--bg-dark); }
        ::-webkit-scrollbar-thumb { background: var(--cmc-cyan); border-radius: 4px; }
    </style>

    <div class="advanced-calendar-wrapper w-100">
        @php
            $calIndexRoute = auth()->user()->role === 'formateur' ? 'portail.calendrier' : 'calendrier.index';
            $calExportRoute = auth()->user()->role === 'formateur' ? 'portail.calendrier.export' : 'calendrier.export';
            // Toujours passer la même semaine que la grille ($requestedDate) : request()->query() peut omettre ?week= si absent de l’URL.
            $pdfExportQuery = array_filter([
                'week' => $requestedDate,
                'filiere_id' => request('filiere_id'),
                'groupe_id' => request('groupe_id'),
                'formateur_id' => request('formateur_id'),
                'salle_id' => request('salle_id'),
            ], fn ($v) => $v !== null && $v !== '');
        @endphp

        <!-- En-tête et Filtres -->
        <div class="glass-filter-bar mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="m-0 fw-bold h3">Emploi du <span style="color: #31acc1;">Temps</span></h2>
                
                <!-- Week Navigation -->
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route($calIndexRoute, array_merge(request()->query(), ['week' => $prevWeek])) }}" class="btn btn-outline-secondary rounded-circle" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                    <div class="fw-bold fs-5 px-4 py-2 rounded-pill shadow-sm" style="background: var(--bg-darker); color: var(--text-primary); border: 1px solid var(--border-color);">
                        {{ $currentWeekLabel }}
                    </div>
                    <a href="{{ route($calIndexRoute, array_merge(request()->query(), ['week' => $nextWeek])) }}" class="btn btn-outline-secondary rounded-circle" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </div>

                <div class="spinner-border text-info d-none" id="loadingSpinner" role="status">
                    <span class="visually-hidden">Chargement...</span>
                </div>
            </div>
            
            <form action="{{ route($calIndexRoute) }}" method="GET" id="filterForm" class="row g-4 align-items-end">
                <input type="hidden" name="week" value="{{ $requestedDate }}">
                <div class="@if(auth()->user()->role === 'formateur') col-md-4 @else col-md-3 @endif">
                    <label class="form-label text-muted small text-uppercase fw-bold"><i class="bi bi-diagram-3 me-2"></i>Filière</label>
                    <x-modern-select 
                        name="filiere_id" 
                        id="filiereSelect"
                        :options="$filieres->map(fn($f) => ['id' => $f->id, 'nom' => $f->nom])"
                        :selected="request('filiere_id')"
                        placeholder="Toutes les filières"
                    />
                </div>
                
                <div class="@if(auth()->user()->role === 'formateur') col-md-4 @else col-md-3 @endif">
                    <label class="form-label text-muted small text-uppercase fw-bold"><i class="bi bi-people me-2"></i>Groupe</label>
                    <x-modern-select 
                        name="groupe_id" 
                        id="groupeSelect"
                        :options="$groupes->filter(fn($g) => !request('filiere_id') || $g->filiere_id == request('filiere_id'))->map(fn($g) => ['id' => $g->id, 'label' => $g->code])"
                        :selected="request('groupe_id')"
                        placeholder="Tous les groupes"
                    />
                </div>

                @unless(auth()->user()->role === 'formateur')
                <div class="col-md-3">
                    <label class="form-label text-muted small text-uppercase fw-bold"><i class="bi bi-person-badge me-2"></i>Formateur</label>
                    <x-modern-select 
                        name="formateur_id" 
                        id="formateurSelect"
                        :options="$formateurs->map(fn($f) => ['id' => $f->id, 'label' => $f->nom . ' ' . $f->prenom])"
                        :selected="request('formateur_id')"
                        placeholder="Tous les formateurs"
                    />
                </div>
                @endunless

                <div class="@if(auth()->user()->role === 'formateur') col-md-4 @else col-md-3 @endif d-flex justify-content-end gap-2">
                    <a href="{{ route($calIndexRoute) }}" class="btn btn-outline-secondary @if(auth()->user()->role === 'formateur') w-50 @else w-25 @endif rounded-4 fw-bold" title="Réinitialiser" style="padding: 0.75rem;">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                    @if(auth()->user()->role === 'admin')
                    <button type="button" onclick="confirmDuplication()" class="btn btn-modern w-50 rounded-4 fw-bold" style="padding: 0.75rem; background: linear-gradient(135deg, #3498db, #2980b9); border: none;">
                        <i class="bi bi-layers-half me-2"></i>Dupliquer
                    </button>
                    @endif
                    <a href="{{ route($calExportRoute, $pdfExportQuery) }}" target="_blank" class="btn btn-modern {{ auth()->user()->role === 'admin' ? 'w-25' : 'w-75' }} rounded-4 fw-bold" style="padding: 0.75rem; background: linear-gradient(135deg, #e74c3c, #c0392b); border: none;">
                        <i class="bi bi-file-earmark-pdf"></i>
                    </a>
                </div>
            </form>
        </div>

        @if(auth()->user()->role === 'admin')
        @php
            $anneeLabels = [
                '1ere annee' => '1ʳᵉ année',
                '2eme annee' => '2ᵉ année',
            ];
        @endphp
        <details class="export-section-collapse">
            <summary class="export-section-toggle">
                <div class="d-flex align-items-center gap-3">
                    <div class="export-toggle-icon">
                        <i class="bi bi-file-earmark-pdf"></i>
                    </div>
                    <div class="min-w-0">
                        <h4 class="m-0 fw-bold text-white fs-6">Options d'Exportation PDF</h4>
                        <p class="m-0 text-muted small text-truncate">Regrouper par filière & niveau pour impression</p>
                    </div>
                </div>
                <div class="export-toggle-chevron">
                    <i class="bi bi-chevron-down"></i>
                </div>
            </summary>

            <div class="export-multi-pdf-card mt-0">
                <form action="{{ route('calendrier.export-multiple') }}" method="POST" target="_blank" id="exportMultiPdfForm" class="export-multi-pdf-card__form position-relative" style="z-index: 1;">
                    @csrf
                    <input type="hidden" name="week" value="{{ $requestedDate }}">
                    <div class="row export-multi-pdf-card__main-row g-3 g-lg-4 align-items-stretch">
                        <div class="col-12 export-multi-pdf-card__col-list">
                            <div class="export-multi-pdf-card__toolbar">
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill export-multi-pdf-card__toolbar-btn" data-export-bulk="all">
                                    <i class="bi bi-check2-square me-1"></i>Tout sélectionner
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill export-multi-pdf-card__toolbar-btn" data-export-bulk="none">
                                    <i class="bi bi-square me-1"></i>Tout désélectionner
                                </button>
                            </div>

                            <div class="export-multi-pdf-card__list-scroll">
                                @php $exportPdfFirstFiliereOpen = true; @endphp
                                @foreach($filieres->sortBy('nom') as $filiere)
                                    @php
                                        $grsFiliere = $groupes->where('filiere_id', $filiere->id)->sortBy('code');
                                    @endphp
                                    @if($grsFiliere->isEmpty())
                                        @continue
                                    @endif
                                    <details class="export-multi-pdf-card__details" @if($exportPdfFirstFiliereOpen) open @endif>
                                        @php $exportPdfFirstFiliereOpen = false; @endphp
                                        <summary class="export-multi-pdf-card__summary">
                                            <i class="bi bi-diagram-3 text-cmc"></i>
                                            <span class="fw-bold text-white">{{ $filiere->nom }}</span>
                                            <span class="text-muted small">· {{ $grsFiliere->count() }} groupe(s)</span>
                                            <span class="export-multi-pdf-card__summary-chevron"><i class="bi bi-chevron-down"></i></span>
                                        </summary>
                                        <div class="export-multi-pdf-card__details-body">
                                            <div class="export-multi-pdf-card__filiere-bulk pt-0">
                                                <button type="button" class="btn-export-bulk" data-export-bulk="filiere" data-filiere-id="{{ $filiere->id }}" title="Cocher tous les groupes de cette filière">
                                                    <i class="bi bi-ui-checks-grid me-1"></i>Toute la filière
                                                </button>
                                                @if($grsFiliere->where('annee', '1ere annee')->isNotEmpty())
                                                    <button type="button" class="btn-export-bulk btn-export-bulk--ghost" data-export-bulk="filiere-annee" data-filiere-id="{{ $filiere->id }}" data-annee="1ere annee">
                                                        1ʳᵉ année seulement
                                                    </button>
                                                @endif
                                                @if($grsFiliere->where('annee', '2eme annee')->isNotEmpty())
                                                    <button type="button" class="btn-export-bulk btn-export-bulk--ghost" data-export-bulk="filiere-annee" data-filiere-id="{{ $filiere->id }}" data-annee="2eme annee">
                                                        2ᵉ année seulement
                                                    </button>
                                                @endif
                                            </div>

                                            @foreach($anneeLabels as $anneeKey => $anneeTitre)
                                                @php $yearGroups = $grsFiliere->where('annee', $anneeKey); @endphp
                                                @if($yearGroups->isEmpty())
                                                    @continue
                                                @endif
                                                <div class="export-multi-pdf-card__year">
                                                    <div class="export-multi-pdf-card__year-head">
                                                        @if($anneeKey === '1ere annee')
                                                            <i class="bi bi-mortarboard text-cmc"></i>
                                                        @else
                                                            <i class="bi bi-mortarboard-fill text-cmc"></i>
                                                        @endif
                                                        <span class="text-white fw-semibold">{{ $anneeTitre }}</span>
                                                        <button type="button" class="btn-export-bulk" data-export-bulk="filiere-annee" data-filiere-id="{{ $filiere->id }}" data-annee="{{ $anneeKey }}" title="Cocher uniquement ce niveau">
                                                            Cocher {{ $anneeTitre }}
                                                        </button>
                                                    </div>
                                                    @foreach($yearGroups as $groupe)
                                                        <label class="export-multi-pdf-card__row text-light small mb-0">
                                                            <input
                                                                type="checkbox"
                                                                name="groupe_ids[]"
                                                                value="{{ $groupe->id }}"
                                                                class="groupe-export-cb form-check-input flex-shrink-0 mt-0"
                                                                data-filiere-id="{{ $filiere->id }}"
                                                                data-annee="{{ $groupe->annee }}"
                                                            >
                                                            <span class="min-w-0">
                                                                <span class="text-white fw-semibold">{{ $groupe->code }}</span>
                                                                <span class="text-muted ms-1">({{ $anneeTitre }})</span>
                                                            </span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            @endforeach
                                        </div>
                                    </details>
                                @endforeach
                            </div>
                        </div>
                        <aside class="col-12 export-multi-pdf-card__col-aside d-flex flex-row flex-wrap align-items-center justify-content-between gap-3 mt-3">
                            <div class="export-multi-pdf-card__aside-hint text-muted small">
                                <i class="bi bi-info-circle me-1"></i>Cochez les groupes ci-dessus, puis exportez la sélection.
                            </div>
                            <button type="submit" class="btn export-multi-pdf-card__submit px-5 py-2.5 rounded-4 d-flex align-items-center justify-content-center gap-2 text-white">
                                <i class="bi bi-file-earmark-pdf-fill export-multi-pdf-card__submit-icon"></i>
                                <span class="export-multi-pdf-card__submit-label">Exporter la sélection PDF</span>
                            </button>
                        </aside>
                    </div>
                </form>
            </div>
        </details>


            <script>
                (function () {
                    var form = document.getElementById('exportMultiPdfForm');
                    if (!form) return;
                    form.addEventListener('click', function (e) {
                        var btn = e.target.closest('[data-export-bulk]');
                        if (!btn || btn.type === 'submit') return;
                        var action = btn.getAttribute('data-export-bulk');
                        var boxes = form.querySelectorAll('.groupe-export-cb');
                        if (action === 'all') {
                            boxes.forEach(function (c) { c.checked = true; });
                            return;
                        }
                        if (action === 'none') {
                            boxes.forEach(function (c) { c.checked = false; });
                            return;
                        }
                        if (action === 'filiere') {
                            var fid = btn.getAttribute('data-filiere-id');
                            form.querySelectorAll('.groupe-export-cb[data-filiere-id="' + fid + '"]').forEach(function (c) { c.checked = true; });
                            return;
                        }
                        if (action === 'filiere-annee') {
                            var fid2 = btn.getAttribute('data-filiere-id');
                            var an = btn.getAttribute('data-annee');
                            form.querySelectorAll('.groupe-export-cb[data-filiere-id="' + fid2 + '"][data-annee="' + an + '"]').forEach(function (c) { c.checked = true; });
                        }
                    });
                })();
            </script>
        @endif

        @if($errors->any())
            <div class="alert alert-danger shadow-sm border-0 bg-danger bg-opacity-10 text-danger rounded-4 mb-4">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li><i class="bi bi-exclamation-triangle-fill me-2"></i>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success shadow-sm border-0 bg-success bg-opacity-10 text-success rounded-4 mb-4">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            </div>
        @endif

        <!-- Grille Calendrier CSS Grid -->
        <div class="calendar-grid">
            <!-- Coin vide supérieur gauche -->
            <div class="grid-header d-flex align-items-center justify-content-center" style="background: transparent; border: none;">
                <i class="bi bi-clock-history fs-3" style="color: #31acc1;"></i>
            </div>
            
            <!-- Jours -->
            @foreach($jours as $dateKey => $label)
                <div class="grid-header">
                    {{ $label }}
                </div>
            @endforeach

            <!-- Lignes de créneaux -->
            @foreach($creneaux as $debut => $cLabel)
                <!-- Colonne Heure -->
                <div class="time-slot shadow-sm">
                    {{ str_replace(' - ', "\n", $cLabel) }}
                </div>

                <!-- Cellules des jours -->
                @foreach($jours as $dateKey => $label)
                    <div class="calendar-cell" 
                         data-date="{{ $dateKey }}" 
                         data-heure="{{ $debut }}"
                         @if(auth()->user()->role === 'admin')
                         ondragenter="allowDrop(event)"
                         ondragover="allowDrop(event)" 
                         ondragleave="dragLeaveCell(event)"
                         ondrop="drop(event)"
                         onclick="quickAddSeance('{{ $dateKey }}', '{{ $debut }}')"
                         @endif
                         >
                        @if(count($timetable[$dateKey][$debut]) > 0)
                            @foreach($timetable[$dateKey][$debut] as $seance)
                                @php
                                    $sessionPayload = [
                                        'id' => $seance->id,
                                        'groupe_code' => $seance->groupe->code,
                                        'formateur_label' => trim($seance->formateur->prenom.' '.$seance->formateur->nom),
                                        'formateur_nom' => $seance->formateur->nom,
                                        'formateur_initials' => mb_substr($seance->formateur->prenom, 0, 1).mb_substr($seance->formateur->nom, 0, 1),
                                        'salle_code' => $seance->salle->code,
                                        'date_seance' => $seance->date_seance->format('Y-m-d'),
                                        'heure_debut' => \App\Models\Seance::canonicalSlotHeureDebut($seance->heure_debut),
                                        'jour_label' => $label,
                                        'creneau_label' => $cLabel,
                                    ];
                                @endphp
                                <div class="session-card"
                                     draggable="false"
                                     id="seance-{{ $seance->id }}"
                                     data-seance-id="{{ $seance->id }}"
                                     data-session="{{ e(json_encode($sessionPayload, JSON_UNESCAPED_UNICODE)) }}">
                                    <div class="session-card-row-top">
                                        @if(auth()->user()->role === 'admin')
                                        <span class="session-card-drag-hint"
                                              draggable="true"
                                              ondragstart="drag(event, this.closest('.session-card'))"
                                              ondragend="dragEnd(event, this.closest('.session-card'))"
                                              title="Glisser pour déplacer la séance"
                                              role="button"
                                              tabindex="0">
                                            <i class="bi bi-grip-vertical fs-5"></i>
                                        </span>
                                        @endif
                                        <div class="session-card-top-badges d-flex justify-content-between align-items-start">
                                        <span class="badge rounded-pill" style="background-color: rgba(49, 172, 193, 0.2); color: #31acc1; font-size: 0.75rem; border: 1px solid rgba(49, 172, 193, 0.3);">
                                            {{ $seance->groupe->code }}
                                        </span>
                                        <span class="badge bg-dark border border-secondary text-light" style="font-size: 0.7rem;">
                                            <i class="bi bi-door-open me-1"></i>{{ $seance->salle->code }}
                                        </span>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex align-items-center text-light" style="font-size: 0.75rem;">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 24px; height: 24px; background: linear-gradient(45deg, #31acc1, #207583); font-weight: bold; font-size: 0.65rem;">
                                            {{ mb_substr($seance->formateur->prenom, 0, 1) }}{{ mb_substr($seance->formateur->nom, 0, 1) }}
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
    </div>

    <!-- Modal JS Avancé pour les détails (Glassmorphism) -->
    <div class="modal fade" id="sessionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content glass-filter-bar p-0" style="border-radius: 24px;">
                <div class="modal-header border-0 pb-0 pt-3">
                    <h5 class="modal-title fw-bold fs-4 text-white">Détails de la <span style="color: var(--cmc-cyan);">Séance</span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-4">
                    <div class="p-4 rounded-4 mb-3" style="background: var(--bg-darker); border-left: 4px solid var(--cmc-cyan);">
                        <div class="row g-3">
                            <div class="col-6">
                                <p class="text-muted small mb-1 text-uppercase">Groupe</p>
                                <p class="fs-5 fw-bold text-white m-0" id="modalGroupe"></p>
                            </div>
                            <div class="col-6">
                                <p class="text-muted small mb-1 text-uppercase">Salle</p>
                                <p class="fs-5 fw-bold text-white m-0" id="modalSalle"></p>
                            </div>
                            <div class="col-12 mt-4">
                                <p class="text-muted small mb-1 text-uppercase">Formateur</p>
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-person-badge fs-3 me-3" style="color: var(--cmc-cyan);"></i>
                                    <p class="fs-5 fw-bold text-white m-0" id="modalFormateur"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-center justify-content-between p-3 rounded-4" style="background: var(--cmc-cyan-glow); border: 1px solid var(--cmc-cyan);">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-calendar-event fs-4 me-3" style="color: var(--cmc-cyan);"></i>
                            <div>
                                <p class="m-0 fw-bold text-white" id="modalJour"></p>
                                <p class="m-0 small" style="color: var(--cmc-cyan);" id="modalHeure"></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Fermer</button>
                    @if(auth()->user()->role === 'admin')
                        <form id="deleteSessionForm" method="POST" style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                        <button type="button" class="btn btn-outline-danger rounded-pill px-4" onclick="confirmDelete()"><i class="bi bi-trash3 me-2"></i>Supprimer</button>
                        <button type="button" class="btn btn-modern rounded-pill px-4" onclick="window.location.href='/seances'"><i class="bi bi-pencil-square me-2"></i>Gérer les Séances</button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if(auth()->user()->role === 'admin')
    <!-- Modal Planification (Intégré pour Quick Add) -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="background: rgba(20,20,20,0.95); backdrop-filter: blur(25px); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; box-shadow: 0 25px 50px rgba(0,0,0,0.5);">
                <div class="modal-header border-0 pb-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold fs-4 text-white">Planifier une <span style="color: var(--cmc-cyan);">Séance</span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="calQuickAddForm" action="{{ route('seances.store') }}" method="POST" class="row g-4">
                        @csrf
                        <input type="hidden" name="from_calendrier" value="1">
                        @if(request()->filled('filiere_id'))
                            <input type="hidden" name="cal_filiere_id" value="{{ request('filiere_id') }}">
                        @endif
                        @if(request()->filled('groupe_id'))
                            <input type="hidden" name="cal_groupe_id" value="{{ request('groupe_id') }}">
                        @endif
                        @if(request()->filled('formateur_id'))
                            <input type="hidden" name="cal_formateur_id" value="{{ request('formateur_id') }}">
                        @endif
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase fw-bold">Groupe</label>
                            <x-modern-select 
                                name="groupe_id" 
                                :options="$groupes->map(fn($g) => ['id' => $g->id, 'label' => $g->code . ' (' . $g->filiere->nom . ')'])"
                                placeholder="Choisir un groupe"
                            />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase fw-bold">Formateur</label>
                            <x-modern-select 
                                name="formateur_id" 
                                id="modalFormateurSelect"
                                :options="$formateurs->map(fn($f) => ['id' => $f->id, 'label' => $f->prenom . ' ' . $f->nom])"
                                placeholder="Choisir un formateur"
                            />
                        </div>
                        <div class="col-12">
                            <label class="form-label text-muted small text-uppercase fw-bold">Salle</label>
                            <x-modern-select 
                                name="salle_id" 
                                id="modalSalleSelect"
                                :options="$salles->map(fn($s) => ['id' => $s->id, 'label' => $s->code . ' - ' . $s->type])"
                                placeholder="Choisir une salle"
                            />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase fw-bold">Date de la séance</label>
                            <input type="text" name="date_seance" id="quickAddDate" class="form-control modern-select w-100" data-flatpickr required placeholder="Date séance">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase fw-bold">Créneau</label>
                            <x-modern-select 
                                name="creneau" 
                                id="quickAddSlot"
                                :options="[['id' => '08:30-11:00', 'label' => 'Séance 1 : 08h30 – 11h00'], ['id' => '11:00-13:30', 'label' => 'Séance 2 : 11h00 – 13h30'], ['id' => '13:30-16:00', 'label' => 'Séance 3 : 13h30 – 16h00'], ['id' => '16:00-18:30', 'label' => 'Séance 4 : 16h00 – 18h30']]"
                                placeholder="Choisir un créneau"
                            />
                        </div>
                        <div class="col-12 d-none" id="salleOccupationWrap">
                            <div class="alert alert-warning border border-warning shadow-sm py-2 px-3 mb-0 small d-flex align-items-start gap-2" role="alert">
                                <i class="bi bi-door-closed-fill fs-5 flex-shrink-0 text-warning"></i>
                                <span id="salleOccupationText" class="text-dark"></span>
                            </div>
                        </div>
                        <div class="col-12 text-end mt-5">
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-4 me-2" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-modern rounded-pill px-4">Planifier</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if(auth()->user()->role === 'admin')
    <form id="duplicateWeekForm" action="{{ route('calendrier.duplicate') }}" method="POST" style="display: none;">
        @csrf
        <input type="hidden" name="week" value="{{ $requestedDate }}">
        <input type="hidden" name="groupe_id" value="{{ request('groupe_id') }}">
        <input type="hidden" name="formateur_id" value="{{ request('formateur_id') }}">
    </form>
    @endif

    <!-- Script JS Avancé & Interactivité -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const calIsAdmin = @json(auth()->user()->role === 'admin');
        let calDetailSeanceId = null;

        // UX: Auto-submit form 
        const selects = document.querySelectorAll('.modern-select');
        const spinner = document.getElementById('loadingSpinner');
        const filterForm = document.getElementById('filterForm');

        selects.forEach(select => {
            select.addEventListener('change', () => {
                if(select.closest('#addModal')) return; // Ignore selects in modal
                spinner.classList.remove('d-none');
                document.querySelector('.calendar-grid').style.opacity = '0.5';
                filterForm.submit();
            });
        });

        // Modals
        const sessionModal = new bootstrap.Modal(document.getElementById('sessionModal'));
        const addModalEl = document.getElementById('addModal');
        const addModal = addModalEl ? new bootstrap.Modal(addModalEl) : null;
        if (addModalEl) {
            addModalEl.addEventListener('shown.bs.modal', function () {
                const di = document.getElementById('quickAddDate');
                if (di && di.value && di._flatpickr) {
                    di._flatpickr.setDate(di.value, false);
                }
            });
        }
        
        function openSessionDetails(id, groupe, formateur, salle, jour, heure) {
            calDetailSeanceId = String(id);
            document.getElementById('modalGroupe').innerText = groupe;
            document.getElementById('modalFormateur').innerText = formateur;
            document.getElementById('modalSalle').innerText = salle;
            document.getElementById('modalJour').innerText = jour;
            document.getElementById('modalHeure').innerText = heure;
            
            const deleteForm = document.getElementById('deleteSessionForm');
            if(deleteForm) {
                deleteForm.action = `/seances/${id}`;
            }
            
            sessionModal.show();
        }

        function confirmDelete() {
            Swal.fire({
                title: 'Supprimer cette séance ?',
                text: "Cette action est irréversible !",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e74c3c',
                cancelButtonColor: '#a7a9ac',
                confirmButtonText: 'Oui, supprimer !',
                cancelButtonText: 'Annuler',
                background: '#1a1a1a',
                color: '#fff'
            }).then((result) => {
                if (!result.isConfirmed) return;
                const id = calDetailSeanceId;
                if (!id) return;
                spinner.classList.remove('d-none');
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                fetch('/seances/' + encodeURIComponent(id), {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': token || '{{ csrf_token() }}',
                    },
                    credentials: 'same-origin',
                })
                .then(async (res) => {
                    const data = await res.json().catch(() => ({}));
                    spinner.classList.add('d-none');
                    if (!res.ok) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: data.message || 'Suppression impossible.',
                            background: '#1a1a1a',
                            color: '#fff'
                        });
                        return;
                    }
                    const el = document.getElementById('seance-' + id);
                    if (el) el.remove();
                    sessionModal.hide();
                    calDetailSeanceId = null;
                    Toast.fire({
                        icon: 'success',
                        title: data.message || 'Séance supprimée avec succès.'
                    });
                })
                .catch(() => {
                    spinner.classList.add('d-none');
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur réseau',
                        background: '#1a1a1a',
                        color: '#fff'
                    });
                });
            });
        }

        function confirmDuplication() {
            const weekLabel = "{{ $currentWeekLabel }}";
            Swal.fire({
                title: 'Dupliquer la semaine ?',
                text: `Toutes les séances de la "${weekLabel}" seront copiées vers la semaine suivante. Les conflits seront automatiquement ignorés.`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3498db',
                cancelButtonColor: '#a7a9ac',
                confirmButtonText: 'Oui, dupliquer !',
                cancelButtonText: 'Annuler',
                background: '#1a1a1a',
                color: '#fff'
            }).then((result) => {
                if (result.isConfirmed) {
                    const dupForm = document.getElementById('duplicateWeekForm');
                    if (!dupForm) return;
                    spinner.classList.remove('d-none');
                    dupForm.submit();
                }
            });
        }

        /** Aligne l’heure de grille (ex. 08:30:00) sur l’id du composant modern-select (ex. 08:30-11:00) */
        function mapGridHeureToCreneauId(heure) {
            const key = (heure || '').trim();
            const map = {
                '08:30:00': '08:30-11:00',
                '11:00:00': '11:00-13:30',
                '13:30:00': '13:30-16:00',
                '16:00:00': '16:00-18:30',
            };
            if (map[key]) return map[key];
            const prefix = key.length >= 5 ? key.substring(0, 5) : key;
            const byPrefix = {
                '08:30': '08:30-11:00',
                '11:00': '11:00-13:30',
                '13:30': '13:30-16:00',
                '16:00': '16:00-18:30',
            };
            return byPrefix[prefix] || '08:30-11:00';
        }

        /** Créneau : composant modern-select (input hidden + Alpine), pas un select HTML natif */
        function setQuickAddCreneauValue(creneauId) {
            const input = document.getElementById('quickAddSlot');
            if (!input) return;
            input.value = creneauId;
            const wrap = input.closest('.custom-select-container');
            if (wrap && typeof window.Alpine !== 'undefined' && typeof Alpine.$data === 'function') {
                try {
                    const data = Alpine.$data(wrap);
                    if (data && Object.prototype.hasOwnProperty.call(data, 'value')) {
                        data.value = creneauId;
                    }
                } catch (e) { /* noop */ }
            }
            input.dispatchEvent(new Event('input', { bubbles: true }));
            input.dispatchEvent(new Event('change', { bubbles: true }));
        }

        // Direct Add (Click on Empty Cell)
        function quickAddSeance(date, heure) {
            if (!addModal) return;
            const dateInput = document.getElementById('quickAddDate');
            if (dateInput) {
                dateInput.value = date;
                if (dateInput._flatpickr) {
                    dateInput._flatpickr.setDate(date, false);
                }
            }
            setQuickAddCreneauValue(mapGridHeureToCreneauId(heure));
            addModal.show();
        }

        (function bindCalendarSalleOccupationHint() {
            const addModalEl = document.getElementById('addModal');
            if (!addModalEl) return;
            const form = addModalEl.querySelector('form[action*="seances"]');
            const salleEl = document.getElementById('modalSalleSelect');
            const dateEl = document.getElementById('quickAddDate');
            const slotEl = document.getElementById('quickAddSlot');
            const wrap = document.getElementById('salleOccupationWrap');
            const textEl = document.getElementById('salleOccupationText');
            if (!form || !salleEl || !dateEl || !slotEl || !wrap || !textEl) return;

            const checkUrl = @json(route('seances.check-salle'));
            let timer;

            function run() {
                clearTimeout(timer);
                timer = setTimeout(async () => {
                    const submitBtn = form.querySelector('button[type="submit"]');
                    const sid = salleEl.value;
                    const d = dateEl.value;
                    const c = slotEl.value;
                    if (!sid || !d || !c) {
                        wrap.classList.add('d-none');
                        textEl.textContent = '';
                        salleEl.classList.remove('is-invalid');
                        if (submitBtn) submitBtn.disabled = false;
                        return;
                    }
                    try {
                        const u = new URL(checkUrl, window.location.origin);
                        u.searchParams.set('salle_id', sid);
                        u.searchParams.set('date_seance', d);
                        u.searchParams.set('creneau', c);
                        const res = await fetch(u.toString(), { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
                        const data = await res.json();
                        if (data.occupied) {
                            wrap.classList.remove('d-none');
                            textEl.textContent = data.message || 'La salle est déjà occupée sur ce créneau.';
                            salleEl.classList.add('is-invalid');
                            if (submitBtn) submitBtn.disabled = true;
                        } else {
                            wrap.classList.add('d-none');
                            textEl.textContent = '';
                            salleEl.classList.remove('is-invalid');
                            if (submitBtn) submitBtn.disabled = false;
                        }
                    } catch (e) {
                        wrap.classList.add('d-none');
                        salleEl.classList.remove('is-invalid');
                        if (submitBtn) submitBtn.disabled = false;
                    }
                }, 320);
            }

            ['change', 'input'].forEach((ev) => {
                salleEl.addEventListener(ev, run);
                dateEl.addEventListener(ev, run);
                slotEl.addEventListener(ev, run);
            });
            addModalEl.addEventListener('shown.bs.modal', run);
            addModalEl.addEventListener('hidden.bs.modal', function () {
                wrap.classList.add('d-none');
                textEl.textContent = '';
                salleEl.classList.remove('is-invalid');
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) submitBtn.disabled = false;
            });
        })();

        // Smart Room Auto-fill logic
        const modalFormateurSelect = document.getElementById('modalFormateurSelect');
        if (modalFormateurSelect) {
            modalFormateurSelect.addEventListener('change', function() {
                const preferredSalleId = this.options[this.selectedIndex].dataset.preferredSalle;
                const salleSelect = document.getElementById('modalSalleSelect');
                if (preferredSalleId && salleSelect) {
                    salleSelect.value = preferredSalleId;
                    salleSelect.dispatchEvent(new Event('change', { bubbles: true }));
                }
            });
        }

        // Drag & Drop (depuis la poignée uniquement — le corps de la carte ouvre le détail au clic)
        function allowDrop(ev) {
            ev.preventDefault();
            ev.dataTransfer.dropEffect = 'move';
            ev.currentTarget.classList.add('drag-over');
        }

        function dragLeaveCell(ev) {
            const cell = ev.currentTarget;
            const rel = ev.relatedTarget;
            if (rel && cell.contains(rel)) return;
            cell.classList.remove('drag-over');
        }

        function drag(ev, cardEl) {
            const card = cardEl || ev.currentTarget.closest('.session-card');
            if (!card || !card.dataset.seanceId) return;
            ev.dataTransfer.setData('text/plain', card.dataset.seanceId);
            ev.dataTransfer.setData('text', card.dataset.seanceId);
            ev.dataTransfer.effectAllowed = 'move';
            try {
                if (ev.dataTransfer && typeof ev.dataTransfer.setDragImage === 'function') {
                    ev.dataTransfer.setDragImage(card, 24, 20);
                }
            } catch (e) { /* certains navigateurs restreignent setDragImage */ }
            card.style.opacity = '0.5';
            document.querySelectorAll('.session-card').forEach((el) => {
                if (el !== card) el.style.pointerEvents = 'none';
            });
        }

        function dragEnd(ev, cardEl) {
            const card = cardEl || ev.currentTarget.closest('.session-card');
            if (card) card.style.opacity = '1';
            document.querySelectorAll('.session-card').forEach((el) => {
                el.style.pointerEvents = '';
            });
        }

        function drop(ev) {
            ev.preventDefault();
            const cell = ev.currentTarget;
            cell.classList.remove('drag-over');
            
            const seanceId = ev.dataTransfer.getData('text') || ev.dataTransfer.getData('text/plain');
            const newDate = cell.getAttribute('data-date');
            const newHeure = cell.getAttribute('data-heure');
            if (!seanceId || !newDate || !newHeure) {
                spinner.classList.add('d-none');
                Toast.fire({
                    icon: 'error',
                    title: 'Impossible de lire la case cible (date ou créneau manquant).'
                });
                return;
            }
            
            moveSeance(seanceId, newDate, newHeure);
        }

        // Global Toast Configuration
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true,
            background: '#1a1a1a',
            color: '#fff',
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        function escapeHtml(str) {
            if (str == null) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function findCalendarCell(dateStr, heureDebut) {
            return document.querySelector('.calendar-cell[data-date="' + dateStr + '"][data-heure="' + heureDebut + '"]');
        }

        function buildSessionCardEl(s) {
            const wrap = document.createElement('div');
            wrap.className = 'session-card';
            wrap.id = 'seance-' + s.id;
            wrap.setAttribute('data-seance-id', String(s.id));
            wrap.setAttribute('data-session', JSON.stringify(s));
            wrap.setAttribute('draggable', 'false');
            const dragHintHtml = calIsAdmin
                ? '<span class="session-card-drag-hint" draggable="true" title="Glisser pour déplacer la séance" role="button" tabindex="0">' +
                    '<i class="bi bi-grip-vertical fs-5"></i></span>'
                : '';
            wrap.innerHTML =
                '<div class="session-card-row-top">' +
                    dragHintHtml +
                    '<div class="session-card-top-badges d-flex justify-content-between align-items-start">' +
                        '<span class="badge rounded-pill" style="background-color: rgba(49, 172, 193, 0.2); color: #31acc1; font-size: 0.75rem; border: 1px solid rgba(49, 172, 193, 0.3);">' +
                            escapeHtml(s.groupe_code) +
                        '</span>' +
                        '<span class="badge bg-dark border border-secondary text-light" style="font-size: 0.7rem;">' +
                            '<i class="bi bi-door-open me-1"></i>' + escapeHtml(s.salle_code) +
                        '</span>' +
                    '</div>' +
                '</div>' +
                '<div class="d-flex align-items-center text-light" style="font-size: 0.75rem;">' +
                    '<div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 24px; height: 24px; background: linear-gradient(45deg, #31acc1, #207583); font-weight: bold; font-size: 0.65rem;">' +
                        escapeHtml(s.formateur_initials) +
                    '</div>' +
                    '<span class="text-truncate">Pr. ' + escapeHtml(s.formateur_nom) + '</span>' +
                '</div>';
            if (calIsAdmin) {
                const hint = wrap.querySelector('.session-card-drag-hint');
                if (hint) {
                    hint.addEventListener('dragstart', (e) => drag(e, wrap));
                    hint.addEventListener('dragend', (e) => dragEnd(e, wrap));
                }
            }
            return wrap;
        }

        function appendSessionCard(s) {
            const cell = findCalendarCell(s.date_seance, s.heure_debut);
            if (!cell) return;
            cell.appendChild(buildSessionCardEl(s));
        }

        function applyMoveToDom(s) {
            const cell = findCalendarCell(s.date_seance, s.heure_debut);
            if (!cell) {
                window.location.reload();
                return;
            }
            const oldEl = document.getElementById('seance-' + s.id);
            const neu = buildSessionCardEl(s);
            if (oldEl) oldEl.remove();
            cell.appendChild(neu);
        }

        const calGridEl = document.querySelector('.calendar-grid');
        if (calGridEl) {
            calGridEl.addEventListener('click', function(ev) {
                const card = ev.target.closest('.session-card');
                if (!card) return;
                ev.preventDefault();
                ev.stopPropagation();
                let s;
                try {
                    s = JSON.parse(card.getAttribute('data-session') || '{}');
                } catch (e) {
                    return;
                }
                if (!s.id) return;
                openSessionDetails(
                    String(s.id),
                    s.groupe_code,
                    s.formateur_label,
                    s.salle_code,
                    s.jour_label,
                    s.creneau_label
                );
            }, true);
        }

        @if(auth()->user()->role === 'admin')
        (function bindCalQuickAddAjax() {
            const calQuickAddForm = document.getElementById('calQuickAddForm');
            if (!calQuickAddForm || !addModal) return;
            calQuickAddForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                spinner.classList.remove('d-none');
                try {
                    const fd = new FormData(calQuickAddForm);
                    const res = await fetch(calQuickAddForm.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': token || '{{ csrf_token() }}',
                        },
                        body: fd,
                        credentials: 'same-origin',
                    });
                    const data = await res.json().catch(() => ({}));
                    if (!res.ok) {
                        let msg = data.message || data.error || '';
                        if (!msg && data.errors) msg = Object.values(data.errors).flat().join(' ');
                        Swal.fire({
                            icon: 'error',
                            title: 'Impossible d’ajouter',
                            text: msg || 'Erreur de validation.',
                            background: '#1a1a1a',
                            color: '#fff',
                        });
                        return;
                    }
                    if (data.seance) {
                        appendSessionCard(data.seance);
                        addModal.hide();
                        Toast.fire({ icon: 'success', title: data.success || 'Séance planifiée.' });
                    }
                } catch (err) {
                    console.error(err);
                    Swal.fire({ icon: 'error', title: 'Erreur réseau', background: '#1a1a1a', color: '#fff' });
                } finally {
                    spinner.classList.add('d-none');
                }
            });
        })();
        @endif

        function moveSeance(id, date, heure) {
            @if(auth()->user()->role !== 'admin')
            return;
            @endif
            spinner.classList.remove('d-none');
            
            fetch(`/seances/${id}/move`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    date_seance: date,
                    heure_debut: heure
                })
            })
            .then(async (response) => {
                const data = await response.json().catch(() => ({}));
                if (!response.ok) {
                    spinner.classList.add('d-none');
                    let msg = data.error || data.message || '';
                    if (!msg && data.errors) {
                        msg = Object.values(data.errors).flat().join(' ');
                    }
                    Swal.fire({
                        icon: 'error',
                        title: response.status === 422 ? 'Conflit ou données invalides' : 'Erreur',
                        text: msg || 'Le déplacement n’a pas pu être enregistré.',
                        background: '#1a1a1a',
                        color: '#fff'
                    });
                    return;
                }
                if (data.success) {
                    spinner.classList.add('d-none');
                    if (data.seance) {
                        applyMoveToDom(data.seance);
                    } else {
                        window.location.reload();
                    }
                    Toast.fire({
                        icon: 'success',
                        title: data.success
                    });
                }
            })
            .catch(error => {
                spinner.classList.add('d-none');
                console.error('Error:', error);
            });
        }

        // Animation logic
        document.addEventListener('DOMContentLoaded', () => {
            const cells = document.querySelectorAll('.calendar-cell');
            cells.forEach((cell, index) => {
                cell.style.opacity = '0';
                cell.style.animation = `slideUpFade 0.6s ease-out forwards`;
                cell.style.animationDelay = `${index * 0.01}s`;
            });
        });
    </script>
</x-app-layout>
