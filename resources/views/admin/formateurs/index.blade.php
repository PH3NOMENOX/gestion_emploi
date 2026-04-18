<x-app-layout>
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h2 class="m-0 fw-bold display-6">Gestion des <span style="color: var(--cmc-cyan);">Formateurs</span></h2>
            <button onclick="new bootstrap.Modal(document.getElementById('addModal')).show()" class="btn btn-modern">
                <i class="bi bi-plus-lg me-2"></i>Nouveau Formateur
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
                <table class="table table-hover align-middle mb-0" id="formateursTable">
                    <thead class="bg-darker">
                        <tr>
                            <th class="ps-4 py-3 text-muted small fw-bold">Formateur</th>
                            <th class="py-3 text-muted small fw-bold">Matricule</th>
                            <th class="py-3 text-muted small fw-bold">Spécialité</th>
                            <th class="py-3 text-muted small fw-bold">Email / Tel</th>
                            <th class="py-3 text-muted small fw-bold">Salle Préférée</th>
                            <th class="pe-4 py-3 text-muted small fw-bold text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($formateurs as $formateur)
                            <tr class="border-bottom border-secondary border-opacity-10">
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3" 
                                             style="width: 40px; height: 40px; background: rgba(49, 172, 193, 0.2); color: var(--cmc-cyan); font-weight: bold; font-size: 0.9rem;">
                                            {{ substr($formateur->prenom, 0, 1) }}{{ substr($formateur->nom, 0, 1) }}
                                        </div>
                                        <div>
                                            <h6 class="text-white mb-0 fw-bold">{{ $formateur->prenom }} {{ $formateur->nom }}</h6>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-dark border border-secondary text-light px-2 py-1">{{ $formateur->matricule }}</span>
                                </td>
                                <td>
                                    <span class="text-info fw-bold small text-uppercase">{{ $formateur->specialite }}</span>
                                </td>
                                <td>
                                    <div class="small">
                                        <div class="text-white"><i class="bi bi-envelope me-1 opacity-50"></i>{{ $formateur->email }}</div>
                                        @if($formateur->telephone)
                                            <div class="text-muted"><i class="bi bi-telephone me-1 opacity-50"></i>{{ $formateur->telephone }}</div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if($formateur->preferredSalle)
                                        <span class="badge-salle-pref rounded-pill px-3 py-1 small">
                                            <i class="bi bi-door-open me-2 opacity-90"></i>{{ $formateur->preferredSalle->code }}
                                        </span>
                                    @else
                                        <span class="text-muted small italic opacity-50">Pas de salle habituelle</span>
                                    @endif
                                </td>
                                <td class="pe-4 text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <button class="btn btn-icon-modern" data-bs-toggle="modal" data-bs-target="#editModal{{ $formateur->id }}" title="Modifier">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <form action="{{ route('formateurs.destroy', $formateur) }}" method="POST" onsubmit="return confirm('Confirmer la suppression ?');">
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
                                <td colspan="6" class="text-center py-5 text-muted opacity-50">
                                    <i class="bi bi-person-x fs-1 d-block mb-3"></i>
                                    Aucun formateur enregistré.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modals de Modification -->
    @foreach($formateurs as $formateur)
        <div class="modal fade" id="editModal{{ $formateur->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content" style="background: rgba(20,20,20,0.95); backdrop-filter: blur(25px); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; box-shadow: 0 25px 50px rgba(0,0,0,0.5);">
                    <div class="modal-header border-0 pb-0 pt-4 px-4">
                        <h5 class="modal-title fw-bold fs-4 text-white">Modifier le <span style="color: var(--cmc-cyan);">Formateur</span></h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <form action="{{ route('formateurs.update', $formateur) }}" method="POST" class="row g-4">
                            @csrf @method('PUT')
                            <div class="col-md-6">
                                <label class="form-label text-muted small text-uppercase fw-bold">Prénom</label>
                                <input type="text" name="prenom" value="{{ $formateur->prenom }}" class="form-control modern-select w-100" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small text-uppercase fw-bold">Nom</label>
                                <input type="text" name="nom" value="{{ $formateur->nom }}" class="form-control modern-select w-100" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small text-uppercase fw-bold">Matricule</label>
                                <input type="text" name="matricule" value="{{ $formateur->matricule }}" class="form-control modern-select w-100" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small text-uppercase fw-bold">Spécialité</label>
                                <input type="text" name="specialite" value="{{ $formateur->specialite }}" class="form-control modern-select w-100" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small text-uppercase fw-bold">Email</label>
                                <input type="email" name="email" value="{{ $formateur->email }}" class="form-control modern-select w-100" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small text-uppercase fw-bold">Téléphone</label>
                                <input type="text" name="telephone" value="{{ $formateur->telephone }}" class="form-control modern-select w-100">
                            </div>
                            <div class="col-12">
                                <label class="form-label text-muted small text-uppercase fw-bold">Salle Préférée</label>
                                <select name="salle_id" class="form-select modern-select w-100">
                                    <option value="">Aucune salle spécifique</option>
                                    @foreach($salles as $s)
                                        <option value="{{ $s->id }}" {{ $formateur->salle_id == $s->id ? 'selected' : '' }}>{{ $s->code }} - {{ $s->type }}</option>
                                    @endforeach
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
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="background: rgba(20,20,20,0.95); backdrop-filter: blur(25px); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; box-shadow: 0 25px 50px rgba(0,0,0,0.5);">
                <div class="modal-header border-0 pb-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold fs-4 text-white">Ajouter un <span style="color: var(--cmc-cyan);">Formateur</span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="{{ route('formateurs.store') }}" method="POST" class="row g-4">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase fw-bold">Prénom</label>
                            <input type="text" name="prenom" class="form-control modern-select w-100" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase fw-bold">Nom</label>
                            <input type="text" name="nom" class="form-control modern-select w-100" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase fw-bold">Matricule</label>
                            <input type="text" name="matricule" class="form-control modern-select w-100" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase fw-bold">Spécialité</label>
                            <input type="text" name="specialite" class="form-control modern-select w-100" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase fw-bold">Email</label>
                            <input type="email" name="email" class="form-control modern-select w-100" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase fw-bold">Téléphone (Optionnel)</label>
                            <input type="text" name="telephone" class="form-control modern-select w-100">
                        </div>
                        <div class="col-12">
                            <label class="form-label text-muted small text-uppercase fw-bold">Salle Préférée</label>
                            <select name="salle_id" class="form-select modern-select w-100">
                                <option value="">Aucune salle spécifique</option>
                                @foreach($salles as $s)
                                    <option value="{{ $s->id }}">{{ $s->code }} - {{ $s->type }}</option>
                                @endforeach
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
