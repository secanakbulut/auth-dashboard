@extends('layout')

@section('title', 'forgot password')

@section('content')
    <section class="card">
        <h1>forgot password</h1>
        <p class="muted">drop your email, we send a reset link.</p>

        @if (session('status'))
            <p class="muted">{{ session('status') }}</p>
        @endif

        <form action="{{ route('password.email') }}" method="POST" class="form">
            @csrf

            <label>
                <span>email</span>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus>
                @error('email') <em class="err">{{ $message }}</em> @enderror
            </label>

            <button type="submit" class="btn">send reset link</button>

            <p class="muted center">remembered it? <a href="{{ route('login') }}">log in</a></p>
        </form>
    </section>
@endsection
