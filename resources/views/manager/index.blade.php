@extends('layouts.manager')

@section('left-content')

{{-- ═══════════════════════════════════════════ --}}
{{-- BIBLE PANEL --}}
{{-- ═══════════════════════════════════════════ --}}
<div class="tab-panel" id="m-bible">

    {{-- Smart Search Bar --}}
    <div style="background:rgba(255,255,255,0.04);
        border:1px solid rgba(255,255,255,0.1);
        border-radius:12px; padding:10px 12px; flex-shrink:0;">

        <div style="display:flex; align-items:center; gap:6px; margin-bottom:8px;">
            <div style="position:relative; flex:1;" id="bookFieldWrap">
                <input type="text" id="bookInput"
                    placeholder="Type book name..."
                    autocomplete="off"
                    style="width:100%;
                    background:rgba(255,255,255,0.06);
                    border:1px solid rgba(255,255,255,0.1);
                    color:#fff; border-radius:8px;
                    font-size:0.82rem; padding:8px 10px;
                    outline:none; transition:all 0.2s;
                    font-family:'Inter',sans-serif;">
            </div>

            <div style="width:1px; height:24px;
                background:rgba(255,255,255,0.1); flex-shrink:0;"></div>

            <input type="number" id="chapterInput"
                placeholder="Ch." min="1" disabled
                style="width:55px; background:rgba(255,255,255,0.06);
                border:1px solid rgba(255,255,255,0.1);
                color:#fff; border-radius:8px;
                font-size:0.82rem; padding:8px;
                outline:none; font-family:'Inter',sans-serif;
                -moz-appearance:textfield;">

            <div style="color:rgba(255,255,255,0.4);
                font-size:1rem; flex-shrink:0;">:</div>

            <input type="number" id="verseInput"
                placeholder="Vs." min="1" disabled
                style="width:55px; background:rgba(255,255,255,0.06);
                border:1px solid rgba(255,255,255,0.1);
                color:#fff; border-radius:8px;
                font-size:0.82rem; padding:8px;
                outline:none; font-family:'Inter',sans-serif;
                -moz-appearance:textfield;">

            <select id="mb-version"
                style="background:rgba(255,255,255,0.06);
                border:1px solid rgba(255,255,255,0.1);
                color:#fff; border-radius:8px;
                font-size:0.78rem; padding:8px 6px;
                outline:none; width:65px; cursor:pointer;">
                <option value="KJV">KJV</option>
                <option value="NIV">NIV</option>
                <option value="ESV">ESV</option>
                <option value="NKJV">NKJV</option>
                <option value="NLT">NLT</option>
                <option value="AMP">AMP</option>
                <option value="MSG">MSG</option>
            </select>

            <button id="smartGoBtn" disabled
                style="background:#555; border:none; color:#fff;
                border-radius:8px; width:34px; height:34px;
                display:flex; align-items:center; justify-content:center;
                cursor:pointer; flex-shrink:0; font-size:0.85rem;
                transition:all 0.2s;">
                <i class="bi bi-search"></i>
            </button>
        </div>

        <div id="refPreview"
            style="display:none; font-size:0.72rem;
            color:rgba(255,255,255,0.4); padding:0 2px;"></div>
    </div>

    {{-- Hidden book data --}}
    <select id="mb-book" style="display:none;">
        @foreach($bibleBooks as $book)
            <option value="{{ $book->id }}"
                data-name="{{ strtolower($book->name) }}">
                {{ $book->name }}
            </option>
        @endforeach
    </select>

    {{-- Default state: shown when no search --}}
    <div id="bibleDefaultState"
        style="flex:1; display:flex; align-items:center;
        justify-content:center; flex-direction:column; gap:8px;
        color:rgba(255,255,255,0.2); text-align:center;">
        <i class="bi bi-book-half" style="font-size:2.5rem;"></i>
        <div style="font-size:0.82rem;">Type a book name to get started</div>
    </div>

    {{-- Verses state: hidden until search --}}
    <div id="bibleVersesState" style="display:none; flex-direction:column;
        gap:8px; flex:1; min-height:0; overflow:hidden;">

        {{-- Verses header with close button --}}
        <div id="versesHeader"
            style="display:flex; align-items:center;
            justify-content:space-between; padding:8px 10px;
            background:rgba(233,69,96,0.08);
            border-radius:8px; border:1px solid rgba(233,69,96,0.2);
            flex-shrink:0;">
            <div id="versesHeaderText"
                style="font-size:0.78rem; color:#e94560; font-weight:600;">
            </div>
            <button onclick="clearVerses()"
                style="background:rgba(233,69,96,0.15); border:none;
                color:#e94560; border-radius:6px; padding:3px 10px;
                font-size:0.72rem; cursor:pointer;
                display:flex; align-items:center; gap:4px;">
                <i class="bi bi-x-circle"></i> Close
            </button>
        </div>

        {{-- Verses list — scrolls on its own --}}
        <div id="mb-verses"
            style="flex:1; overflow-y:auto; overflow-x:hidden;
            border-radius:8px; padding:4px;">
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════ --}}
{{-- HYMN PANEL --}}
{{-- ═══════════════════════════════════════════ --}}
<div class="tab-panel" id="m-hymn">

    <div style="display:flex; gap:8px; flex-shrink:0;">
        <input type="text" class="form-control form-control-sm"
            id="mb-hymn-search" placeholder="Search hymns..."
            style="flex:1;">
        <a href="{{ route('manager.hymns.create') }}"
            class="nav-btn primary"
            style="white-space:nowrap; text-decoration:none;
            text-align:center; padding:6px 14px; font-size:0.78rem;
            display:flex; align-items:center; gap:4px; flex-shrink:0;">
            <i class="bi bi-plus-circle"></i> Add
        </a>
    </div>

    <div id="mb-hymn-list" style="flex:1; overflow-y:auto;
        border-radius:10px; background:rgba(255,255,255,0.02);
        border:1px solid rgba(255,255,255,0.06); padding:8px;">
        @forelse($hymns as $hymn)
        <div class="hymn-item" data-id="{{ $hymn->id }}"
            data-title="{{ $hymn->title }}">
            <div style="flex:1; min-width:0;">
                <div class="hymn-title">
                    @if($hymn->hymn_number)
                        <span style="color:rgba(255,255,255,0.3);
                            font-size:0.72rem; margin-right:4px;">
                            #{{ $hymn->hymn_number }}
                        </span>
                    @endif
                    {{ $hymn->title }}
                </div>
                <div class="hymn-author">
                    {{ $hymn->author ?? 'Unknown' }}
                    · {{ count($hymn->sections) }} sections
                </div>
            </div>
            <div style="display:flex; align-items:center;
                gap:6px; flex-shrink:0;">
                <span style="font-size:0.68rem;
                    background:rgba(233,69,96,0.15);
                    color:#e94560; padding:2px 8px; border-radius:4px;">
                    {{ $hymn->category }}
                </span>
                <a href="{{ route('manager.hymns.edit', $hymn->id) }}"
                    style="color:rgba(255,255,255,0.3); font-size:0.78rem;
                    text-decoration:none; padding:2px 6px;"
                    onclick="event.stopPropagation()">
                    <i class="bi bi-pencil"></i>
                </a>
            </div>
        </div>
        @empty
        <div class="text-center py-4"
            style="color:rgba(255,255,255,0.25); font-size:0.82rem;">
            <i class="bi bi-music-note-beamed d-block mb-2"
                style="font-size:1.8rem;"></i>
            No hymns yet. Click Add to create one.
        </div>
        @endforelse
    </div>

    <div id="mb-hymn-sections"
        style="display:none; flex-direction:column;
        gap:6px; flex:1; min-height:0; overflow:hidden;">
        <div style="display:flex; align-items:center;
            justify-content:space-between; flex-shrink:0;">
            <div style="font-size:0.78rem; font-weight:600; color:#e94560;"
                id="mb-hymn-title"></div>
            <button onclick="showHymnList()"
                style="background:none; border:none;
                color:rgba(255,255,255,0.4);
                font-size:0.75rem; cursor:pointer;">
                <i class="bi bi-arrow-left me-1"></i>Back
            </button>
        </div>
        <div id="mb-sections-list" style="flex:1; overflow-y:auto;
            border-radius:8px; padding:4px;"></div>
    </div>
</div>

{{-- ═══════════════════════════════════════════ --}}
{{-- MEDIA PANEL --}}
{{-- ═══════════════════════════════════════════ --}}
<div class="tab-panel" id="m-media">

    <div id="mediaUploadZone"
        style="border:2px dashed rgba(255,255,255,0.15);
        border-radius:10px; padding:14px; text-align:center;
        cursor:pointer; transition:all 0.2s; flex-shrink:0;">
        <input type="file" id="mediaFileInput"
            accept="image/*,video/*" multiple hidden>
        <i class="bi bi-cloud-arrow-up"
            style="font-size:1.6rem; color:rgba(255,255,255,0.25);
            display:block; margin-bottom:4px;"></i>
        <div style="font-size:0.75rem; color:rgba(255,255,255,0.4);">
            Click or drag to upload
        </div>
        <div style="font-size:0.65rem; color:rgba(255,255,255,0.2);
            margin-top:2px;">
            JPG, PNG, MP4 · Max 100MB
        </div>
    </div>

    <div id="mediaUploadForm"
        style="display:none; background:rgba(255,255,255,0.04);
        border-radius:10px; padding:12px; flex-shrink:0;">
        <div style="font-size:0.7rem; color:rgba(255,255,255,0.4);
            margin-bottom:8px;" id="selectedFilesInfo"></div>
        <div class="row g-2 mb-2">
            <div class="col-12">
                <input type="text" id="uploadTitle"
                    class="form-control form-control-sm"
                    placeholder="Title...">
            </div>
            <div class="col-6">
                <select id="uploadCategory"
                    class="form-select form-select-sm">
                    <option value="Worship">Worship</option>
                    <option value="Prayer">Prayer</option>
                    <option value="Announcement">Announcement</option>
                    <option value="General" selected>General</option>
                    <option value="Christmas">Christmas</option>
                    <option value="Easter">Easter</option>
                </select>
            </div>
            <div class="col-6">
                <select id="uploadUsageType"
                    class="form-select form-select-sm">
                    <option value="background">Background</option>
                    <option value="image">Normal Image</option>
                    <option value="announcement">Announcement</option>
                    <option value="logo">Logo</option>
                    <option value="other">Other</option>
                </select>
            </div>
        </div>
        <div id="uploadProgressWrap"
            style="display:none; margin-bottom:8px;">
            <div style="display:flex; justify-content:space-between;
                font-size:0.7rem; color:rgba(255,255,255,0.4);
                margin-bottom:4px;">
                <span>Uploading...</span>
                <span id="uploadPercent">0%</span>
            </div>
            <div style="background:rgba(255,255,255,0.1);
                border-radius:10px; height:4px; overflow:hidden;">
                <div id="uploadProgressBar"
                    style="height:100%; width:0%; background:#e94560;
                    border-radius:10px; transition:width 0.3s;"></div>
            </div>
        </div>
        <div style="display:flex; gap:6px;">
            <button id="uploadSubmitBtn" class="nav-btn primary"
                style="flex:1; padding:7px;">
                <i class="bi bi-upload me-1"></i> Upload
            </button>
            <button id="uploadCancelBtn" class="nav-btn"
                style="padding:7px 12px;">Cancel</button>
        </div>
    </div>

    <div style="display:flex; gap:6px; flex-shrink:0; flex-wrap:wrap;">
        <button class="media-filter-btn active" data-filter="all">All</button>
        <button class="media-filter-btn" data-filter="background">BG</button>
        <button class="media-filter-btn" data-filter="image">Image</button>
        <button class="media-filter-btn" data-filter="announcement">Announce</button>
        <button class="media-filter-btn" data-filter="logo">Logo</button>
    </div>

    <div style="font-size:0.68rem; color:rgba(255,255,255,0.3);
        text-transform:uppercase; letter-spacing:1px; flex-shrink:0;"
        id="mediaGridTitle">
        {{ $media->count() }} files
    </div>

    <div style="flex:1; overflow-y:auto; border-radius:10px;
        background:rgba(255,255,255,0.02);
        border:1px solid rgba(255,255,255,0.06); padding:8px;">
        @if($media->count() > 0)
        <div class="media-grid" id="mediaGrid">
            @foreach($media as $item)
            <div class="media-thumb-item"
                data-id="{{ $item->id }}"
                data-url="{{ $item->url }}"
                data-title="{{ $item->title }}"
                data-usage="{{ $item->usage_type ?? 'background' }}">
                <img src="{{ $item->url }}"
                    alt="{{ $item->title }}" loading="lazy">
                <div class="media-thumb-overlay">
                    <i class="bi bi-display-fill"></i>
                </div>
                <div class="media-thumb-title">{{ $item->title }}</div>
                <span class="media-usage-badge">
                    {{ ucfirst($item->usage_type ?? 'bg') }}
                </span>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-4" id="noMediaMsg"
            style="color:rgba(255,255,255,0.25); font-size:0.82rem;">
            <i class="bi bi-images d-block mb-2" style="font-size:1.8rem;"></i>
            No media uploaded yet
        </div>
        @endif
    </div>
</div>

{{-- ═══════════════════════════════════════════ --}}
{{-- PLAYLIST PANEL --}}
{{-- ═══════════════════════════════════════════ --}}
<div class="tab-panel" id="m-playlist">

    <div style="display:flex; gap:8px; flex-shrink:0;">
        <div style="font-size:0.78rem; font-weight:600;
            color:rgba(255,255,255,0.6); flex:1;
            display:flex; align-items:center;">
            Playlists
        </div>
        <a href="{{ route('manager.playlist.create') }}"
            class="nav-btn primary"
            style="white-space:nowrap; text-decoration:none;
            text-align:center; padding:6px 14px; font-size:0.78rem;
            display:flex; align-items:center; gap:4px; flex-shrink:0;">
            <i class="bi bi-plus-circle"></i> New
        </a>
    </div>

    <div id="mb-playlist-list" style="flex:1; overflow-y:auto;
        border-radius:10px; background:rgba(255,255,255,0.02);
        border:1px solid rgba(255,255,255,0.06); padding:8px;">
        @forelse($playlists as $playlist)
        <div class="hymn-item" data-id="{{ $playlist->id }}"
            data-title="{{ $playlist->title }}">
            <div style="flex:1; min-width:0;">
                <div class="hymn-title">{{ $playlist->title }}</div>
                <div class="hymn-author">
                    {{ $playlist->items->count() }} items
                    @if($playlist->service_date)
                        · {{ $playlist->service_date->format('M d, Y') }}
                    @endif
                </div>
            </div>
            <span style="font-size:0.68rem;
                background:rgba(255,255,255,0.08);
                color:rgba(255,255,255,0.5);
                padding:2px 8px; border-radius:4px; flex-shrink:0;">
                {{ ucfirst($playlist->status) }}
            </span>
        </div>
        @empty
        <div class="text-center py-4"
            style="color:rgba(255,255,255,0.25); font-size:0.82rem;">
            <i class="bi bi-collection-play d-block mb-2"
                style="font-size:1.8rem;"></i>
            No playlists yet. Click New to create one.
        </div>
        @endforelse
    </div>

    <div id="mb-playlist-items"
        style="display:none; flex-direction:column;
        gap:6px; flex:1; min-height:0; overflow:hidden;">
        <div style="display:flex; align-items:center;
            justify-content:space-between; flex-shrink:0;">
            <div style="font-size:0.78rem; font-weight:600; color:#e94560;"
                id="mb-playlist-title"></div>
            <button onclick="showPlaylistList()"
                style="background:none; border:none;
                color:rgba(255,255,255,0.4);
                font-size:0.75rem; cursor:pointer;">
                <i class="bi bi-arrow-left me-1"></i>Back
            </button>
        </div>
        <div id="mb-items-list" style="flex:1; overflow-y:auto;
            border-radius:8px; padding:4px;"></div>
    </div>
</div>

{{-- ═══════════════════════════════════════════ --}}
{{-- ANNOUNCEMENTS PANEL --}}
{{-- ═══════════════════════════════════════════ --}}
<div class="tab-panel" id="m-announce">

    <div style="display:flex; gap:8px; flex-shrink:0;">
        <div style="font-size:0.78rem; font-weight:600;
            color:rgba(255,255,255,0.6); flex:1;
            display:flex; align-items:center;">
            Announcements
        </div>
        <a href="{{ route('manager.announcements.create') }}"
            class="nav-btn primary"
            style="white-space:nowrap; text-decoration:none;
            text-align:center; padding:6px 14px; font-size:0.78rem;
            display:flex; align-items:center; gap:4px; flex-shrink:0;"
            target="_blank">
            <i class="bi bi-plus-circle"></i> New
        </a>
    </div>

    <div style="flex:1; overflow-y:auto;
        border-radius:10px; background:rgba(255,255,255,0.02);
        border:1px solid rgba(255,255,255,0.06); padding:8px;">
        @forelse($announcements as $announcement)
        <div style="padding:10px 12px; border-radius:8px;
            margin-bottom:6px; cursor:pointer;
            border:1px solid rgba(255,255,255,0.06);
            transition:all 0.15s; background:rgba(255,255,255,0.02);"
            class="announcement-item"
            data-id="{{ $announcement->id }}"
            data-content="{{ addslashes($announcement->content) }}"
            data-title="{{ addslashes($announcement->title) }}"
            data-category="{{ $announcement->category }}"
            data-bg="{{ $announcement->bg_color }}"
            data-textcolor="{{ $announcement->text_color }}">

            {{-- Color Preview --}}
            <div style="border-radius:6px; padding:8px 12px;
                margin-bottom:8px; text-align:center;
                background:{{ $announcement->bg_color }};">
                <div style="font-size:0.65rem; font-weight:700;
                    letter-spacing:2px; text-transform:uppercase;
                    color:{{ $announcement->text_color }}; opacity:0.6;">
                    {{ $announcement->category }}
                </div>
                <div style="font-size:0.82rem; font-weight:600;
                    color:{{ $announcement->text_color }};">
                    {{ $announcement->title }}
                </div>
            </div>

            <div style="display:flex; align-items:center;
                justify-content:space-between;">
                <div style="font-size:0.72rem;
                    color:rgba(255,255,255,0.35);">
                    {{ Str::limit($announcement->content, 40) }}
                </div>
                <button class="nav-btn primary announce-display-btn"
                    data-id="{{ $announcement->id }}"
                    style="flex:none; padding:4px 10px;
                    font-size:0.72rem;"
                    onclick="event.stopPropagation()">
                    <i class="bi bi-display"></i>
                </button>
            </div>
        </div>
        @empty
        <div class="text-center py-4"
            style="color:rgba(255,255,255,0.25); font-size:0.82rem;">
            <i class="bi bi-megaphone d-block mb-2"
                style="font-size:1.8rem;"></i>
            No announcements yet. Click New to create one.
        </div>
        @endforelse
    </div>
</div>

{{-- ═══════════════════════════════════════════ --}}
{{-- DISPLAY PANEL --}}
{{-- ═══════════════════════════════════════════ --}}
<div class="tab-panel" id="m-display">

    <div style="flex-shrink:0;">
        <div class="section-title">Theme</div>
        <div style="display:flex; flex-wrap:wrap; gap:6px;">
            <button class="ctrl-pill active" data-group="theme"
                onclick="setDisplayTheme('dark', this)">
                <i class="bi bi-moon-fill me-1"></i>Dark
            </button>
            <button class="ctrl-pill" data-group="theme"
                onclick="setDisplayTheme('light', this)">
                <i class="bi bi-sun-fill me-1"></i>Light
            </button>
            <button class="ctrl-pill" data-group="theme"
                onclick="setDisplayTheme('minimal', this)">
                <i class="bi bi-circle-half me-1"></i>Minimal
            </button>
            <button class="ctrl-pill" data-group="theme"
                onclick="setDisplayTheme('gradient', this)">
                <i class="bi bi-stars me-1"></i>Gradient
            </button>
            <button class="ctrl-pill" data-group="theme"
                onclick="setDisplayTheme('warm', this)">
                <i class="bi bi-fire me-1"></i>Warm
            </button>
        </div>
    </div>

    <div style="flex-shrink:0;">
        <div class="section-title">Font Style</div>
        <div style="display:flex; flex-wrap:wrap; gap:6px;">
            <button class="ctrl-pill active" data-group="font"
                onclick="setDisplayFont('Inter', this)">Modern</button>
            <button class="ctrl-pill" data-group="font"
                onclick="setDisplayFont('Georgia', this)">Serif</button>
            <button class="ctrl-pill" data-group="font"
                onclick="setDisplayFont('Playfair Display', this)">Elegant</button>
            <button class="ctrl-pill" data-group="font"
                onclick="setDisplayFont('Montserrat', this)">Bold</button>
        </div>
    </div>

    <div style="flex-shrink:0;">
        <div class="section-title">Text Size</div>
        <div style="display:flex; align-items:center; gap:10px;">
            <button class="ctrl-size-btn" onclick="changeDisplaySize(-0.2)">
                <i class="bi bi-dash-lg"></i>
            </button>
            <div style="flex:1; background:rgba(255,255,255,0.06);
                border-radius:8px; height:4px; position:relative;">
                <div id="sizeSliderFill"
                    style="height:100%; background:#e94560;
                    border-radius:8px; width:40%; transition:width 0.2s;">
                </div>
            </div>
            <button class="ctrl-size-btn" onclick="changeDisplaySize(0.2)">
                <i class="bi bi-plus-lg"></i>
            </button>
            <span id="displaySizeLabel"
                style="font-size:0.75rem; color:rgba(255,255,255,0.5);
                min-width:32px; text-align:right;">3.8</span>
        </div>
    </div>

    <div style="flex-shrink:0;">
        <div class="section-title">Text Alignment</div>
        <div style="display:flex; gap:6px;">
            <button class="ctrl-pill" data-group="align" style="flex:1;"
                onclick="setDisplayAlign('left', this)">
                <i class="bi bi-text-left"></i> Left
            </button>
            <button class="ctrl-pill active" data-group="align" style="flex:1;"
                onclick="setDisplayAlign('center', this)">
                <i class="bi bi-text-center"></i> Center
            </button>
            <button class="ctrl-pill" data-group="align" style="flex:1;"
                onclick="setDisplayAlign('right', this)">
                <i class="bi bi-text-right"></i> Right
            </button>
        </div>
    </div>

    <div style="flex-shrink:0;">
        <div class="section-title">Text Position</div>
        <div style="display:flex; gap:6px;">
            <button class="ctrl-pill" data-group="pos" style="flex:1;"
                onclick="setDisplayPosition('top', this)">
                <i class="bi bi-align-top"></i> Top
            </button>
            <button class="ctrl-pill active" data-group="pos" style="flex:1;"
                onclick="setDisplayPosition('center', this)">
                <i class="bi bi-align-middle"></i> Middle
            </button>
            <button class="ctrl-pill" data-group="pos" style="flex:1;"
                onclick="setDisplayPosition('bottom', this)">
                <i class="bi bi-align-bottom"></i> Bottom
            </button>
        </div>
    </div>

    <div style="flex-shrink:0;">
        <div class="section-title">Display Screen</div>
        <a href="{{ route('presentation.display') }}" target="_blank"
            style="display:flex; align-items:center; justify-content:center;
            gap:8px; background:linear-gradient(135deg,#e94560,#c23152);
            color:#fff; border-radius:8px; padding:10px; font-size:0.82rem;
            font-weight:600; text-decoration:none;">
            <i class="bi bi-fullscreen"></i> Open Display Screen
        </a>
    </div>

</div>

@endsection

{{-- ═══════════════════════════════════════════ --}}
{{-- RIGHT PANEL --}}
{{-- ═══════════════════════════════════════════ --}}
@section('right-content')

<div class="right-section">
    <div style="display:flex; align-items:center;
        justify-content:space-between; margin-bottom:10px;">
        <div class="right-title mb-0">Live Preview</div>
        <div class="live-badge">
            <div class="live-dot"></div> LIVE
        </div>
    </div>
    <div class="live-preview-wrap">
        <div class="preview-bg-layer" id="previewBg"></div>
        <div class="preview-content-layer" id="previewContent">
            <div class="preview-empty-state">
                <i class="bi bi-display"></i>
                <span>Screen is blank</span>
            </div>
        </div>
    </div>
</div>

<div class="right-section">
    <div class="right-title">Now Showing</div>
    <div class="now-showing" id="nowShowing">
        <div style="color:rgba(255,255,255,0.25); font-size:0.78rem;">
            Nothing on screen
        </div>
    </div>
</div>

<div class="right-section">
    <div class="right-title">Navigation</div>
    <div style="display:flex; gap:8px;">
        <button class="nav-btn" id="prevBtn">
            <i class="bi bi-skip-backward-fill me-1"></i> Prev
        </button>
        <button class="nav-btn primary" id="nextBtn">
            Next <i class="bi bi-skip-forward-fill ms-1"></i>
        </button>
    </div>
    <button class="clear-btn" id="clearBtn">
        <i class="bi bi-x-circle me-1"></i> Clear Screen
    </button>
    <a href="{{ route('presentation.display') }}" target="_blank"
        style="display:flex; align-items:center; justify-content:center;
        gap:8px; background:linear-gradient(135deg,#e94560,#c23152);
        color:#fff; border-radius:8px; padding:10px; font-size:0.82rem;
        font-weight:600; text-decoration:none; margin-top:8px;">
        <i class="bi bi-fullscreen"></i> Open Display Screen
    </a>
</div>

<div class="right-section">
    <div class="right-title">Active Background</div>
    <div id="activeBg"
        style="font-size:0.75rem; color:rgba(255,255,255,0.35);">
        No background selected
    </div>
    <div id="activeBgThumb" style="display:none; margin-top:8px;">
        <img id="activeBgImg" src=""
            style="width:100%; border-radius:8px; aspect-ratio:16/9;
            object-fit:cover; border:1px solid rgba(255,255,255,0.1);">
    </div>
</div>

<div class="right-section">
    <div class="right-title">Keyboard Shortcuts</div>
    <div style="display:flex; flex-direction:column; gap:4px;">
        <div style="display:flex; justify-content:space-between;
            font-size:0.72rem; color:rgba(255,255,255,0.35);">
            <span>Next slide</span>
            <span style="background:rgba(255,255,255,0.08);
                padding:1px 6px; border-radius:4px;">→ / ↓</span>
        </div>
        <div style="display:flex; justify-content:space-between;
            font-size:0.72rem; color:rgba(255,255,255,0.35);">
            <span>Prev slide</span>
            <span style="background:rgba(255,255,255,0.08);
                padding:1px 6px; border-radius:4px;">← / ↑</span>
        </div>
        <div style="display:flex; justify-content:space-between;
            font-size:0.72rem; color:rgba(255,255,255,0.35);">
            <span>Clear screen</span>
            <span style="background:rgba(255,255,255,0.08);
                padding:1px 6px; border-radius:4px;">Esc</span>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<style>
    .media-usage-badge {
        position: absolute;
        top: 4px; right: 4px;
        background: rgba(0,0,0,0.65);
        color: rgba(255,255,255,0.8);
        font-size: 0.55rem;
        padding: 1px 5px;
        border-radius: 4px;
        font-weight: 600;
    }

    .media-filter-btn {
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.1);
        color: rgba(255,255,255,0.5);
        border-radius: 6px;
        padding: 3px 10px;
        font-size: 0.72rem;
        cursor: pointer;
        transition: all 0.15s;
    }

    .media-filter-btn:hover {
        color: #fff;
        background: rgba(255,255,255,0.1);
    }

    .media-filter-btn.active {
        background: #e94560;
        border-color: #e94560;
        color: #fff;
    }

    .ctrl-pill {
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.1);
        color: rgba(255,255,255,0.6);
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 0.78rem;
        cursor: pointer;
        transition: all 0.2s;
        white-space: nowrap;
    }

    .ctrl-pill:hover { background: rgba(255,255,255,0.1); color: #fff; }
    .ctrl-pill.active { background: #e94560; border-color: #e94560; color: #fff; }

    .ctrl-size-btn {
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.1);
        color: rgba(255,255,255,0.7);
        border-radius: 8px;
        width: 32px; height: 32px;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.85rem; cursor: pointer;
        transition: all 0.2s; flex-shrink: 0;
    }

    .ctrl-size-btn:hover { background: rgba(255,255,255,0.15); color: #fff; }
</style>

<script>
const csrf = document.querySelector('meta[name="csrf-token"]').content;
let selectedBg   = null;
let currentQueue = [];
let currentIndex = 0;

// ════════════════════════════════
// BIBLE SMART SEARCH
// ════════════════════════════════
const bookInput    = document.getElementById('bookInput');
const chapterInput = document.getElementById('chapterInput');
const verseInput   = document.getElementById('verseInput');
const smartGoBtn   = document.getElementById('smartGoBtn');
const mbVersion    = document.getElementById('mb-version');
const refPreview   = document.getElementById('refPreview');

let selectedBookId   = null;
let selectedBookName = '';
let allBooks         = [];
let suggestionActive = false;

document.querySelectorAll('#mb-book option').forEach(opt => {
    if (opt.value) {
        allBooks.push({
            id:        opt.value,
            name:      opt.textContent.trim(),
            nameLower: opt.dataset.name,
        });
    }
});

bookInput.addEventListener('keydown', function(e) {
    if (suggestionActive &&
        (e.key === 'ArrowRight' || e.key === 'End' || e.key === 'Tab')) {
        e.preventDefault();
        acceptSuggestion();
        return;
    }
    if (e.key === 'Enter') {
        e.preventDefault();
        if (suggestionActive) {
            acceptSuggestion();
        } else if (selectedBookId) {
            chapterInput.focus();
        }
        return;
    }
    if (e.key === 'Backspace') {
        suggestionActive = false;
        selectedBookId   = null;
        selectedBookName = '';
        resetInputs();
    }
    if (e.key === 'Escape') {
        bookInput.value  = '';
        suggestionActive = false;
        selectedBookId   = null;
        selectedBookName = '';
        resetInputs();
        clearRefPreview();
    }
});

bookInput.addEventListener('input', function() {
    const typed = this.value;
    if (!typed) {
        suggestionActive = false;
        selectedBookId   = null;
        selectedBookName = '';
        resetInputs();
        clearRefPreview();
        return;
    }

    const match = allBooks.find(b =>
        b.nameLower.startsWith(typed.toLowerCase())
    );

    if (match) {
        const fullName = match.name;
        this.value     = fullName;
        this.setSelectionRange(typed.length, fullName.length);
        suggestionActive = true;
        selectedBookId   = match.id;
        selectedBookName = fullName;
        updateRefPreview();
    } else {
        suggestionActive = false;
        selectedBookId   = null;
        selectedBookName = '';
        resetInputs();
        clearRefPreview();
    }
});

function acceptSuggestion() {
    if (!selectedBookId) return;
    const len = bookInput.value.length;
    bookInput.setSelectionRange(len, len);
    suggestionActive      = false;
    chapterInput.disabled = false;
    chapterInput.style.borderColor = 'rgba(255,255,255,0.2)';
    chapterInput.style.background  = 'rgba(255,255,255,0.08)';
    chapterInput.focus();
    updateRefPreview();
}

function resetInputs() {
    chapterInput.value    = '';
    verseInput.value      = '';
    chapterInput.disabled = true;
    verseInput.disabled   = true;
    smartGoBtn.disabled   = true;
    chapterInput.style.borderColor = 'rgba(255,255,255,0.1)';
    chapterInput.style.background  = 'rgba(255,255,255,0.06)';
    verseInput.style.borderColor   = 'rgba(255,255,255,0.1)';
    verseInput.style.background    = 'rgba(255,255,255,0.06)';
    smartGoBtn.style.background    = '#555';
    clearRefPreview();
}

function updateRefPreview() {
    const book    = selectedBookName;
    const chapter = chapterInput.value;
    const verse   = verseInput.value;
    if (!book) { clearRefPreview(); return; }
    let ref = `<span style="color:#e94560; font-weight:600;">${book}</span>`;
    if (chapter)
        ref += ` <span style="color:rgba(255,255,255,0.6);">${chapter}</span>`;
    if (chapter && verse)
        ref += `:<span style="color:#e94560; font-weight:600;">${verse}</span>`;
    refPreview.innerHTML     = ref;
    refPreview.style.display = 'block';
}

function clearRefPreview() {
    refPreview.style.display = 'none';
    refPreview.innerHTML     = '';
}

chapterInput.addEventListener('input', function() {
    if (this.value) {
        verseInput.disabled          = false;
        verseInput.style.borderColor = 'rgba(255,255,255,0.2)';
        verseInput.style.background  = 'rgba(255,255,255,0.08)';
        smartGoBtn.disabled          = false;
        smartGoBtn.style.background  = '#e94560';
    } else {
        verseInput.disabled          = true;
        verseInput.value             = '';
        smartGoBtn.disabled          = true;
        verseInput.style.borderColor = 'rgba(255,255,255,0.1)';
        verseInput.style.background  = 'rgba(255,255,255,0.06)';
        smartGoBtn.style.background  = '#555';
    }
    updateRefPreview();
});

chapterInput.addEventListener('keydown', e => {
    if (e.key === 'Enter' && chapterInput.value) verseInput.focus();
});

verseInput.addEventListener('input', updateRefPreview);
verseInput.addEventListener('keydown', e => {
    if (e.key === 'Enter') smartGoBtn.click();
});

mbVersion.addEventListener('change', () => {
    if (selectedBookId && chapterInput.value) {
        loadBibleVerses(selectedBookId, chapterInput.value,
            mbVersion.value,
            verseInput.value ? parseInt(verseInput.value) : null);
    }
});

smartGoBtn.addEventListener('click', function() {
    if (!selectedBookId) {
        showToast('Please select a book first', 'danger');
        bookInput.focus(); return;
    }
    const chapter = chapterInput.value;
    const verse   = verseInput.value;
    const version = mbVersion.value;
    if (!chapter) {
        showToast('Please enter a chapter number', 'danger');
        chapterInput.focus(); return;
    }
    loadBibleVerses(selectedBookId, chapter, version,
        verse ? parseInt(verse) : null);
});

function loadBibleVerses(bookId, chapter, version, highlightVerse) {
    // Show verses state, hide default state
    document.getElementById('bibleDefaultState').style.display = 'none';
    const versesState = document.getElementById('bibleVersesState');
    versesState.style.display = 'flex';

    // Update header
    document.getElementById('versesHeaderText').innerHTML =
        `<i class="bi bi-book-half me-1"></i>
        ${selectedBookName} · Ch. ${chapter} · ${version}`;

    const list = document.getElementById('mb-verses');
    list.innerHTML = `<div class="text-center py-3">
        <div class="spinner-border spinner-border-sm text-danger"></div>
        </div>`;

    fetch(`/presentation/verses?book_id=${bookId}&chapter=${chapter}&version=${version}`)
        .then(r => r.json())
        .then(verses => {
            list.innerHTML = '';

            if (!verses.length) {
                list.innerHTML = `<div class="text-center py-3"
                    style="color:rgba(255,255,255,0.25); font-size:0.82rem;">
                    No verses found for this version/chapter.</div>`;
                return;
            }

            currentQueue = verses.map(v => ({
                type: 'bible', content: v.content,
                reference: v.reference, label: version,
            }));

            verses.forEach((v, i) => {
                const item = document.createElement('div');
                item.className = 'verse-item';
                if (highlightVerse && v.verse === highlightVerse) {
                    item.classList.add('active');
                    currentIndex = i;
                }
                item.innerHTML = `
                    <div class="verse-num">${v.verse}</div>
                    <div class="verse-text">${v.content}</div>
                    <button class="verse-send-btn">
                        <i class="bi bi-display me-1"></i>Display
                    </button>`;
                item.querySelector('.verse-send-btn').addEventListener('click', e => {
                    e.stopPropagation();
                    document.querySelectorAll('.verse-item')
                        .forEach(x => x.classList.remove('active'));
                    item.classList.add('active');
                    currentIndex = i;
                    sendToDisplay({
                        content_type:      'bible',
                        content_main:      v.content,
                        content_reference: v.reference,
                        content_label:     version,
                    });
                });
                list.appendChild(item);
            });

            if (highlightVerse) {
                const activeItem = list.querySelector('.verse-item.active');
                if (activeItem) {
                    setTimeout(() => activeItem.scrollIntoView({
                        behavior: 'smooth', block: 'center'
                    }), 100);
                }
            }
            updateRefPreview();
        })
        .catch(() => {
            list.innerHTML = `<div class="text-center py-3"
                style="color:rgba(255,255,255,0.25); font-size:0.82rem;">
                Error loading verses.</div>`;
        });
}

function clearVerses() {
    // Hide verses state, show default state
    document.getElementById('bibleVersesState').style.display = 'none';
    document.getElementById('bibleDefaultState').style.display = 'flex';

    // Reset all inputs
    bookInput.value  = '';
    selectedBookId   = null;
    selectedBookName = '';
    suggestionActive = false;
    resetInputs();
    clearRefPreview();

    // Clear verses list
    document.getElementById('mb-verses').innerHTML = '';
}

// ════════════════════════════════
// HYMNS
// ════════════════════════════════
document.getElementById('mb-hymn-search').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#mb-hymn-list .hymn-item').forEach(item => {
        item.style.display =
            item.dataset.title.toLowerCase().includes(q) ? '' : 'none';
    });
});

document.querySelectorAll('#mb-hymn-list .hymn-item').forEach(item => {
    item.addEventListener('click', function(e) {
        if (e.target.closest('a')) return;
        loadHymnSections(this.dataset.id, this.dataset.title);
    });
});

function showHymnList() {
    document.getElementById('mb-hymn-list').style.display     = 'flex';
    document.getElementById('mb-hymn-sections').style.display = 'none';
}

function loadHymnSections(hymnId, title) {
    document.getElementById('mb-hymn-list').style.display     = 'none';
    document.getElementById('mb-hymn-sections').style.display = 'flex';
    document.getElementById('mb-hymn-title').textContent      = title;
    document.getElementById('mb-sections-list').innerHTML     =
        `<div class="text-center py-3">
        <div class="spinner-border spinner-border-sm text-danger"></div>
        </div>`;

    fetch(`/presentation/hymn/${hymnId}/sections`)
        .then(r => r.json())
        .then(sections => {
            const container = document.getElementById('mb-sections-list');
            container.innerHTML = '';
            currentQueue = sections.map(s => ({
                type: 'hymn', content: s.content,
                reference: title, label: s.label,
            }));
            sections.forEach((s, i) => {
                const item = document.createElement('div');
                item.className = 'section-item';
                item.innerHTML = `
                    <div style="flex:1; min-width:0;">
                        <div class="section-label">${s.label}</div>
                        <div class="section-preview">
                            ${s.content.substring(0, 55)}...
                        </div>
                    </div>
                    <button class="nav-btn primary"
                        style="flex:none; padding:4px 10px;
                        font-size:0.72rem;">
                        <i class="bi bi-display"></i>
                    </button>`;
                item.querySelector('button').addEventListener('click', () => {
                    document.querySelectorAll('.section-item')
                        .forEach(x => x.classList.remove('active'));
                    item.classList.add('active');
                    currentIndex = i;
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

// ════════════════════════════════
// MEDIA
// ════════════════════════════════
document.querySelectorAll('.media-filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.media-filter-btn')
            .forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        const filter = this.dataset.filter;
        document.querySelectorAll('.media-thumb-item').forEach(item => {
            item.style.display =
                (filter === 'all' || item.dataset.usage === filter) ? '' : 'none';
        });
    });
});

function attachMediaEvents() {
    document.querySelectorAll('.media-thumb-item').forEach(item => {
        item.addEventListener('click', function() {
            document.querySelectorAll('.media-thumb-item')
                .forEach(x => x.classList.remove('active'));
            this.classList.add('active');
            selectedBg = {
                id: this.dataset.id, url: this.dataset.url,
                title: this.dataset.title,
            };
            document.getElementById('previewBg').style.backgroundImage =
                `url(${this.dataset.url})`;
            document.getElementById('activeBg').innerHTML =
                `<span style="color:rgba(255,255,255,0.6);">
                ${this.dataset.title}</span>`;
            document.getElementById('activeBgThumb').style.display = 'block';
            document.getElementById('activeBgImg').src = this.dataset.url;
            sendToDisplay({
                content_type:        'media',
                content_main:        null,
                content_reference:   this.dataset.url,
                content_label:       'Background',
                media_background_id: this.dataset.id,
            });
        });
    });
}

attachMediaEvents();

const uploadZone     = document.getElementById('mediaUploadZone');
const mediaFileInput = document.getElementById('mediaFileInput');
const uploadForm     = document.getElementById('mediaUploadForm');
let uploadFiles      = [];

uploadZone.addEventListener('click', () => mediaFileInput.click());
uploadZone.addEventListener('dragover', e => {
    e.preventDefault();
    uploadZone.style.borderColor = '#e94560';
    uploadZone.style.background  = 'rgba(233,69,96,0.06)';
});
uploadZone.addEventListener('dragleave', () => {
    uploadZone.style.borderColor = 'rgba(255,255,255,0.15)';
    uploadZone.style.background  = 'transparent';
});
uploadZone.addEventListener('drop', e => {
    e.preventDefault();
    uploadZone.style.borderColor = 'rgba(255,255,255,0.15)';
    uploadZone.style.background  = 'transparent';
    handleUploadFiles([...e.dataTransfer.files]);
});
mediaFileInput.addEventListener('change', function() {
    handleUploadFiles([...this.files]);
});

function handleUploadFiles(files) {
    uploadFiles = files;
    if (!files.length) return;
    document.getElementById('selectedFilesInfo').textContent =
        files.length + ' file(s): ' +
        files.map(f => f.name).join(', ').substring(0, 60);
    if (files.length === 1)
        document.getElementById('uploadTitle').value =
            files[0].name.replace(/\.[^/.]+$/, '');
    uploadForm.style.display = 'block';
    uploadZone.style.display = 'none';
}

document.getElementById('uploadCancelBtn').addEventListener('click', () => {
    uploadFiles              = [];
    uploadForm.style.display = 'none';
    uploadZone.style.display = 'block';
    mediaFileInput.value     = '';
});

document.getElementById('uploadSubmitBtn').addEventListener('click', () => {
    if (!uploadFiles.length) return;
    const title     = document.getElementById('uploadTitle').value.trim() || 'Untitled';
    const category  = document.getElementById('uploadCategory').value;
    const usageType = document.getElementById('uploadUsageType').value;
    const formData  = new FormData();
    formData.append('title', title);
    formData.append('category', category);
    formData.append('usage_type', usageType);
    formData.append('_token', csrf);
    uploadFiles.forEach(f => formData.append('files[]', f));

    document.getElementById('uploadProgressWrap').style.display = 'block';
    document.getElementById('uploadSubmitBtn').disabled         = true;

    const xhr = new XMLHttpRequest();
    xhr.open('POST', '/media');
    xhr.upload.addEventListener('progress', e => {
        if (!e.lengthComputable) return;
        const pct = Math.round((e.loaded / e.total) * 100);
        document.getElementById('uploadProgressBar').style.width = pct + '%';
        document.getElementById('uploadPercent').textContent     = pct + '%';
    });
    xhr.addEventListener('load', () => {
        uploadFiles              = [];
        uploadForm.style.display = 'none';
        uploadZone.style.display = 'block';
        mediaFileInput.value     = '';
        document.getElementById('uploadProgressWrap').style.display = 'none';
        document.getElementById('uploadProgressBar').style.width    = '0%';
        document.getElementById('uploadSubmitBtn').disabled         = false;
        showToast('Media uploaded!', 'success');
        reloadMediaGrid();
    });
    xhr.addEventListener('error', () => {
        showToast('Upload failed.', 'danger');
        document.getElementById('uploadSubmitBtn').disabled = false;
    });
    xhr.send(formData);
});

function reloadMediaGrid() {
    fetch('/manager/media-list')
        .then(r => r.json())
        .then(items => {
            let grid  = document.getElementById('mediaGrid');
            const noMsg = document.getElementById('noMediaMsg');
            document.getElementById('mediaGridTitle').textContent =
                items.length + ' files';
            if (!items.length) {
                if (grid)  grid.innerHTML = '';
                if (noMsg) noMsg.style.display = 'block';
                return;
            }
            if (noMsg) noMsg.style.display = 'none';
            let html = '';
            items.forEach(item => {
                html += `
                    <div class="media-thumb-item"
                        data-id="${item.id}"
                        data-url="${item.url}"
                        data-title="${item.title}"
                        data-usage="${item.usage_type || 'background'}">
                        <img src="${item.url}" alt="${item.title}" loading="lazy">
                        <div class="media-thumb-overlay">
                            <i class="bi bi-display-fill"></i>
                        </div>
                        <div class="media-thumb-title">${item.title}</div>
                        <span class="media-usage-badge">
                            ${item.usage_type || 'bg'}
                        </span>
                    </div>`;
            });
            if (grid) {
                grid.innerHTML = html;
            } else {
                const newGrid = document.createElement('div');
                newGrid.className = 'media-grid';
                newGrid.id        = 'mediaGrid';
                newGrid.innerHTML = html;
                document.querySelector('#m-media > div:last-child')
                    .appendChild(newGrid);
            }
            attachMediaEvents();
        });
}

// ════════════════════════════════
// PLAYLIST
// ════════════════════════════════
document.querySelectorAll('#mb-playlist-list .hymn-item').forEach(item => {
    item.addEventListener('click', function() {
        loadPlaylistItems(this.dataset.id, this.dataset.title);
    });
});

function showPlaylistList() {
    document.getElementById('mb-playlist-list').style.display  = 'block';
    document.getElementById('mb-playlist-items').style.display = 'none';
}

function loadPlaylistItems(playlistId, title) {
    document.getElementById('mb-playlist-list').style.display  = 'none';
    document.getElementById('mb-playlist-items').style.display = 'flex';
    document.getElementById('mb-playlist-title').textContent   = title;

    const playlists = @json($playlists);
    const found     = playlists.find(p => p.id == playlistId);

    if (!found || !found.items || !found.items.length) {
        document.getElementById('mb-items-list').innerHTML =
            `<div class="text-center py-3"
            style="color:rgba(255,255,255,0.25); font-size:0.82rem;">
            This playlist has no items.</div>`;
        return;
    }

    const container = document.getElementById('mb-items-list');
    container.innerHTML = '';

    const typeColors = {
        bible:'#e94560', hymn:'#198754',
        media:'#0d6efd', note:'#fd7e14'
    };
    const typeIcons = {
        bible:'bi-book-half', hymn:'bi-music-note-beamed',
        media:'bi-images', note:'bi-sticky'
    };

    currentQueue = found.items.map(item => ({
        type:      item.item_type,
        content:   item.item_content,
        reference: item.item_reference,
        label:     item.item_label,
    }));

    found.items.forEach((item, i) => {
        const el = document.createElement('div');
        el.className = 'playlist-run-item';
        el.innerHTML = `
            <div class="run-item-icon"
                style="background:${typeColors[item.item_type]||'#888'}20;
                color:${typeColors[item.item_type]||'#888'};">
                <i class="bi ${typeIcons[item.item_type]||'bi-file'}"></i>
            </div>
            <div style="flex:1; min-width:0;">
                <div class="run-item-title">${item.item_title}</div>
                <div class="run-item-label">
                    ${item.item_label||item.item_type}
                </div>
            </div>
            <button class="nav-btn primary"
                style="flex:none; padding:4px 10px; font-size:0.72rem;">
                <i class="bi bi-display"></i>
            </button>`;
        el.querySelector('button').addEventListener('click', () => {
            document.querySelectorAll('.playlist-run-item')
                .forEach(x => x.classList.remove('active'));
            el.classList.add('active');
            currentIndex = i;
            sendToDisplay({
                content_type:      item.item_type,
                content_main:      item.item_content,
                content_reference: item.item_reference,
                content_label:     item.item_label,
            });
        });
        el.addEventListener('click', () => {
            document.querySelectorAll('.playlist-run-item')
                .forEach(x => x.classList.remove('active'));
            el.classList.add('active');
            currentIndex = i;
        });
        container.appendChild(el);
    });
}

// ════════════════════════════════
// SEND TO DISPLAY
// ════════════════════════════════
function sendToDisplay(data) {
    if (selectedBg && data.content_type !== 'media') {
        data.media_background_id = selectedBg.id;
    }
    fetch('/presentation/send', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrf,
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

// ════════════════════════════════
// UPDATE PREVIEW
// ════════════════════════════════
function updatePreview(display) {
    const content    = document.getElementById('previewContent');
    const nowShowing = document.getElementById('nowShowing');

    if (display.content_type === 'media' && display.content_reference) {
        document.getElementById('previewBg').style.backgroundImage =
            `url(${display.content_reference})`;
    }

    if (display.content_type === 'blank' || !display.content_main) {
        content.innerHTML = `<div class="preview-empty-state">
            <i class="bi bi-display"></i>
            <span>Screen is blank</span></div>`;
        nowShowing.innerHTML =
            `<div style="color:rgba(255,255,255,0.25); font-size:0.78rem;">
            Nothing on screen</div>`;
        return;
    }

    content.innerHTML = `
        <div class="preview-ref">
            ${display.content_reference ?? ''}
            ${display.content_label ? '· ' + display.content_label : ''}
        </div>
        <div class="preview-txt">
            ${(display.content_main ?? '').substring(0, 120)}
            ${display.content_main?.length > 120 ? '...' : ''}
        </div>`;

    nowShowing.innerHTML = `
        <div class="ns-ref">${display.content_reference ?? ''}</div>
        <div class="ns-label">${display.content_label ?? ''}</div>
        <div class="ns-content">
            ${(display.content_main ?? '').substring(0, 100)}...
        </div>`;
}

// ════════════════════════════════
// PREV / NEXT / CLEAR
// ════════════════════════════════
document.getElementById('prevBtn').addEventListener('click', () => {
    if (!currentQueue.length || currentIndex <= 0) return;
    currentIndex--;
    const item = currentQueue[currentIndex];
    sendToDisplay({
        content_type:      item.type,
        content_main:      item.content,
        content_reference: item.reference,
        content_label:     item.label,
    });
});

document.getElementById('nextBtn').addEventListener('click', () => {
    if (!currentQueue.length || currentIndex >= currentQueue.length - 1) return;
    currentIndex++;
    const item = currentQueue[currentIndex];
    sendToDisplay({
        content_type:      item.type,
        content_main:      item.content,
        content_reference: item.reference,
        content_label:     item.label,
    });
});

document.addEventListener('keydown', e => {
    if (e.key === 'ArrowRight' || e.key === 'ArrowDown')
        document.getElementById('nextBtn').click();
    if (e.key === 'ArrowLeft'  || e.key === 'ArrowUp')
        document.getElementById('prevBtn').click();
    if (e.key === 'Escape')
        document.getElementById('clearBtn').click();
});

document.getElementById('clearBtn').addEventListener('click', () => {
    fetch('/presentation/clear', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrf },
    })
    .then(() => {
        updatePreview({ content_type: 'blank' });
        showToast('Screen cleared!', 'info');
    });
});

// ════════════════════════════════
// DISPLAY CONTROLS
// ════════════════════════════════
let displaySize = parseFloat(localStorage.getItem('dp_size') || '3.8');

function setDisplayTheme(theme, btn) {
    localStorage.setItem('dp_theme', theme);
    document.querySelectorAll('[data-group="theme"]')
        .forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');
    showToast('Theme: ' + theme, 'success');
}

function setDisplayFont(font, btn) {
    localStorage.setItem('dp_font', font);
    document.querySelectorAll('[data-group="font"]')
        .forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');
    showToast('Font: ' + font, 'success');
}

function changeDisplaySize(delta) {
    displaySize = Math.min(8, Math.max(1.5,
        parseFloat((displaySize + delta).toFixed(1))));
    localStorage.setItem('dp_size', displaySize);
    document.getElementById('displaySizeLabel').textContent =
        displaySize.toFixed(1);
    const pct = ((displaySize - 1.5) / (8 - 1.5)) * 100;
    document.getElementById('sizeSliderFill').style.width = pct + '%';
    showToast('Text size: ' + displaySize, 'info');
}

function setDisplayAlign(align, btn) {
    localStorage.setItem('dp_align', align);
    document.querySelectorAll('[data-group="align"]')
        .forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');
    showToast('Alignment: ' + align, 'success');
}

function setDisplayPosition(pos, btn) {
    localStorage.setItem('dp_pos', pos);
    document.querySelectorAll('[data-group="pos"]')
        .forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');
    showToast('Position: ' + pos, 'success');
}

(function() {
    const size = displaySize;
    const pct  = ((size - 1.5) / (8 - 1.5)) * 100;
    const lbl  = document.getElementById('displaySizeLabel');
    const fill = document.getElementById('sizeSliderFill');
    if (lbl)  lbl.textContent  = size.toFixed(1);
    if (fill) fill.style.width = pct + '%';

    const savedTheme = localStorage.getItem('dp_theme') || 'dark';
    const savedFont  = localStorage.getItem('dp_font')  || 'Inter';
    const savedAlign = localStorage.getItem('dp_align') || 'center';
    const savedPos   = localStorage.getItem('dp_pos')   || 'center';

    document.querySelectorAll('[data-group="theme"]').forEach(b => {
        b.classList.toggle('active',
            b.getAttribute('onclick')?.includes(`'${savedTheme}'`));
    });
    document.querySelectorAll('[data-group="font"]').forEach(b => {
        b.classList.toggle('active',
            b.getAttribute('onclick')?.includes(`'${savedFont}'`));
    });
    document.querySelectorAll('[data-group="align"]').forEach(b => {
        b.classList.toggle('active',
            b.getAttribute('onclick')?.includes(`'${savedAlign}'`));
    });
    document.querySelectorAll('[data-group="pos"]').forEach(b => {
        b.classList.toggle('active',
            b.getAttribute('onclick')?.includes(`'${savedPos}'`));
    });
})();

// ════════════════════════════════
// ANNOUNCEMENTS
// ════════════════════════════════
document.querySelectorAll('.announce-display-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const item = this.closest('.announcement-item');
        fetch(`/announcements/${this.dataset.id}/display`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf },
        })
        .then(r => r.json())
        .then(() => showToast('Announcement sent to display!', 'success'));
    });
});

// ════════════════════════════════
// POLL STATE EVERY 2 SECONDS
// ════════════════════════════════
setInterval(() => {
    fetch('/presentation/state')
        .then(r => r.json())
        .then(display => updatePreview(display));
}, 2000);
</script>
@endpush