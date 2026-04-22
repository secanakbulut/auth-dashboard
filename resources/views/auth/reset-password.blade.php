@extends('layout')

@section('title', 'reset password')

@section('content')
    <section class="card">
        <h1>pick a new password</h1>
        <p class="muted">at least 8 characters, mixed case, with a number.</p>

        <form action="{{ route('password.update') }}" method="POST" class="form">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <label>
                <span>email</span>
                <input type="email" name="email" value="{{ old('email', $email) }}" required>
                @error('email') <em class="err">{{ $message }}</em> @enderror
            </label>

            <label>
                <span>new password</span>
                <input type="password" name="password" required autofocus>
                @error('password') <em class="err">{{ $message }}</em> @enderror
            </label>

            <label>
                <span>confirm password</span>
                <input type="password" name="password_confirmation" required>
            </label>

            <button type="submit" class="btn">save new password</button>
        </form>
    </section>
@endsection
