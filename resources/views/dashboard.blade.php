@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@push('styles')
<style>
    .hello {
        background: var(--navy);
        color: var(--white);
        border-radius: 10px;
        padding: 28px 30px;
        margin-bottom: 26px;
        position: relative;
        overflow: hidden;
    }
    .hello::after {
        content: "";
        position: absolute;
        left: 30px; right: 30px; bottom: 18px;
        height: 1px;
        background: rgba(201,162,103,.5);
    }
    .hello h2 { font-size: 22px; margin-bottom: 6px; }
    .hello p { margin: 0 0 14px; color: rgba(255,255,255,.72); max-width: 560px; }

    .tiles {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
    }
    .tile {
        background: var(--white);
        border: 1px solid var(--line);
        border-radius: 10px;
        padding: 20px 22px;
    }
    .tile .label {
        font-size: 12px;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: var(--muted);
        font-weight: 600;
    }
    .tile .value { font-size: 34px; font-weight: 700; margin: 6px 0 2px; }
    .tile .note { font-size: 13px; color: var(--muted); }
    .tile .bar { height: 3px; width: 36px; background: var(--gold); border-radius: 2px; margin-top: 14px; }
</style>
@endpush

@section('content')
    <section class="hello">
        <h2>Welcome back, {{ auth()->user()->name }}</h2>
        <p>Review listing requests from property owners, manage live properties and publish blog posts from here.</p>
    </section>

    <section class="tiles">
        <a class="tile" href="{{ route('admin.blogs.index') }}" style="text-decoration:none">
            <div class="label">Blog posts</div>
            <div class="value">{{ $blogCount }}</div>
            <div class="note">{{ $publishedCount }} live on the website</div>
            <div class="bar"></div>
        </a>
        <a class="tile" href="{{ route('admin.properties.index', ['status' => 'pending']) }}" style="text-decoration:none">
            <div class="label">Listing requests</div>
            <div class="value">{{ $pendingProperties }}</div>
            <div class="note">{{ $pendingProperties ? 'Waiting for your review' : 'All caught up' }}</div>
            <div class="bar"></div>
        </a>
        <a class="tile" href="{{ route('admin.properties.index', ['status' => 'published']) }}" style="text-decoration:none">
            <div class="label">Properties live</div>
            <div class="value">{{ $liveProperties }}</div>
            <div class="note">Shown on the website</div>
            <div class="bar"></div>
        </a>
        <div class="tile">
            <div class="label">Enquiries</div>
            <div class="value">&mdash;</div>
            <div class="note">Section not added yet</div>
            <div class="bar"></div>
        </div>
    </section>
@endsection
