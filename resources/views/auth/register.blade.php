@extends('layouts.app')

@section('title', 'Create driver account | Parkside')

@section('content')
    <section class="auth-layout">
        <aside class="auth-poster"><p class="eyebrow">PARKSIDE / DRIVER</p><h1>Less circling.<br><span>More arriving.</span></h1><div class="poster-route"><i></i><i></i><i></i><span>YOUR SPACE IS AHEAD</span></div></aside>
        <div class="auth-card"><p class="eyebrow">START HERE</p><h2>Make it official.</h2><p class="muted">Create an account to reserve spaces and keep your passes handy.</p>
            <form method="POST" action="{{ route('register.store') }}" class="form-stack">
                @csrf
                <label>Your name<input name="name" type="text" value="{{ old('name') }}" autocomplete="name" required>@error('name')<small class="error">{{ $message }}</small>@enderror</label>
                <label>Email address<input name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>@error('email')<small class="error">{{ $message }}</small>@enderror</label>
                <label>Password<input name="password" type="password" autocomplete="new-password" required>@error('password')<small class="error">{{ $message }}</small>@enderror</label>
                <label>Confirm password<input name="password_confirmation" type="password" autocomplete="new-password" required></label>
                <button class="button button-dark button-wide" type="submit">Create account <span>↗</span></button>
            </form>
            <p class="auth-switch">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
        </div>
    </section>
@endsection
