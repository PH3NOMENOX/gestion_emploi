@if (! $formateur)
    <div class="glass-filter-bar border border-warning border-opacity-50 mb-4" role="alert">
        <div class="d-flex gap-3 align-items-start">
            <i class="bi bi-exclamation-triangle-fill text-warning fs-4 shrink-0"></i>
            <div>
                <h3 class="h6 fw-bold text-white mb-1">Profil formateur incomplet</h3>
                <p class="text-muted small mb-0">
                    Aucune fiche formateur n’est liée à votre compte. Contactez l’administration pour associer votre compte utilisateur à votre fiche.
                </p>
            </div>
        </div>
    </div>
@else
    <div class="glass-filter-bar mb-4">
        <h3 class="h5 fw-bold text-white mb-1 d-flex align-items-center gap-2">
            <i class="bi bi-person-badge text-cmc"></i>
            Fiche formateur
        </h3>
        <p class="text-muted small mb-4">
            Ces informations sont gérées par l’administration. Pour toute modification (matricule, spécialité, salle préférée, etc.), adressez-vous au service concerné.
        </p>
        <div class="row g-3 g-lg-4">
            <div class="col-sm-6 col-lg-4">
                <div class="text-muted text-uppercase small fw-semibold mb-1">Matricule</div>
                <div class="text-white fw-semibold">{{ $formateur->matricule }}</div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="text-muted text-uppercase small fw-semibold mb-1">Nom complet</div>
                <div class="text-white fw-semibold">{{ $formateur->prenom }} {{ $formateur->nom }}</div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="text-muted text-uppercase small fw-semibold mb-1">Spécialité</div>
                <div class="text-white fw-semibold">{{ $formateur->specialite ?: '—' }}</div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="text-muted text-uppercase small fw-semibold mb-1">E-mail professionnel</div>
                <div class="text-white fw-semibold text-break">{{ $formateur->email ?: '—' }}</div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="text-muted text-uppercase small fw-semibold mb-1">Téléphone</div>
                <div class="text-white fw-semibold">{{ $formateur->telephone ?: '—' }}</div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="text-muted text-uppercase small fw-semibold mb-1">Salle préférée</div>
                <div class="text-white fw-semibold">
                    @if ($formateur->preferredSalle)
                        <span class="badge rounded-pill bg-dark border border-secondary text-light fw-semibold px-3 py-2">
                            {{ $formateur->preferredSalle->code }}
                        </span>
                    @else
                        —
                    @endif
                </div>
            </div>
        </div>
    </div>
@endif
