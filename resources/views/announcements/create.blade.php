@extends('layouts.app')

@section('page-title', 'New Announcement')

@section('content')

<div class="page-header">
    <div>
        <a href="{{ route('announcements.index') }}"
            class="text-muted text-decoration-none" style="font-size:0.82rem;">
            <i class="bi bi-arrow-left me-1"></i> Back to Announcements
        </a>
        <h4 class="mt-1">New Announcement</h4>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-7">
        <div class="stat-card">
            <form method="POST" action="{{ route('announcements.store') }}"
                id="annForm">
                @csrf

                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label">Title *</label>
                        <input type="text" name="title"
                            class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title') }}"
                            placeholder="e.g. Sunday Service Time Change"
                            id="previewTitle">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select"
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
                    <div class="col-12">
                        <label class="form-label">Content *</label>
                        <textarea name="content" rows="5"
                            class="form-control @error('content') is-invalid @enderror"
                            placeholder="Type your announcement text here..."
                            id="previewContent">{{ old('content') }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Text Size</label>
                        <select name="text_size" class="form-select"
                            id="previewSize">
                            <option value="small">Small</option>
                            <option value="medium" selected>Medium</option>
                            <option value="large">Large</option>
                            <option value="xlarge">Extra Large</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Background Color</label>
                        <div class="d-flex gap-2 align-items-center">
                            <input type="color" name="bg_color"
                                class="form-control form-control-color"
                                value="#1a1a2e" id="previewBgColor"
                                style="width:50px; padding:2px;">
                            <input type="text" id="bgColorText"
                                class="form-control" value="#1a1a2e"
                                style="font-size:0.82rem;">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Text Color</label>
                        <div class="d-flex gap-2 align-items-center">
                            <input type="color" name="text_color"
                                class="form-control form-control-color"
                                value="#ffffff" id="previewTextColor"
                                style="width:50px; padding:2px;">
                            <input type="text" id="textColorText"
                                class="form-control" value="#ffffff"
                                style="font-size:0.82rem;">
                        </div>
                    </div>
                </div>

                {{-- Quick Color Presets --}}
                <div class="mt-3">
                    <label class="form-label">Quick Presets</label>
                    <div class="d-flex gap-2 flex-wrap">
                        <button type="button" class="preset-btn"
                            data-bg="#1a1a2e" data-text="#ffffff"
                            style="background:#1a1a2e; color:#fff;">
                            Dark Blue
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
                            border:1px solid #eee;">
                            White
                        </button>
                        <button type="button" class="preset-btn"
                            data-bg="#000000" data-text="#ffffff"
                            style="background:#000; color:#fff;">
                            Black
                        </button>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="bi bi-save me-1"></i> Save Announcement
                    </button>
                    <a href="{{ route('announcements.index') }}"
                        class="btn btn-outline-secondary ms-2">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Live Preview --}}
    <div class="col-md-5">
        <div class="stat-card" style="position:sticky; top:80px;">
            <h6 class="fw-bold mb-3"
                style="font-size:0.78rem; text-transform:uppercase;
                letter-spacing:0.5px; color:#999;">
                Live Preview
            </h6>
            <div id="announcementPreview"
                style="border-radius:12px; padding:32px 24px;
                min-height:200px; display:flex; flex-direction:column;
                align-items:center; justify-content:center;
                text-align:center; background:#1a1a2e;
                transition:all 0.3s ease;">
                <div id="pvCategory"
                    style="font-size:0.65rem; font-weight:700;
                    letter-spacing:2px; text-transform:uppercase;
                    margin-bottom:10px; color:rgba(255,255,255,0.5);">
                    General
                </div>
                <div id="pvTitle"
                    style="font-size:1.1rem; font-weight:700;
                    line-height:1.4; color:#fff; margin-bottom:10px;">
                    Announcement Title
                </div>
                <div id="pvContent"
                    style="font-size:0.85rem; line-height:1.7;
                    color:rgba(255,255,255,0.8);">
                    Your announcement content will appear here...
                </div>
            </div>

            <div class="mt-3 d-flex gap-2 flex-wrap">
                <div style="font-size:0.72rem; color:#999;">
                    <i class="bi bi-info-circle me-1"></i>
                    Preview updates as you type
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<style>
    .preset-btn {
        border: none;
        border-radius: 6px;
        padding: 5px 12px;
        font-size: 0.75rem;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.2s;
    }
    .preset-btn:hover { transform: translateY(-1px); box-shadow: 0 3px 8px rgba(0,0,0,0.2); }
</style>

<script>
    const preview    = document.getElementById('announcementPreview');
    const pvTitle    = document.getElementById('pvTitle');
    const pvContent  = document.getElementById('pvContent');
    const pvCategory = document.getElementById('pvCategory');

    const sizeMap = {
        small:  { title: '0.9rem',  content: '0.72rem' },
        medium: { title: '1.1rem',  content: '0.85rem' },
        large:  { title: '1.4rem',  content: '1rem'    },
        xlarge: { title: '1.8rem',  content: '1.2rem'  },
    };

    function updatePreview() {
        const title    = document.getElementById('previewTitle').value || 'Announcement Title';
        const content  = document.getElementById('previewContent').value || 'Your announcement content...';
        const category = document.getElementById('previewCategory').value;
        const size     = document.getElementById('previewSize').value;
        const bgColor  = document.getElementById('previewBgColor').value;
        const txtColor = document.getElementById('previewTextColor').value;
        const sizes    = sizeMap[size] || sizeMap.medium;

        preview.style.background      = bgColor;
        pvTitle.style.color           = txtColor;
        pvContent.style.color         = txtColor;
        pvCategory.style.color        = txtColor;
        pvCategory.style.opacity      = '0.6';
        pvTitle.style.fontSize        = sizes.title;
        pvContent.style.fontSize      = sizes.content;
        pvTitle.textContent           = title;
        pvContent.textContent         = content;
        pvCategory.textContent        = category;
    }

    // Sync color picker with text input
    document.getElementById('previewBgColor').addEventListener('input', function() {
        document.getElementById('bgColorText').value = this.value;
        updatePreview();
    });

    document.getElementById('bgColorText').addEventListener('input', function() {
        document.getElementById('previewBgColor').value = this.value;
        updatePreview();
    });

    document.getElementById('previewTextColor').addEventListener('input', function() {
        document.getElementById('textColorText').value = this.value;
        updatePreview();
    });

    document.getElementById('textColorText').addEventListener('input', function() {
        document.getElementById('previewTextColor').value = this.value;
        updatePreview();
    });

    document.getElementById('previewTitle').addEventListener('input', updatePreview);
    document.getElementById('previewContent').addEventListener('input', updatePreview);
    document.getElementById('previewCategory').addEventListener('change', updatePreview);
    document.getElementById('previewSize').addEventListener('change', updatePreview);

    // Presets
    document.querySelectorAll('.preset-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const bg  = this.dataset.bg;
            const txt = this.dataset.text;
            document.getElementById('previewBgColor').value  = bg;
            document.getElementById('bgColorText').value     = bg;
            document.getElementById('previewTextColor').value = txt;
            document.getElementById('textColorText').value   = txt;
            updatePreview();
        });
    });

    updatePreview();
</script>
@endpush