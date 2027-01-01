<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Tareshwar Tutorials</title>
    <meta name="description" content="@yield('description')">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <meta property="og:title" content="@yield('title') | Tareshwar Tutorials">
    <meta property="og:description" content="@yield('description')">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="Tareshwar Tutorials">
    <meta property="og:image" content="{{ asset('images/study-desk.webp') }}">
    <link rel="icon" href="{{ asset('images/tab-icon.png') }}">
    @stack('head')
    <script>
        try { document.documentElement.dataset.theme = localStorage.getItem('notes-theme') || 'light'; } catch {}
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a href="#content" class="sr-only focus:not-sr-only">Skip to content</a>
    <header class="site-header">
        <div class="wrap header-inner">
            <x-brand/>
            <nav aria-label="Main navigation" id="primary-links" class="primary-links">
                <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>
                <x-class-links :active="request()->routeIs('notes.*') ? ($classLevel ?? $freeResource->class_level ?? null) : null"/>
                <a href="{{ route('practice.index') }}" @if(request()->routeIs('practice.*')) aria-current="page" @endif>Practice</a>
            </nav>
            <div class="header-actions">
                @unless(request()->routeIs('home', 'search'))
                    <a class="round-button" href="{{ route('search') }}" aria-label="Search notes"><x-icon name="search"/></a>
                @endunless
                <button class="round-button theme-button" type="button" aria-label="Dark mode" aria-pressed="false" hidden>
                    <x-icon name="moon"/><x-icon name="sun"/>
                </button>
                <button type="button" class="round-button menu-button" aria-expanded="false" aria-controls="primary-links" aria-label="Open navigation" hidden>
                    <x-icon name="menu"/><x-icon name="close"/>
                </button>
            </div>
        </div>
    </header>
    <main id="content" class="wrap grow">
        @yield('content')
    </main>
    <footer class="site-footer">
        <div class="wrap flex flex-wrap items-center gap-x-5 gap-y-3">
            <span class="mr-auto">© {{ date('Y') }} Tareshwar Tutorials</span>
            <a href="mailto:support@tareshwartutorials.com">Contact</a>
            <a href="{{ route('privacy') }}">Privacy</a>
            <a href="{{ route('terms') }}">Terms</a>
        </div>
    </footer>
</body>
</html>
