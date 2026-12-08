@extends('layouts.base')

@section('title', 'Sign in')

@push('styles')
<style>
    .login {
        min-height: 100vh;
        display: grid;
        grid-template-columns: minmax(320px, 44%) 1fr;
    }

    /* Left: navy brand panel */
    .login-brand {
        background: var(--navy);
        color: var(--white);
        padding: 40px 48px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
    }
    .login-brand .wordmark { font-size: 104px; }
    .login-brand .eyebrow {
        font-size: 12px;
        letter-spacing: 0.32em;
        text-transform: uppercase;
        color: var(--gold);
    }
    .login-brand .foot {
        font-size: 12px;
        color: rgba(255,255,255,.55);
    }

    /* Right: form */
    .login-form-wrap {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 48px 24px;
    }
    .login-form { width: 100%; max-width: 380px; }
    .login-form .eyebrow {
        font-size: 12px;
        letter-spacing: 0.28em;
        text-transform: uppercase;
        color: var(--gold);
        font-weight: 700;
    }
    .login-form h1 { font-size: 34px; margin: 8px 0 6px; }
    .login-form .sub { color: var(--muted); margin: 0 0 32px; }

    .field { margin-bottom: 18px; }
    .field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 7px;
    }
    .field input {
        width: 100%;
        font: inherit;
        color: var(--navy);
        background: var(--white);
        border: 1px solid var(--line);
        border-radius: 6px;
        padding: 12px 14px;
        outline: none;
        transition: border-color .15s ease, box-shadow .15s ease;
    }
    .field input:focus {
        border-color: var(--gold);
        box-shadow: 0 0 0 3px rgba(201,162,103,.22);
    }
    .field input.has-error { border-color: #B4442F; }

    .error {
        background: #FBEDE9;
        color: #8E2F1E;
        border-left: 3px solid #B4442F;
        padding: 10px 12px;
        border-radius: 4px;
        font-size: 14px;
        margin-bottom: 20px;
    }

    .row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin: 6px 0 26px;
        font-size: 14px;
    }
    .row label { display: inline-flex; align-items: center; gap: 8px; cursor: pointer; }
    .row input[type=checkbox] { accent-color: var(--navy); width: 16px; height: 16px; }

    .login-form .btn { width: 100%; padding: 14px; }

    @media (max-width: 860px) {
        .login { grid-template-columns: 1fr; }
        .login-brand { padding: 28px 24px 36px; gap: 36px; }
        .login-brand .wordmark { font-size: 64px; }
    }
</style>
@endpush

@section('body')
<main class="login">
    <section class="login-brand">
        <div class="eyebrow">Admin console</div>

        <div class="wordmark">
            <div class="letters">a<span>n</span>b</div>
            <div class="tag">real estate</div>
        </div>

        <div class="foot">&copy; {{ date('Y') }} ANB Real Estate</div>
    </section>

    <section class="login-form-wrap">
        <form class="login-form" method="POST" action="{{ route('login.attempt') }}">
            @csrf

            <div class="eyebrow">Admin</div>
            <h1>Sign in</h1>
            <p class="sub">Enter your admin email and password to continue.</p>

            @if ($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif

            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       autocomplete="username" required autofocus
                       class="{{ $errors->has('email') ? 'has-error' : '' }}">
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password"
                       autocomplete="current-password" required>
            </div>

            <div class="row">
                <label><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
            </div>

            <button type="submit" class="btn btn-gold">Sign in</button>
        </form>
    </section>
</main>
@endsection
