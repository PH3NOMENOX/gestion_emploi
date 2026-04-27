<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>GECMC V1.0.0</title>

        <link rel="icon" type="image/png" href="{{ asset('CMC.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />
        
        <!-- Script Anti-flicker Theme -->
        <script>
            const savedTheme = localStorage.getItem('theme') || 'dark';
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
        </script>

        <!-- Global Bootstrap Integration for Uniform Theme -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            .sidebar-link {
                color: var(--text-muted);
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                border: 1px solid transparent;
                position: relative;
                overflow: hidden;
            }

            .sidebar-link::before {
                content: '';
                position: absolute;
                left: 0;
                top: 50%;
                transform: translateY(-50%);
                width: 4px;
                height: 0;
                background: var(--cmc-cyan);
                border-radius: 0 4px 4px 0;
                transition: all 0.3s ease;
                opacity: 0;
            }

            .sidebar-link:hover {
                background: rgba(49, 172, 193, 0.1) !important;
                color: var(--cmc-cyan) !important;
                transform: translateX(8px);
                border-color: rgba(49, 172, 193, 0.3);
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            }

            .sidebar-link:hover::before {
                height: 60%;
                opacity: 1;
            }

            .sidebar-link:hover i {
                transform: scale(1.3);
                color: var(--cmc-cyan);
                filter: drop-shadow(0 0 5px var(--cmc-cyan-glow));
            }

            .sidebar-active {
                background: linear-gradient(135deg, var(--cmc-cyan), #258899) !important;
                color: #ffffff !important;
                font-weight: 600;
                box-shadow: 0 10px 25px var(--cmc-cyan-glow);
                transform: translateX(8px);
                transition: all 0.3s ease;
            }

            [data-bs-theme="light"] .sidebar-active {
                background: linear-gradient(135deg, #1a8394, #126b7a) !important;
                box-shadow: 0 8px 20px rgba(34, 153, 173, 0.4);
                color: #ffffff !important;
            }

            .sidebar-active::before {
                height: 60%;
                opacity: 1 !important;
                background: #ffffff !important;
                box-shadow: 0 0 10px rgba(255,255,255,0.5);
            }

            [data-bs-theme="light"] .sidebar-active::before {
                background: #ffffff !important;
            }

            /* Light Mode Forced Legibility */
            [data-bs-theme="light"] .text-white, 
            [data-bs-theme="light"] .text-light,
            [data-bs-theme="light"] table td, 
            [data-bs-theme="light"] table th,
            [data-bs-theme="light"] h1, [data-bs-theme="light"] h2, [data-bs-theme="light"] h3, 
            [data-bs-theme="light"] h4, [data-bs-theme="light"] h5, [data-bs-theme="light"] h6,
            [data-bs-theme="light"] .modal-title {
                color: #101828 !important;
            }

            [data-bs-theme="light"] .text-muted {
                color: #475467 !important;
            }

            [data-bs-theme="light"] .bg-dark {
                background-color: #f8f9fa !important;
                color: #101828 !important;
            }

            [data-bs-theme="light"] .opacity-50 {
                opacity: 0.8 !important;
            }

            [data-bs-theme="light"] .island-card {
                background-color: #ffffff !important;
                box-shadow: 0 4px 20px rgba(0,0,0,0.05) !important;
            }

            [data-bs-theme="light"] .bg-darker {
                background-color: #f1f3f5 !important;
            }

            [data-bs-theme="light"] .table-hover tbody tr:hover {
                background-color: rgba(34, 153, 173, 0.05) !important;
            }

            /*
             | Menu latéral : s’applique même sans rebuild Vite (app.css).
             | — conteneur aside : pas d’arrondi sur tout le panneau
             | — liens / logo / boutons bas : coins arrondis (équivalent rounded-xl)
             */
            aside#appSidebar.island-sidebar {
                border-radius: 0 !important;
            }

            aside#appSidebar nav a,
            aside#appSidebar .sidebar-logo-container,
            aside#appSidebar button.sidebar-link {
                border-radius: 0.75rem !important;
            }

            .header-ofppt-logo {
                height: 2rem;
                width: auto;
                max-width: 5.5rem;
                object-fit: contain;
            }

            @media (min-width: 640px) {
                .header-ofppt-logo {
                    height: 2.25rem;
                    max-width: 6.5rem;
                }
            }

            /* Flatpickr Premium "Liquid Glass" Theme Override */
            .flatpickr-calendar {
                background: rgba(10, 10, 10, 0.75) !important;
                backdrop-filter: blur(30px) saturate(200%) !important;
                -webkit-backdrop-filter: blur(30px) saturate(200%) !important;
                border: 1px solid rgba(255, 255, 255, 0.12) !important;
                border-radius: 20px !important;
                box-shadow: 0 30px 100px rgba(0,0,0,0.6), inset 0 0 0 1px rgba(255,255,255,0.05) !important;
                padding: 12px !important;
                width: 315px !important;
            }

            .flatpickr-day.selected, .flatpickr-day.startRange, .flatpickr-day.endRange {
                background: linear-gradient(135deg, var(--cmc-cyan), #258899) !important;
                border-color: transparent !important;
                color: #fff !important;
                box-shadow: 0 8px 25px var(--cmc-cyan-glow) !important;
                border-radius: 10px !important;
                font-weight: 700 !important;
            }

            .flatpickr-day:hover, .flatpickr-day.prevMonthDay:hover, .flatpickr-day.nextMonthDay:hover {
                background: rgba(49, 172, 193, 0.25) !important;
                border-color: var(--cmc-cyan) !important;
                color: var(--cmc-cyan) !important;
            }

            .flatpickr-day.today {
                border-color: var(--cmc-cyan) !important;
                color: var(--cmc-cyan) !important;
                background: rgba(49, 172, 193, 0.1) !important;
                font-weight: 700 !important;
            }

            .flatpickr-months .flatpickr-month {
                background: transparent !important;
                color: #fff !important;
                fill: #fff !important;
            }

            .flatpickr-current-month {
                font-size: 1.1rem !important;
                font-weight: 600 !important;
                color: #fff !important;
            }

            .flatpickr-current-month .numInputWrapper input.cur-year {
                color: inherit !important;
                font-weight: 700 !important;
            }

            .flatpickr-current-month .flatpickr-monthDropdown-months {
                background: transparent !important;
                color: #fff !important;
                font-weight: 700 !important;
            }

            .flatpickr-weekdays {
                background: transparent !important;
                border-bottom: 1px solid rgba(255,255,255,0.08) !important;
                margin-bottom: 5px !important;
            }

            .flatpickr-weekday {
                color: var(--cmc-cyan) !important;
                font-weight: 800 !important;
                text-transform: uppercase !important;
                font-size: 0.75rem !important;
                opacity: 0.9 !important;
            }

            .flatpickr-day {
                color: rgba(255, 255, 255, 0.95) !important;
                border-radius: 10px !important;
                height: 38px !important;
                line-height: 38px !important;
            }

            .flatpickr-day.prevMonthDay, .flatpickr-day.nextMonthDay {
                color: rgba(255, 255, 255, 0.2) !important;
            }

            .flatpickr-monthDropdown-month {
                background: #0f0f0f !important;
                color: #fff !important;
            }

            .flatpickr-calendar.arrowTop:before, .flatpickr-calendar.arrowTop:after {
                border-bottom-color: rgba(255,255,255,0.1) !important;
            }

            /* Fix arrow buttons color */
            .flatpickr-next-month, .flatpickr-prev-month {
                color: #fff !important;
                fill: #fff !important;
            }

            /* Light Mode Adaptation: Fix the "White on White" problems */
            [data-bs-theme="light"] .flatpickr-calendar {
                background: rgba(255, 255, 255, 0.85) !important;
                backdrop-filter: blur(30px) saturate(200%) !important;
                border: 1px solid rgba(0,0,0,0.12) !important;
                box-shadow: 0 15px 40px rgba(0,0,0,0.12) !important;
            }
            [data-bs-theme="light"] .flatpickr-day { color: #1a1a1a !important; }
            [data-bs-theme="light"] .flatpickr-current-month,
            [data-bs-theme="light"] .flatpickr-current-month .numInputWrapper input.cur-year,
            [data-bs-theme="light"] .flatpickr-current-month .flatpickr-monthDropdown-months,
            [data-bs-theme="light"] .flatpickr-months .flatpickr-month {
                color: #1a1a1a !important;
                fill: #1a1a1a !important;
            }
            [data-bs-theme="light"] .flatpickr-monthDropdown-month { background: #fff !important; color: #1a1a1a !important; }
            [data-bs-theme="light"] .flatpickr-next-month, [data-bs-theme="light"] .flatpickr-prev-month {
                color: #333 !important;
                fill: #333 !important;
            }
            [data-bs-theme="light"] .flatpickr-day.prevMonthDay, [data-bs-theme="light"] .flatpickr-day.nextMonthDay {
                color: rgba(0,0,0,0.2) !important;
            }
        </style>
    </head>
    <body class="font-sans antialiased app-layout-root">
        <div class="min-h-[100dvh] min-h-screen flex min-w-0 relative items-stretch">
            <div id="sidebarBackdrop" class="lg:hidden" aria-hidden="true"></div>

            <!-- Sidebar -->
            <aside
                id="appSidebar"
                class="island-sidebar flex flex-col justify-between shrink-0 self-stretch
                    fixed z-[2100] top-0 bottom-0 left-0 w-[14.5rem] sm:w-56
                    transition-transform duration-300 ease-out
                    -translate-x-full
                    lg:relative lg:z-auto lg:inset-auto lg:top-auto lg:bottom-auto lg:left-auto lg:translate-x-0 lg:transform-none
                    lg:transition-[width,opacity,margin,padding,border-width] lg:duration-300
                    lg:w-60 lg:m-0"
                aria-label="Navigation principale"
            >
                <div class="p-3 sm:p-4">
                    <div class="flex items-center justify-start mb-6 sidebar-logo-container transition p-2 rounded-xl" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05);">
                        <div class="d-flex align-items-center justify-content-start" style="width: 54px; height: 38px;">
                            <img src="{{ asset('CMC.png') }}" alt="Logo CMC" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                        </div>
                        <div class="ms-2 min-w-0">
                            <div class="fw-bold text-white fs-5" style="letter-spacing: -0.5px; line-height: 1; font-family: 'Inter', sans-serif;">
                                Pôle <span style="color: var(--cmc-cyan);">DIA</span>
                            </div>
                            <div class="text-muted" style="font-size: 0.65rem; text-transform: uppercase; letter-spacing: 1px; margin-top: 2px;">Digital & IA</div>
                        </div>
                    </div>
                    <nav class="space-y-0.5 sm:space-y-1">
                        @if(auth()->user()->role === 'admin')
                        <a href="{{ route('dashboard') }}" class="block px-2.5 sm:px-3 py-2 rounded-xl text-sm sm:text-[0.9375rem] transition {{ request()->routeIs('dashboard') ? 'sidebar-active' : 'sidebar-link' }}">
                            <i class="bi bi-grid-1x2-fill me-2 small"></i>Tableau de bord
                        </a>
                        <a href="{{ route('calendrier.index') }}" class="block px-2.5 sm:px-3 py-2 rounded-xl text-sm sm:text-[0.9375rem] transition {{ request()->routeIs('calendrier.*') ? 'sidebar-active' : 'sidebar-link' }}">
                            <i class="bi bi-calendar3 me-2 small"></i>Calendrier
                        </a>
                        <a href="{{ route('seances.index') }}" class="block px-2.5 sm:px-3 py-2 rounded-xl text-sm sm:text-[0.9375rem] transition {{ request()->routeIs('seances.*') ? 'sidebar-active' : 'sidebar-link' }}">
                            <i class="bi bi-journal-bookmark-fill me-2 small"></i>Séances
                        </a>
                        <a href="{{ route('groupes.index') }}" class="block px-2.5 sm:px-3 py-2 rounded-xl text-sm sm:text-[0.9375rem] transition {{ request()->routeIs('groupes.*') ? 'sidebar-active' : 'sidebar-link' }}">
                            <i class="bi bi-people-fill me-2 small"></i>Groupes
                        </a>
                        <a href="{{ route('formateurs.index') }}" class="block px-2.5 sm:px-3 py-2 rounded-xl text-sm sm:text-[0.9375rem] transition {{ request()->routeIs('formateurs.*') ? 'sidebar-active' : 'sidebar-link' }}">
                            <i class="bi bi-person-badge-fill me-2 small"></i>Formateurs
                        </a>
                        <a href="{{ route('salles.index') }}" class="block px-2.5 sm:px-3 py-2 rounded-xl text-sm sm:text-[0.9375rem] transition {{ request()->routeIs('salles.*') ? 'sidebar-active' : 'sidebar-link' }}">
                            <i class="bi bi-door-open-fill me-2 small"></i>Salles
                        </a>
                        <a href="{{ route('filieres.index') }}" class="block px-2.5 sm:px-3 py-2 rounded-xl text-sm sm:text-[0.9375rem] transition {{ request()->routeIs('filieres.*') ? 'sidebar-active' : 'sidebar-link' }}">
                            <i class="bi bi-diagram-3-fill me-2 small"></i>Filières
                        </a>
                        <a href="{{ route('historique.index') }}" class="block px-2.5 sm:px-3 py-2 rounded-xl text-sm sm:text-[0.9375rem] transition {{ request()->routeIs('historique.*') ? 'sidebar-active' : 'sidebar-link' }}">
                            <i class="bi bi-clock-history me-2 small"></i>Historique
                        </a>
                        @elseif(auth()->user()->role === 'formateur')
                        <a href="{{ route('portail.dashboard') }}" class="block px-2.5 sm:px-3 py-2 rounded-xl text-sm sm:text-[0.9375rem] transition {{ request()->routeIs('portail.dashboard') ? 'sidebar-active' : 'sidebar-link' }}">
                            <i class="bi bi-grid-1x2-fill me-2 small"></i>Accueil
                        </a>
                        <a href="{{ route('portail.calendrier') }}" class="block px-2.5 sm:px-3 py-2 rounded-xl text-sm sm:text-[0.9375rem] transition {{ request()->routeIs('portail.calendrier') ? 'sidebar-active' : 'sidebar-link' }}">
                            <i class="bi bi-calendar3 me-2 small"></i>Mon calendrier
                        </a>
                        <a href="{{ route('portail.seances') }}" class="block px-2.5 sm:px-3 py-2 rounded-xl text-sm sm:text-[0.9375rem] transition {{ request()->routeIs('portail.seances') ? 'sidebar-active' : 'sidebar-link' }}">
                            <i class="bi bi-journal-bookmark-fill me-2 small"></i>Mes séances
                        </a>
                        <a href="{{ route('profile.edit') }}" class="block px-2.5 sm:px-3 py-2 rounded-xl text-sm sm:text-[0.9375rem] transition {{ request()->routeIs('profile.*') ? 'sidebar-active' : 'sidebar-link' }}">
                            <i class="bi bi-person-gear me-2 small"></i>Mon profil
                        </a>
                        @endif
                    </nav>
                </div>
                <div class="p-3 sm:p-4 border-t" style="border-color: var(--border-color);">
                    <div class="mb-3 text-xs font-semibold px-3" style="color: var(--cmc-cyan);">
                        {{ Auth::user()->name ?? 'Invité' }}
                    </div>
                    
                    <button id="themeToggle" class="w-full text-left px-3 py-2 sidebar-link transition d-flex align-items-center rounded-xl mb-1 text-sm">
                        <i class="bi bi-moon-stars me-2 small"></i> Thème
                    </button>
                    
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-2 sidebar-link transition d-flex align-items-center rounded-xl text-sm">
                            <i class="bi bi-box-arrow-right me-2 small"></i> Quitter
                        </button>
                    </form>
                </div>
            </aside>

            <!-- Page Content -->
            <main class="flex-1 min-w-0 min-h-0 flex flex-col overflow-x-hidden overflow-y-auto">
                <header class="app-chrome-header sticky top-0 flex shrink-0 items-center gap-3 px-3 py-2.5 sm:px-4 lg:px-4 lg:py-3">
                    <button
                        type="button"
                        id="sidebarToggle"
                        class="btn-icon-modern shrink-0"
                        aria-controls="appSidebar"
                        aria-expanded="false"
                        aria-label="Ouvrir le menu"
                    >
                        <i class="bi bi-list text-lg" id="sidebarToggleIcon" aria-hidden="true"></i>
                    </button>
                    <span class="truncate text-sm font-semibold tracking-tight lg:hidden" style="color: var(--text-primary);">
                        @if(auth()->user()->role === 'formateur')
                            Portail formateur
                        @else
                            GECMC
                        @endif
                    </span>
                    <span class="hidden truncate text-xs font-medium lg:inline" style="color: var(--text-muted);">
                        @if(auth()->user()->role === 'formateur')
                            Espace formateur
                        @else
                            Menu latéral
                        @endif
                    </span>
                    <div class="ms-auto flex shrink-0 items-center ps-2">
                        <img
                            src="{{ asset('logo.png') }}"
                            alt="OFPPT"
                            class="header-ofppt-logo"
                            width="120"
                            height="48"
                            loading="lazy"
                        >
                    </div>
                </header>
                <div class="app-page-shell flex-1">
                    {{ $slot }}
                </div>
            </main>
        </div>
        
        <!-- Script Bootstrap Global -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        
        <!-- Flatpickr for Premium Date Pickers -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/dark.css">
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
        <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/fr.js"></script>

        <!-- Script Theme Toggle + Sidebar -->
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const themeToggle = document.getElementById('themeToggle');
                if (themeToggle) {
                    const icon = themeToggle.querySelector('i');
                    
                    // Initial load icon state
                    if (document.documentElement.getAttribute('data-bs-theme') === 'light') {
                        icon.classList.remove('bi-moon-stars');
                        icon.classList.add('bi-sun-fill');
                    }

                    themeToggle.addEventListener('click', () => {
                        let currentTheme = document.documentElement.getAttribute('data-bs-theme');
                        let newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                        document.documentElement.setAttribute('data-bs-theme', newTheme);
                        localStorage.setItem('theme', newTheme);
                        
                        // Switch icon
                        if (newTheme === 'light') {
                            icon.classList.remove('bi-moon-stars');
                            icon.classList.add('bi-sun-fill');
                        } else {
                            icon.classList.remove('bi-sun-fill');
                            icon.classList.add('bi-moon-stars');
                        }
                    });
                }

                const sidebar = document.getElementById('appSidebar');
                const backdrop = document.getElementById('sidebarBackdrop');
                const toggleBtn = document.getElementById('sidebarToggle');
                const toggleIcon = document.getElementById('sidebarToggleIcon');
                const mqMobile = window.matchMedia('(max-width: 1023px)');

                const STORAGE_COLLAPSED = 'sidebarDesktopCollapsed';

                function isMobileLayout() {
                    return mqMobile.matches;
                }

                function readDesktopCollapsed() {
                    return localStorage.getItem(STORAGE_COLLAPSED) === '1';
                }

                function setDesktopCollapsed(collapsed) {
                    localStorage.setItem(STORAGE_COLLAPSED, collapsed ? '1' : '0');
                    document.body.classList.toggle('sidebar-desktop-collapsed', collapsed);
                    if (!isMobileLayout()) {
                        sidebar.setAttribute('aria-hidden', collapsed ? 'true' : 'false');
                    }
                }

                function closeMobileDrawer() {
                    document.body.classList.remove('is-sidebar-open');
                    sidebar.setAttribute('aria-hidden', 'true');
                    if (toggleBtn) {
                        toggleBtn.setAttribute('aria-expanded', 'false');
                        toggleBtn.setAttribute('aria-label', 'Ouvrir le menu');
                    }
                    syncToggleIcon();
                }

                function openMobileDrawer() {
                    document.body.classList.add('is-sidebar-open');
                    sidebar.setAttribute('aria-hidden', 'false');
                    if (toggleBtn) {
                        toggleBtn.setAttribute('aria-expanded', 'true');
                        toggleBtn.setAttribute('aria-label', 'Fermer le menu');
                    }
                    syncToggleIcon();
                }

                function syncToggleIcon() {
                    if (!toggleIcon) return;
                    toggleIcon.classList.remove(
                        'bi-list',
                        'bi-x-lg',
                        'bi-layout-sidebar',
                        'bi-layout-sidebar-inset-reverse'
                    );
                    if (isMobileLayout()) {
                        toggleIcon.classList.add(
                            document.body.classList.contains('is-sidebar-open') ? 'bi-x-lg' : 'bi-list'
                        );
                    } else {
                        toggleIcon.classList.add(
                            document.body.classList.contains('sidebar-desktop-collapsed')
                                ? 'bi-layout-sidebar-inset-reverse'
                                : 'bi-layout-sidebar'
                        );
                    }
                }

                if (sidebar && toggleBtn) {
                    if (!isMobileLayout() && readDesktopCollapsed()) {
                        document.body.classList.add('sidebar-desktop-collapsed');
                    }
                    if (isMobileLayout()) {
                        sidebar.setAttribute(
                            'aria-hidden',
                            document.body.classList.contains('is-sidebar-open') ? 'false' : 'true'
                        );
                    } else {
                        sidebar.setAttribute(
                            'aria-hidden',
                            document.body.classList.contains('sidebar-desktop-collapsed') ? 'true' : 'false'
                        );
                    }
                    syncToggleIcon();

                    toggleBtn.addEventListener('click', () => {
                        if (isMobileLayout()) {
                            if (document.body.classList.contains('is-sidebar-open')) {
                                closeMobileDrawer();
                            } else {
                                openMobileDrawer();
                            }
                        } else {
                            const next = !document.body.classList.contains('sidebar-desktop-collapsed');
                            setDesktopCollapsed(next);
                            toggleBtn.setAttribute(
                                'aria-label',
                                next ? 'Afficher le menu latéral' : 'Masquer le menu latéral'
                            );
                            syncToggleIcon();
                        }
                    });

                    backdrop?.addEventListener('click', () => {
                        if (isMobileLayout()) closeMobileDrawer();
                    });

                    sidebar.querySelectorAll('a[href]').forEach((link) => {
                        link.addEventListener('click', () => {
                            if (isMobileLayout()) closeMobileDrawer();
                        });
                    });

                    sidebar.querySelectorAll('button[type="submit"]').forEach((btn) => {
                        btn.addEventListener('click', () => {
                            if (isMobileLayout()) closeMobileDrawer();
                        });
                    });

                    document.addEventListener('keydown', (e) => {
                        if (e.key === 'Escape' && isMobileLayout() && document.body.classList.contains('is-sidebar-open')) {
                            closeMobileDrawer();
                        }
                    });

                    syncToggleIcon();
                }

                // Initialize Flatpickr globally for components with data-flatpickr
                function initFlatpickr() {
                    if (typeof flatpickr !== 'undefined') {
                        flatpickr("[data-flatpickr]", {
                            locale: "fr",
                            dateFormat: "Y-m-d",
                            altInput: true,
                            altFormat: "d/m/Y",
                            allowInput: true,
                            disableMobile: true,
                            monthSelectorType: 'dropdown',
                            appendTo: document.body,
                            onOpen: function(selectedDates, dateStr, instance) {
                                instance.calendarContainer.style.zIndex = "999999";
                            }
                        });
                    }
                }

                initFlatpickr();
                window.reinitFlatpickr = initFlatpickr;
            });
        </script>
    </body>
</html>
