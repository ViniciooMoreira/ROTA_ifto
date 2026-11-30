<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Rota IFTO')</title>
        <script>
            try {
                if (localStorage.getItem('rota-theme') === 'dark') {
                    document.documentElement.setAttribute('data-theme', 'dark');
                }
            } catch (e) {}
        </script>
        <link rel="icon" href="{{ asset('images/favicon-rota-ifto.png') }}?v=4" type="image/png" sizes="128x128">
        <link rel="apple-touch-icon" href="{{ asset('images/favicon-rota-ifto.png') }}?v=4">
        @stack('meta')
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="page">
        <a class="skip-link" href="#conteudo">Ir para o conteúdo</a>

        <header class="site-header">
            <div class="site-header-shapes" aria-hidden="true"></div>
            <div class="site-header-inner">
                <a class="brand" href="{{ route('home') }}">
                    <img class="brand-logo" src="{{ asset('images/logo-rota-ifto.png') }}" alt="" width="52" height="52">
                    <span class="visually-hidden">Rota IFTO</span>
                </a>
                <nav class="site-nav" aria-label="Seções">
                    <a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Início</a>
                    <a href="{{ route('events.index') }}" @if (request()->routeIs('events.index', 'events.show', 'events.guide')) aria-current="page" @endif>Eventos</a>
                    @if ($isAdmin)
                        <a href="{{ route('cities.index') }}" @if (request()->routeIs('cities.*')) aria-current="page" @endif>Cidades</a>
                        <form method="post" action="{{ route('admin.logout') }}" class="site-nav-logout">
                            @csrf
                            <button type="submit">Sair</button>
                        </form>
                    @endif
                </nav>
            </div>
            <div class="site-header-accent" aria-hidden="true"></div>
        </header>

        <main class="site-main" id="conteudo">
            @if (session('status'))
                <p class="notice" role="status">
                    {{ session('status') }}
                </p>
            @endif

            @yield('content')
        </main>

        <footer class="site-footer">
            <p>Rota IFTO · Guia do participante</p>
            <p>
                Dúvidas? IFTO Campus Paraíso do Tocantins ·
                <a href="tel:+556333610331" class="text-link">(63) 3361-0331</a> ·
                <a href="mailto:paraiso@ifto.edu.br" class="text-link">paraiso@ifto.edu.br</a> ·
                <a href="https://www.ifto.edu.br/paraiso" class="text-link" target="_blank" rel="noopener noreferrer">ifto.edu.br/paraiso</a>
            </p>
        </footer>

        <x-confirm-delete-dialog />

        <button
            type="button"
            class="theme-toggle"
            data-theme-toggle
            aria-pressed="false"
            aria-label="Ativar tema escuro"
            title="Ativar tema escuro"
        >
            <svg class="theme-toggle-icon theme-toggle-icon--sun" viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/>
                <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>
            </svg>
            <svg class="theme-toggle-icon theme-toggle-icon--moon" viewBox="0 0 24 24" aria-hidden="true">
                <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9z"/>
            </svg>
        </button>
    </body>
</html>
