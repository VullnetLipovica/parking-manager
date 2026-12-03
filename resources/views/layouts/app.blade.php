<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Parkside | Parking, without the circling')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <a class="brand" href="{{ route('home') }}"><img class="brand-logo" src="{{ asset('images/parkside.svg') }}" alt="Parkside"></a>
        <nav class="site-nav" aria-label="Main navigation">
            @auth
                <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Workspace</a>
                @if (auth()->user()->role === 'driver')
                    <a href="{{ route('reservations.create') }}">Find parking</a>
                @elseif (in_array(auth()->user()->role, ['admin', 'attendant']))
                    <a href="{{ route('staff.scanner') }}">Gate scanner</a>
                @endif
                <span class="site-user"><i>{{ substr(auth()->user()->name, 0, 1) }}</i>{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="nav-logout" type="submit">Sign out</button></form>
            @else
                <a href="{{ route('login') }}">Staff login</a>
                <a class="nav-cta" href="{{ route('register') }}">Driver sign up <span>↗</span></a>
            @endauth
        </nav>
    </header>
    @if (session('success'))
        <div class="flash" role="status">{{ session('success') }}</div>
    @endif
    @if (auth()->check())
        <div class="user-strip"><span>PARKSIDE / {{ strtoupper(auth()->user()->role) }} PORTAL</span><span>{{ now()->format('D, M j · g:i A') }}</span></div>
    @endif
    <main>
        @yield('content')
    </main>
    <footer class="site-footer"><a class="brand" href="{{ route('home') }}"><img class="brand-logo" src="{{ asset('images/parkside.svg') }}" alt="Parkside"></a><span>Less circling. More arriving.</span><span>© {{ date('Y') }} Parkside Parking</span></footer>
</body>
</html>
