@extends('layouts.manager')

@section('left-content')

<div class="tab-panel" id="m-bible"
    style="display:flex; flex-direction:column; gap:12px;">

    <div style="display:flex; align-items:center; gap:10px; flex-shrink:0;">
        <a href="{{ route('manager.index') }}"
            style="color:rgba(255,255,255,0.4); font-size:0.8rem;
            text-decoration:none;">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
        <div style="font-size:0.85rem; font-weight:600; color:#fff;">
            New Announcement
        </div>
    </div>

    <form method="POST" action="{{ route('manager.announcements.store') }}"
        id="annForm"
        style="display:flex; flex-direction:column;
        gap:10px; overflow-y:auto; flex:1;">
        @csrf

        <div>
            <label class="form-label">Title *</label>
            <input type="text" name="title"
                class="form-control form-control-sm
                @error('title') is-invalid @enderror"
                value="{{ old('title') }}"
                placeholder="e.g. Sunday Service Announcement"
                id="previewTitle">
            @error('title')
                <div style="color:#e94560; font-size:0.72rem;">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div>
            <label class="form-label">Category</label>
            <select name="category" class="form-select form-select-sm"
                id="previewCategory">
                <option value="General">General</option>
                <option value="Service">Service</option>
                <option value="Event">Event</option>
                <option value="Notice">Notice</option>
                <option value="Prayer">Prayer</option>
                <option value="Offering">Offering</option>
                <option value="Welcome">Welcome</option>
            </select>
        </div>

        <div>
            <label class="form-label">Content *</label>
            <textarea name="content" rows="4"
                class="form-control form-control-sm
                @error('content') is-invalid @enderror"
                placeholder="Type announcement text here..."
                id="previewContent">{{ old('content') }}</textarea>
            @error('content')
                <div style="color:#e94560; font-size:0.72rem;">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div>
            <label class="form-label">Text Size</label>
            <select name="text_size" class="form-select form-select-sm"
                id="previewSize">
                <option value="small">Small</option>
                <option value="medium" selected>Medium</option>
                <option value="large">Large</option>
                <option value="xlarge">Extra Large</option>
            </select>
        </div>

        <div class="row g-2">
            <div class="col-6">
                <label class="form-label">Background Color</label>
                <input type="color" name="bg_color"
                    class="form-control form-control-sm"
                    value="#1a1a2e" id="previewBgColor"
                    style="height:36px; padding:2px; cursor:pointer;">
            </div>
            <div class="col-6">
                <label class="form-label">Text Color</label>
                <input type="color" name="text_color"
                    class="form-control form-control-sm"
                    value="#ffffff" id="previewTextColor"
                    style="height:36px; padding:2px; cursor:pointer;">
            </div>
        </div>

        {{-- Quick Presets --}}
        <div>
            <label class="form-label">Quick Presets</label>
            <div style="display:flex; flex-wrap:wrap; gap:6px;">
                <button type="button" class="preset-btn"
                    data-bg="#1a1a2e" data-text="#ffffff"
                    style="background:#1a1a2e; color:#fff;">
                    Dark
                </button>
                <button type="button" class="preset-btn"
                    data-bg="#0f3460" data-text="#ffffff"
                    style="background:#0f3460; color:#fff;">
                    Navy
                </button>
                <button type="button" class="preset-btn"
                    data-bg="#e94560" data-text="#ffffff"
                    style="background:#e94560; color:#fff;">
                    Red
                </button>
                <button type="button" class="preset-btn"
                    data-bg="#198754" data-text="#ffffff"
                    style="background:#198754; color:#fff;">
                    Green
                </button>
                <button type="button" class="preset-btn"
                    data-bg="#7b2d8b" data-text="#ffffff"
                    style="background:#7b2d8b; color:#fff;">
                    Purple
                </button>
                <button type="button" class="preset-btn"
                    data-bg="#c27c0e" data-text="#ffffff"
                    style="background:#c27c0e; color:#fff;">
                    Gold
                </button>
                <button type="button" class="preset-btn"
                    data-bg="#ffffff" data-text="#1a1a2e"
                    style="background:#fff; color:#1a1a2e;
                    border:1px solid rgba(255,255,255,0.2);">
                    White
                </button>
                <button type="button" class="preset-btn"
                    data-bg="#000000" data-text="#ffffff"
                    style="background:#000; color:#fff;">
                    Black
                </button>
            </div>
        </div>

        <div style="display:flex; gap:8px;
            padding-bottom:16px; flex-shrink:0;">
            <button type="submit" class="nav-btn primary" style="flex:1;">
                <i class="bi bi-save me-1"></i> Save Announcement
            </button>
            <a href="{{ route('manager.index') }}" class="nav-btn"
                style="text-align:center; text-decoration:none;
                padding:8px 14px;">
                Cancel
            </a>
        </div>
    </form>
</div>

@endsection

@section('right-content')

<div class="right-section" style="flex:1;">
    <div class="right-title">Live Preview</div>
    <div id="annPreview"
        style="border-radius:12px; padding:32px 20px;
        min-height:200px; display:flex; flex-direction:column;
        align-items:center; justify-content:center;
        text-align:center; background:#1a1a2e;
        transition:all 0.3s ease;">
        <div id="pvCategory"
            style="font-size:0.6rem; font-weight:700;
            letter-spacing:2px; text-transform:uppercase;
            margin-bottom:8px; color:rgba(255,255,255,0.5);">
            General
        </div>
        <div id="pvTitle"
            style="font-size:1rem; font-weight:700;
            line-height:1.4; color:#fff; margin-bottom:8px;">
            Announcement Title
        </div>
        <div id="pvContent"
            style="font-size:0.82rem; line-height:1.7;
            color:rgba(255,255,255,0.8);">
            Your announcement content will appear here...
        </div>
    </div>

    <div style="margin-top:12px; font-size:0.72rem;
        color:rgba(255,255,255,0.25); text-align:center;">
        Preview updates as you type
    </div>
</div>

@endsection

@push('scripts')
<style>
    .preset-btn {
        border: none;
        border-radius: 6px;
        padding: 4px 10px;
        font-size: 0.72rem;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.2s;
    }
    .preset-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(0,0,0,0.3);
    }
</style>

<script>
    const preview    = document.getElementById('annPreview');
    const pvTitle    = document.getElementById('pvTitle');
    const pvContent  = document.getElementById('pvContent');
    const pvCategory = document.getElementById('pvCategory');

    const sizeMap = {
        small:  { title: '0.85rem', content: '0.7rem'  },
        medium: { title: '1rem',    content: '0.82rem' },
        large:  { title: '1.3rem',  content: '0.95rem' },
        xlarge: { title: '1.7rem',  content: '1.1rem'  },
    };

    function updatePreview() {
        const title    = document.getElementById('previewTitle').value
                         || 'Announcement Title';
        const content  = document.getElementById('previewContent').value
                         || 'Your announcement content...';
        const category = document.getElementById('previewCategory').value;
        const size     = document.getElementById('previewSize').value;
        const bgColor  = document.getElementById('previewBgColor').value;
        const txtColor = document.getElementById('previewTextColor').value;
        const sizes    = sizeMap[size] || sizeMap.medium;

        preview.style.background      = bgColor;
        pvTitle.style.color           = txtColor;
        pvContent.style.color         = txtColor;
        pvCategory.style.color        = txtColor;
        pvTitle.style.fontSize        = sizes.title;
        pvContent.style.fontSize      = sizes.content;
        pvTitle.textContent           = title;
        pvContent.textContent         = content;
        pvCategory.textContent        = category;
    }

    document.getElementById('previewTitle')
        .addEventListener('input', updatePreview);
    document.getElementById('previewContent')
        .addEventListener('input', updatePreview);
    document.getElementById('previewCategory')
        .addEventListener('change', updatePreview);
    document.getElementById('previewSize')
        .addEventListener('change', updatePreview);
    document.getElementById('previewBgColor')
        .addEventListener('input', updatePreview);
    document.getElementById('previewTextColor')
        .addEventListener('input', updatePreview);

    document.querySelectorAll('.preset-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('previewBgColor').value   = this.dataset.bg;
            document.getElementById('previewTextColor').value = this.dataset.text;
            updatePreview();
        });
    });

    updatePreview();
</script>
@endpush