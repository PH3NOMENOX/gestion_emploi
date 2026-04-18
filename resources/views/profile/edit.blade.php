<x-app-layout>
    @php
        $isFormateur = auth()->user()->role === 'formateur';
    @endphp

    <div class="container-fluid py-4 profile-edit-page">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <h1 class="h2 fw-bold text-white m-0">
                    @if ($isFormateur)
                        Mon profil
                    @else
                        Profil
                    @endif
                </h1>
                <p class="text-muted small mb-0 mt-2">
                    @if ($isFormateur)
                        Consultez votre fiche formateur et mettez à jour les paramètres de connexion de votre compte.
                    @else
                        Mettez à jour les informations de votre compte et votre mot de passe.
                    @endif
                </p>
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-12 col-xl-10 col-xxl-8">
                @if ($isFormateur)
                    @include('profile.partials.formateur-fiche', ['formateur' => $formateur])
                @endif

                <div class="glass-filter-bar mb-4">
                    @include('profile.partials.update-profile-information-form')
                </div>

                <div class="glass-filter-bar mb-4">
                    @include('profile.partials.update-password-form')
                </div>

                @unless ($isFormateur)
                    <div class="glass-filter-bar">
                        @include('profile.partials.delete-user-form')
                    </div>
                @endunless
            </div>
        </div>
    </div>
</x-app-layout>
