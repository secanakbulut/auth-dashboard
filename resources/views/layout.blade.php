<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'auth dashboard')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script>
        // run before first paint so the page never flashes the wrong theme
        (function () {
            try {
                var saved = localStorage.getItem('theme');
                if (saved === 'light' || saved === 'dark') {
                    document.documentElement.setAttribute('data-theme', saved);
                }
            } catch (e) {}
        })();
    </script>
</head>
<body>
    <nav class="topbar">
        <div class="nav-left">
            <a href="/" class="brand">auth.</a>
            <button type="button" class="theme-toggle" id="theme-toggle" aria-label="toggle theme">
                <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
                </svg>
                <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="4"/>
                    <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/>
                </svg>
            </button>
        </div>
        <div class="nav-right">
            @auth
                <span class="muted">{{ auth()->user()->name }}</span>
                @if(! auth()->user()->hasVerifiedEmail())
                    <a href="{{ route('verification.notice') }}" class="badge warn-badge">verify email</a>
                @endif
                <a href="{{ route('profile') }}">profile</a>
                <a href="{{ route('sessions.index') }}">sessions</a>
                <a href="{{ route('settings.data') }}">your data</a>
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
        @if(session('flash'))
            <div class="flash">{{ session('flash') }}</div>
        @endif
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

    <script>
        (function () {
            var btn = document.getElementById('theme-toggle');
            if (!btn) return;
            btn.addEventListener('click', function () {
                var current = document.documentElement.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
                var next = current === 'light' ? 'dark' : 'light';
                if (next === 'dark') {
                    document.documentElement.removeAttribute('data-theme');
                } else {
                    document.documentElement.setAttribute('data-theme', 'light');
                }
                try { localStorage.setItem('theme', next); } catch (e) {}
            });
        })();
    </script>
</body>
</html>
