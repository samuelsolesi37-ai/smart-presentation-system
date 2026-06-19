@extends('layouts.app')

@section('page-title', 'New Playlist')

@section('content')

<div class="page-header">
    <div>
        <a href="{{ route('playlist.index') }}" class="text-muted text-decoration-none"
            style="font-size:0.82rem;">
            <i class="bi bi-arrow-left me-1"></i> Back to Playlists
        </a>
        <h4 class="mt-1">Create New Playlist</h4>
    </div>
</div>

<form method="POST" action="{{ route('playlist.store') }}" id="playlistForm">
    @csrf
    <input type="hidden" name="items" id="itemsInput">

    <div class="row g-3">

        <!-- Left: Details + Content Picker -->
        <div class="col-md-8">

            <!-- Playlist Details -->
            <div class="stat-card mb-3">
                <h6 class="fw-bold mb-3" style="font-size:0.82rem; text-transform:uppercase;
                    letter-spacing:0.5px; color:#999;">Playlist Details</h6>
                <div class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title"
                            class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title') }}"
                            placeholder="e.g. Sunday Morning Service">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Service Date</label>
                        <input type="date" name="service_date" class="form-control"
                            value="{{ old('service_date') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="draft">Draft</option>
                            <option value="active">Active</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="2" class="form-control"
                            placeholder="Optional notes about this service...">{{ old('description') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Content Picker -->
            <div class="stat-card">
                <h6 class="fw-bold mb-3" style="font-size:0.82rem; text-transform:uppercase;
                    letter-spacing:0.5px; color:#999;">Add Content</h6>

                <!-- Tabs -->
                <div class="d-flex gap-2 mb-3">
                    <button type="button" class="tab-btn active" data-tab="p-bible">
                        <i class="bi bi-book-half me-1"></i> Bible
                    </button>
                    <button type="button" class="tab-btn" data-tab="p-hymn">
                        <i class="bi bi-music-note-beamed me-1"></i> Hymns
                    </button>
                    <button type="button" class="tab-btn" data-tab="p-media">
                        <i class="bi bi-images me-1"></i> Media
                    </button>
                    <button type="button" class="tab-btn" data-tab="p-note">
                        <i class="bi bi-sticky me-1"></i> Note
                    </button>
                </div>

                <!-- Bible Picker -->
                <div id="tab-p-bible">
                    <div class="row g-2 mb-3">
                        <div class="col-md-3">
                            <select class="form-select form-select-sm" id="pb-version">
                                <option value="KJV">KJV</option>
                                <option value="NIV">NIV</option>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <select class="form-select form-select-sm" id="pb-book">
                                <option value="">-- Book --</option>
                                @foreach($bibleBooks as $book)
                                    <option value="{{ $book->id }}">{{ $book->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <select class="form-select form-select-sm" id="pb-chapter">
                                <option value="">-- Chapter --</option>
                            </select>
                        </div>
                    </div>
                    <div id="pb-verses" style="max-height:300px; overflow-y:auto;"></div>
                </div>

                <!-- Hymn Picker -->
                <div id="tab-p-hymn" style="display:none;">
                    <input type="text" class="form-control form-control-sm mb-2"
                        id="pb-hymn-search" placeholder="Search hymns...">
                    <div style="max-height:320px; overflow-y:auto;">
                        @foreach($hymns as $hymn)
                        <div class="hymn-list-item" data-id="{{ $hymn->id }}"
                            data-title="{{ $hymn->title }}">
                            <div class="hymn-list-info">
                                <div class="hymn-list-title">{{ $hymn->title }}</div>
                                <div class="hymn-list-author">{{ $hymn->author ?? '' }}</div>
                            </div>
                            <button type="button" class="btn btn-sm add-hymn-btn"
                                style="background:#fff0f3; color:#e94560; border:none;
                                border-radius:6px; font-size:0.75rem; padding:4px 10px;">
                                <i class="bi bi-plus"></i> Add
                            </button>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Media Picker -->
                <div id="tab-p-media" style="display:none;">
                    <div class="row g-2">
                        @foreach($media as $item)
                        <div class="col-4 col-md-3">
                            <div class="media-pick-item" data-id="{{ $item->id }}"
                                data-title="{{ $item->title }}"
                                data-url="{{ $item->url }}">
                                <img src="{{ $item->url }}" alt="{{ $item->title }}">
                                <div class="media-pick-overlay">
                                    <i class="bi bi-plus-circle-fill"></i>
                                </div>
                                <div class="media-pick-title">{{ Str::limit($item->title, 16) }}</div>
                            </div>
                        </div>
                        @endforeach
                        @if($media->count() === 0)
                            <div class="col-12 text-center text-muted py-3" style="font-size:0.85rem;">
                                No images uploaded yet.
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Note Picker -->
                <div id="tab-p-note" style="display:none;">
                    <div class="row g-2">
                        <div class="col-12">
                            <input type="text" class="form-control form-control-sm"
                                id="note-title" placeholder="Note title e.g. Opening Prayer">
                        </div>
                        <div class="col-12">
                            <textarea class="form-control form-control-sm" id="note-content"
                                rows="3" placeholder="Note content..."></textarea>
                        </div>
                        <div class="col-12">
                            <button type="button" class="btn btn-sm btn-warning px-3"
                                id="addNoteBtn" style="border-radius:8px;">
                                <i class="bi bi-plus me-1"></i> Add Note
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Playlist Items -->
        <div class="col-md-4">
            <div class="stat-card" style="position:sticky; top:80px;">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h6 class="fw-bold mb-0" style="font-size:0.82rem; text-transform:uppercase;
                        letter-spacing:0.5px; color:#999;">
                        Playlist Items
                    </h6>
                    <span class="badge bg-danger bg-opacity-10 text-danger"
                        id="itemCount" style="font-size:0.72rem;">0 items</span>
                </div>

                <div id="playlistItems" style="max-height:450px; overflow-y:auto; min-height:100px;">
                    <div class="text-center text-muted py-4" style="font-size:0.82rem;"
                        id="emptyMsg">
                        <i class="bi bi-collection-play d-block mb-2" style="font-size:1.8rem;"></i>
                        Add content from the left panel
                    </div>
                </div>

                <div class="mt-3 pt-3 border-top">
                    <button type="submit" class="btn btn-danger w-100" id="saveBtn">
                        <i class="bi bi-save me-1"></i> Save Playlist
                    </button>
                </div>
            </div>
        </div>

    </div>
</form>

@endsection

@push('scripts')
<style>
    .tab-btn {
        background: transparent; border: none;
        padding: 7px 14px; border-radius: 8px;
        font-size: 0.82rem; font-weight: 500;
        color: #888; cursor: pointer; transition: all 0.2s;
    }

    .tab-btn.active { background: #fff0f3; color: #e94560; }
    .tab-btn:hover:not(.active) { background: #f5f5f5; color: #333; }

    .hymn-list-item {
        display: flex; align-items: center;
        justify-content: space-between;
        padding: 8px 10px; border-radius: 8px;
        cursor: pointer; transition: all 0.15s;
        border: 1px solid transparent; margin-bottom: 3px;
    }

    .hymn-list-item:hover { background: #fff8f9; border-color: #ffd0d8; }
    .hymn-list-title { font-size: 0.85rem; font-weight: 600; color: #1a1a2e; }
    .hymn-list-author { font-size: 0.72rem; color: #999; }

    .media-pick-item {
        position: relative; border-radius: 8px;
        overflow: hidden; cursor: pointer;
        border: 2px solid transparent; transition: all 0.2s;
        aspect-ratio: 16/9;
    }

    .media-pick-item img { width: 100%; height: 100%; object-fit: cover; }

    .media-pick-item:hover { border-color: #e94560; }

    .media-pick-overlay {
        position: absolute; inset: 0;
        background: rgba(233,69,96,0.6);
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: 1.3rem;
        opacity: 0; transition: opacity 0.2s;
    }

    .media-pick-item:hover .media-pick-overlay { opacity: 1; }

    .media-pick-title {
        position: absolute; bottom: 0; left: 0; right: 0;
        background: rgba(0,0,0,0.6); color: #fff;
        font-size: 0.62rem; padding: 3px 5px;
    }

    .playlist-item {
        display: flex; align-items: center; gap: 8px;
        padding: 8px 10px; border-radius: 8px;
        border: 1px solid #eaecf0; margin-bottom: 6px;
        background: #fff; cursor: grab; transition: all 0.15s;
    }

    .playlist-item:hover { border-color: #e94560; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }

    .playlist-item.dragging { opacity: 0.5; }

    .item-icon {
        width: 28px; height: 28px; border-radius: 6px;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.8rem; flex-shrink: 0;
    }

    .item-info { flex: 1; min-width: 0; }

    .item-title {
        font-size: 0.8rem; font-weight: 600;
        color: #1a1a2e; white-space: nowrap;
        overflow: hidden; text-overflow: ellipsis;
    }

    .item-sub { font-size: 0.7rem; color: #999; }

    .item-remove {
        background: none; border: none; color: #ccc;
        cursor: pointer; padding: 2px 4px; border-radius: 4px;
        transition: color 0.15s; flex-shrink: 0;
    }

    .item-remove:hover { color: #e94560; }

    .verse-item-pick {
        display: flex; align-items: flex-start; gap: 8px;
        padding: 8px 10px; border-radius: 8px;
        cursor: pointer; transition: all 0.15s;
        border: 1px solid transparent; margin-bottom: 3px;
    }

    .verse-item-pick:hover { background: #fff8f9; border-color: #ffd0d8; }

    .verse-num-pick {
        font-size: 0.72rem; font-weight: 700;
        color: #e94560; min-width: 20px; padding-top: 2px;
    }

    .verse-text-pick { font-size: 0.8rem; line-height: 1.5; color: #333; flex: 1; }
</style>

<script>
let playlistItems = [];

// ── Tabs ──
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('#tab-p-bible, #tab-p-hymn, #tab-p-media, #tab-p-note')
            .forEach(p => p.style.display = 'none');
        this.classList.add('active');
        document.getElementById(this.dataset.tab).style.display = 'block';
    });
});

// ── Bible ──
document.getElementById('pb-book').addEventListener('change', loadPBChapters);
document.getElementById('pb-version').addEventListener('change', loadPBChapters);

function loadPBChapters() {
    const bookId  = document.getElementById('pb-book').value;
    const version = document.getElementById('pb-version').value;
    const chapSel = document.getElementById('pb-chapter');
    chapSel.innerHTML = '<option value="">-- Chapter --</option>';
    document.getElementById('pb-verses').innerHTML = '';
    if (!bookId) return;

    fetch(`/presentation/chapters?book_id=${bookId}&version=${version}`)
        .then(r => r.json())
        .then(chapters => {
            chapters.forEach(ch => {
                const opt = document.createElement('option');
                opt.value = ch; opt.textContent = 'Chapter ' + ch;
                chapSel.appendChild(opt);
            });
        });
}

document.getElementById('pb-chapter').addEventListener('change', function() {
    const bookId  = document.getElementById('pb-book').value;
    const chapter = this.value;
    const version = document.getElementById('pb-version').value;
    const list    = document.getElementById('pb-verses');

    if (!bookId || !chapter) return;

    list.innerHTML = `<div class="text-center py-3">
        <div class="spinner-border spinner-border-sm text-danger"></div></div>`;

    fetch(`/presentation/verses?book_id=${bookId}&chapter=${chapter}&version=${version}`)
        .then(r => r.json())
        .then(verses => {
            list.innerHTML = '';
            verses.forEach(v => {
                const item = document.createElement('div');
                item.className = 'verse-item-pick';
                item.innerHTML = `
                    <div class="verse-num-pick">${v.verse}</div>
                    <div class="verse-text-pick">${v.content}</div>
                    <button type="button" class="btn btn-sm"
                        style="background:#fff0f3; color:#e94560; border:none;
                        border-radius:6px; font-size:0.72rem; padding:3px 8px; flex-shrink:0;">
                        <i class="bi bi-plus"></i>
                    </button>`;
                item.querySelector('button').addEventListener('click', () => {
                    addItem({
                        type: 'bible', title: v.reference,
                        content: v.content, reference: v.reference,
                        label: version, source_id: v.id,
                    });
                });
                list.appendChild(item);
            });
        });
});

// ── Hymns ──
document.getElementById('pb-hymn-search').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#tab-p-hymn .hymn-list-item').forEach(item => {
        item.style.display = item.dataset.title.toLowerCase().includes(q) ? '' : 'none';
    });
});

document.querySelectorAll('.add-hymn-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const item = this.closest('.hymn-list-item');
        addItem({
            type: 'hymn', title: item.dataset.title,
            content: null, reference: item.dataset.title,
            label: 'Hymn', source_id: item.dataset.id,
        });
    });
});

// ── Media ──
document.querySelectorAll('.media-pick-item').forEach(item => {
    item.addEventListener('click', function() {
        addItem({
            type: 'media', title: this.dataset.title,
            content: this.dataset.url, reference: this.dataset.title,
            label: 'Background', source_id: this.dataset.id,
        });
    });
});

// ── Note ──
document.getElementById('addNoteBtn').addEventListener('click', () => {
    const title   = document.getElementById('note-title').value.trim();
    const content = document.getElementById('note-content').value.trim();
    if (!title) { showToast('Please enter a note title.', 'danger'); return; }
    addItem({ type: 'note', title, content, reference: '', label: 'Note', source_id: null });
    document.getElementById('note-title').value   = '';
    document.getElementById('note-content').value = '';
});

// ── Add item to playlist ──
function addItem(item) {
    playlistItems.push(item);
    renderPlaylist();
    showToast(`"${item.title}" added!`, 'success');
}

// ── Render playlist ──
function renderPlaylist() {
    const container = document.getElementById('playlistItems');
    const emptyMsg  = document.getElementById('emptyMsg');
    document.getElementById('itemCount').textContent = playlistItems.length + ' items';

    if (playlistItems.length === 0) {
        emptyMsg.style.display = 'block';
        container.innerHTML = '';
        container.appendChild(emptyMsg);
        return;
    }

    emptyMsg.style.display = 'none';
    container.innerHTML = '';

    const typeColors = {
        bible: '#e94560', hymn: '#198754',
        media: '#0d6efd', note: '#fd7e14'
    };

    const typeIcons = {
        bible: 'bi-book-half', hymn: 'bi-music-note-beamed',
        media: 'bi-images', note: 'bi-sticky'
    };

    playlistItems.forEach((item, index) => {
        const el = document.createElement('div');
        el.className = 'playlist-item';
        el.draggable = true;
        el.dataset.index = index;
        el.innerHTML = `
            <i class="bi bi-grip-vertical text-muted" style="font-size:0.85rem; cursor:grab;"></i>
            <div class="item-icon" style="background:${typeColors[item.type]}20; color:${typeColors[item.type]};">
                <i class="bi ${typeIcons[item.type]}"></i>
            </div>
            <div class="item-info">
                <div class="item-title">${item.title}</div>
                <div class="item-sub">${item.label ?? item.type}</div>
            </div>
            <button class="item-remove" onclick="removeItem(${index})">
                <i class="bi bi-x"></i>
            </button>`;
        container.appendChild(el);
    });

    document.getElementById('itemsInput').value = JSON.stringify(playlistItems);
    initDragSort();
}

function removeItem(index) {
    playlistItems.splice(index, 1);
    renderPlaylist();
}

// ── Drag to reorder ──
function initDragSort() {
    const items = document.querySelectorAll('.playlist-item');
    let dragSrc = null;

    items.forEach(item => {
        item.addEventListener('dragstart', function() {
            dragSrc = this;
            this.classList.add('dragging');
        });
        item.addEventListener('dragend', function() {
            this.classList.remove('dragging');
        });
        item.addEventListener('dragover', function(e) {
            e.preventDefault();
        });
        item.addEventListener('drop', function() {
            if (dragSrc === this) return;
            const fromIdx = parseInt(dragSrc.dataset.index);
            const toIdx   = parseInt(this.dataset.index);
            const moved   = playlistItems.splice(fromIdx, 1)[0];
            playlistItems.splice(toIdx, 0, moved);
            renderPlaylist();
        });
    });
}

// ── Save ──
document.getElementById('playlistForm').addEventListener('submit', function() {
    document.getElementById('itemsInput').value = JSON.stringify(playlistItems);
});
</script>
@endpush