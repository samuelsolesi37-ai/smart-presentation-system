@extends('layouts.app')

@section('page-title', 'Upload Media')

@section('content')

<div class="page-header">
    <div>
        <a href="{{ route('media.index') }}"
            class="text-muted text-decoration-none"
            style="font-size:0.82rem;">
            <i class="bi bi-arrow-left me-1"></i> Back to Media Library
        </a>
        <h4 class="mt-1">Upload Media</h4>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="stat-card">
            <form method="POST" action="{{ route('media.store') }}"
                enctype="multipart/form-data" id="uploadForm">
                @csrf

                <!-- Drop Zone -->
                <div id="dropZone" class="drop-zone mb-4">
                    <input type="file" name="files[]" id="fileInput"
                        accept="image/*,video/*" multiple hidden>
                    <div class="drop-zone-content" id="dropContent">
                        <div class="drop-icon">
                            <i class="bi bi-cloud-arrow-up"></i>
                        </div>
                        <div class="drop-title">Drag & drop files here</div>
                        <div class="drop-sub">or click to browse</div>
                        <div class="drop-hint">
                            Supports: JPG, PNG, GIF, WEBP, MP4, MOV
                            · Max 100MB each
                        </div>
                    </div>
                    <div id="filePreviewGrid"
                        class="file-preview-grid"
                        style="display:none;"></div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">
                            Title <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="title"
                            class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title') }}"
                            placeholder="e.g. Sunday Worship Background">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">
                            Category <span class="text-danger">*</span>
                        </label>
                        <select name="category" class="form-select">
                            <option value="Worship">Worship</option>
                            <option value="Prayer">Prayer</option>
                            <option value="Announcement">Announcement</option>
                            <option value="Christmas">Christmas</option>
                            <option value="Easter">Easter</option>
                            <option value="General" selected>General</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Usage Type</label>
                        <select name="usage_type" class="form-select">
                            <option value="background">Background</option>
                            <option value="image">Normal Image</option>
                            <option value="announcement">Announcement</option>
                            <option value="logo">Logo</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="2"
                            class="form-control"
                            placeholder="Optional description...">{{ old('description') }}</textarea>
                    </div>
                </div>

                <!-- Progress -->
                <div id="uploadProgress" style="display:none;" class="mt-4">
                    <div class="d-flex justify-content-between mb-1"
                        style="font-size:0.82rem;">
                        <span class="text-muted">Uploading...</span>
                        <span id="progressPercent" class="fw-semibold">0%</span>
                    </div>
                    <div class="progress"
                        style="height:6px; border-radius:10px;">
                        <div class="progress-bar bg-danger" id="progressBar"
                            style="width:0%; transition:width 0.3s ease;"></div>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-danger px-4"
                        id="submitBtn">
                        <i class="bi bi-upload me-1"></i> Upload Files
                    </button>
                    <a href="{{ route('media.index') }}"
                        class="btn btn-outline-secondary">Cancel</a>
                </div>

            </form>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <h6 class="fw-bold mb-3"
                style="font-size:0.82rem; text-transform:uppercase;
                letter-spacing:0.5px; color:#999;">
                Upload Tips
            </h6>
            <div class="d-flex flex-column gap-3">
                <div class="d-flex gap-3 align-items-start">
                    <div class="kpi-icon"
                        style="width:36px; height:36px;
                        background:#fff0f3; border-radius:8px; flex-shrink:0;">
                        <i class="bi bi-image"
                            style="color:#e94560; font-size:0.9rem;"></i>
                    </div>
                    <div>
                        <div style="font-size:0.82rem; font-weight:600;">
                            Images
                        </div>
                        <div style="font-size:0.76rem; color:#999;">
                            JPG, PNG, GIF, WEBP for backgrounds
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-3 align-items-start">
                    <div class="kpi-icon"
                        style="width:36px; height:36px;
                        background:#f0f4ff; border-radius:8px; flex-shrink:0;">
                        <i class="bi bi-film"
                            style="color:#0d6efd; font-size:0.9rem;"></i>
                    </div>
                    <div>
                        <div style="font-size:0.82rem; font-weight:600;">
                            Videos
                        </div>
                        <div style="font-size:0.76rem; color:#999;">
                            MP4 format works best
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-3 align-items-start">
                    <div class="kpi-icon"
                        style="width:36px; height:36px;
                        background:#f0fff4; border-radius:8px; flex-shrink:0;">
                        <i class="bi bi-aspect-ratio"
                            style="color:#198754; font-size:0.9rem;"></i>
                    </div>
                    <div>
                        <div style="font-size:0.82rem; font-weight:600;">
                            Resolution
                        </div>
                        <div style="font-size:0.76rem; color:#999;">
                            1920×1080 ideal for projectors
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<style>
    .drop-zone {
        border: 2px dashed #dde1e7;
        border-radius: 14px;
        cursor: pointer;
        transition: all 0.2s ease;
        min-height: 180px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .drop-zone:hover, .drop-zone.dragover {
        border-color: #e94560;
        background: #fff8f9;
    }

    .drop-zone-content { text-align: center; padding: 32px; }

    .drop-icon {
        font-size: 2.5rem;
        color: #ccc;
        margin-bottom: 10px;
        transition: color 0.2s;
    }

    .drop-zone:hover .drop-icon,
    .drop-zone.dragover .drop-icon { color: #e94560; }

    .drop-title {
        font-size: 1rem;
        font-weight: 600;
        color: #444;
        margin-bottom: 4px;
    }

    .drop-sub {
        font-size: 0.82rem;
        color: #e94560;
        margin-bottom: 8px;
    }

    .drop-hint { font-size: 0.75rem; color: #bbb; }

    .file-preview-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
        gap: 10px;
        padding: 16px;
        width: 100%;
    }

    .file-preview-item {
        position: relative;
        border-radius: 8px;
        overflow: hidden;
        background: #f5f5f5;
        aspect-ratio: 1;
    }

    .file-preview-item img {
        width: 100%; height: 100%;
        object-fit: cover;
    }

    .file-preview-item .file-remove {
        position: absolute;
        top: 4px; right: 4px;
        background: rgba(220,53,69,0.9);
        color: #fff;
        border: none;
        border-radius: 50%;
        width: 20px; height: 20px;
        font-size: 0.65rem;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer;
    }

    .file-preview-item .file-name {
        position: absolute;
        bottom: 0; left: 0; right: 0;
        background: rgba(0,0,0,0.5);
        color: #fff;
        font-size: 0.6rem;
        padding: 3px 5px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
</style>

<script>
    const dropZone    = document.getElementById('dropZone');
    const fileInput   = document.getElementById('fileInput');
    const dropContent = document.getElementById('dropContent');
    const previewGrid = document.getElementById('filePreviewGrid');

    let selectedFiles = [];

    dropZone.addEventListener('click', () => fileInput.click());

    dropZone.addEventListener('dragover', e => {
        e.preventDefault();
        dropZone.classList.add('dragover');
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('dragover');
    });

    dropZone.addEventListener('drop', e => {
        e.preventDefault();
        dropZone.classList.remove('dragover');
        handleFiles([...e.dataTransfer.files]);
    });

    fileInput.addEventListener('change', () => {
        handleFiles([...fileInput.files]);
    });

    function handleFiles(files) {
        selectedFiles = [...selectedFiles, ...files];
        renderPreviews();
    }

    function renderPreviews() {
        if (!selectedFiles.length) {
            dropContent.style.display = 'flex';
            previewGrid.style.display = 'none';
            previewGrid.innerHTML     = '';
            return;
        }

        dropContent.style.display = 'none';
        previewGrid.style.display = 'grid';
        previewGrid.innerHTML     = '';

        selectedFiles.forEach((file, index) => {
            const item = document.createElement('div');
            item.className = 'file-preview-item';

            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = e => {
                    item.innerHTML = `
                        <img src="${e.target.result}" alt="${file.name}">
                        <button class="file-remove"
                            onclick="removeFile(${index})">
                            <i class="bi bi-x"></i>
                        </button>
                        <div class="file-name">${file.name}</div>`;
                };
                reader.readAsDataURL(file);
            } else {
                item.innerHTML = `
                    <div style="width:100%;height:100%;display:flex;
                        align-items:center;justify-content:center;
                        background:#1a1a2e;color:#fff;font-size:1.5rem;">
                        <i class="bi bi-film"></i>
                    </div>
                    <button class="file-remove"
                        onclick="removeFile(${index})">
                        <i class="bi bi-x"></i>
                    </button>
                    <div class="file-name">${file.name}</div>`;
            }

            previewGrid.appendChild(item);
        });

        updateFileInput();
    }

    function removeFile(index) {
        selectedFiles.splice(index, 1);
        renderPreviews();
    }

    function updateFileInput() {
        const dt = new DataTransfer();
        selectedFiles.forEach(f => dt.items.add(f));
        fileInput.files = dt.files;
    }

    document.getElementById('uploadForm').addEventListener('submit', function(e) {
        if (!selectedFiles.length) {
            e.preventDefault();
            showToast('Please select at least one file.', 'danger');
            return;
        }

        document.getElementById('submitBtn').disabled = true;
        document.getElementById('uploadProgress').style.display = 'block';

        let progress = 0;
        const bar    = document.getElementById('progressBar');
        const label  = document.getElementById('progressPercent');

        const interval = setInterval(() => {
            progress += Math.random() * 12 + 5;
            if (progress >= 90) {
                progress = 90;
                clearInterval(interval);
            }
            bar.style.width       = progress + '%';
            label.textContent     = Math.round(progress) + '%';
        }, 200);
    });
</script>
@endpush