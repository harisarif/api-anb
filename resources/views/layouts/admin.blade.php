@extends('layouts.base')

@push('styles')
<style>
    .shell { min-height: 100vh; display: grid; grid-template-columns: 252px 1fr; }

    /* Sidebar */
    .side {
        background: var(--navy);
        color: var(--white);
        display: flex;
        flex-direction: column;
        padding: 28px 18px 20px;
        position: sticky;
        top: 0;
        /* height: 100vh; */
    }
    .side .wordmark { font-size: 40px; padding: 0 10px; margin-bottom: 40px; }

    .nav { display: flex; flex-direction: column; gap: 2px; flex: 1; }
    .nav-label {
        font-size: 11px;
        letter-spacing: 0.24em;
        text-transform: uppercase;
        color: rgba(255,255,255,.45);
        padding: 0 12px 10px;
    }
    .nav a, .nav span.item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 11px 12px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        color: rgba(255,255,255,.82);
        border-left: 3px solid transparent;
    }
    .nav a:hover { background: rgba(255,255,255,.06); color: var(--white); }
    .nav a.active {
        background: rgba(201,162,103,.12);
        border-left-color: var(--gold);
        color: var(--white);
    }
    .nav span.item { color: rgba(255,255,255,.4); cursor: default; }
    .badge {
        min-width: 22px;
        height: 22px;
        padding: 0 7px;
        border-radius: 999px;
        background: var(--gold);
        color: var(--navy);
        font-size: 12px;
        font-weight: 700;
        display: inline-grid;
        place-items: center;
    }
    .soon {
        font-size: 10px;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: var(--gold);
        opacity: .8;
    }

    .me {
        border-top: 1px solid rgba(255,255,255,.12);
        padding: 16px 12px 0;
        font-size: 13px;
    }
    .me .name { font-weight: 700; }
    .me .email { color: rgba(255,255,255,.55); word-break: break-all; }
    .me form { margin-top: 12px; }
    .me button {
        font: inherit;
        font-size: 13px;
        background: none;
        border: 1px solid rgba(201,162,103,.6);
        color: var(--gold-light);
        padding: 7px 14px;
        border-radius: 6px;
        cursor: pointer;
    }
    .me button:hover { background: rgba(201,162,103,.12); }

    /* Main */
    .main { padding: 36px 44px 56px; min-width: 0; }
    .topbar {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        padding-bottom: 22px;
        margin-bottom: 30px;
        border-bottom: 1px solid var(--line);
    }
    .topbar h1 { font-size: 28px; }
    .topbar .date { color: var(--muted); font-size: 13px; }
    .topbar-right { display: flex; align-items: center; gap: 18px; }

    .flash {
        background: #EEF3EA;
        color: #2F5A2A;
        border-left: 3px solid #5B8A4F;
        padding: 11px 14px;
        border-radius: 4px;
        font-size: 14px;
        margin-bottom: 22px;
    }

    /* Shared admin building blocks */
    .btn-navy { background: var(--navy); color: var(--white); }
    .btn-navy:hover { background: #1B2F55; }
    .btn-ghost {
        background: transparent;
        color: var(--navy);
        border: 1px solid var(--line);
    }
    .btn-ghost:hover { border-color: var(--navy); }
    .btn-sm { padding: 8px 14px; font-size: 13px; }

    .card {
        background: var(--white);
        border: 1px solid var(--line);
        border-radius: 10px;
    }

    .field { margin-bottom: 18px; }
    .field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 7px;
    }
    .field .hint { font-size: 12px; color: var(--muted); margin-top: 6px; }
    .field input[type=text],
    .field input[type=search],
    .field input[type=datetime-local],
    .field select,
    .field textarea {
        width: 100%;
        font: inherit;
        color: var(--navy);
        background: var(--white);
        border: 1px solid var(--line);
        border-radius: 6px;
        padding: 11px 13px;
        outline: none;
    }
    .field textarea { resize: vertical; min-height: 90px; }
    .field input:focus, .field select:focus, .field textarea:focus {
        border-color: var(--gold);
        box-shadow: 0 0 0 3px rgba(201,162,103,.22);
    }
    .field-error { color: #A13A26; font-size: 13px; margin-top: 6px; }

    .pill {
        display: inline-block;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        padding: 4px 9px;
        border-radius: 999px;
    }
    .pill-live { background: rgba(201,162,103,.18); color: #7A5A28; }
    .pill-draft { background: rgba(14,30,58,.07); color: var(--muted); }
    .pill-scheduled { background: rgba(14,30,58,.9); color: var(--gold-light); }

    @media (max-width: 860px) {
        .shell { grid-template-columns: 1fr; }
        .side { position: static; height: auto; padding: 18px; }
        .side .wordmark { font-size: 30px; margin-bottom: 18px; }
        .nav { flex-direction: row; flex-wrap: wrap; }
        .nav-label { display: none; }
        .me { margin-top: 12px; }
        .main { padding: 24px 18px 40px; }
    }
</style>
@endpush

@section('body')
<div class="shell">
    <aside class="side">
        <div class="wordmark">
            <div class="letters">a<span>n</span>b</div>
        </div>

        <nav class="nav">
            <div class="nav-label">Manage</div>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
            @php($pendingListings = \App\Models\Property::where('status', 'pending')->count())
            <a href="{{ route('admin.properties.index') }}" class="{{ request()->routeIs('admin.properties.*') ? 'active' : '' }}">
                Properties
                @if ($pendingListings)
                    <span class="badge" title="{{ $pendingListings }} waiting for review">{{ $pendingListings }}</span>
                @endif
            </a>
            <a href="{{ route('admin.blogs.index') }}" class="{{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}">Blogs</a>
            <span class="item">Enquiries <span class="soon">Soon</span></span>
            <span class="item">Agents <span class="soon">Soon</span></span>
            <span class="item">Settings <span class="soon">Soon</span></span>
        </nav>

        <div class="me">
            <div class="name">{{ auth()->user()->name }}</div>
            <div class="email">{{ auth()->user()->email }}</div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Log out</button>
            </form>
        </div>
    </aside>

    <main class="main">
        <div class="topbar">
            <h1>@yield('heading')</h1>
            <div class="topbar-right">
                @yield('actions')
                <div class="date">{{ now()->format('l, j F Y') }}</div>
            </div>
        </div>

        @if (session('status'))
            <div class="flash">{{ session('status') }}</div>
        @endif

        @yield('content')
    </main>
</div>
@endsection
