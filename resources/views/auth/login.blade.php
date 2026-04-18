<x-guest-layout>
    <div class="text-start mb-3">
        <a href="{{ route('home') }}" class="auth-forgot-link small fw-semibold text-decoration-none d-inline-flex align-items-center gap-1">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            Retour à l’accueil
        </a>
    </div>

    <header class="auth-login-header text-center mb-4 pb-4">
        <div class="d-flex justify-content-center mb-3">
            <div class="auth-login-logo-wrap d-inline-flex align-items-center justify-content-center rounded-4 p-2 p-sm-3">
                <img
                    src="{{ asset('CMC.png') }}"
                    alt="Logo CMC"
                    class="auth-login-logo"
                    width="72"
                    height="72"
                    style="object-fit: contain;"
                >
            </div>
        </div>
        <h1 class="auth-login-title h4 fw-bold text-white mb-0 d-inline-flex align-items-center justify-content-center gap-2 flex-wrap">
            <i class="bi bi-shield-lock-fill text-cmc fs-5" aria-hidden="true"></i>
            Connexion
        </h1>
    </header>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="auth-login-form" novalidate>
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label auth-login-label">Adresse e-mail</label>
            <div class="input-group auth-input-group">
                <span class="input-group-text" id="email-addon"><i class="bi bi-envelope" aria-hidden="true"></i></span>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    class="form-control modern-select @error('email') is-invalid @enderror"
                    placeholder="nom@etablissement.ma"
                    aria-describedby="email-addon"
                />
            </div>
            @error('email')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label auth-login-label">Mot de passe</label>
            <div class="input-group auth-input-group">
                <span class="input-group-text" id="password-addon"><i class="bi bi-key" aria-hidden="true"></i></span>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    class="form-control modern-select @error('password') is-invalid @enderror"
                    placeholder="••••••••"
                    aria-describedby="password-addon"
                />
            </div>
            @error('password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4 pt-1">
            <div class="form-check m-0">
                <input class="form-check-input auth-login-check" type="checkbox" name="remember" id="remember_me" value="1" {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label text-light small" for="remember_me">Rester connecté</label>
            </div>
            @if (Route::has('password.request'))
                <a class="auth-forgot-link small fw-medium text-nowrap" href="{{ route('password.request') }}">Mot de passe oublié ?</a>
            @endif
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-modern auth-login-submit py-2 py-sm-3 fw-semibold">
                <i class="bi bi-box-arrow-in-right me-2" aria-hidden="true"></i>Se connecter
            </button>
        </div>

        <p class="auth-login-footnote text-center text-muted small mt-4 mb-0 px-1">
            <i class="bi bi-info-circle me-1 opacity-75" aria-hidden="true"></i>
            En cas de difficulté, contactez le service informatique de votre établissement.
        </p>
    </form>
</x-guest-layout>
