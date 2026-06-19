@extends('layouts.manager')

@section('left-content')

<div class="tab-panel" id="m-bible"
    style="display:flex; flex-direction:column; gap:12px;">

    <div style="display:flex; align-items:center; gap:10px; flex-shrink:0;">
        <a href="{{ route('manager.index') }}"
            style="color:rgba(255,255,255,0.4); font-size:0.8rem; text-decoration:none;">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
        <div style="font-size:0.85rem; font-weight:600; color:#fff;">
            New Playlist
        </div>
    </div>

    <form method="POST" action="{{ route('manager.playlist.store') }}"
        id="managerPlaylistForm"
        style="display:flex; flex-direction:column; gap:10px;
        overflow-y:auto; flex:1;">
        @csrf
        <input type="hidden" name="items" id="itemsInput">

        {{-- Details --}}
        <div>
            <label class="form-label">Playlist Title *</label>
            <input type="text" name="title"
                class="form-control form-control-sm
                @error('title') is-invalid @enderror"
                value="{{ old('title') }}"
                placeholder="e.g. Sunday Morning Service">
            @error('title')
                <div style="color:#e94560; font-size:0.72rem;">{{ $message }}</div>
            @enderror
        </div>

        <div class="row g-2">
            <div class="col-7">
                <label class="form-label">Service Date</label>
                <input type="date" name="service_date"
                    class="form-control form-control-sm"
                    value="{{ old('service_date') }}">
            </div>
            <div class="col-5">
                <label class="form-label">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="draft">Draft</option>
                    <option value="active">Active</option>
                </select>
            </div>
        </div>

        <div>
            <label class="form-label">Description</label>
            <textarea name="description" rows="2"
                class="form-control form-control-sm"
                placeholder="Optional notes...">{{ old('description') }}</textarea>
        </div>

        {{-- Content Picker Tabs --}}
        <div style="font-size:0.7rem; color:rgba(255,255,255,0.3);
            text-transform:uppercase; letter-spacing:1px; flex-shrink:0;">
            Add Content
        </div>

        <div style="display:flex; gap:4px; flex-shrink:0; flex-wrap:wrap;">
            <button type="button" class="cp-tab active" data-tab="cp-bible">
                <i class="bi bi-book-half me-1"></i>Bible
            </button>
            <button type="button" class="cp-tab" data-tab="cp-hymn">
                <i class="bi bi-music-note-beamed me-1"></i>Hymns
            </button>
            <button type="button" class="cp-tab" data-tab="cp-media">
                <i class="bi bi-images me-1"></i>Media
            </button>
            <button type="button" class="cp-tab" data-tab="cp-note">
                <i class="bi bi-sticky me-1"></i>Note
            </button>
        </div>

        {{-- Bible Picker --}}
        <div id="cp-bible"
            style="display:flex; flex-direction:column; gap:6px; flex-shrink:0;">
            <div class="row g-1">
                <div class="col-4">
                    <select class="form-select form-select-sm" id="cp-version">
                        <option value="KJV">KJV</option>
                        <option value="NIV">NIV</option>
                        <option value="ESV">ESV</option>
                        <option value="NKJV">NKJV</option>
                        <option value="NLT">NLT</option>
                        <option value="AMP">AMP</option>
                        <option value="MSG">MSG</option>
                    </select>
                </div>
                <div class="col-8">
                    <select class="form-select form-select-sm" id="cp-book">
                        <option value="">-- Book --</option>
                        @foreach(\App\Models\BibleBook::orderBy('book_order')->get() as $book)
                            <option value="{{ $book->id }}">{{ $book->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <select class="form-select form-select-sm" id="cp-chapter">
                        <option value="">-- Chapter --</option>
                    </select>
                </div>
            </div>
            <div id="cp-verses"
                style="max-height:160px; overflow-y:auto;"></div>
        </div>

        {{-- Hymn Picker --}}
        <div id="cp-hymn" style="display:none; flex-direction:column; gap:6px;">
            <input type="text" class="form-control form-control-sm"
                id="cp-hymn-search" placeholder="Search hymns...">
            <div style="max-height:180px; overflow-y:auto;" id="cp-hymn-list">
                @foreach(\App\Models\Hymn::orderBy('title')->get() as $hymn)
                <div class="hymn-item cp-hymn-item"
                    data-id="{{ $hymn->id }}"
                    data-title="{{ $hymn->title }}">
                    <div>
                        <div class="hymn-title">{{ $hymn->title }}</div>
                        <div class="hymn-author">{{ $hymn->author ?? '' }}</div>
                    </div>
                    <button type="button" class="nav-btn primary"
                        style="padding:3px 10px; font-size:0.72rem; flex-shrink:0;">
                        <i class="bi bi-plus"></i>
                    </button>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Media Picker --}}
        <div id="cp-media" style="display:none; flex-direction:column; gap:6px;">
            <div style="display:grid;
                grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
                gap:6px; max-height:160px; overflow-y:auto;">
                @foreach(\App\Models\Media::where('mime_type','like','image/%')->get() as $item)
                <div class="cp-media-item"
                    data-id="{{ $item->id }}"
                    data-title="{{ $item->title }}"
                    data-url="{{ $item->url }}"
                    style="position:relative; border-radius:6px; overflow:hidden;
                    cursor:pointer; border:2px solid transparent;
                    aspect-ratio:16/9; transition:all 0.2s;">
                    <img src="{{ $item->url }}" alt="{{ $item->title }}"
                        style="width:100%; height:100%; object-fit:cover;">
                    <div style="position:absolute; inset:0;
                        background:rgba(233,69,96,0.6);
                        display:flex; align-items:center; justify-content:center;
                        color:#fff; font-size:1rem; opacity:0; transition:opacity 0.2s;"
                        class="cp-media-overlay">
                        <i class="bi bi-plus-circle-fill"></i>
                    </div>
                    <div style="position:absolute; bottom:0; left:0; right:0;
                        background:rgba(0,0,0,0.6); color:#fff;
                        font-size:0.55rem; padding:2px 4px;
                        white-space:nowrap; overflow:hidden;
                        text-overflow:ellipsis;">
                        {{ Str::limit($item->title, 14) }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Note Picker --}}
        <div id="cp-note" style="display:none; flex-direction:column; gap:6px;">
            <input type="text" class="form-control form-control-sm"
                id="cp-note-title" placeholder="Note title...">
            <textarea class="form-control form-control-sm"
                id="cp-note-content" rows="2"
                placeholder="Note content..."></textarea>
            <button type="button" class="nav-btn primary"
                id="cp-add-note" style="padding:6px;">
                <i class="bi bi-plus me-1"></i>Add Note
            </button>
        </div>

        {{-- Save Button --}}
        <div style="display:flex; gap:8px; padding-bottom:16px; flex-shrink:0;">
            <button type="submit" class="nav-btn primary" style="flex:1;">
                <i class="bi bi-save me-1"></i> Save Playlist
            </button>
            <a href="{{ route('manager.index') }}" class="nav-btn"
                style="text-align:center; text-decoration:none; padding:8px 14px;">
                Cancel
            </a>
        </div>
    </form>
</div>

@endsection

@section('right-content')

{{-- Playlist Items Preview --}}
<div class="right-section" style="flex:1; display:flex; flex-direction:column;">
    <div style="display:flex; align-items:center;
        justify-content:space-between; margin-bottom:10px;">
        <div class="right-title mb-0">Playlist Items</div>
        <span class="badge"
            style="background:rgba(233,69,96,0.15); color:#e94560;
            font-size:0.72rem; border-radius:6px; padding:3px 8px;"
            id="itemCountBadge">0 items</span>
    </div>

    <div id="playlistPreview"
        style="flex:1; overflow-y:auto; min-height:100px;">
        <div id="emptyPlaylistMsg"
            style="text-align:center; color:rgba(255,255,255,0.2);
            font-size:0.78rem; padding:32px 0;">
            <i class="bi bi-collection-play d-block mb-2"
                style="font-size:2rem;"></i>
            Add content from the left panel
        </div>
    </div>
</div>

@endsection

@push('scripts')
<style>
    .cp-tab {
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.1);
        color: rgba(255,255,255,0.5);
        border-radius: 6px;
        padding: 5px 10px;
        font-size: 0.75rem;
        cursor: pointer;
        transition: all 0.2s;
    }

    .cp-tab.active { background: #e94560; border-color: #e94560; color: #fff; }
    .cp-tab:hover:not(.active) { color: #fff; background: rgba(255,255,255,0.1); }

    .cp-media-item:hover { border-color: #e94560 !important; }
    .cp-media-item:hover .cp-media-overlay { opacity: 1 !important; }

    .pl-item {
        display: flex; align-items: center; gap: 8px;
        padding: 8px 10px; border-radius: 8px;
        border: 1px solid rgba(255,255,255,0.08);
        margin-bottom: 5px; background: rgba(255,255,255,0.03);
        transition: all 0.15s;
    }

    .pl-item:hover { border-color: rgba(233,69,96,0.3); }

    .pl-item-icon {
        width: 26px; height: 26px; border-radius: 6px;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.78rem; flex-shrink: 0;
    }

    .pl-item-title {
        font-size: 0.78rem; font-weight: 600; color: #fff;
        flex: 1; white-space: nowrap; overflow: hidden;
        text-overflow: ellipsis;
    }

    .pl-item-label { font-size: 0.68rem; color: rgba(255,255,255,0.35); }

    .pl-item-remove {
        background: none; border: none; color: rgba(255,255,255,0.2);
        cursor: pointer; padding: 2px 4px; border-radius: 4px;
        transition: color 0.15s;
    }

    .pl-item-remove:hover { color: #e94560; }

    .verse-pick-item {
        display: flex; align-items: flex-start; gap: 8px;
        padding: 7px 10px; border-radius: 6px;
        cursor: pointer; transition: all 0.15s;
        border: 1px solid transparent; margin-bottom: 3px;
    }

    .verse-pick-item:hover {
        background: rgba(233,69,96,0.08);
        border-color: rgba(233,69,96,0.2);
    }

    .verse-pick-num {
        font-size: 0.68rem; font-weight: 700;
        color: #e94560; min-width: 18px; padding-top: 2px;
    }

    .verse-pick-text {
        font-size: 0.78rem; line-height: 1.5;
        color: rgba(255,255,255,0.65); flex: 1;
    }
</style>

<script>
    let plItems = [];

    // ── Content Picker Tabs ──
    document.querySelectorAll('.cp-tab').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.cp-tab').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('#cp-bible,#cp-hymn,#cp-media,#cp-note')
                .forEach(p => p.style.display = 'none');
            this.classList.add('active');
            document.getElementById(this.dataset.tab).style.display = 'flex';
        });
    });

    // ── Bible picker ──
    document.getElementById('cp-book').addEventListener('change', cpLoadChapters);
    document.getElementById('cp-version').addEventListener('change', cpLoadChapters);

    function cpLoadChapters() {
        const bookId  = document.getElementById('cp-book').value;
        const version = document.getElementById('cp-version').value;
        const chapSel = document.getElementById('cp-chapter');
        chapSel.innerHTML = '<option value="">-- Chapter --</option>';
        document.getElementById('cp-verses').innerHTML = '';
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

    document.getElementById('cp-chapter').addEventListener('change', function() {
        const bookId  = document.getElementById('cp-book').value;
        const chapter = this.value;
        const version = document.getElementById('cp-version').value;
        const list    = document.getElementById('cp-verses');
        if (!bookId || !chapter) return;

        list.innerHTML = `<div class="text-center py-2">
            <div class="spinner-border spinner-border-sm text-danger"></div></div>`;

        fetch(`/presentation/verses?book_id=${bookId}&chapter=${chapter}&version=${version}`)
            .then(r => r.json())
            .then(verses => {
                list.innerHTML = '';
                verses.forEach(v => {
                    const item = document.createElement('div');
                    item.className = 'verse-pick-item';
                    item.innerHTML = `
                        <div class="verse-pick-num">${v.verse}</div>
                        <div class="verse-pick-text">${v.content}</div>
                        <button type="button"
                            style="background:rgba(233,69,96,0.15); color:#e94560;
                            border:none; border-radius:5px; padding:2px 7px;
                            font-size:0.68rem; cursor:pointer; flex-shrink:0;">
                            + Add
                        </button>`;
                    item.querySelector('button').addEventListener('click', () => {
                        addPlItem({
                            type:      'bible',
                            title:     v.reference,
                            content:   v.content,
                            reference: v.reference,
                            label:     version,
                            source_id: v.id,
                        });
                    });
                    list.appendChild(item);
                });
            });
    });

    // ── Hymn picker ──
    document.getElementById('cp-hymn-search').addEventListener('input', function() {
        const q = this.value.toLowerCase();
        document.querySelectorAll('.cp-hymn-item').forEach(item => {
            item.style.display =
                item.dataset.title.toLowerCase().includes(q) ? '' : 'none';
        });
    });

    document.querySelectorAll('.cp-hymn-item button').forEach(btn => {
        btn.addEventListener('click', function() {
            const item = this.closest('.cp-hymn-item');
            addPlItem({
                type:      'hymn',
                title:     item.dataset.title,
                content:   null,
                reference: item.dataset.title,
                label:     'Hymn',
                source_id: item.dataset.id,
            });
        });
    });

    // ── Media picker ──
    document.querySelectorAll('.cp-media-item').forEach(item => {
        item.addEventListener('click', function() {
            addPlItem({
                type:      'media',
                title:     this.dataset.title,
                content:   this.dataset.url,
                reference: this.dataset.title,
                label:     'Background',
                source_id: this.dataset.id,
            });
        });
    });

    // ── Note picker ──
    document.getElementById('cp-add-note').addEventListener('click', () => {
        const title   = document.getElementById('cp-note-title').value.trim();
        const content = document.getElementById('cp-note-content').value.trim();
        if (!title) { showToast('Enter a note title.', 'danger'); return; }
        addPlItem({ type:'note', title, content, reference:'', label:'Note', source_id:null });
        document.getElementById('cp-note-title').value   = '';
        document.getElementById('cp-note-content').value = '';
    });

    // ── Add item ──
    function addPlItem(item) {
        plItems.push(item);
        renderPlaylist();
        showToast(`"${item.title}" added!`, 'success');
    }

    function removeItem(index) {
        plItems.splice(index, 1);
        renderPlaylist();
    }

    // ── Render playlist ──
    function renderPlaylist() {
        const container = document.getElementById('playlistPreview');
        const emptyMsg  = document.getElementById('emptyPlaylistMsg');
        document.getElementById('itemCountBadge').textContent =
            plItems.length + ' items';

        if (!plItems.length) {
            emptyMsg.style.display = 'block';
            const existing = container.querySelectorAll('.pl-item');
            existing.forEach(el => el.remove());
            return;
        }

        emptyMsg.style.display = 'none';
        container.querySelectorAll('.pl-item').forEach(el => el.remove());

        const colors = { bible:'#e94560', hymn:'#198754',
                         media:'#0d6efd', note:'#fd7e14' };
        const icons  = { bible:'bi-book-half', hymn:'bi-music-note-beamed',
                         media:'bi-images', note:'bi-sticky' };

        plItems.forEach((item, index) => {
            const el = document.createElement('div');
            el.className = 'pl-item';
            el.innerHTML = `
                <div class="pl-item-icon"
                    style="background:${colors[item.type] || '#888'}20;
                    color:${colors[item.type] || '#888'};">
                    <i class="bi ${icons[item.type] || 'bi-file'}"></i>
                </div>
                <div style="flex:1; min-width:0;">
                    <div class="pl-item-title">${item.title}</div>
                    <div class="pl-item-label">${item.label || item.type}</div>
                </div>
                <button class="pl-item-remove"
                    onclick="removeItem(${index})">
                    <i class="bi bi-x"></i>
                </button>`;
            container.appendChild(el);
        });

        document.getElementById('itemsInput').value = JSON.stringify(plItems);
    }

    // ── Submit ──
    document.getElementById('managerPlaylistForm').addEventListener('submit', function() {
        document.getElementById('itemsInput').value = JSON.stringify(plItems);
    });
</script>
@endpush