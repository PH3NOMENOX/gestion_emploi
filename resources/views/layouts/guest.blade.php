<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'GECMC') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('CMC.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        <script>
            const savedTheme = localStorage.getItem('theme') || 'dark';
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
        </script>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased min-h-[100dvh] min-h-screen guest-auth-body auth-guest-page">
        <button
            type="button"
            id="guestThemeToggle"
            class="guest-theme-toggle btn btn-sm d-inline-flex align-items-center gap-2 rounded-pill px-3 py-2"
            aria-label="Changer le thème"
        >
            <i class="bi bi-moon-stars" id="guestThemeIcon" aria-hidden="true"></i>
            <span class="d-none d-sm-inline small fw-semibold">Thème</span>
        </button>

        <div class="auth-guest-layout flex min-h-[100dvh] min-h-screen w-full flex-col {{ $narrow ? 'px-3 py-8 sm:px-6 sm:py-10 items-center justify-center' : 'px-2 py-4 sm:px-4 sm:py-6 items-stretch justify-start' }}">
            @if($showBrand)
                <div class="auth-guest-brand mb-6 w-full text-center sm:mb-8" style="max-width: 28rem;">
                    <a href="{{ route('home') }}" class="auth-guest-logo-link d-inline-flex align-items-center justify-content-center gap-3 text-decoration-none">
                        <span class="d-flex align-items-center gap-2">
                            <img src="{{ asset('CMC.png') }}" alt="CMC" class="auth-guest-logo-img" width="52" height="52" style="object-fit: contain;">
                            <img src="{{ asset('logo.png') }}" alt="OFPPT" class="auth-guest-logo-img auth-guest-logo-img--ofppt" width="56" height="32" style="object-fit: contain;">
                        </span>
                        <span class="d-flex flex-column align-items-start text-start">
                            <span class="fw-bold text-white fs-3 lh-1 tracking-tight">GECMC</span>
                            <span class="small text-muted mt-1">Gestion des emplois du temps</span>
                        </span>
                    </a>
                    <p class="mt-3 mb-0 small text-muted">Accès réservé au personnel habilité</p>
                </div>
            @endif

            @if($narrow)
                <div class="auth-guest-stack w-100 d-flex flex-column align-items-center" style="max-width: 28rem;">
                    <div class="auth-guest-card-shell w-100">
                        {{ $slot }}
                    </div>
                    <footer class="auth-guest-footer mt-6 text-center text-muted small px-2 sm:mt-8">
                        <span class="auth-guest-footer__line d-block opacity-75">Plateforme interne · Ne pas diffuser vos identifiants</span>
                        <span class="d-block mt-1 opacity-50">{{ config('app.name', 'GECMC') }}</span>
                    </footer>
                </div>
            @else
                <div class="auth-guest-wide w-100 mx-auto flex-grow-1 d-flex flex-column" style="max-width: 1440px;">
                    {{ $slot }}
                    @if ($showLayoutFooter ?? true)
                        <footer class="text-center text-muted small mt-auto pt-8 pb-2 opacity-75 px-2">
                            <a href="{{ route('home') }}" class="auth-forgot-link text-decoration-none me-2">Accueil</a>
                            ·
                            <a href="{{ route('login') }}" class="auth-forgot-link text-decoration-none ms-2">Connexion</a>
                            <span class="d-block mt-2 opacity-50">{{ config('app.name', 'GECMC') }}</span>
                        </footer>
                    @endif
                </div>
            @endif
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const btn = document.getElementById('guestThemeToggle');
                const icon = document.getElementById('guestThemeIcon');
                if (!btn || !icon) return;

                if (document.documentElement.getAttribute('data-bs-theme') === 'light') {
                    icon.classList.replace('bi-moon-stars', 'bi-sun-fill');
                }

                btn.addEventListener('click', () => {
                    const cur = document.documentElement.getAttribute('data-bs-theme');
                    const next = cur === 'dark' ? 'light' : 'dark';
                    document.documentElement.setAttribute('data-bs-theme', next);
                    localStorage.setItem('theme', next);
                    if (next === 'light') {
                        icon.classList.remove('bi-moon-stars');
                        icon.classList.add('bi-sun-fill');
                    } else {
                        icon.classList.remove('bi-sun-fill');
                        icon.classList.add('bi-moon-stars');
                    }
                });
            });
        </script>
        @stack('modals')
        @stack('scripts')
    </body>
</html>
