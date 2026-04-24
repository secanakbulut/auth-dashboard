@extends('layout')

@section('title', 'active sessions')

@section('content')
    <section class="dash">
        <header class="dash-head">
            <h1>active sessions</h1>
            <p class="muted">every browser currently signed in to your account.</p>
        </header>

        @if(session('status'))
            <p class="hint">{{ session('status') }}</p>
        @endif

        <ul class="session-list">
            @foreach($sessions as $row)
                <li class="session-row">
                    <div class="session-meta">
                        <strong>{{ $row->ip_address ?? 'unknown ip' }}</strong>
                        <span class="muted">{{ $row->user_agent ?? 'unknown device' }}</span>
                        <span class="muted">last active {{ \Carbon\Carbon::createFromTimestamp($row->last_activity)->diffForHumans() }}</span>
                    </div>
                </li>
            @endforeach
        </ul>
    </section>
@endsection
