<x-app-layout>
<div class="container-fluid py-4">
    <!-- Header Island -->
    <div class="island-card mb-4 p-4 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="h4 mb-1 fw-bold">Gestion des Filières</h2>
            <p class="text-muted small mb-0">Définissez les troncs communs (1ère année) et leurs options (2ème année)</p>
        </div>
        <button class="btn btn-modern rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addFiliereModal">
            <i class="bi bi-plus-lg me-2"></i>Nouvelle Filière
        </button>
    </div>

    <!-- Alert Success -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                <div>{{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Table Island -->
    <div class="island-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Nom de la Filière</th>
                        <th>Code</th>
                        <th>Niveau</th>
                        <th>Type / Parent</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($filieres as $filiere)
                        <tr class="align-middle">
                            <td class="ps-4"><span class="text-muted small">#{{ $filiere->id }}</span></td>
                            <td>
                                <div class="fw-bold">{{ $filiere->nom }}</div>
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3">{{ $filiere->code ?? 'N/A' }}</span>
                            </td>
                            <td>
                                <span class="badge {{ $filiere->niveau == '1ère année' ? 'bg-info-subtle text-info' : 'bg-success-subtle text-success' }} rounded-pill px-3">
                                    {{ $filiere->niveau }}
                                </span>
                            </td>
                            <td>
                                @if($filiere->parent)
                                    <span class="text-muted small">
                                        <i class="bi bi-arrow-return-right me-1"></i>
                                        Option de : <strong>{{ $filiere->parent->nom }}</strong>
                                    </span>
                                @else
                                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3">Tronc Commun</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-2">
                                    <button class="btn-icon-modern" data-bs-toggle="modal" data-bs-target="#editFiliereModal{{ $filiere->id }}" title="Modifier">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <button class="btn-icon-modern text-danger" data-bs-toggle="modal" data-bs-target="#deleteFiliereModal{{ $filiere->id }}" title="Supprimer">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bi bi-folder-x fs-1 d-block mb-3"></i>
                                    Aucune filière trouvée.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Add Filiere -->
<div class="modal fade" id="addFiliereModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content island-card border-0">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Nouvelle Filière / Option</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('filieres.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Nom de la Filière</label>
                        <input type="text" name="nom" class="modern-input" placeholder="Ex: Développement Digital" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Code</label>
                        <input type="text" name="code" class="modern-input" placeholder="Ex: DD">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Niveau</label>
                        <select name="niveau" class="modern-select" required>
                            <option value="1ère année">1ère année (Tronc Commun)</option>
                            <option value="2ème année">2ème année (Option Spécialisée)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Filière Parente (Si Option 2ème année)</label>
                        <select name="parent_id" class="modern-select">
                            <option value="">Aucune (C'est un tronc commun)</option>
                            @foreach($parents as $parent)
                                <option value="{{ $parent->id }}">{{ $parent->nom }} ({{ $parent->code }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-modern rounded-pill px-4">Créer</button>
                </div>
            </form>
        </div>
    </div>
</div>

@foreach($filieres as $filiere)
    <!-- Modal Edit -->
    <div class="modal fade" id="editFiliereModal{{ $filiere->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content island-card border-0">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Modifier Filière</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('filieres.update', $filiere) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Nom de la Filière</label>
                            <input type="text" name="nom" class="modern-input" value="{{ $filiere->nom }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Code</label>
                            <input type="text" name="code" class="modern-input" value="{{ $filiere->code }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Niveau</label>
                            <select name="niveau" class="modern-select" required>
                                <option value="1ère année" {{ $filiere->niveau == '1ère année' ? 'selected' : '' }}>1ère année</option>
                                <option value="2ème année" {{ $filiere->niveau == '2ème année' ? 'selected' : '' }}>2ème année</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Filière Parente</label>
                            <select name="parent_id" class="modern-select">
                                <option value="">Aucune</option>
                                @foreach($parents as $parent)
                                    @if($parent->id != $filiere->id)
                                        <option value="{{ $parent->id }}" {{ $filiere->parent_id == $parent->id ? 'selected' : '' }}>
                                            {{ $parent->nom }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-modern rounded-pill px-4">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Delete -->
    <div class="modal fade" id="deleteFiliereModal{{ $filiere->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content island-card border-0 pink-border-hover">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-danger">Supprimer Filière</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="mb-0">Êtes-vous sûr de vouloir supprimer la filière <strong>{{ $filiere->nom }}</strong> ?</p>
                    <p class="text-muted small mt-2">Cette action supprimera également toutes les options de 2ème année associées.</p>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">Annuler</button>
                    <form action="{{ route('filieres.destroy', $filiere) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger rounded-pill px-4">Supprimer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach

</x-app-layout>

<style>
    .pink-border-hover:hover {
        box-shadow: 0 0 15px rgba(231, 76, 60, 0.2) !important;
        border: 1px solid #e74c3c !important;
    }
</style>
