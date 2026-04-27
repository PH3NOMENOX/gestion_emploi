<x-app-layout>
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h2 class="m-0 fw-bold display-6">Planification des <span style="color: var(--cmc-cyan);">Séances</span></h2>
            <button onclick="new bootstrap.Modal(document.getElementById('addModal')).show()" class="btn btn-modern">
                <i class="bi bi-plus-lg me-2"></i>Planifier Séance
            </button>
        </div>
        
        @if($errors->any())
            <div class="alert alert-danger shadow-sm border-0 bg-danger bg-opacity-10 text-danger rounded-4 mb-4">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success shadow-sm border-0 bg-success bg-opacity-10 text-success rounded-4 mb-4">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            </div>
        @endif

        <div class="island-card overflow-hidden">
            <div class="table-responsive p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-darker">
                        <tr>
                            <th class="ps-4 py-3 text-muted small fw-bold">Date & Horaire</th>
                            <th class="py-3 text-muted small fw-bold">Groupe</th>
                            <th class="py-3 text-muted small fw-bold">Formateur</th>
                            <th class="py-3 text-muted small fw-bold">Salle</th>
                            <th class="pe-4 py-3 text-muted small fw-bold text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($seances as $seance)
                            <tr class="border-bottom border-secondary border-opacity-10">
                                <td class="ps-4">
                                    <div class="fw-bold text-white fs-6">
                                        {{ ucfirst($seance->date_seance->translatedFormat('l d M')) }}
                                    </div>
                                    <div class="small fw-mono" style="color: var(--cmc-cyan);">
                                        <i class="bi bi-clock me-1 opacity-50"></i>{{ substr($seance->heure_debut, 0, 5) }} - {{ substr($seance->heure_fin, 0, 5) }}
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-dark border border-secondary text-info px-3 py-2 fw-bold">
                                        {{ $seance->groupe->code }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3" 
                                             style="width: 36px; height: 36px; background: rgba(49, 172, 193, 0.1); border: 1px solid rgba(49, 172, 193, 0.2); color: var(--cmc-cyan); font-weight: bold; font-size: 0.8rem;">
                                            {{ substr($seance->formateur->prenom, 0, 1) }}{{ substr($seance->formateur->nom, 0, 1) }}
                                        </div>
                                        <span class="text-white fw-semibold">Prof. {{ $seance->formateur->nom }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center text-light">
                                        <i class="bi bi-door-open me-2 opacity-50"></i>
                                        <span>{{ $seance->salle->code }}</span>
                                    </div>
                                </td>
                                <td class="pe-4 text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <button class="btn btn-icon-modern" onclick="new bootstrap.Modal(document.getElementById('editModal{{ $seance->id }}')).show()" title="Modifier">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <form action="{{ route('seances.destroy', $seance) }}" method="POST" onsubmit="return confirm('Confirmer la suppression ?');">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-icon-modern danger" title="Supprimer">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted opacity-50">
                                    <i class="bi bi-calendar-x fs-1 d-block mb-3"></i>
                                    Aucune séance planifiée.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modals de Modification -->
    @foreach($seances as $seance)
        <div class="modal fade" id="editModal{{ $seance->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content" style="background: rgba(20,20,20,0.95); backdrop-filter: blur(25px); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; box-shadow: 0 25px 50px rgba(0,0,0,0.5);">
                    <div class="modal-header border-0 pb-0 pt-4 px-4">
                        <h5 class="modal-title fw-bold fs-4 text-white">Modifier la <span style="color: var(--cmc-cyan);">Séance</span></h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="alert alert-info bg-info bg-opacity-10 border-info border-opacity-25 rounded-4 mb-4 small">
                            <i class="bi bi-info-circle-fill me-2"></i>L'algorithme de validation vérifiera les conflits.
                        </div>

                        <form action="{{ route('seances.update', $seance) }}" method="POST" class="row g-4">
                            @csrf @method('PUT')
                            <div class="col-md-6">
                                <label class="form-label text-muted small text-uppercase fw-bold">Groupe</label>
                                <x-modern-select 
                                    name="groupe_id" 
                                    :options="$groupes->map(fn($g) => ['id' => $g->id, 'label' => $g->code . ' (' . $g->filiere->nom . ')'])"
                                    :selected="$seance->groupe_id"
                                    placeholder="Choisir un groupe"
                                />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small text-uppercase fw-bold">Formateur</label>
                                <x-modern-select 
                                    name="formateur_id" 
                                    :options="$formateurs->map(fn($f) => ['id' => $f->id, 'label' => $f->prenom . ' ' . $f->nom])"
                                    :selected="$seance->formateur_id"
                                    placeholder="Choisir un formateur"
                                />
 stream                            </div>
                            <div class="col-12">
                                <label class="form-label text-muted small text-uppercase fw-bold">Salle</label>
                                <x-modern-select 
                                    name="salle_id" 
                                    :options="$salles->map(fn($s) => ['id' => $s->id, 'label' => $s->code . ' - ' . $s->type])"
                                    :selected="$seance->salle_id"
                                    placeholder="Choisir une salle"
                                />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small text-uppercase fw-bold">Date de la séance</label>
                                <input type="text" name="date_seance" value="{{ $seance->date_seance->format('Y-m-d') }}" class="form-control modern-select w-100" data-flatpickr required placeholder="Sélectionnez une date">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small text-uppercase fw-bold">Créneau Horaire</label>
                                <x-modern-select 
                                    name="creneau" 
                                    :options="[['id' => '08:30-11:00', 'label' => 'Séance 1 : 08h30 – 11h00'], ['id' => '11:00-13:30', 'label' => 'Séance 2 : 11h00 – 13h30'], ['id' => '13:30-16:00', 'label' => 'Séance 3 : 13h30 – 16h00'], ['id' => '16:00-18:30', 'label' => 'Séance 4 : 16h00 – 18h30']]"
                                    :selected="($seance->heure_debut == '08:30:00' || $seance->heure_debut == '08:30') ? '08:30-11:00' : ($seance->heure_debut == '11:00:00' ? '11:00-13:30' : ($seance->heure_debut == '13:30:00' ? '13:30-16:00' : '16:00-18:30'))"
                                    placeholder="Choisir un créneau"
                                />
                            </div>
                            <div class="col-12 text-end mt-5">
                                <button type="button" class="btn btn-outline-secondary rounded-pill px-4 me-2" data-bs-dismiss="modal">Annuler</button>
                                <button type="submit" class="btn btn-modern rounded-pill px-4">Enregistrer les modifications</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <!-- Modal Planification -->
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
                                id="modalAddFormateur"
                                :options="$formateurs->map(fn($f) => ['id' => $f->id, 'label' => $f->prenom . ' ' . $f->nom, 'preferred_salle' => $f->salle_id])"
                                placeholder="Choisir un formateur"
                            />
                        </div>
                        <div class="col-12">
                            <label class="form-label text-muted small text-uppercase fw-bold">Salle</label>
                            <x-modern-select 
                                name="salle_id" 
                                id="modalAddSalle"
                                :options="$salles->map(fn($s) => ['id' => $s->id, 'label' => $s->code . ' - ' . $s->type])"
                                placeholder="Choisir une salle"
                            />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase fw-bold">Date de la séance</label>
                            <input type="text" name="date_seance" id="modalAddDate" class="form-control modern-select w-100" data-flatpickr required placeholder="Date séance">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase fw-bold">Créneau</label>
                            <x-modern-select 
                                name="creneau" 
                                id="modalAddCreneau"
                                :options="[['id' => '08:30-11:00', 'label' => 'Séance 1 : 08h30 – 11h00'], ['id' => '11:00-13:30', 'label' => 'Séance 2 : 11h00 – 13h30'], ['id' => '13:30-16:00', 'label' => 'Séance 3 : 13h30 – 16h00'], ['id' => '16:00-18:30', 'label' => 'Séance 4 : 16h00 – 18h30']]"
                                placeholder="Choisir un créneau"
                            />
                        </div>
                        <div class="col-12 d-none" id="salleOccupationWrapSeances">
                            <div class="alert alert-warning border border-warning shadow-sm py-2 px-3 mb-0 small d-flex align-items-start gap-2" role="alert">
                                <i class="bi bi-door-closed-fill fs-5 flex-shrink-0 text-warning"></i>
                                <span id="salleOccupationTextSeances" class="text-dark"></span>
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

    <script>
        (function bindSeancesSalleOccupationHint() {
            const addModalEl = document.getElementById('addModal');
            if (!addModalEl) return;
            const form = addModalEl.querySelector('form');
            const salleEl = document.getElementById('modalAddSalle');
            const dateEl = document.getElementById('modalAddDate');
            const slotEl = document.getElementById('modalAddCreneau');
            const wrap = document.getElementById('salleOccupationWrapSeances');
            const textEl = document.getElementById('salleOccupationTextSeances');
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

        // Smart Room Auto-fill for Seance Management
        document.getElementById('modalAddFormateur').addEventListener('change', function(e) {
            // Find the selected option in the component's data
            const formateurId = this.value;
            // Since this is now a hidden input, we might need a different way if we don't have access to data- attributes
            // BUT I passed 'preferred_salle' in the options array.
            // However, the listener is on the hidden input.
            
            // I'll update the script to find the formateur in the options array passed to the component
            // Or better, I'll update the component to store raw data if needed.
            // For now, let's assume we can fetch it or find it.
            
            // Actually, I can just use the component instance if I had access, but simpler:
            // The formateurs data is available in Blade.
            const formateursData = @json($formateurs);
            const formateur = formateursData.find(f => f.id == formateurId);
            const preferredSalleId = formateur ? formateur.salle_id : null;
            
            const salleSelect = document.getElementById('modalAddSalle');
            if (preferredSalleId && preferredSalleId !== 'undefined' && salleSelect) {
                salleSelect.value = preferredSalleId;
                salleSelect.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
    </script>
</x-app-layout>
