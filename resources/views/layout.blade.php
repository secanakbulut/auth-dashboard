<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'auth dashboard')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <nav class="topbar">
        <a href="/" class="brand">auth.</a>
        <div class="nav-right">
            @auth
                <span class="muted">{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="link">log out</button>
                </form>
            @else
                <a href="{{ route('login') }}">log in</a>
                <a href="{{ route('register') }}" class="btn-small">sign up</a>
            @endauth
        </div>
    </nav>

    <main class="container">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="footer-inner">
            <span>&copy; {{ date('Y') }} Secan A.</span>
            <span class="footer-links">
                <a href="{{ route('terms') }}">terms</a>
                <a href="{{ route('privacy') }}">privacy</a>
                <a href="{{ route('imprint') }}">imprint</a>
            </span>
        </div>
    </footer>
</body>
</html>
