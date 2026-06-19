@extends('layouts.app')

@section('page-title', 'Media Library')

@section('content')

<div class="page-header">
    <div>
        <h4>Media Library</h4>
        <div class="breadcrumb-text">Manage background images and videos</div>
    </div>
    <a href="{{ route('media.create') }}" class="btn btn-danger btn-sm px-3">
        <i class="bi bi-upload me-1"></i> Upload Media
    </a>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="kpi-card">
            <div class="kpi-icon" style="background:#fff0f3;">
                <i class="bi bi-images" style="color:#e94560;"></i>
            </div>
            <div>
                <div class="kpi-number">{{ $imageCount }}</div>
                <div class="kpi-label">Images</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kpi-card">
            <div class="kpi-icon" style="background:#f0f4ff;">
                <i class="bi bi-film" style="color:#0d6efd;"></i>
            </div>
            <div>
                <div class="kpi-number">{{ $videoCount }}</div>
                <div class="kpi-label">Videos</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kpi-card">
            <div class="kpi-icon" style="background:#f0fff4;">
                <i class="bi bi-hdd" style="color:#198754;"></i>
            </div>
            <div>
                <div class="kpi-number">
                    {{ $totalSize >= 1048576
                        ? round($totalSize/1048576, 1).'MB'
                        : round($totalSize/1024, 1).'KB' }}
                </div>
                <div class="kpi-label">Total Size</div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="stat-card mb-4">
    <form method="GET" action="{{ route('media.index') }}">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Search</label>
                <div class="input-group">
                    <span class="input-group-text border-end-0 bg-white">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input type="text" name="search"
                        class="form-control border-start-0"
                        placeholder="Search media..."
                        value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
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
                <label class="form-label">Type</label>
                <select name="type" class="form-select">
                    <option value="">All Types</option>
                    <option value="image"
                        {{ request('type') == 'image' ? 'selected' : '' }}>
                        Images
                    </option>
                    <option value="video"
                        {{ request('type') == 'video' ? 'selected' : '' }}>
                        Videos
                    </option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-danger w-100">
                    <i class="bi bi-search"></i> Filter
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Media Grid -->
@if($media->count() > 0)

<div class="mb-3" style="font-size:0.82rem; color:#999;">
    Showing {{ $media->firstItem() }}–{{ $media->lastItem() }}
    of {{ $media->total() }} files
</div>

<div class="row g-3">
    @foreach($media as $i => $item)
    <div class="col-6 col-md-4 col-lg-3 fade-in"
        style="animation-delay:{{ $i * 0.03 }}s">
        <div class="media-card"
            onclick="previewMedia(
                {{ $item->id }},
                '{{ addslashes($item->url) }}',
                '{{ $item->is_image ? 'image' : 'video' }}',
                '{{ addslashes($item->title) }}',
                '{{ $item->category }}',
                '{{ $item->file_size_formatted }}'
            )">
            <div class="media-thumb">
                @if($item->is_image)
                    <img src="{{ $item->url }}"
                        alt="{{ $item->title }}" loading="lazy">
                @else
                    <div class="video-thumb">
                        <i class="bi bi-play-circle-fill"></i>
                    </div>
                @endif
                <div class="media-overlay">
                    <i class="bi bi-eye-fill"></i>
                </div>
                <span class="media-type-badge">
                    {{ $item->is_image ? 'IMG' : 'VID' }}
                </span>
            </div>
            <div class="media-info">
                <div class="media-title">{{ Str::limit($item->title, 22) }}</div>
                <div class="media-meta">
                    <span>{{ $item->category }}</span>
                    <span>{{ $item->file_size_formatted }}</span>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="mt-4">{{ $media->links() }}</div>

@else
<div class="stat-card text-center py-5">
    <i class="bi bi-images text-muted" style="font-size:3rem;"></i>
    <p class="text-muted mt-3 mb-3">No media files found.</p>
    <a href="{{ route('media.create') }}"
        class="btn btn-danger btn-sm px-4">
        <i class="bi bi-upload me-1"></i> Upload your first file
    </a>
</div>
@endif

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content"
            style="border-radius:16px; border:none; overflow:hidden;">
            <div class="modal-header"
                style="border-bottom:1px solid #f0f0f0; padding:16px 20px;">
                <div>
                    <h6 class="modal-title fw-bold mb-0"
                        id="previewTitle"></h6>
                    <small class="text-muted" id="previewMeta"></small>
                </div>
                <button type="button" class="btn-close"
                    data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0" id="previewBody"
                style="background:#000; min-height:300px;
                display:flex; align-items:center; justify-content:center;">
            </div>
            <div class="modal-footer"
                style="border-top:1px solid #f0f0f0; padding:12px 20px;">
                <form method="POST" id="deleteForm">
                    @csrf @method('DELETE')
                    <button type="submit"
                        class="btn btn-sm btn-outline-danger"
                        onclick="return confirm('Delete this file?')">
                        <i class="bi bi-trash me-1"></i> Delete
                    </button>
                </form>
                <button type="button"
                    class="btn btn-sm btn-danger ms-2"
                    id="useAsBackgroundBtn">
                    <i class="bi bi-display me-1"></i> Use as Background
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<style>
    .media-card {
        background: #fff;
        border-radius: 12px;
        border: 1px solid #eaecf0;
        overflow: hidden;
        cursor: pointer;
        transition: all 0.25s ease;
    }

    .media-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    }

    .media-thumb {
        position: relative;
        width: 100%;
        padding-top: 65%;
        overflow: hidden;
        background: #f5f5f5;
    }

    .media-thumb img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .media-card:hover .media-thumb img { transform: scale(1.05); }

    .video-thumb {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #1a1a2e, #0f3460);
        color: #fff;
        font-size: 2.5rem;
    }

    .media-overlay {
        position: absolute;
        inset: 0;
        background: rgba(233,69,96,0.6);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.5rem;
        opacity: 0;
        transition: opacity 0.2s ease;
    }

    .media-card:hover .media-overlay { opacity: 1; }

    .media-type-badge {
        position: absolute;
        top: 8px; left: 8px;
        background: rgba(0,0,0,0.6);
        color: #fff;
        font-size: 0.62rem;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 6px;
        letter-spacing: 0.5px;
    }

    .media-info { padding: 10px 12px; }

    .media-title {
        font-size: 0.82rem;
        font-weight: 600;
        color: #1a1a2e;
        margin-bottom: 3px;
    }

    .media-meta {
        display: flex;
        justify-content: space-between;
        font-size: 0.72rem;
        color: #999;
    }
</style>

<script>
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    let currentMediaUrl = '';
    let currentMediaId  = '';

    function previewMedia(id, url, type, title, category, size) {
        currentMediaUrl = url;
        currentMediaId  = id;

        document.getElementById('previewTitle').textContent = title;
        document.getElementById('previewMeta').textContent  =
            category + ' · ' + size;
        document.getElementById('deleteForm').action = `/media/${id}`;

        const body = document.getElementById('previewBody');
        if (type === 'image') {
            body.innerHTML = `<img src="${url}"
                style="max-width:100%; max-height:500px; object-fit:contain;">`;
        } else {
            body.innerHTML = `<video src="${url}" controls
                style="max-width:100%; max-height:500px;"></video>`;
        }

        new bootstrap.Modal(document.getElementById('previewModal')).show();
    }

    document.getElementById('useAsBackgroundBtn').addEventListener('click', function() {
        if (!currentMediaUrl) return;

        fetch('/presentation/send', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
            body: JSON.stringify({
                content_type:        'media',
                content_main:        null,
                content_reference:   currentMediaUrl,
                content_label:       'Background',
                media_background_id: currentMediaId,
            }),
        })
        .then(r => r.json())
        .then(() => {
            showToast('Background sent to display screen!', 'success');
            bootstrap.Modal.getInstance(
                document.getElementById('previewModal')
            ).hide();
        });
    });
</script>
@endpush