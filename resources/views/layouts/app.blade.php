<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? 'Tache' }}</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    </head>
    <body>
        <div class="paper-app">
            <header class="app-header">
                <a href="{{ route('tasks.index') }}" class="brand-mark" aria-label="Tache dashboard">
                    <span class="brand-dark">TÂ</span><span class="brand-accent">CHE</span>
                </a>

                <div class="header-meta">
                    @yield('header_link')
                </div>
            </header>

            <main>
                @yield('content')
            </main>
        </div>

        @stack('modals')
    </body>
</html>
