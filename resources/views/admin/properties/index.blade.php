@extends('layouts.admin')

@section('title', 'Properties')
@section('heading', 'Properties')

@section('actions')
    <a href="{{ route('admin.properties.create') }}" class="btn btn-gold btn-sm">+ Add property</a>
@endsection

@push('styles')
<style>
    .tabs {
        display: flex;
        gap: 4px;
        flex-wrap: wrap;
        border-bottom: 1px solid var(--line);
        margin-bottom: 18px;
    }
    .tabs a {
        padding: 10px 14px;
        font-size: 14px;
        text-decoration: none;
        color: var(--muted);
        border-bottom: 2px solid transparent;
        margin-bottom: -1px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .tabs a:hover { color: var(--navy); }
    .tabs a.on { color: var(--navy); font-weight: 700; border-bottom-color: var(--gold); }
    .tabs .n {
        font-size: 11px;
        font-weight: 700;
        background: rgba(14,30,58,.07);
        border-radius: 999px;
        padding: 2px 8px;
    }
    .tabs a.pending-tab .n { background: var(--gold); color: var(--navy); }

    .search-row { display: flex; gap: 10px; margin-bottom: 18px; flex-wrap: wrap; }
    .search-row input {
        min-width: 300px;
        font: inherit;
        border: 1px solid var(--line);
        border-radius: 6px;
        padding: 9px 12px;
        background: var(--white);
        color: var(--navy);
        outline: none;
    }
    .search-row input:focus { border-color: var(--gold); box-shadow: 0 0 0 3px rgba(201,162,103,.22); }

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
    tr.is-pending td { background: rgba(201,162,103,.06); }

    .thumb { width: 76px; height: 54px; border-radius: 6px; object-fit: cover; display: block; background: var(--ivory); }
    .thumb-empty { width: 76px; height: 54px; border-radius: 6px; background: var(--ivory); border: 1px dashed var(--line); }
    .p-title { font-weight: 700; text-decoration: none; }
    .p-title:hover { color: #7A5A28; }
    .p-sub { font-size: 12px; color: var(--muted); margin-top: 2px; }
    .owner { font-size: 13px; }
    .owner a { color: inherit; }
    .nowrap { white-space: nowrap; }

    .pill-pending { background: var(--gold); color: var(--navy); }
    .pill-rejected { background: #FBEDE9; color: #8E2F1E; }
    .src { font-size: 11px; letter-spacing: .08em; text-transform: uppercase; color: var(--muted); margin-top: 6px; }

    .row-actions { display: flex; gap: 6px; justify-content: flex-end; align-items: center; flex-wrap: wrap; }
    .row-actions form { margin: 0; }
    .link-btn {
        font: inherit;
        font-size: 13px;
        background: none;
        border: 0;
        cursor: pointer;
        padding: 8px 6px;
        color: var(--muted);
    }
    .link-btn.danger { color: #A13A26; }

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
    @php($all = $counts->sum())

    <nav class="tabs">
        <a href="{{ route('admin.properties.index', array_filter(['search' => $search])) }}" class="{{ $status ? '' : 'on' }}">
            All <span class="n">{{ $all }}</span>
        </a>
        @foreach (\App\Models\Property::STATUSES as $key => $label)
            <a href="{{ route('admin.properties.index', array_filter(['status' => $key, 'search' => $search])) }}"
               class="{{ $status === $key ? 'on' : '' }} {{ $key === 'pending' && ($counts[$key] ?? 0) ? 'pending-tab' : '' }}">
                {{ $key === 'pending' ? 'Requests' : $label }} <span class="n">{{ $counts[$key] ?? 0 }}</span>
            </a>
        @endforeach
    </nav>

    <form method="GET" class="search-row">
        @if ($status)
            <input type="hidden" name="status" value="{{ $status }}">
        @endif
        <input type="search" name="search" value="{{ $search }}" placeholder="Search title, area, owner name or phone">
        <button type="submit" class="btn btn-navy btn-sm">Search</button>
        @if ($search !== '')
            <a href="{{ route('admin.properties.index', array_filter(['status' => $status])) }}" class="btn btn-ghost btn-sm">Clear</a>
        @endif
    </form>

    <div class="card">
        @if ($properties->isEmpty())
            <div class="empty">
                @if ($status === 'pending')
                    <strong>No listing requests</strong>
                    When an owner submits the "List your property" form on the website, it shows up here for you to review.
                @elseif ($search !== '')
                    <strong>Nothing found</strong>
                    No property matches "{{ $search }}".
                @else
                    <strong>No properties yet</strong>
                    Add one yourself, or wait for owners to submit theirs from the website.
                @endif
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th></th>
                            <th>Property</th>
                            <th>Price</th>
                            <th>Owner</th>
                            <th>Status</th>
                            <th>Received</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($properties as $p)
                            <tr class="{{ $p->status === 'pending' ? 'is-pending' : '' }}">
                                <td>
                                    @if ($p->coverUrl())
                                        <img class="thumb" src="{{ $p->coverUrl() }}" alt="">
                                    @else
                                        <div class="thumb-empty"></div>
                                    @endif
                                </td>
                                <td>
                                    <a class="p-title" href="{{ route('admin.properties.edit', $p) }}">{{ $p->title }}</a>
                                    <div class="p-sub">
                                        {{ $p->purposeLabel() }} · {{ $p->typeLabel() }} · {{ $p->location }}
                                        @if ($p->bedroomsLabel()) · {{ $p->bedroomsLabel() }} @endif
                                        @if ($p->isOffplan() && $p->developer) · {{ $p->developer }} @endif
                                        @if ($p->isOffplan() && $p->handover) · Handover {{ $p->handover }} @endif
                                        · {{ $p->images->count() }} {{ \Illuminate\Support\Str::plural('photo', $p->images->count()) }}
                                    </div>
                                </td>
                                <td class="nowrap">{{ $p->priceLabel() ?? '—' }}</td>
                                <td class="owner">
                                    @if ($p->owner_name || $p->owner_phone)
                                        {{ $p->owner_name }}<br>
                                        @if ($p->owner_phone)
                                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $p->owner_phone) }}">{{ $p->owner_phone }}</a>
                                        @endif
                                    @else
                                        <span style="color:var(--muted)">—</span>
                                    @endif
                                </td>
                                <td>
                                    @php($pillClass = ['published' => 'pill-live', 'pending' => 'pill-pending', 'rejected' => 'pill-rejected'][$p->status] ?? 'pill-draft')
                                    <span class="pill {{ $pillClass }}">
                                        {{ $p->status === 'published' ? 'Live' : $p->statusLabel() }}
                                    </span>
                                    <div class="src">{{ $p->source === 'website' ? 'From website' : 'Added by admin' }}</div>
                                </td>
                                <td class="nowrap">{{ $p->created_at->diffForHumans() }}</td>
                                <td>
                                    <div class="row-actions">
                                        @if ($p->status === 'pending')
                                            <form method="POST" action="{{ route('admin.properties.approve', $p) }}">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="btn btn-gold btn-sm">Approve</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.properties.reject', $p) }}">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="link-btn">Reject</button>
                                            </form>
                                        @endif
                                        <a href="{{ route('admin.properties.edit', $p) }}" class="btn btn-ghost btn-sm">
                                            {{ $p->status === 'pending' ? 'Review' : 'Edit' }}
                                        </a>
                                        <form method="POST" action="{{ route('admin.properties.destroy', $p) }}"
                                              onsubmit="return confirm('Delete this property and its photos? This can\'t be undone.');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="link-btn danger">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($properties->hasPages())
                <div class="pager">
                    <span>Showing {{ $properties->firstItem() }}–{{ $properties->lastItem() }} of {{ $properties->total() }}</span>
                    <div class="links">
                        @if ($properties->previousPageUrl())
                            <a href="{{ $properties->previousPageUrl() }}" class="btn btn-ghost btn-sm">← Previous</a>
                        @endif
                        @if ($properties->nextPageUrl())
                            <a href="{{ $properties->nextPageUrl() }}" class="btn btn-ghost btn-sm">Next →</a>
                        @endif
                    </div>
                </div>
            @endif
        @endif
    </div>
@endsection
