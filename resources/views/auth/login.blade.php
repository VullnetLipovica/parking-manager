@extends('layouts.app')

@section('title', 'Sign in | Parkside')

@section('content')
    <section class="auth-layout">
        <aside class="auth-poster"><p class="eyebrow">PARKSIDE / ACCESS</p><h1>Your next<br>stop is<br><span>sorted.</span></h1><div class="poster-route"><i></i><i></i><i></i><span>GATE A → SPACE B-14</span></div></aside>
        <div class="auth-card"><p class="eyebrow">WELCOME BACK</p><h2>Sign in.</h2><p class="muted">Pick up where you left off.</p>
            <form method="POST" action="{{ route('login.store') }}" class="form-stack">
                @csrf
                <label>Email address<input name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>@error('email')<small class="error">{{ $message }}</small>@enderror</label>
                <label>Password<input name="password" type="password" autocomplete="current-password" required>@error('password')<small class="error">{{ $message }}</small>@enderror</label>
                <label class="remember-row"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
                <button class="button button-dark button-wide" type="submit">Sign in <span>↗</span></button>
            </form>
            <p class="auth-switch">First time parking with us? <a href="{{ route('register') }}">Create a driver account</a></p>
            <p class="demo-hint">DEMO ATTENDANT · attendant@parkside.test · password</p>
        </div>
    </section>
@endsection
