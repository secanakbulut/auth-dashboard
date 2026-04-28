@extends('layout')

@section('title', 'profile')

@section('content')
    <section class="dash">
        <header class="dash-head">
            <h1>your profile</h1>
            <p class="muted">edit your name, email, or password.</p>
        </header>

        @if(session('status'))
            <div class="flash">{{ session('status') }}</div>
        @endif

        <section class="insights-card">
            <header>
                <h2>account</h2>
                <p class="muted">name and email.</p>
            </header>

            <form action="/profile" method="POST" class="form">
                @csrf

                <label>
                    <span>name</span>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
                    @error('name') <em class="err">{{ $message }}</em> @enderror
                </label>

                <label>
                    <span>email</span>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                    @error('email') <em class="err">{{ $message }}</em> @enderror
                </label>

                <button type="submit" class="btn">save</button>
            </form>
        </section>

        <section class="insights-card" style="margin-top: 16px;">
            <header>
                <h2>change password</h2>
                <p class="muted">at least 8 chars, mixed case, with a number.</p>
            </header>

            <form action="/profile/password" method="POST" class="form">
                @csrf

                <label>
                    <span>current password</span>
                    <input type="password" name="current_password" required autocomplete="current-password">
                    @error('current_password') <em class="err">{{ $message }}</em> @enderror
                </label>

                <label>
                    <span>new password</span>
                    <input type="password" name="password" required autocomplete="new-password">
                    @error('password') <em class="err">{{ $message }}</em> @enderror
                </label>

                <label>
                    <span>confirm new password</span>
                    <input type="password" name="password_confirmation" required autocomplete="new-password">
                </label>

                <button type="submit" class="btn">change password</button>
            </form>
        </section>
    </section>
@endsection
