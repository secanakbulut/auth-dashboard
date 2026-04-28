@extends('layout')

@section('title', 'dashboard')

@section('content')
    <section class="dash">
        <header class="dash-head">
            <h1>hi {{ $user->name }}</h1>
            <p class="muted">good to see you. quick look at things.</p>
        </header>

        @if(session('verified'))
            <p class="ok">email verified. you are all set.</p>
        @endif

        <div class="grid">
            <div class="tile">
                <span class="tile-label">your account id</span>
                <span class="tile-value">#{{ $user->id }}</span>
            </div>
            <div class="tile">
                <span class="tile-label">people signed up</span>
                <span class="tile-value">{{ $userCount }}</span>
            </div>
            <div class="tile">
                <span class="tile-label">today</span>
                <span class="tile-value">{{ date('d M Y') }}</span>
            </div>
            <div class="tile">
                <span class="tile-label">email</span>
                <span class="tile-value tile-row">
                    <span class="email-text">{{ $user->email }}</span>
                    @if($user->hasVerifiedEmail())
                        <span class="badge ok-badge">verified</span>
                    @else
                        <span class="badge warn-badge">unverified</span>
                    @endif
                </span>
            </div>
        </div>

        <section class="insights-card">
            <header>
                <h2>number of the day: {{ $insightSource }}</h2>
                <p class="muted">your account id plus today, just for fun.</p>
            </header>

            <ul class="facts">
                <li><span>type</span><strong>{{ $insights['type'] }}</strong></li>
                <li><span>prime?</span><strong>{{ $insights['is_prime'] ? 'yes' : 'no' }}</strong></li>
                @if(!empty($insights['prime_factors']))
                    <li><span>prime factors</span><strong>{{ implode(' × ', $insights['prime_factors']) }}</strong></li>
                @endif
                <li><span>binary</span><strong>{{ $insights['binary'] }}</strong></li>
                <li><span>hex</span><strong>{{ $insights['hex'] }}</strong></li>
                <li><span>square root</span><strong>{{ $insights['square_root'] }}</strong></li>
                <li><span>squared</span><strong>{{ $insights['squared'] }}</strong></li>
                @if($insights['roman'])
                    <li><span>roman</span><strong>{{ $insights['roman'] }}</strong></li>
                @endif
            </ul>
        </section>

        <section class="logins-card">
            <header>
                <h2>recent logins</h2>
                <p class="muted">last five successful sign ins on this account.</p>
            </header>

            @if($recentLogins->isEmpty())
                <p class="muted small">nothing here yet, this is your first one.</p>
            @else
                <ul class="logins">
                    @foreach($recentLogins as $log)
                        <li>
                            <span class="logins-when">{{ $log['when']->diffForHumans() }}</span>
                            <span class="logins-meta">{{ $log['agent'] }} &middot; {{ $log['ip'] }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </section>
@endsection
