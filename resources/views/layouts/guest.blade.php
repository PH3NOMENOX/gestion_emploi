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

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased min-h-[100dvh] min-h-screen guest-auth-body">
        <div class="min-h-[100dvh] min-h-screen flex flex-col items-center justify-center px-4 py-10 sm:px-6">
            <div class="mb-8 text-center">
                <a href="/" class="inline-flex items-center justify-center rounded-2xl border border-[var(--border-color)] bg-[var(--bg-card)] px-6 py-4 shadow-lg backdrop-blur-xl transition hover:border-[var(--cmc-cyan)] hover:shadow-[0_8px_32px_rgba(49,172,193,0.15)]">
                    <x-application-logo class="h-14 w-auto max-w-[200px] fill-current text-[var(--text-muted)] sm:h-16" />
                </a>
                <p class="mt-4 max-w-sm text-sm text-[var(--text-muted)]">Gestion des emplois du temps — OFPPT</p>
            </div>

            <div
                class="w-full max-w-md rounded-[var(--app-radius)] border border-[var(--border-color)] bg-[var(--bg-card)] p-6 shadow-2xl backdrop-blur-xl sm:p-8"
                style="box-shadow: 0 25px 50px rgba(0,0,0,0.25);"
            >
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
