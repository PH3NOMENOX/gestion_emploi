<x-app-layout>
    <div class="container-fluid py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <h2 class="m-0 fw-bold display-6">Mes <span style="color: var(--cmc-cyan);">Séances</span></h2>
            <a href="{{ route('portail.calendrier') }}" class="btn btn-modern">
                <i class="bi bi-calendar3 me-2"></i>Vue calendrier
            </a>
        </div>

        <div class="island-card overflow-hidden">
            <div class="table-responsive p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-darker">
                        <tr>
                            <th class="ps-4 py-3 text-muted small fw-bold">Date</th>
                            <th class="py-3 text-muted small fw-bold">Horaire</th>
                            <th class="py-3 text-muted small fw-bold">Groupe</th>
                            <th class="py-3 text-muted small fw-bold">Salle</th>
                            <th class="pe-4 py-3 text-muted small fw-bold">Filière</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($seances as $seance)
                            <tr class="border-bottom border-secondary border-opacity-10">
                                <td class="ps-4 text-white fw-semibold">
                                    {{ $seance->date_seance->translatedFormat('l d F Y') }}
                                </td>
                                <td class="text-light small">
                                    {{ \Illuminate\Support\Str::substr($seance->heure_debut, 0, 5) }}
                                    – {{ \Illuminate\Support\Str::substr($seance->heure_fin, 0, 5) }}
                                </td>
                                <td>
                                    <span class="badge bg-dark border border-secondary text-light">{{ $seance->groupe->code }}</span>
                                </td>
                                <td class="text-light">{{ $seance->salle->code }}</td>
                                <td class="pe-4 text-muted">{{ $seance->groupe->filiere->nom }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted opacity-50">
                                    <i class="bi bi-inboxes fs-1 d-block mb-3"></i>
                                    Aucune séance enregistrée.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($seances->hasPages())
                <div class="p-3 border-top" style="border-color: var(--border-color);">
                    {{ $seances->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
