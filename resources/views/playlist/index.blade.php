@extends('layouts.app')

@section('page-title', 'Playlists')

@section('content')

<div class="page-header">
    <div>
        <h4>Playlists & Service Flow</h4>
        <div class="breadcrumb-text">Plan and manage your service sessions</div>
    </div>
    <a href="{{ route('playlist.create') }}" class="btn btn-danger btn-sm px-3">
        <i class="bi bi-plus-circle me-1"></i> New Playlist
    </a>
</div>

@if($playlists->count() > 0)

<div class="row g-3">
    @foreach($playlists as $i => $playlist)
    <div class="col-md-4 fade-in" style="animation-delay:{{ $i * 0.05 }}s">
        <div class="stat-card h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <span class="badge bg-{{ $playlist->status_color }} bg-opacity-10
                        text-{{ $playlist->status_color }}"
                        style="font-size:0.7rem; border-radius:6px;">
                        {{ ucfirst($playlist->status) }}
                    </span>
                    @if($playlist->service_date)
                        <span class="badge bg-light text-muted ms-1"
                            style="font-size:0.7rem; border-radius:6px;">
                            {{ $playlist->service_date->format('M d, Y') }}
                        </span>
                    @endif
                </div>
                <div class="dropdown">
                    <button class="btn btn-sm border-0 p-0 text-muted"
                        data-bs-toggle="dropdown">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0"
                        style="border-radius:10px; font-size:0.85rem;">
                        <li>
                            <a class="dropdown-item py-2"
                                href="{{ route('playlist.show', $playlist->id) }}">
                                <i class="bi bi-play-circle me-2 text-danger"></i> Run Playlist
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <form method="POST"
                                action="{{ route('playlist.destroy', $playlist->id) }}"
                                onsubmit="return confirm('Delete this playlist?')">
                                @csrf @method('DELETE')
                                <button class="dropdown-item py-2 text-danger">
                                    <i class="bi bi-trash me-2"></i> Delete
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>

            <h6 class="fw-bold mb-1">{{ $playlist->title }}</h6>

            @if($playlist->description)
                <p class="text-muted mb-3" style="font-size:0.8rem; line-height:1.5;">
                    {{ Str::limit($playlist->description, 80) }}
                </p>
            @endif

            <!-- Item count breakdown -->
            <div class="d-flex gap-2 flex-wrap mb-3">
                @php
                    $bibleCount = $playlist->items->where('item_type', 'bible')->count();
                    $hymnCount  = $playlist->items->where('item_type', 'hymn')->count();
                    $mediaCount = $playlist->items->where('item_type', 'media')->count();
                    $noteCount  = $playlist->items->where('item_type', 'note')->count();
                @endphp
                @if($bibleCount)
                    <span class="badge" style="background:#fff0f3; color:#e94560; font-size:0.68rem;">
                        <i class="bi bi-book-half me-1"></i>{{ $bibleCount }} verses
                    </span>
                @endif
                @if($hymnCount)
                    <span class="badge" style="background:#f0fff4; color:#198754; font-size:0.68rem;">
                        <i class="bi bi-music-note-beamed me-1"></i>{{ $hymnCount }} hymns
                    </span>
                @endif
                @if($mediaCount)
                    <span class="badge" style="background:#f0f4ff; color:#0d6efd; font-size:0.68rem;">
                        <i class="bi bi-images me-1"></i>{{ $mediaCount }} media
                    </span>
                @endif
                @if($noteCount)
                    <span class="badge" style="background:#fffbf0; color:#fd7e14; font-size:0.68rem;">
                        <i class="bi bi-sticky me-1"></i>{{ $noteCount }} notes
                    </span>
                @endif
                @if($playlist->items->count() === 0)
                    <span class="text-muted" style="font-size:0.78rem;">No items yet</span>
                @endif
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('playlist.show', $playlist->id) }}"
                    class="btn btn-sm btn-danger flex-fill"
                    style="font-size:0.8rem; border-radius:8px;">
                    <i class="bi bi-play-circle me-1"></i> Run
                </a>
                <span class="btn btn-sm btn-outline-secondary"
                    style="font-size:0.8rem; border-radius:8px;">
                    {{ $playlist->items->count() }} items
                </span>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="mt-4">{{ $playlists->links() }}</div>

@else
<div class="stat-card text-center py-5">
    <i class="bi bi-collection-play text-muted" style="font-size:3rem;"></i>
    <p class="text-muted mt-3 mb-3">No playlists yet.</p>
    <a href="{{ route('playlist.create') }}" class="btn btn-danger btn-sm px-4">
        <i class="bi bi-plus me-1"></i> Create your first playlist
    </a>
</div>
@endif

@endsection