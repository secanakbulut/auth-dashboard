@extends('layout')

@section('title', 'home')

@section('content')
    <section class="hero">
        <h1>a small login app, with a math twist</h1>
        <p class="lead">register, log in, get a dashboard. nothing fancy, just clean php and laravel. there is a tiny math captcha on the way in and a number facts widget once you are inside.</p>

        <div class="cta-row">
            @guest
                <a href="{{ route('register') }}" class="btn">create an account</a>
                <a href="{{ route('login') }}" class="btn-ghost">i already have one</a>
            @else
                <a href="{{ route('dashboard') }}" class="btn">go to dashboard</a>
            @endguest
        </div>

        <ul class="bullets">
            <li>passwords are hashed with bcrypt, never stored as text</li>
            <li>login attempts are rate limited per email and ip</li>
            <li>csrf tokens are on every form, sql is parameterised</li>
            <li>math captcha on register, because bots cannot do mental math</li>
        </ul>
    </section>
@endsection
