@extends('layout')

@section('title', 'status')

@section('content')
    <section class="status-wrap">
        <header class="status-head">
            <h1>system status</h1>
            <p class="muted">a quick look at what is running. same data as <code>/health</code>, just easier to read.</p>
        </header>

        <article class="status-card">
            <div class="status-row">
                <span class="status-label">app</span>
                <span class="pill {{ $db === 'ok' ? 'pill-ok' : 'pill-down' }}">
                    {{ $db === 'ok' ? 'ok' : 'degraded' }}
                </span>
            </div>

            <ul class="status-list">
                <li>
                    <span>version</span>
                    <strong>{{ $version }}</strong>
                </li>
                <li>
                    <span>database</span>
                    <strong>{{ $db }}</strong>
                </li>
                <li>
                    <span>server time</span>
                    <strong>{{ $time }}</strong>
                </li>
            </ul>
        </article>

        <p class="muted small">
            json version: <a href="/health"><code>/health</code></a>
        </p>
    </section>
@endsection
