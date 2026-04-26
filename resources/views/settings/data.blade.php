@extends('layout')

@section('title', 'your data')

@section('content')
    <section class="settings">
        <header class="dash-head">
            <h1>your data</h1>
            <p class="muted">two things you can do here. take a copy, or remove yourself.</p>
        </header>

        <div class="settings-card">
            <h2>download a copy</h2>
            <p class="muted">a json file with the bits we keep on you. no password hash.</p>
            <a href="{{ route('settings.export') }}" class="btn">download my data (json)</a>
        </div>

        <div class="settings-card danger">
            <h2>delete my account</h2>
            <p class="muted">this wipes your row from the users table. there is no undo. confirm with your current password.</p>

            <form action="{{ route('settings.delete') }}" method="POST" class="form">
                @csrf
                <label>
                    current password
                    <input type="password" name="current_password" required autocomplete="current-password">
                    @error('current_password')<em class="err">{{ $message }}</em>@enderror
                </label>
                <button type="submit" class="btn-danger" onclick="return confirm('really delete your account?');">delete my account</button>
            </form>
        </div>
    </section>
@endsection
