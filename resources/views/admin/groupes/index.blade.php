<x-app-layout>
    <div class="container-fluid py-3">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="m-0 fw-bold display-6">Gestion des <span style="color: var(--cmc-cyan);">Groupes</span></h2>
            <button onclick="new bootstrap.Modal(document.getElementById('addModal')).show()" class="btn btn-modern">
                <i class="bi bi-plus-lg me-2"></i>Nouveau Groupe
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
                            <th class="ps-4 py-2 text-muted small fw-bold">Code du Groupe</th>
                            <th class="py-2 text-muted small fw-bold">Filière d'attachement</th>
                            <th class="py-2 text-muted small fw-bold">Niveau / Année</th>
                            <th class="pe-4 py-2 text-muted small fw-bold text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($groupes as $groupe)
                            <tr class="border-bottom border-secondary border-opacity-10">
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-3 d-flex align-items-center justify-content-center me-3" 
                                             style="width: 34px; height: 34px; background: rgba(49, 172, 193, 0.1); border: 1px solid rgba(49, 172, 193, 0.2); color: var(--cmc-cyan);">
                                            <i class="bi bi-people-fill small"></i>
                                        </div>
                                        <div>
                                            <h6 class="text-white mb-0 fw-bold">{{ $groupe->code }}</h6>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-diagram-3 me-2 opacity-50" style="color: var(--cmc-cyan);"></i>
                                        <span class="text-light">{{ $groupe->filiere->nom }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-dark border border-secondary text-light px-3 py-1">
                                        {{ $groupe->annee == '1ere annee' ? '1ère Année' : '2ème Année' }}
                                    </span>
                                </td>
                                <td class="pe-4 text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <button class="btn btn-icon-modern" onclick="new bootstrap.Modal(document.getElementById('editModal{{ $groupe->id }}')).show()" title="Modifier">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <form action="{{ route('groupes.destroy', $groupe) }}" method="POST" onsubmit="return confirm('Confirmer la suppression ?');">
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
                                <td colspan="4" class="text-center py-5 text-muted opacity-50">
                                    <i class="bi bi-inboxes fs-1 d-block mb-3"></i>
                                    Aucun groupe enregistré.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modals de Modification -->
    @foreach($groupes as $groupe)
        <div class="modal fade" id="editModal{{ $groupe->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="background: rgba(20,20,20,0.95); backdrop-filter: blur(25px); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; box-shadow: 0 25px 50px rgba(0,0,0,0.5);">
                    <div class="modal-header border-0 pb-0 pt-4 px-4">
                        <h5 class="modal-title fw-bold fs-4 text-white">Modifier le <span style="color: var(--cmc-cyan);">Groupe</span></h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <form action="{{ route('groupes.update', $groupe) }}" method="POST" class="row g-4">
                            @csrf @method('PUT')
                            <div class="col-12">
                                <label class="form-label text-muted small text-uppercase fw-bold">Code du groupe</label>
                                <input type="text" name="code" value="{{ $groupe->code }}" class="form-control modern-select w-100" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label text-muted small text-uppercase fw-bold">Filière</label>
                                <select name="filiere_id" class="form-select modern-select w-100" required>
                                    @foreach($filieres as $filiere)
                                        <option value="{{ $filiere->id }}" {{ $groupe->filiere_id == $filiere->id ? 'selected' : '' }}>{{ $filiere->nom }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label text-muted small text-uppercase fw-bold">Année de formation</label>
                                <select name="annee" class="form-select modern-select w-100" required>
                                    <option value="1ere annee" {{ $groupe->annee == '1ere annee' ? 'selected' : '' }}>1ère Année</option>
                                    <option value="2eme annee" {{ $groupe->annee == '2eme annee' ? 'selected' : '' }}>2ème Année</option>
                                </select>
                            </div>
                            <div class="col-12 text-end mt-5">
                                <button type="button" class="btn btn-outline-secondary rounded-pill px-4 me-2" data-bs-dismiss="modal">Annuler</button>
                                <button type="submit" class="btn btn-modern rounded-pill px-4">Enregistrer</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <!-- Modal Ajout -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: rgba(20,20,20,0.95); backdrop-filter: blur(25px); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; box-shadow: 0 25px 50px rgba(0,0,0,0.5);">
                <div class="modal-header border-0 pb-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold fs-4 text-white">Créer un <span style="color: var(--cmc-cyan);">Groupe</span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="{{ route('groupes.store') }}" method="POST" class="row g-4">
                        @csrf
                        <div class="col-12">
                            <label class="form-label text-muted small text-uppercase fw-bold">Code du groupe (ex: DEV101)</label>
                            <input type="text" name="code" class="form-control modern-select w-100" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-muted small text-uppercase fw-bold">Filière d'attachement</label>
                            <select name="filiere_id" class="form-select modern-select w-100" required>
                                @foreach($filieres as $filiere)
                                    <option value="{{ $filiere->id }}">{{ $filiere->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-muted small text-uppercase fw-bold">Année de formation</label>
                            <select name="annee" class="form-select modern-select w-100" required>
                                <option value="1ere annee">1ère Année</option>
                                <option value="2eme annee">2ème Année</option>
                            </select>
                        </div>
                        <div class="col-12 text-end mt-5">
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-4 me-2" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-modern rounded-pill px-4">Enregistrer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
