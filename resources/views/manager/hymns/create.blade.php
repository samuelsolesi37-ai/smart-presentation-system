@extends('layouts.manager')

@section('left-content')
<div class="tab-panel" id="m-bible"
    style="display:flex; flex-direction:column; gap:12px;">

    <div style="display:flex; align-items:center; gap:10px; flex-shrink:0;">
        <a href="{{ route('manager.index') }}"
            style="color:rgba(255,255,255,0.4); font-size:0.8rem; text-decoration:none;">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
        <div style="font-size:0.85rem; font-weight:600; color:#fff;">Add New Hymn</div>
    </div>

    @if(session('success'))
    <div style="background:rgba(25,135,84,0.2); border:1px solid rgba(25,135,84,0.3);
        border-radius:8px; padding:10px 14px; font-size:0.8rem; color:#2ecc71;">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    </div>
    @endif

    <form method="POST" action="{{ route('manager.hymns.store') }}"
        style="display:flex; flex-direction:column; gap:10px; overflow-y:auto; flex:1;">
        @csrf

        <div>
            <label class="form-label">Song Title *</label>
            <input type="text" name="title"
                class="form-control form-control-sm @error('title') is-invalid @enderror"
                value="{{ old('title') }}" placeholder="e.g. Amazing Grace">
            @error('title')
                <div style="color:#e94560; font-size:0.72rem;">{{ $message }}</div>
            @enderror
        </div>

        <div class="row g-2">
            <div class="col-7">
                <label class="form-label">Author</label>
                <input type="text" name="author" class="form-control form-control-sm"
                    value="{{ old('author') }}" placeholder="e.g. John Newton">
            </div>
            <div class="col-5">
                <label class="form-label">Category *</label>
                <select name="category" class="form-select form-select-sm">
                    <option value="Worship">Worship</option>
                    <option value="Praise">Praise</option>
                    <option value="Hymn">Hymn</option>
                    <option value="Prayer">Prayer</option>
                    <option value="Offertory">Offertory</option>
                    <option value="Christmas">Christmas</option>
                    <option value="Easter">Easter</option>
                    <option value="Other">Other</option>
                </select>
            </div>
        </div>

        <div>
            <label class="form-label">Verse 1</label>
            <textarea name="verse1" rows="3" class="form-control form-control-sm"
                placeholder="Verse 1 lyrics...">{{ old('verse1') }}</textarea>
        </div>

        <div>
            <label class="form-label">Chorus</label>
            <textarea name="chorus" rows="3" class="form-control form-control-sm"
                placeholder="Chorus lyrics...">{{ old('chorus') }}</textarea>
        </div>

        <div>
            <label class="form-label">Verse 2</label>
            <textarea name="verse2" rows="3" class="form-control form-control-sm"
                placeholder="Verse 2 lyrics...">{{ old('verse2') }}</textarea>
        </div>

        <div>
            <label class="form-label">Verse 3</label>
            <textarea name="verse3" rows="3" class="form-control form-control-sm"
                placeholder="Verse 3 lyrics...">{{ old('verse3') }}</textarea>
        </div>

        <div>
            <label class="form-label">Verse 4</label>
            <textarea name="verse4" rows="3" class="form-control form-control-sm"
                placeholder="Verse 4 lyrics...">{{ old('verse4') }}</textarea>
        </div>

        <div>
            <label class="form-label">Verse 5</label>
            <textarea name="verse5" rows="3" class="form-control form-control-sm"
                placeholder="Verse 5 lyrics...">{{ old('verse5') }}</textarea>
        </div>

        <div>
            <label class="form-label">Verse 6</label>
            <textarea name="verse6" rows="3" class="form-control form-control-sm"
                placeholder="Verse 6 lyrics...">{{ old('verse6') }}</textarea>
        </div>

        <div>
            <label class="form-label">Verse 7</label>
            <textarea name="verse7" rows="3" class="form-control form-control-sm"
                placeholder="Verse 7 lyrics...">{{ old('verse7') }}</textarea>
        </div>

        <div>
            <label class="form-label">Bridge</label>
            <textarea name="bridge" rows="3" class="form-control form-control-sm"
                placeholder="Bridge lyrics...">{{ old('bridge') }}</textarea>
        </div>

        <div style="display:flex; gap:8px; padding-bottom:16px; flex-shrink:0;">
            <button type="submit" class="nav-btn primary" style="flex:1;">
                <i class="bi bi-save me-1"></i> Save Hymn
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
<div class="right-section" style="flex:1; display:flex; align-items:center;
    justify-content:center; flex-direction:column; gap:12px;
    color:rgba(255,255,255,0.15); text-align:center;">
    <i class="bi bi-music-note-beamed" style="font-size:3rem;"></i>
    <div style="font-size:0.82rem;">Fill in the hymn details on the left</div>
</div>
@endsection