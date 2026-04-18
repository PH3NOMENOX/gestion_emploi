<x-app-layout>
    <div class="container-fluid py-4 h-100">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h2 class="m-0 fw-bold display-6">Tableau de <span style="color: var(--cmc-cyan);">Bord</span></h2>
        </div>

        @php
            $groupes = \App\Models\Groupe::count();
            $formateurs = \App\Models\Formateur::count();
            $salles = \App\Models\Salle::count();
            $seances = \App\Models\Seance::whereBetween('date_seance', [
                \Carbon\Carbon::now()->startOfWeek(\Carbon\Carbon::MONDAY)->format('Y-m-d'),
                \Carbon\Carbon::now()->endOfWeek(\Carbon\Carbon::SATURDAY)->format('Y-m-d')
            ])->count();
        @endphp

        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="glass-filter-bar text-center">
                    <i class="bi bi-people fs-1 text-cmc mb-3"></i>
                    <h3 class="display-5 fw-bold text-white mb-0">{{ $groupes }}</h3>
                    <p class="text-muted text-uppercase small mt-2 fw-semibold">Groupes</p>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="glass-filter-bar text-center">
                    <i class="bi bi-person-badge fs-1 text-info mb-3"></i>
                    <h3 class="display-5 fw-bold text-white mb-0">{{ $formateurs }}</h3>
                    <p class="text-muted text-uppercase small mt-2 fw-semibold">Formateurs</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="glass-filter-bar text-center">
                    <i class="bi bi-door-open fs-1 text-warning mb-3"></i>
                    <h3 class="display-5 fw-bold text-white mb-0">{{ $salles }}</h3>
                    <p class="text-muted text-uppercase small mt-2 fw-semibold">Salles</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="glass-filter-bar text-center" style="border-left: 4px solid var(--cmc-cyan);">
                    <i class="bi bi-calendar-event fs-1 text-cmc mb-3"></i>
                    <h3 class="display-5 fw-bold text-white mb-0">{{ $seances }}</h3>
                    <p class="text-muted text-uppercase small mt-2 fw-semibold">Séances cette semaine</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="glass-filter-bar h-100 placeholder-glow">
                    <div class="d-flex justify-content-between mb-4">
                        <h4 class="text-white fw-bold"><i class="bi bi-activity me-2 text-cmc"></i>Activité Récente</h4>
                    </div>
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-bar-chart display-1 opacity-25"></i>
                        <p class="mt-3">Graphiques d'occupation en cours de développement...</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-filter-bar h-100">
                    <h4 class="text-white fw-bold mb-4"><i class="bi bi-bell-fill me-2 text-warning"></i>Notifications système</h4>
                    <div class="alert alert-dark border-secondary text-light">
                        <strong>Système prêt.</strong> Aucune anomalie détectée sur les contraintes d'emplois du temps.
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
