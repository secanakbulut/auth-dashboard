@extends('layout')

@section('title', 'log in')

@section('content')
    <section class="card">
        <h1>welcome back</h1>
        <p class="muted">log in to keep going.</p>

        @if (session('status'))
            <p class="muted">{{ session('status') }}</p>
        @endif

        <form action="{{ route('login') }}" method="POST" class="form">
            @csrf

            <label>
                <span>email</span>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus>
                @error('email') <em class="err">{{ $message }}</em> @enderror
            </label>

            <label>
                <span>password</span>
                <input type="password" name="password" required>
                @error('password') <em class="err">{{ $message }}</em> @enderror
            </label>

            <label class="row">
                <input type="checkbox" name="remember" value="1"> <span>remember me</span>
            </label>

            <button type="submit" class="btn">log in</button>

            <p class="muted center"><a href="{{ route('password.request') }}">forgot password?</a></p>
            <p class="muted center">no account? <a href="{{ route('register') }}">make one</a></p>
        </form>
    </section>
@endsection
