<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title') · Practice admin</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-50!">
    <header class="border-b border-slate-200 bg-white">
        <div class="wrap flex min-h-18 items-center justify-between gap-3 py-3">
            <div class="flex items-center gap-3 font-bold tracking-tight">
                <span aria-hidden="true" class="brand-mark"><i></i><i></i></span>
                <span><span class="hidden sm:inline">Tareshwar Tutorials <span class="mx-2 font-normal text-slate-300">/</span></span> Practice admin</span>
            </div>
            <div class="flex items-center gap-5 text-sm">
                <span class="hidden text-slate-600 md:inline">{{ $email }}</span>
                <form method="POST" action="{{ route('practice-admin.logout', absolute: false) }}">
                    @csrf
                    <button class="rounded-lg border border-slate-200 px-3 py-2 font-semibold hover:bg-slate-100">Sign out</button>
                </form>
            </div>
        </div>
    </header>
    <nav aria-label="Admin navigation" class="border-b border-slate-200 bg-white">
        <div class="wrap flex flex-wrap gap-x-3 text-xs font-semibold sm:gap-x-6 sm:text-sm">
            <a href="{{ route('practice-admin.dashboard', absolute: false) }}"
               @if(request()->routeIs('practice-admin.dashboard')) aria-current="page" @endif
               class="border-b-2 border-transparent py-3 text-slate-600 hover:text-violet-800 aria-[current=page]:border-violet-600 aria-[current=page]:text-violet-800">Biology overview</a>
            <a href="{{ route('practice-admin.catalog.classes', absolute: false) }}"
               @if(request()->routeIs('practice-admin.catalog.*')) aria-current="page" @endif
               class="border-b-2 border-transparent py-3 text-slate-600 hover:text-violet-800 aria-[current=page]:border-violet-600 aria-[current=page]:text-violet-800">Manage catalog</a>
            <a href="{{ route('practice-admin.assignments.index', absolute: false) }}"
               @if(request()->routeIs('practice-admin.assignments.*')) aria-current="page" @endif
               class="border-b-2 border-transparent py-3 text-slate-600 hover:text-violet-800 aria-[current=page]:border-violet-600 aria-[current=page]:text-violet-800">Assignments</a>
            <a href="{{ route('practice-admin.results', absolute: false) }}"
               @if(request()->routeIs('practice-admin.results')) aria-current="page" @endif
               class="border-b-2 border-transparent py-3 text-slate-600 hover:text-violet-800 aria-[current=page]:border-violet-600 aria-[current=page]:text-violet-800">Results</a>
        </div>
    </nav>
    <main class="wrap py-6 sm:py-10">
        @isset($preview)
            @include('admin.practice.preview')
        @endisset
        @yield('content')
    </main>
</body>
</html>
