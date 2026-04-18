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
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid var(--border-color);
            border-left: 4px solid var(--cmc-cyan);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            animation: slideUpFade 0.6s ease-out forwards;
            opacity: 0;
            transform: translateY(20px);
        }

        .session-card::before {
            content: '';
            position: absolute;
            top: 0; left: -100%; width: 50%; height: 100%;
            background: linear-gradient(to right, transparent, rgba(255,255,255,0.05), transparent);
            transform: skewX(-20deg);
            transition: all 0.5s ease;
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
        
        <!-- En-tête et Filtres -->
        <div class="glass-filter-bar mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="m-0 fw-bold h3">Emploi du <span style="color: #31acc1;">Temps</span></h2>
                
                <!-- Week Navigation -->
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('calendrier.index', array_merge(request()->query(), ['week' => $prevWeek])) }}" class="btn btn-outline-secondary rounded-circle" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                    <div class="fw-bold fs-5 px-4 py-2 rounded-pill shadow-sm" style="background: var(--bg-darker); color: var(--text-primary); border: 1px solid var(--border-color);">
                        {{ $currentWeekLabel }}
                    </div>
                    <a href="{{ route('calendrier.index', array_merge(request()->query(), ['week' => $nextWeek])) }}" class="btn btn-outline-secondary rounded-circle" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </div>

                <div class="spinner-border text-info d-none" id="loadingSpinner" role="status">
                    <span class="visually-hidden">Chargement...</span>
                </div>
            </div>
            
            <form action="{{ route('calendrier.index') }}" method="GET" id="filterForm" class="row g-4 align-items-end">
                <input type="hidden" name="week" value="{{ $requestedDate }}">
                <div class="col-md-3">
                    <label class="form-label text-muted small text-uppercase fw-bold"><i class="bi bi-diagram-3 me-2"></i>Filière</label>
                    <select name="filiere_id" class="form-select modern-select" id="filiereSelect">
                        <option value="">Toutes les filières</option>
                        @foreach($filieres as $filiere)
                            <option value="{{ $filiere->id }}" {{ request('filiere_id') == $filiere->id ? 'selected' : '' }}>{{ $filiere->nom }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label text-muted small text-uppercase fw-bold"><i class="bi bi-people me-2"></i>Groupe</label>
                    <select name="groupe_id" class="form-select modern-select" id="groupeSelect">
                        <option value="">Tous les groupes</option>
                        @foreach($groupes as $groupe)
                            @if(!request('filiere_id') || $groupe->filiere_id == request('filiere_id'))
                                <option value="{{ $groupe->id }}" {{ request('groupe_id') == $groupe->id ? 'selected' : '' }}>{{ $groupe->code }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label text-muted small text-uppercase fw-bold"><i class="bi bi-person-badge me-2"></i>Formateur</label>
                    <select name="formateur_id" class="form-select modern-select" id="formateurSelect">
                        <option value="">Tous les formateurs</option>
                        @foreach($formateurs as $formateur)
                            <option value="{{ $formateur->id }}" {{ request('formateur_id') == $formateur->id ? 'selected' : '' }}>{{ $formateur->nom }} {{ $formateur->prenom }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 d-flex justify-content-end gap-2">
                    <a href="{{ route('calendrier.index') }}" class="btn btn-outline-secondary w-25 rounded-4 fw-bold" title="Réinitialiser" style="padding: 0.75rem;">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                    @if(auth()->user()->role === 'admin')
                    <button type="button" onclick="confirmDuplication()" class="btn btn-modern w-50 rounded-4 fw-bold" style="padding: 0.75rem; background: linear-gradient(135deg, #3498db, #2980b9); border: none;">
                        <i class="bi bi-layers-half me-2"></i>Dupliquer
                    </button>
                    @endif
                    <a href="{{ route(auth()->user()->role === 'formateur' ? 'portail.calendrier.export' : 'calendrier.export', request()->query()) }}" target="_blank" class="btn btn-modern {{ auth()->user()->role === 'admin' ? 'w-25' : 'w-75' }} rounded-4 fw-bold" style="padding: 0.75rem; background: linear-gradient(135deg, #e74c3c, #c0392b); border: none;">
                        <i class="bi bi-file-earmark-pdf"></i>
                    </a>
                </div>
            </form>
        </div>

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
                         ondragover="allowDrop(event)" 
                         ondrop="drop(event)"
                         onclick="quickAddSeance('{{ $dateKey }}', '{{ $debut }}')"
                         @endif
                         >
                        @if(count($timetable[$dateKey][$debut]) > 0)
                            @foreach($timetable[$dateKey][$debut] as $seance)
                                <!-- Advanced JS Card -->
                                <div class="session-card mb-2" 
                                     @if(auth()->user()->role === 'admin')
                                     draggable="true"
                                     ondragstart="drag(event)"
                                     @endif
                                     id="seance-{{ $seance->id }}"
                                     data-seance-id="{{ $seance->id }}"
                                     onclick="event.stopPropagation(); openSessionDetails('{{ $seance->id }}', '{{ $seance->groupe->code }}', '{{ $seance->formateur->prenom }} {{ $seance->formateur->nom }}', '{{ $seance->salle->code }}', '{{ $label }}', '{{ $cLabel }}')">
                                    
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

    <!-- Modal Planification (Intégré pour Quick Add) -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="background: rgba(20,20,20,0.95); backdrop-filter: blur(25px); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; box-shadow: 0 25px 50px rgba(0,0,0,0.5);">
                <div class="modal-header border-0 pb-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold fs-4 text-white">Planifier une <span style="color: var(--cmc-cyan);">Séance</span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="{{ route('seances.store') }}" method="POST" class="row g-4">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase fw-bold">Groupe</label>
                            <select name="groupe_id" class="form-select modern-select w-100" required>
                                @foreach($groupes as $g)
                                    <option value="{{ $g->id }}">{{ $g->code }} ({{ $g->filiere->nom }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase fw-bold">Formateur</label>
                            <select name="formateur_id" id="modalFormateurSelect" class="form-select modern-select w-100" required>
                                <option value="">Choisir un formateur</option>
                                @foreach($formateurs as $f)
                                    <option value="{{ $f->id }}" data-preferred-salle="{{ $f->salle_id }}">{{ $f->prenom }} {{ $f->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-muted small text-uppercase fw-bold">Salle</label>
                            <select name="salle_id" id="modalSalleSelect" class="form-select modern-select w-100" required>
                                @foreach($salles as $s)
                                    <option value="{{ $s->id }}">{{ $s->code }} - {{ $s->type }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase fw-bold">Date de la séance</label>
                            <input type="date" name="date_seance" id="quickAddDate" class="form-control modern-select w-100" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase fw-bold">Créneau</label>
                            <select name="creneau" id="quickAddSlot" class="form-select modern-select w-100" required>
                                <option value="08:30-11:00" id="slot-08:30:00">Séance 1 : 08h30 – 11h00</option>
                                <option value="11:00-13:30" id="slot-11:00:00">Séance 2 : 11h00 – 13h30</option>
                                <option value="13:30-16:00" id="slot-13:30:00">Séance 3 : 13h30 – 16h00</option>
                                <option value="16:00-18:30" id="slot-16:00:00">Séance 4 : 16h00 – 18h30</option>
                            </select>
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

    <form id="duplicateWeekForm" action="{{ route('calendrier.duplicate') }}" method="POST" style="display: none;">
        @csrf
        <input type="hidden" name="week" value="{{ $requestedDate }}">
        <input type="hidden" name="groupe_id" value="{{ request('groupe_id') }}">
        <input type="hidden" name="formateur_id" value="{{ request('formateur_id') }}">
    </form>

    <!-- Script JS Avancé & Interactivité -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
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
        const addModal = new bootstrap.Modal(document.getElementById('addModal'));
        
        function openSessionDetails(id, groupe, formateur, salle, jour, heure) {
            document.getElementById('modalGroupe').innerText = groupe;
            document.getElementById('modalFormateur').innerText = formateur;
            document.getElementById('modalSalle').innerText = salle;
            document.getElementById('modalJour').innerText = jour;
            document.getElementById('modalHeure').innerText = heure;
            
            // Set delete form action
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
                if (result.isConfirmed) {
                    document.getElementById('deleteSessionForm').submit();
                }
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
                    spinner.classList.remove('d-none');
                    document.getElementById('duplicateWeekForm').submit();
                }
            });
        }

        // Direct Add (Click on Empty Cell)
        function quickAddSeance(date, heure) {
            document.getElementById('quickAddDate').value = date;
            
            // Auto-select correct slot
            const slotValue = heure.substring(0, 5) + '-' + addMinutes(heure, 150);
            document.getElementById('quickAddSlot').value = slotValue.replace(':', 'h').replace(':', 'h'); // Match display if needed
            // Actually the value in select is "08:30-11:00"
            const select = document.getElementById('quickAddSlot');
            for(let opt of select.options) {
                if(opt.value.startsWith(heure.substring(0, 5))) {
                    opt.selected = true;
                    break;
                }
            }
            addModal.show();
        }

        // Smart Room Auto-fill logic
        document.getElementById('modalFormateurSelect').addEventListener('change', function() {
            const preferredSalleId = this.options[this.selectedIndex].dataset.preferredSalle;
            if (preferredSalleId) {
                document.getElementById('modalSalleSelect').value = preferredSalleId;
            }
        });

        function addMinutes(time, mins) {
            let [h, m] = time.split(':').map(Number);
            let d = new Date(0,0,0, h, m + mins);
            return d.getHours().toString().padStart(2, '0') + ':' + d.getMinutes().toString().padStart(2, '0');
        }

        // Drag & Drop Implementation
        function allowDrop(ev) {
            ev.preventDefault();
            ev.currentTarget.classList.add('drag-over');
        }

        function drag(ev) {
            ev.dataTransfer.setData("text", ev.target.dataset.seanceId);
            ev.target.style.opacity = '0.4';
        }

        function drop(ev) {
            ev.preventDefault();
            const cell = ev.currentTarget;
            cell.classList.remove('drag-over');
            
            const seanceId = ev.dataTransfer.getData("text");
            const newDate = cell.dataset.date;
            const newHeure = cell.dataset.heure;
            
            moveSeance(seanceId, newDate, newHeure);
            
            // Reset opacity of the dragged element
            document.getElementById('seance-' + seanceId).style.opacity = '1';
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

        function moveSeance(id, date, heure) {
            spinner.classList.remove('d-none');
            
            fetch(`/seances/${id}/move`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    date_seance: date,
                    heure_debut: heure
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Toast.fire({
                        icon: 'success',
                        title: data.success
                    });
                    setTimeout(() => location.reload(), 1000); // Reload slightly later to let the toast be seen
                } else {
                    spinner.classList.add('d-none');
                    Swal.fire({
                        icon: 'error',
                        title: 'Conflit détecté',
                        text: data.error,
                        background: '#1a1a1a',
                        color: '#fff'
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
