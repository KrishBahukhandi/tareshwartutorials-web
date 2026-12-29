<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="robots" content="noindex">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Tareshwar Tutorials</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <div class="wrap flex flex-wrap gap-4 items-center py-5">
            <x-brand/>
            @if(request()->routeIs('admin.*', 'password.change*'))
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-link">Sign out</button>
                </form>
            @endif
        </div>
    </header>
    <main class="wrap pb-16">
        @yield('content')
    </main>
</body>
</html>
