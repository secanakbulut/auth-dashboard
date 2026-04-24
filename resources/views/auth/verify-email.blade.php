@extends('layout')

@section('title', 'verify your email')

@section('content')
    <section class="card">
        <h1>one more step</h1>
        <p class="muted">we sent a verification link to <strong>{{ auth()->user()->email }}</strong>. open it to finish setting up your account.</p>

        @if(session('resent'))
            <p class="ok">link sent again. check your inbox.</p>
        @endif

        <form action="{{ route('verification.send') }}" method="POST" class="form">
            @csrf
            <button type="submit" class="btn">resend the link</button>
        </form>

        <p class="muted center">
            wrong account?
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="link">log out</button>
            </form>
        </p>
    </section>
@endsection
