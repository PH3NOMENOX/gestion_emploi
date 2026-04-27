<x-guest-layout>
    <div class="text-start mb-3">
        <a href="{{ route('login') }}" class="auth-forgot-link small fw-semibold text-decoration-none d-inline-flex align-items-center gap-1">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            Retour à la connexion
        </a>
    </div>

    <header class="auth-login-header text-center mb-4 pb-4">
        <div class="d-flex justify-content-center mb-3">
            <div class="d-inline-flex align-items-center justify-content-center">
                <img
                    src="{{ asset('CMC.png') }}"
                    alt="Logo CMC"
                    class="auth-login-logo"
                    width="120"
                    height="120"
                    style="object-fit: contain;"
                >
            </div>
        </div>
        <h1 class="auth-login-title h4 fw-bold text-white mb-0 d-inline-flex align-items-center justify-content-center gap-2 flex-wrap">
            Mot de passe oublié
        </h1>
    </header>

    <div class="mb-4 text-center text-muted small">
        {{ __('Veuillez saisir votre adresse e-mail. Nous vous enverrons un lien de réinitialisation pour choisir un nouveau mot de passe.') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="auth-login-form" novalidate>
        @csrf

        <!-- Email Address -->
        <div class="mb-4">
            <label for="email" class="form-label auth-login-label">Adresse e-mail</label>
            <div class="input-group auth-input-group">
                <span class="input-group-text"><i class="bi bi-envelope" aria-hidden="true"></i></span>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    class="form-control modern-select @error('email') is-invalid @enderror"
                    placeholder="nom@etablissement.ma"
                />
            </div>
            @error('email')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-modern auth-login-submit py-3 fw-semibold">
                <i class="bi bi-envelope-forward me-2" aria-hidden="true"></i>Envoyer le lien
            </button>
        </div>

        <div class="mt-4 text-center">
            <a href="{{ route('login') }}" class="auth-forgot-link small fw-medium">Retour à la connexion</a>
        </div>
    </form>
</x-guest-layout>
