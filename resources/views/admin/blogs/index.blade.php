@extends('layouts.admin')

@section('title', 'Blogs')
@section('heading', 'Blogs')

@section('actions')
    <a href="{{ route('admin.blogs.create') }}" class="btn btn-gold btn-sm">+ New post</a>
@endsection

@push('styles')
<style>
    .filters {
        display: flex;
        gap: 10px;
        align-items: flex-end;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }
    .filters .field { margin: 0; }
    .filters .field input { min-width: 260px; }

    .table-wrap { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; font-size: 14px; }
    th {
        text-align: left;
        font-size: 11px;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: var(--muted);
        font-weight: 600;
        padding: 14px 16px;
        border-bottom: 1px solid var(--line);
        white-space: nowrap;
    }
    td { padding: 14px 16px; border-bottom: 1px solid var(--line); vertical-align: middle; }
    tr:last-child td { border-bottom: 0; }

    .thumb {
        width: 64px; height: 44px;
        border-radius: 6px;
        object-fit: cover;
        background: var(--ivory);
        display: block;
    }
    .thumb-empty {
        width: 64px; height: 44px;
        border-radius: 6px;
        background: var(--ivory);
        border: 1px dashed var(--line);
    }
    .post-title { font-weight: 700; text-decoration: none; }
    .post-title:hover { color: #7A5A28; }
    .post-slug { font-size: 12px; color: var(--muted); }

    .row-actions { display: flex; gap: 8px; justify-content: flex-end; }
    .row-actions form { margin: 0; }
    .btn-danger-text {
        font: inherit;
        font-size: 13px;
        background: none;
        border: 0;
        color: #A13A26;
        cursor: pointer;
        padding: 8px 6px;
    }

    .empty { padding: 48px 24px; text-align: center; color: var(--muted); }
    .empty strong { display: block; color: var(--navy); font-size: 17px; margin-bottom: 6px; }

    .pager {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 16px;
        border-top: 1px solid var(--line);
        font-size: 13px;
        color: var(--muted);
    }
    .pager .links { display: flex; gap: 8px; }
</style>
@endpush

@section('content')
    <form method="GET" class="filters">
        <div class="field">
            <label for="search">Search</label>
            <input id="search" type="search" name="search" value="{{ $search }}" placeholder="Post title">
        </div>
        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">All</option>
                <option value="published" @selected($status === 'published')>Published</option>
                <option value="draft" @selected($status === 'draft')>Draft</option>
            </select>
        </div>
        <button type="submit" class="btn btn-navy btn-sm">Filter</button>
        @if ($search !== '' || $status)
            <a href="{{ route('admin.blogs.index') }}" class="btn btn-ghost btn-sm">Clear</a>
        @endif
    </form>

    <div class="card">
        @if ($blogs->isEmpty())
            <div class="empty">
                <strong>No blog posts yet</strong>
                @if ($search !== '' || $status)
                    Nothing matches that filter.
                @else
                    Write your first post and it will show up on the website once published.
                @endif
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th></th>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Publish date</th>
                            <th>Updated</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($blogs as $blog)
                            <tr>
                                <td>
                                    @if ($blog->cover_image)
                                        <img class="thumb" src="{{ $blog->coverUrl() }}" alt="">
                                    @else
                                        <div class="thumb-empty"></div>
                                    @endif
                                </td>
                                <td>
                                    <a class="post-title" href="{{ route('admin.blogs.edit', $blog) }}">{{ $blog->title }}</a>
                                    <div class="post-slug">/{{ $blog->slug }}</div>
                                </td>
                                <td>
                                    @if ($blog->isLive())
                                        <span class="pill pill-live">Live</span>
                                    @elseif ($blog->status === 'published')
                                        <span class="pill pill-scheduled">Scheduled</span>
                                    @else
                                        <span class="pill pill-draft">Draft</span>
                                    @endif
                                </td>
                                <td>{{ $blog->published_at?->format('j M Y, H:i') ?? '—' }}</td>
                                <td>{{ $blog->updated_at->diffForHumans() }}</td>
                                <td>
                                    <div class="row-actions">
                                        <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn-ghost btn-sm">Edit</a>
                                        <form method="POST" action="{{ route('admin.blogs.destroy', $blog) }}"
                                              onsubmit="return confirm('Delete this post? This can\'t be undone.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-danger-text">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($blogs->hasPages())
                <div class="pager">
                    <span>Showing {{ $blogs->firstItem() }}–{{ $blogs->lastItem() }} of {{ $blogs->total() }}</span>
                    <div class="links">
                        @if ($blogs->previousPageUrl())
                            <a href="{{ $blogs->previousPageUrl() }}" class="btn btn-ghost btn-sm">← Previous</a>
                        @endif
                        @if ($blogs->nextPageUrl())
                            <a href="{{ $blogs->nextPageUrl() }}" class="btn btn-ghost btn-sm">Next →</a>
                        @endif
                    </div>
                </div>
            @endif
        @endif
    </div>
@endsection
