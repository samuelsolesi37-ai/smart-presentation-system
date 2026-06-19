@extends('layouts.app')

@section('page-title', 'Live Presentation')

@section('content')

<div class="page-header">
    <div>
        <h4>Live Presentation Control</h4>
        <div class="breadcrumb-text">Select content and send it to the display screen</div>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-danger btn-sm px-3" id="clearBtn">
            <i class="bi bi-x-circle me-1"></i> Clear Screen
        </button>
        <a href="{{ route('presentation.display') }}" target="_blank"
            class="btn btn-danger btn-sm px-3">
            <i class="bi bi-fullscreen me-1"></i> Open Display Screen
        </a>
    </div>
</div>

<div class="row g-3">

    <!-- Left Panel: Content Selector -->
    <div class="col-md-8">

        <!-- Tabs -->
        <div class="stat-card mb-3 p-2">
            <div class="d-flex gap-2">
                <button class="tab-btn active" data-tab="bible">
                    <i class="bi bi-book-half me-1"></i> Bible
                </button>
                <button class="tab-btn" data-tab="hymn">
                    <i class="bi bi-music-note-beamed me-1"></i> Hymns
                </button>
                <button class="tab-btn" data-tab="media">
                    <i class="bi bi-images me-1"></i> Media
                </button>
            </div>
        </div>

        <!-- Bible Tab -->
        <div class="tab-content-panel" id="tab-bible">
            <div class="stat-card">
                <div class="row g-3 mb-3">
                    <div class="col-md-3">
                        <label class="form-label">Version</label>
                        <select class="form-select" id="bVersion">
                            <option value="KJV">KJV</option>
                            <option value="NIV">NIV</option>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Book</label>
                        <select class="form-select" id="bBook">
                            <option value="">-- Select Book --</option>
                            @foreach($bibleBooks as $book)
                                <option value="{{ $book->id }}">{{ $book->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Chapter</label>
                        <select class="form-select" id="bChapter">
                            <option value="">-- Chapter --</option>
                        </select>
                    </div>
                </div>

                <div id="verseList" class="verse-list">
                    <div class="text-center text-muted py-4" style="font-size:0.85rem;">
                        <i class="bi bi-book-half d-block mb-2" style="font-size:2rem;"></i>
                        Select a book and chapter to load verses
                    </div>
                </div>
            </div>
        </div>

        <!-- Hymn Tab -->
        <div class="tab-content-panel" id="tab-hymn" style="display:none;">
            <div class="stat-card">
                <div class="mb-3">
                    <input type="text" class="form-control" id="hymnSearch"
                        placeholder="Search hymns...">
                </div>
                <div id="hymnList" style="max-height:420px; overflow-y:auto;">
                    @foreach($hymns as $hymn)
                    <div class="hymn-list-item" data-id="{{ $hymn->id }}"
                        data-title="{{ $hymn->title }}">
                        <div class="hymn-list-info">
                            <div class="hymn-list-title">{{ $hymn->title }}</div>
                            <div class="hymn-list-author">{{ $hymn->author ?? 'Unknown' }}</div>
                        </div>
                        <span class="badge" style="background:#fff0f3; color:#e94560; font-size:0.68rem;">
                            {{ $hymn->category }}
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Hymn Sections -->
            <div class="stat-card mt-3" id="hymnSectionsCard" style="display:none;">
                <h6 class="fw-bold mb-3 text-danger" id="hymnSectionTitle"></h6>
                <div id="hymnSections"></div>
            </div>
        </div>

        <!-- Media Tab -->
        <div class="tab-content-panel" id="tab-media" style="display:none;">
            <div class="stat-card">
                @if($media->count() > 0)
                <div class="row g-2">
                    @foreach($media as $item)
                    <div class="col-4 col-md-3">
                        <div class="media-select-item" data-id="{{ $item->id }}"
                            data-url="{{ $item->url }}" data-title="{{ $item->title }}">
                            <img src="{{ $item->url }}" alt="{{ $item->title }}" loading="lazy">
                            <div class="media-select-overlay">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>
                            <div class="media-select-title">{{ Str::limit($item->title, 18) }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center text-muted py-4">
                    <i class="bi bi-images d-block mb-2" style="font-size:2rem;"></i>
                    No images uploaded yet.
                    <a href="{{ route('media.create') }}" class="d-block mt-2 text-danger">Upload media</a>
                </div>
                @endif
            </div>
        </div>

    </div>

    <!-- Right Panel -->
    <div class="col-md-4">

        <!-- Live Preview -->
        <div class="stat-card mb-3">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="fw-bold mb-0"
                    style="font-size:0.82rem; text-transform:uppercase;
                    letter-spacing:0.5px; color:#999;">
                    Live Preview
                </h6>
                <span class="live-dot">
                    <span class="live-dot-inner"></span> LIVE
                </span>
            </div>

            <div class="live-preview" id="livePreview">
                <div class="preview-bg" id="previewBg"></div>
                <div class="preview-content" id="previewContent">
                    <div class="preview-empty">
                        <i class="bi bi-display"></i>
                        <span>Screen is blank</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Now Showing -->
        <div class="stat-card mb-3">
            <h6 class="fw-bold mb-2"
                style="font-size:0.78rem; text-transform:uppercase;
                letter-spacing:0.5px; color:#999;">
                Now Showing
            </h6>
            <div id="nowShowing"
                style="font-size:0.85rem; color:#555; line-height:1.6;">
                Screen is blank
            </div>
        </div>

        <!-- Live Text / Quick Display -->
        <div class="stat-card mb-3">
            <h6 class="fw-bold mb-3"
                style="font-size:0.78rem; text-transform:uppercase;
                letter-spacing:0.5px; color:#999;">
                <i class="bi bi-pencil-square me-1 text-danger"></i>
                Live Text
            </h6>
            <textarea id="liveTextInput" rows="3"
                class="form-control mb-2"
                placeholder="Type anything to display instantly..."></textarea>
            <div class="row g-2 mb-2">
                <div class="col-6">
                    <input type="text" id="liveTextRef"
                        class="form-control form-control-sm"
                        placeholder="Reference (optional)">
                </div>
                <div class="col-6">
                    <input type="text" id="liveTextLabel"
                        class="form-control form-control-sm"
                        placeholder="Label (optional)">
                </div>
            </div>
            <button class="btn btn-danger w-100 btn-sm"
                id="sendLiveTextBtn">
                <i class="bi bi-display me-1"></i> Send to Display
            </button>
        </div>

        <!-- Headline -->
        <div class="stat-card mb-3">
            <h6 class="fw-bold mb-3"
                style="font-size:0.78rem; text-transform:uppercase;
                letter-spacing:0.5px; color:#999;">
                <i class="bi bi-broadcast me-1 text-warning"></i>
                Headline / Ticker
            </h6>
            <textarea id="headlineInput" rows="2"
                class="form-control mb-2"
                placeholder="Type headline text here...">{{ $liveDisplay->headline }}</textarea>
            <div class="row g-2 mb-2">
                <div class="col-6">
                    <label class="form-label" style="font-size:0.72rem;">Text Color</label>
                    <input type="color" id="headlineColor"
                        class="form-control form-control-color w-100"
                        value="{{ $liveDisplay->headline_color ?? '#ffffff' }}"
                        style="height:36px; padding:2px;">
                </div>
                <div class="col-6">
                    <label class="form-label" style="font-size:0.72rem;">Background</label>
                    <select id="headlineBg" class="form-select form-select-sm">
                        <option value="rgba(0,0,0,0.6)">Dark</option>
                        <option value="rgba(233,69,96,0.85)">Red</option>
                        <option value="rgba(13,110,253,0.85)">Blue</option>
                        <option value="rgba(25,135,84,0.85)">Green</option>
                        <option value="rgba(255,193,7,0.85)">Yellow</option>
                        <option value="rgba(0,0,0,0.9)">Black</option>
                        <option value="rgba(255,255,255,0.9)">White</option>
                    </select>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-warning btn-sm flex-fill"
                    id="showHeadlineBtn">
                    <i class="bi bi-broadcast me-1"></i> Show Headline
                </button>
                <button class="btn btn-outline-secondary btn-sm"
                    id="hideHeadlineBtn">
                    <i class="bi bi-broadcast-pin me-1"></i> Hide
                </button>
            </div>
        </div>

        <!-- Change Background -->
        <div class="stat-card mb-3">
            <h6 class="fw-bold mb-3"
                style="font-size:0.78rem; text-transform:uppercase;
                letter-spacing:0.5px; color:#999;">
                <i class="bi bi-image me-1 text-primary"></i>
                Change Background
            </h6>
            <div style="display:grid;
                grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
                gap:6px; max-height:200px; overflow-y:auto;">
                @foreach($media as $item)
                <div class="bg-select-item"
                    data-id="{{ $item->id }}"
                    data-url="{{ $item->url }}"
                    style="position:relative; border-radius:8px;
                    overflow:hidden; cursor:pointer;
                    border:2px solid transparent;
                    aspect-ratio:16/9; transition:all 0.2s;">
                    <img src="{{ $item->url }}" alt="{{ $item->title }}"
                        style="width:100%; height:100%; object-fit:cover;">
                    <div style="position:absolute; inset:0;
                        background:rgba(233,69,96,0.6);
                        display:flex; align-items:center;
                        justify-content:center; color:#fff;
                        font-size:1rem; opacity:0;
                        transition:opacity 0.2s;"
                        class="bg-overlay">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                </div>
                @endforeach
                @if($media->count() === 0)
                <div class="text-muted" style="font-size:0.78rem;
                    grid-column:1/-1; text-align:center; padding:16px;">
                    No images uploaded yet.
                    <a href="{{ route('media.create') }}"
                        class="text-danger d-block mt-1">Upload media</a>
                </div>
                @endif
            </div>
            <button class="btn btn-outline-danger btn-sm w-100 mt-2"
                id="clearBgBtn">
                <i class="bi bi-x-circle me-1"></i> Clear Background
            </button>
        </div>

    </div>

@endsection

@push('scripts')
<style>
    /* Tabs */
    .tab-btn {
        background: transparent;
        border: none;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 500;
        color: #888;
        cursor: pointer;
        transition: all 0.2s;
    }

    .tab-btn.active {
        background: #fff0f3;
        color: #e94560;
    }

    .tab-btn:hover:not(.active) {
        background: #f5f5f5;
        color: #333;
    }

    /* Verse list */
    .verse-list {
        max-height: 420px;
        overflow-y: auto;
    }

    .verse-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 10px 12px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.15s;
        border: 1px solid transparent;
    }

    .verse-item:hover {
        background: #fff8f9;
        border-color: #ffd0d8;
    }

    .verse-item.active {
        background: #fff0f3;
        border-color: #e94560;
    }

    .verse-num {
        font-size: 0.75rem;
        font-weight: 700;
        color: #e94560;
        min-width: 24px;
        padding-top: 2px;
    }

    .verse-text {
        font-size: 0.85rem;
        line-height: 1.6;
        color: #333;
        flex: 1;
    }

    .verse-send-btn {
        background: #e94560;
        color: #fff;
        border: none;
        border-radius: 6px;
        padding: 4px 10px;
        font-size: 0.75rem;
        cursor: pointer;
        opacity: 0;
        transition: opacity 0.15s;
        flex-shrink: 0;
    }

    .verse-item:hover .verse-send-btn,
    .verse-item.active .verse-send-btn {
        opacity: 1;
    }

    /* Hymn list */
    .hymn-list-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 12px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.15s;
        border: 1px solid transparent;
        margin-bottom: 4px;
    }

    .hymn-list-item:hover {
        background: #fff8f9;
        border-color: #ffd0d8;
    }

    .hymn-list-item.active {
        background: #fff0f3;
        border-color: #e94560;
    }

    .hymn-list-title {
        font-size: 0.875rem;
        font-weight: 600;
        color: #1a1a2e;
    }

    .hymn-list-author {
        font-size: 0.75rem;
        color: #999;
    }

    /* Hymn sections */
    .hymn-section-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 14px;
        border-radius: 8px;
        border: 1px solid #eaecf0;
        margin-bottom: 8px;
        cursor: pointer;
        transition: all 0.15s;
    }

    .hymn-section-item:hover {
        border-color: #e94560;
        background: #fff8f9;
    }

    .hymn-section-item.active {
        border-color: #e94560;
        background: #fff0f3;
    }

    .hymn-section-label {
        font-size: 0.82rem;
        font-weight: 600;
        color: #e94560;
    }

    .hymn-section-preview {
        font-size: 0.78rem;
        color: #888;
        margin-top: 2px;
    }

    /* Media select */
    .media-select-item {
        position: relative;
        border-radius: 10px;
        overflow: hidden;
        cursor: pointer;
        border: 2px solid transparent;
        transition: all 0.2s;
        aspect-ratio: 16/9;
    }

    .media-select-item img {
        width: 100%; height: 100%;
        object-fit: cover;
    }

    .media-select-item:hover,
    .media-select-item.active {
        border-color: #e94560;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(233,69,96,0.25);
    }

    .media-select-overlay {
        position: absolute;
        inset: 0;
        background: rgba(233,69,96,0.6);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.5rem;
        opacity: 0;
        transition: opacity 0.2s;
    }

    .media-select-item.active .media-select-overlay {
        opacity: 1;
    }

    .media-select-title {
        position: absolute;
        bottom: 0; left: 0; right: 0;
        background: rgba(0,0,0,0.6);
        color: #fff;
        font-size: 0.65rem;
        padding: 4px 6px;
    }

    /* Live Preview */
    .live-preview {
        position: relative;
        width: 100%;
        padding-top: 56.25%;
        background: #000;
        border-radius: 10px;
        overflow: hidden;
    }

    .preview-bg {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center;
        transition: background-image 0.4s ease;
    }

    .preview-content {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 16px;
        background: rgba(0,0,0,0.45);
        text-align: center;
    }

    .preview-reference {
        font-size: 0.6rem;
        color: rgba(255,255,255,0.7);
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 6px;
    }

    .preview-text {
        font-size: 0.75rem;
        color: #fff;
        line-height: 1.5;
        font-weight: 500;
    }

    .preview-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        color: rgba(255,255,255,0.3);
        font-size: 0.75rem;
    }

    .preview-empty i {
        font-size: 1.8rem;
    }

    /* Live dot */
    .live-dot {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.65rem;
        font-weight: 700;
        color: #e94560;
        letter-spacing: 1px;
    }

    .live-dot-inner {
        width: 8px; height: 8px;
        background: #e94560;
        border-radius: 50%;
        animation: livePulse 1.5s ease-in-out infinite;
    }

    @keyframes livePulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50%       { opacity: 0.4; transform: scale(0.8); }
    }
</style>

<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
let selectedBackground = null;

// ── Tab switching ──
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.tab-content-panel').forEach(p => p.style.display = 'none');
        this.classList.add('active');
        document.getElementById('tab-' + this.dataset.tab).style.display = 'block';
    });
});

// ── Bible: load chapters ──
document.getElementById('bBook').addEventListener('change', loadChapters);
document.getElementById('bVersion').addEventListener('change', () => {
    loadChapters();
});

function loadChapters() {
    const bookId  = document.getElementById('bBook').value;
    const version = document.getElementById('bVersion').value;
    const chapSel = document.getElementById('bChapter');
    chapSel.innerHTML = '<option value="">-- Chapter --</option>';
    document.getElementById('verseList').innerHTML = `
        <div class="text-center text-muted py-4" style="font-size:0.85rem;">
            <i class="bi bi-book-half d-block mb-2" style="font-size:2rem;"></i>
            Select a chapter
        </div>`;
    if (!bookId) return;

    fetch(`/presentation/chapters?book_id=${bookId}&version=${version}`)
        .then(r => r.json())
        .then(chapters => {
            chapters.forEach(ch => {
                const opt = document.createElement('option');
                opt.value = ch;
                opt.textContent = 'Chapter ' + ch;
                chapSel.appendChild(opt);
            });
        });
}

// ── Bible: load verses ──
document.getElementById('bChapter').addEventListener('change', loadVerses);

function loadVerses() {
    const bookId  = document.getElementById('bBook').value;
    const chapter = document.getElementById('bChapter').value;
    const version = document.getElementById('bVersion').value;
    const list    = document.getElementById('verseList');

    if (!bookId || !chapter) return;

    list.innerHTML = `<div class="text-center py-4">
        <div class="spinner-border spinner-border-sm text-danger"></div>
    </div>`;

    fetch(`/presentation/verses?book_id=${bookId}&chapter=${chapter}&version=${version}`)
        .then(r => r.json())
        .then(verses => {
            list.innerHTML = '';
            verses.forEach(v => {
                const item = document.createElement('div');
                item.className = 'verse-item';
                item.innerHTML = `
                    <div class="verse-num">${v.verse}</div>
                    <div class="verse-text">${v.content}</div>
                    <button class="verse-send-btn">
                        <i class="bi bi-display"></i> Display
                    </button>`;
                item.querySelector('.verse-send-btn').addEventListener('click', (e) => {
                    e.stopPropagation();
                    document.querySelectorAll('.verse-item').forEach(i => i.classList.remove('active'));
                    item.classList.add('active');
                    sendToDisplay({
                        content_type:      'bible',
                        content_main:      v.content,
                        content_reference: v.reference,
                        content_label:     version,
                    });
                });
                list.appendChild(item);
            });
        });
}

// ── Hymn: search ──
document.getElementById('hymnSearch').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.hymn-list-item').forEach(item => {
        const title = item.dataset.title.toLowerCase();
        item.style.display = title.includes(q) ? '' : 'none';
    });
});

// ── Hymn: select ──
document.querySelectorAll('.hymn-list-item').forEach(item => {
    item.addEventListener('click', function() {
        document.querySelectorAll('.hymn-list-item').forEach(i => i.classList.remove('active'));
        this.classList.add('active');
        loadHymnSections(this.dataset.id, this.dataset.title);
    });
});

function loadHymnSections(hymnId, title) {
    const card = document.getElementById('hymnSectionsCard');
    card.style.display = 'block';
    document.getElementById('hymnSectionTitle').textContent = title;
    document.getElementById('hymnSections').innerHTML =
        `<div class="text-center py-3"><div class="spinner-border spinner-border-sm text-danger"></div></div>`;

    fetch(`/presentation/hymn/${hymnId}/sections`)
        .then(r => r.json())
        .then(sections => {
            const container = document.getElementById('hymnSections');
            container.innerHTML = '';
            sections.forEach(s => {
                const item = document.createElement('div');
                item.className = 'hymn-section-item';
                item.innerHTML = `
                    <div>
                        <div class="hymn-section-label">${s.label}</div>
                        <div class="hymn-section-preview">${s.content.substring(0, 60)}...</div>
                    </div>
                    <button class="btn btn-sm btn-danger" style="font-size:0.75rem; border-radius:6px; padding:4px 10px;">
                        <i class="bi bi-display"></i>
                    </button>`;
                item.querySelector('button').addEventListener('click', () => {
                    document.querySelectorAll('.hymn-section-item').forEach(i => i.classList.remove('active'));
                    item.classList.add('active');
                    sendToDisplay({
                        content_type:      'hymn',
                        content_main:      s.content,
                        content_reference: title,
                        content_label:     s.label,
                    });
                });
                container.appendChild(item);
            });
        });
}

// ── Media: select background ──
document.querySelectorAll('.media-select-item').forEach(item => {
    item.addEventListener('click', function() {
        document.querySelectorAll('.media-select-item').forEach(i => i.classList.remove('active'));
        this.classList.add('active');
        selectedBackground = { id: this.dataset.id, url: this.dataset.url };
        document.getElementById('previewBg').style.backgroundImage = `url(${this.dataset.url})`;
        sendToDisplay({
            content_type:         'media',
            content_main:         null,
            content_reference:    this.dataset.url,
            content_label:        'Background',
            media_background_id:  this.dataset.id,
        });
    });
});

// ── Send to display ──
function sendToDisplay(data) {
    if (selectedBackground && data.content_type !== 'media') {
        data.media_background_id = selectedBackground.id;
    }

    fetch('/presentation/send', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
        },
        body: JSON.stringify(data),
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            updatePreview(res.display);
            showToast('Sent to display!', 'success');
        }
    });
}

// ── Clear display ──
document.getElementById('clearBtn').addEventListener('click', () => {
    fetch('/presentation/clear', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken },
    })
    .then(r => r.json())
    .then(() => {
        updatePreview({ content_type: 'blank' });
        showToast('Screen cleared!', 'info');
    });
});

// ── Update preview ──
function updatePreview(display) {
    const content = document.getElementById('previewContent');
    const nowShowing = document.getElementById('nowShowing');

    if (display.content_type === 'blank' || !display.content_main) {
        content.innerHTML = `<div class="preview-empty">
            <i class="bi bi-display"></i>
            <span>Screen is blank</span>
        </div>`;
        nowShowing.textContent = 'Screen is blank';
        if (!selectedBackground) {
            document.getElementById('previewBg').style.backgroundImage = '';
        }
        return;
    }

    content.innerHTML = `
        <div class="preview-reference">${display.content_reference ?? ''} ${display.content_label ? '· ' + display.content_label : ''}</div>
        <div class="preview-text">${display.content_main.substring(0, 120)}${display.content_main.length > 120 ? '...' : ''}</div>`;

    nowShowing.innerHTML = `
        <div class="fw-semibold text-danger">${display.content_reference ?? ''}</div>
        <div class="text-muted" style="font-size:0.8rem;">${display.content_label ?? ''}</div>
        <div class="mt-1" style="font-size:0.82rem;">${display.content_main?.substring(0, 80) ?? ''}...</div>`;
}

// ── Poll for state every 3 seconds ──
setInterval(() => {
    fetch('/presentation/state')
        .then(r => r.json())
        .then(display => updatePreview(display));
}, 3000);
// ── Live Text ──
    document.getElementById('sendLiveTextBtn').addEventListener('click', function() {
        const content   = document.getElementById('liveTextInput').value.trim();
        const reference = document.getElementById('liveTextRef').value.trim();
        const label     = document.getElementById('liveTextLabel').value.trim();

        if (!content) {
            showToast('Please type something to display.', 'danger');
            return;
        }

        sendToDisplay({
            content_type:      'bible',
            content_main:      content,
            content_reference: reference || '',
            content_label:     label || 'Live Text',
        });

        showToast('Live text sent to display!', 'success');
    });

    // ── Headline ──
    document.getElementById('showHeadlineBtn').addEventListener('click', function() {
        const headline = document.getElementById('headlineInput').value.trim();
        if (!headline) {
            showToast('Please type a headline first.', 'danger');
            return;
        }

        fetch('/presentation/headline', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({
                headline:         headline,
                headline_visible: true,
                headline_color:   document.getElementById('headlineColor').value,
                headline_bg:      document.getElementById('headlineBg').value,
            }),
        })
        .then(r => r.json())
        .then(() => showToast('Headline is now showing!', 'success'));
    });

    document.getElementById('hideHeadlineBtn').addEventListener('click', function() {
        fetch('/presentation/headline', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({
                headline:         document.getElementById('headlineInput').value,
                headline_visible: false,
                headline_color:   document.getElementById('headlineColor').value,
                headline_bg:      document.getElementById('headlineBg').value,
            }),
        })
        .then(r => r.json())
        .then(() => showToast('Headline hidden.', 'info'));
    });

    // ── Change Background ──
    document.querySelectorAll('.bg-select-item').forEach(item => {
        item.addEventListener('click', function() {
            document.querySelectorAll('.bg-select-item').forEach(x => {
                x.style.borderColor = 'transparent';
                x.querySelector('.bg-overlay').style.opacity = '0';
            });
            this.style.borderColor = '#e94560';
            this.querySelector('.bg-overlay').style.opacity = '1';

            fetch('/presentation/background', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    media_background_id: this.dataset.id,
                }),
            })
            .then(r => r.json())
            .then(() => {
                document.getElementById('previewBg').style.backgroundImage =
                    `url(${this.dataset.url})`;
                showToast('Background updated!', 'success');
            });
        });

        item.addEventListener('mouseenter', function() {
            this.querySelector('.bg-overlay').style.opacity = '1';
        });
        item.addEventListener('mouseleave', function() {
            if (this.style.borderColor !== 'rgb(233, 69, 96)') {
                this.querySelector('.bg-overlay').style.opacity = '0';
            }
        });
    });

    document.getElementById('clearBgBtn').addEventListener('click', function() {
        document.querySelectorAll('.bg-select-item').forEach(x => {
            x.style.borderColor = 'transparent';
            x.querySelector('.bg-overlay').style.opacity = '0';
        });

        fetch('/presentation/background', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ media_background_id: null }),
        })
        .then(r => r.json())
        .then(() => {
            document.getElementById('previewBg').style.backgroundImage = '';
            showToast('Background cleared!', 'info');
        });
    });
</script>
@endpush