@extends('layout')

@section('title', 'privacy')

@section('content')
    <section class="legal">
        <h1>privacy</h1>
        <p class="muted">last updated 26 april 2026</p>

        <p>short version. this is a tiny project, i collect as little as i can, and i do not sell anything.</p>

        <h2>what i store</h2>
        <ul>
            <li>your email address, so you can log in and so i can contact you if i must</li>
            <li>your display name, the one you picked at sign up</li>
            <li>a bcrypt hash of your password, never the password itself</li>
            <li>the ip address of your last login and the time, for basic abuse checks</li>
        </ul>

        <h2>what i do not store</h2>
        <p>no analytics, no third party trackers, no advertising cookies. there is one session cookie so the login works, that is it.</p>

        <h2>how long i keep it</h2>
        <p>as long as your account exists. if you want it gone, email me and i will delete the row. login ip and timestamp are overwritten on the next login, so they are not a long history.</p>

        <h2>gdpr</h2>
        <p>under gdpr you can ask for a copy of your data, you can ask me to correct it, and you can ask me to delete it. write to the address below and i will get back to you within a few days.</p>

        <p>contact: <a href="mailto:dariusthegiant@gmail.com">dariusthegiant@gmail.com</a></p>
    </section>
@endsection
