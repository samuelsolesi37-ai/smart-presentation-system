@extends('layouts.app')

@section('page-title', $playlist->title)

@section('content')

<div class="page-header">
    <div>
        <a href="{{ route('playlist.index') }}" class="text-muted text-decoration-none"
            style="font-size:0.82rem;">
            <i class="bi bi-arrow-left me-1"></i> Back to Playlists
        </a>
        <h4 class="mt-1">{{ $playlist->title }}</h4>
        <div class="breadcrumb-text">
            {{ $playlist->items->count() }} items
            @if($playlist->service_date)
                · {{ $playlist->service_date->format('M d, Y') }}
            @endif
        </div>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-danger btn-sm px-3" id="clearBtn">
            <i class="bi bi-x-circle me-1"></i> Clear Screen
        </button>
        <a href="{{ route('presentation.display') }}" target="_blank"
            class="btn btn-danger btn-sm px-3">
            <i class="bi bi-fullscreen me-1"></i> Open Display
        </a>
    </div>
</div>

<div class="row g-3">

    <!-- Playlist Items -->
    <div class="col-md-8">
        <div class="stat-card">
            @if($playlist->items->count() > 0)
            @foreach($playlist->items as $i => $item)
            <div class="run-item {{ $i === 0 ? 'active' : '' }}" data-index="{{ $i }}"
                data-type="{{ $item->item_type }}"
                data-content="{{ $item->item_content }}"
                data-reference="{{ $item->item_reference }}"
                data-label="{{ $item->item_label }}">

                <div class="run-number">{{ $i + 1 }}</div>

                <div class="run-icon"
                    style="background:{{ $item->type_color }}20; color:{{ $item->type_color }};">
                    <i class="bi {{ $item->type_icon }}"></i>
                </div>

                <div class="run-info">
                    <div class="run-title">{{ $item->item_title }}</div>
                    <div class="run-sub">{{ $item->item_label ?? ucfirst($item->item_type) }}</div>
                </div>

                <button class="btn btn-sm display-item-btn"
                    style="background:#e94560; color:#fff; border:none;
                    border-radius:8px; font-size:0.78rem; padding:5px 12px; flex-shrink:0;">
                    <i class="bi bi-display me-1"></i> Display
                </button>
            </div>
            @endforeach
            @else
            <div class="text-center text-muted py-5">
                <i class="bi bi-collection-play" style="font-size:2.5rem;"></i>
                <p class="mt-2">This playlist has no items.</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Live Preview -->
    <div class="col-md-4">
        <div class="stat-card mb-3">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="fw-bold mb-0"
                    style="font-size:0.78rem; text-transform:uppercase; letter-spacing:0.5px; color:#999;">
                    Live Preview
                </h6>
                <span class="live-dot">
                    <span class="live-dot-inner"></span> LIVE
                </span>
            </div>
            <div class="live-preview">
                <div class="preview-bg" id="previewBg"></div>
                <div class="preview-content" id="previewContent">
                    <div class="preview-empty">
                        <i class="bi bi-display"></i>
                        <span>Screen is blank</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <div class="stat-card">
            <h6 class="fw-bold mb-3"
                style="font-size:0.78rem; text-transform:uppercase; letter-spacing:0.5px; color:#999;">
                Navigation
            </h6>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-secondary flex-fill btn-sm" id="prevBtn">
                    <i class="bi bi-skip-backward-fill me-1"></i> Prev
                </button>
                <button class="btn btn-danger flex-fill btn-sm" id="nextBtn">
                    Next <i class="bi bi-skip-forward-fill ms-1"></i>
                </button>
            </div>
            <div class="mt-2 text-center text-muted" style="font-size:0.78rem;" id="navLabel">
                Item 1 of {{ $playlist->items->count() }}
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<style>
    .run-item {
        display: flex; align-items: center; gap: 12px;
        padding: 12px 14px; border-radius: 10px;
        border: 1px solid transparent; margin-bottom: 6px;
        cursor: pointer; transition: all 0.2s; background: #fff;
    }

    .run-item:hover { background: #fff8f9; border-color: #ffd0d8; }

    .run-item.active {
        background: #fff0f3; border-color: #e94560;
        box-shadow: 0 2px 12px rgba(233,69,96,0.12);
    }

    .run-number {
        width: 24px; height: 24px; border-radius: 50%;
        background: #f0f0f0; display: flex; align-items: center;
        justify-content: center; font-size: 0.72rem;
        font-weight: 700; color: #888; flex-shrink: 0;
    }

    .run-item.active .run-number {
        background: #e94560; color: #fff;
    }

    .run-icon {
        width: 34px; height: 34px; border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.9rem; flex-shrink: 0;
    }

    .run-info { flex: 1; min-width: 0; }

    .run-title {
        font-size: 0.85rem; font-weight: 600;
        color: #1a1a2e; white-space: nowrap;
        overflow: hidden; text-overflow: ellipsis;
    }

    .run-sub { font-size: 0.72rem; color: #999; }

    .live-dot {
        display: flex; align-items: center; gap: 6px;
        font-size: 0.65rem; font-weight: 700;
        color: #e94560; letter-spacing: 1px;
    }

    .live-dot-inner {
        width: 8px; height: 8px; background: #e94560;
        border-radius: 50%;
        animation: livePulse 1.5s ease-in-out infinite;
    }

    .live-preview {
        position: relative; width: 100%; padding-top: 56.25%;
        background: #000; border-radius: 10px; overflow: hidden;
    }

    .preview-bg {
        position: absolute; inset: 0;
        background-size: cover; background-position: center;
    }

    .preview-content {
        position: absolute; inset: 0;
        display: flex; flex-direction: column;
        align-items: center; justify-content: center;
        padding: 12px; background: rgba(0,0,0,0.45); text-align: center;
    }

    .preview-reference { font-size: 0.55rem; color: rgba(255,255,255,0.6); margin-bottom: 4px; }
    .preview-text { font-size: 0.7rem; color: #fff; line-height: 1.4; }

    .preview-empty {
        display: flex; flex-direction: column;
        align-items: center; gap: 4px;
        color: rgba(255,255,255,0.3); font-size: 0.7rem;
    }

    .preview-empty i { font-size: 1.5rem; }

    @keyframes livePulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50%       { opacity: 0.4; transform: scale(0.8); }
    }
</style>

<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
let currentIndex = 0;
const items = document.querySelectorAll('.run-item');
const total = items.length;

function displayItem(index) {
    if (index < 0 || index >= total) return;
    currentIndex = index;

    items.forEach(i => i.classList.remove('active'));
    items[index].classList.add('active');

    const item = items[index];
    document.getElementById('navLabel').textContent =
        `Item ${index + 1} of ${total}`;

    const data = {
        item_type:      item.dataset.type,
        item_content:   item.dataset.content,
        item_reference: item.dataset.reference,
        item_label:     item.dataset.label,
    };

    fetch('/playlist/send-item', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
        },
        body: JSON.stringify(data),
    })
    .then(r => r.json())
    .then(() => {
        updatePreview(data);
        showToast('Sent to display!', 'success');
    });

    items[index].scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

function updatePreview(data) {
    const content = document.getElementById('previewContent');
    if (!data.item_content) {
        content.innerHTML = `<div class="preview-empty">
            <i class="bi bi-display"></i><span>Screen is blank</span></div>`;
        return;
    }
    content.innerHTML = `
        <div class="preview-reference">${data.item_reference ?? ''}</div>
        <div class="preview-text">${(data.item_content ?? '').substring(0, 100)}...</div>`;
}

// Click to display
items.forEach((item, i) => {
    item.querySelector('.display-item-btn').addEventListener('click', (e) => {
        e.stopPropagation();
        displayItem(i);
    });
    item.addEventListener('click', () => displayItem(i));
});

// Prev / Next
document.getElementById('prevBtn').addEventListener('click', () => {
    if (currentIndex > 0) displayItem(currentIndex - 1);
});

document.getElementById('nextBtn').addEventListener('click', () => {
    if (currentIndex < total - 1) displayItem(currentIndex + 1);
});

// Keyboard navigation
document.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowRight' || e.key === 'ArrowDown') displayItem(currentIndex + 1);
    if (e.key === 'ArrowLeft'  || e.key === 'ArrowUp')   displayItem(currentIndex - 1);
    if (e.key === 'Escape') clearScreen();
});

// Clear
document.getElementById('clearBtn').addEventListener('click', clearScreen);

function clearScreen() {
    fetch('/presentation/clear', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken },
    })
    .then(() => {
        document.getElementById('previewContent').innerHTML =
            `<div class="preview-empty"><i class="bi bi-display"></i><span>Screen is blank</span></div>`;
        showToast('Screen cleared!', 'info');
    });
}

// Auto display first item
if (total > 0) {
    items[0].classList.add('active');
}
</script>
@endpush