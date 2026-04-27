@extends('layout')

@section('title', 'sign up')

@section('content')
    <section class="card">
        <h1>create an account</h1>
        <p class="muted">it takes ten seconds. mostly.</p>

        <form action="{{ route('register') }}" method="POST" class="form">
            @csrf

            <label>
                <span>your name</span>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus>
                @error('name') <em class="err">{{ $message }}</em> @enderror
            </label>

            <label>
                <span>email</span>
                <input type="email" name="email" value="{{ old('email') }}" required>
                @error('email') <em class="err">{{ $message }}</em> @enderror
            </label>

            <label>
                <span>password</span>
                <input type="password" name="password" required>
                <em class="hint">at least 8 chars, mix of upper, lower and a number.</em>
                @error('password') <em class="err">{{ $message }}</em> @enderror
            </label>

            <label>
                <span>confirm password</span>
                <input type="password" name="password_confirmation" required>
            </label>

            <label>
                <span>quick math: what is {{ $captcha['question'] }}?</span>
                <input type="text" name="captcha_answer" inputmode="numeric" required>
                <input type="hidden" name="captcha_token" value="{{ $captcha['token'] }}">
                @error('captcha_answer') <em class="err">{{ $message }}</em> @enderror
            </label>

            <button type="submit" class="btn">create account</button>

            <p class="muted center">already have one? <a href="{{ route('login') }}">log in here</a></p>
        </form>
    </section>
@endsection
