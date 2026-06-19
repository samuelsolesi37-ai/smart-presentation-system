@extends('layouts.app')

@section('page-title', 'Hymns & Songs')

@section('content')

<div class="page-header">
    <div>
        <h4>Hymns & Songs</h4>
        <div class="breadcrumb-text">Manage your worship songs and hymns</div>
    </div>
    <a href="{{ route('hymns.create') }}" class="btn btn-danger btn-sm px-3">
        <i class="bi bi-plus-circle me-1"></i> Add Hymn
    </a>
</div>

<!-- Search & Filter -->
<div class="stat-card mb-4">
    <form method="GET" action="{{ route('hymns.index') }}">
        <div class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label">Search</label>
                <div class="input-group">
                    <span class="input-group-text border-end-0 bg-white">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input type="text" name="search"
                        class="form-control border-start-0"
                        placeholder="Search by title or author..."
                        value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label">Category</label>
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}"
                            {{ request('category') == $cat ? 'selected' : '' }}>
                            {{ $cat }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-danger w-100">
                    <i class="bi bi-search me-1"></i> Search
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Results -->
@if($hymns->count() > 0)

<div class="mb-3" style="font-size:0.82rem; color:#999;">
    Showing {{ $hymns->firstItem() }}–{{ $hymns->lastItem() }}
    of {{ $hymns->total() }} hymns
</div>

<div class="row g-3">
    @foreach($hymns as $i => $hymn)
    <div class="col-md-4 fade-in"
        style="animation-delay: {{ $i * 0.04 }}s">
        <div class="hymn-card">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="badge"
                    style="background:{{ match($hymn->category) {
                        'Worship'   => '#fff0f3',
                        'Praise'    => '#f0fff4',
                        'Hymn'      => '#f0f4ff',
                        'Prayer'    => '#fffbf0',
                        default     => '#f5f5f5'
                    } }};
                    color:{{ match($hymn->category) {
                        'Worship'   => '#e94560',
                        'Praise'    => '#198754',
                        'Hymn'      => '#0d6efd',
                        'Prayer'    => '#fd7e14',
                        default     => '#666'
                    } }};
                    font-size:0.7rem; padding: 4px 10px;">
                    {{ $hymn->category }}
                </span>
                <div class="dropdown">
                    <button class="btn btn-sm border-0 p-0 text-muted"
                        data-bs-toggle="dropdown">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0"
                        style="border-radius:10px; font-size:0.85rem;">
                        <li>
                            <a class="dropdown-item py-2"
                                href="{{ route('hymns.show', $hymn->id) }}">
                                <i class="bi bi-eye me-2 text-primary"></i>
                                View Lyrics
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item py-2"
                                href="{{ route('hymns.edit', $hymn->id) }}">
                                <i class="bi bi-pencil me-2 text-warning"></i>
                                Edit
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <form method="POST"
                                action="{{ route('hymns.destroy', $hymn->id) }}"
                                onsubmit="return confirm('Delete {{ addslashes($hymn->title) }}?')">
                                @csrf @method('DELETE')
                                <button class="dropdown-item py-2 text-danger">
                                    <i class="bi bi-trash me-2"></i> Delete
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>

            @if($hymn->hymn_number)
                <div style="font-size:0.7rem; color:#999; margin-bottom:2px;">
                    Hymn #{{ $hymn->hymn_number }}
                </div>
            @endif

            <h6 class="fw-bold mb-1" style="font-size:0.95rem;">
                {{ $hymn->title }}
            </h6>

            @if($hymn->author)
                <div class="text-muted mb-2" style="font-size:0.78rem;">
                    <i class="bi bi-person me-1"></i>{{ $hymn->author }}
                </div>
            @endif

            @if($hymn->verse1)
                <p class="text-muted mb-3"
                    style="font-size:0.8rem; line-height:1.5;">
                    {{ Str::limit($hymn->verse1, 90) }}
                </p>
            @endif

            <div class="d-flex gap-1 flex-wrap mb-3">
                @if($hymn->verse1)
                    <span class="badge bg-light text-muted"
                        style="font-size:0.68rem;">Verse 1</span>
                @endif
                @if($hymn->chorus)
                    <span class="badge bg-light text-muted"
                        style="font-size:0.68rem;">Chorus</span>
                @endif
                @if($hymn->verse2)
                    <span class="badge bg-light text-muted"
                        style="font-size:0.68rem;">Verse 2</span>
                @endif
                @if($hymn->verse3)
                    <span class="badge bg-light text-muted"
                        style="font-size:0.68rem;">Verse 3</span>
                @endif
                @if($hymn->verse4)
                    <span class="badge bg-light text-muted"
                        style="font-size:0.68rem;">Verse 4</span>
                @endif
                @if($hymn->verse5)
                    <span class="badge bg-light text-muted"
                        style="font-size:0.68rem;">Verse 5</span>
                @endif
                @if($hymn->verse6)
                    <span class="badge bg-light text-muted"
                        style="font-size:0.68rem;">Verse 6</span>
                @endif
                @if($hymn->bridge)
                    <span class="badge bg-light text-muted"
                        style="font-size:0.68rem;">Bridge</span>
                @endif
            </div>

            <a href="{{ route('hymns.show', $hymn->id) }}"
                class="btn btn-sm w-100"
                style="background:#fff0f3; color:#e94560;
                border:1px solid #ffd0d8; border-radius:8px;
                font-size:0.8rem;">
                <i class="bi bi-music-note me-1"></i> View Lyrics
            </a>
        </div>
    </div>
    @endforeach
</div>

<div class="mt-4">{{ $hymns->links() }}</div>

@else
<div class="stat-card text-center py-5">
    <i class="bi bi-music-note-beamed text-muted"
        style="font-size:3rem;"></i>
    <p class="text-muted mt-3 mb-3">No hymns found.</p>
    <a href="{{ route('hymns.create') }}"
        class="btn btn-danger btn-sm px-4">
        <i class="bi bi-plus me-1"></i> Add your first hymn
    </a>
</div>
@endif

@endsection