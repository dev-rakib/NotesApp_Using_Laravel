<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <title>{{ $title ?? config('app.name', 'Notebook Pro') }}</title>
</head>
<body class="antialiased">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-50 focus:rounded-md focus:bg-white focus:px-3 focus:py-2 focus:text-sm focus:font-semibold focus:text-blue-700">
        Skip to content
    </a>

    <div class="app-shell">
        <header class="app-header">
            <div class="app-container flex items-center justify-between py-4 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="app-brand">Notebook Pro</a>
                <nav class="flex items-center gap-3 sm:gap-5">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'ui-nav-link ui-nav-link-active' : 'ui-nav-link' }}" @if (request()->routeIs('home')) aria-current="page" @endif>
                        Dashboard
                    </a>
                    <a href="{{ route('notes.index') }}" class="{{ request()->routeIs('notes.*') ? 'ui-nav-link ui-nav-link-active' : 'ui-nav-link' }}" @if (request()->routeIs('notes.*')) aria-current="page" @endif>
                        Notes
                    </a>
                    <a href="{{ route('notes.create') }}" class="ui-btn ui-btn-primary !py-2 !text-xs">New Note</a>
                </nav>
            </div>
        </header>

        @if (session('status'))
            <div class="app-container mt-4 sm:px-6 lg:px-8">
                <div class="ui-panel border-blue-100 bg-blue-50 px-4 py-3 text-sm font-semibold text-blue-700">
                    {{ session('status') }}
                </div>
            </div>
        @endif

        <main id="main-content">
            {{ $slot }}
        </main>

        <x-layouts.footer />
    </div>
</body>
</html>
