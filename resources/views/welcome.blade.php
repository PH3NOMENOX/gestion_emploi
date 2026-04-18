<x-guest-layout :narrow="false" :show-brand="false" :show-layout-footer="false">
    <div class="welcome-page">
        <nav class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 pb-3 border-bottom border-secondary border-opacity-25">
            <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-2 text-decoration-none">
                <img src="{{ asset('CMC.png') }}" alt="" width="40" height="40" class="rounded-2" style="object-fit: contain;">
                <span class="fw-bold text-white fs-5">GECMC</span>
            </a>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('public.emploi') }}" class="btn btn-sm rounded-pill px-3 btn-welcome-outline">
                    <i class="bi bi-calendar3 me-1"></i> Emploi du temps
                </a>
                <a href="{{ route('login') }}" class="btn btn-modern btn-sm rounded-pill px-3">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Connexion
                </a>
            </div>
        </nav>

        <div class="glass-filter-bar welcome-hero p-4 p-md-5 mb-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <p class="text-cmc small fw-bold text-uppercase mb-2 welcome-hero__kicker">OFPPT · Planning</p>
                    <h1 class="display-6 fw-bold text-white mb-3 welcome-hero__title">
                        Bienvenue sur <span class="text-cmc">GECMC</span>
                    </h1>
                    <p class="text-muted lead welcome-hero__lead mb-4">
                        Consultez l’emploi du temps de votre groupe sans compte, ou connectez-vous pour accéder à l’espace formateurs et à l’administration.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('public.emploi') }}" class="btn btn-modern px-4 py-2 rounded-pill">
                            <i class="bi bi-people me-2"></i>Choisir mon groupe
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-welcome-outline px-4 py-2 rounded-pill">
                            <i class="bi bi-shield-lock me-2"></i>Espace sécurisé
                        </a>
                    </div>
                </div>
                <div class="col-lg-5 text-center text-lg-end">
                    <div class="welcome-hero__panel d-inline-block p-4 rounded-4 text-start" style="background: var(--bg-darker); border: 1px solid var(--border-color); max-width: 20rem;">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <i class="bi bi-calendar-week fs-2 text-cmc"></i>
                            <div>
                                <div class="fw-bold text-white">Stagiaires</div>
                                <div class="small text-muted">Accès direct, sans login</div>
                            </div>
                        </div>
                        <p class="small text-muted mb-3">Sélectionnez votre filière et votre groupe pour afficher la semaine en cours (navigation par semaine incluse).</p>
                        <a href="{{ route('public.emploi') }}" class="btn btn-sm btn-welcome-outline w-100 rounded-pill">
                            Ouvrir l’emploi du temps
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 text-center text-md-start">
            <div class="col-md-4">
                <div class="glass-filter-bar p-4 h-100">
                    <i class="bi bi-mortarboard fs-3 text-cmc mb-2 d-block"></i>
                    <h3 class="h6 fw-bold text-white">Pédagogie</h3>
                    <p class="small text-muted mb-0">Emploi du temps aligné sur les créneaux officiels de la semaine.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-filter-bar p-4 h-100">
                    <i class="bi bi-shield-check fs-3 text-cmc mb-2 d-block"></i>
                    <h3 class="h6 fw-bold text-white">Données affichées</h3>
                    <p class="small text-muted mb-0">Consultation seule : cours, formateur et salle pour chaque créneau.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-filter-bar p-4 h-100">
                    <i class="bi bi-person-badge fs-3 text-cmc mb-2 d-block"></i>
                    <h3 class="h6 fw-bold text-white">Personnel</h3>
                    <p class="small text-muted mb-0">La connexion reste nécessaire pour modifier ou exporter les plannings.</p>
                </div>
            </div>
        </div>

        <footer class="welcome-footer mt-5 pt-4 pt-md-5 border-top border-secondary border-opacity-25">
            <div class="welcome-footer__main row g-4 g-lg-5 pb-4">
                <div class="col-12 col-lg-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <img src="{{ asset('CMC.png') }}" alt="" width="44" height="44" class="rounded-2" style="object-fit: contain;">
                        <img src="{{ asset('logo.png') }}" alt="OFPPT" width="72" height="36" class="welcome-footer__ofppt" style="object-fit: contain;">
                    </div>
                    <p class="welcome-footer__brand text-white fw-bold mb-1">{{ config('app.name', 'GECMC') }}</p>
                    <p class="text-muted small mb-0 lh-lg">
                        Plateforme de gestion centralisée des emplois du temps pour les établissements du réseau OFPPT.
                    </p>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <h4 class="welcome-footer__heading text-uppercase small fw-bold text-muted mb-3">Navigation</h4>
                    <ul class="list-unstyled small mb-0">
                        <li class="mb-2"><a href="{{ route('home') }}" class="welcome-footer__link">Accueil</a></li>
                        <li class="mb-2"><a href="{{ route('public.emploi') }}" class="welcome-footer__link">Emploi du temps</a></li>
                        <li class="mb-2"><a href="{{ route('login') }}" class="welcome-footer__link">Connexion</a></li>
                    </ul>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <h4 class="welcome-footer__heading text-uppercase small fw-bold text-muted mb-3">Accès</h4>
                    <ul class="list-unstyled small mb-0">
                        <li class="mb-2"><span class="text-light">Stagiaires</span> — consultation publique par groupe.</li>
                        <li class="mb-2"><span class="text-light">Formateurs / Admin</span> — authentification requise.</li>
                    </ul>
                </div>
                <div class="col-12 col-md-4 col-lg-3">
                    <h4 class="welcome-footer__heading text-uppercase small fw-bold text-muted mb-3">Support</h4>
                    <p class="text-muted small mb-2">
                        Pour toute assistance technique ou demande d’accès, adressez-vous au service informatique de votre établissement.
                    </p>
                    <p class="text-muted small mb-0">
                        <i class="bi bi-shield-lock text-cmc me-1"></i>
                        Ne communiquez jamais vos identifiants par e-mail ou téléphone.
                    </p>
                </div>
            </div>
            <div class="welcome-footer__bar d-flex flex-column flex-md-row align-items-center justify-content-between gap-2 py-3 px-3 rounded-3 small">
                <span class="text-muted mb-0">
                    © {{ date('Y') }} {{ config('app.name', 'GECMC') }} · Office de la formation professionnelle et de la promotion du travail
                </span>
                <span class="text-muted opacity-75">Version 1.0 · Usage interne</span>
            </div>
        </footer>
    </div>
</x-guest-layout>
