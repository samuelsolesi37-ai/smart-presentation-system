@extends('layouts.app')

@section('page-title', 'Dashboard')

@section('content')

<div class="row g-3 mb-4">

    <div class="col-6 col-md-3">
        <a href="{{ route('bible.index') }}" class="kpi-card">
            <div class="kpi-icon" style="background:#fff0f3;">
                <i class="bi bi-book-half" style="color:#e94560;"></i>
            </div>
            <div>
                <div class="kpi-number">{{ \App\Models\BibleVerse::count() }}</div>
                <div class="kpi-label">Bible Verses</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-md-3">
        <a href="{{ route('hymns.index') }}" class="kpi-card">
            <div class="kpi-icon" style="background:#f0fff4;">
                <i class="bi bi-music-note-beamed" style="color:#198754;"></i>
            </div>
            <div>
                <div class="kpi-number">{{ \App\Models\Hymn::count() }}</div>
                <div class="kpi-label">Hymns & Songs</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-md-3">
        <a href="{{ route('media.index') }}" class="kpi-card">
            <div class="kpi-icon" style="background:#fffbf0;">
                <i class="bi bi-images" style="color:#fd7e14;"></i>
            </div>
            <div>
                <div class="kpi-number">{{ \App\Models\Media::count() }}</div>
                <div class="kpi-label">Media Files</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-md-3">
        <a href="{{ route('playlist.index') }}" class="kpi-card">
            <div class="kpi-icon" style="background:#f0f4ff;">
                <i class="bi bi-collection-play" style="color:#0d6efd;"></i>
            </div>
            <div>
                <div class="kpi-number">{{ \App\Models\Playlist::count() }}</div>
                <div class="kpi-label">Playlists</div>
            </div>
        </a>
    </div>

</div>

<div class="row g-3">

    <div class="col-md-8">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="kpi-icon" style="background:#fff0f3; width:48px; height:48px;">
                    <i class="bi bi-display" style="color:#e94560;"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0">Welcome back, {{ auth()->user()->name }}!</h5>
                    <small class="text-muted">Smart Presentation System — Control Panel</small>
                </div>
            </div>
            <p class="text-muted mb-4" style="font-size:0.9rem; line-height:1.7;">
                Manage your presentation content from the sidebar. Search Bible verses,
                manage hymns and songs, upload media, and control live presentations
                all from one place.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('bible.index') }}" class="btn btn-danger btn-sm px-3">
                    <i class="bi bi-book-half me-1"></i> Browse Bible
                </a>
                <a href="{{ route('hymns.create') }}" class="btn btn-outline-success btn-sm px-3">
                    <i class="bi bi-plus me-1"></i> Add Hymn
                </a>
                <a href="{{ route('presentation.index') }}" class="btn btn-outline-primary btn-sm px-3">
                    <i class="bi bi-play-circle me-1"></i> Live Presentation
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card h-100">
            <h6 class="fw-bold mb-3" style="font-size:0.78rem; text-transform:uppercase;
                letter-spacing:0.5px; color:#999;">System Status</h6>
            <div class="d-flex flex-column gap-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2" style="font-size:0.875rem;">
                        <i class="bi bi-circle-fill text-success" style="font-size:0.5rem;"></i>
                        Bible Database
                    </div>
                    <span class="badge bg-success bg-opacity-10 text-success">Active</span>
                </div>
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2" style="font-size:0.875rem;">
                        <i class="bi bi-circle-fill text-success" style="font-size:0.5rem;"></i>
                        Hymns Module
                    </div>
                    <span class="badge bg-success bg-opacity-10 text-success">Active</span>
                </div>
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2" style="font-size:0.875rem;">
                        <i class="bi bi-circle-fill text-success" style="font-size:0.5rem;"></i>
                        Media Library
                    </div>
                    <span class="badge bg-success bg-opacity-10 text-success">Active</span>
                </div>
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2" style="font-size:0.875rem;">
                        <i class="bi bi-circle-fill text-success" style="font-size:0.5rem;"></i>
                        Live Presentation
                    </div>
                    <span class="badge bg-success bg-opacity-10 text-success">Active</span>
                </div>
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2" style="font-size:0.875rem;">
                        <i class="bi bi-circle-fill text-success" style="font-size:0.5rem;"></i>
                        Playlist Module
                    </div>
                    <span class="badge bg-success bg-opacity-10 text-success">Active</span>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection