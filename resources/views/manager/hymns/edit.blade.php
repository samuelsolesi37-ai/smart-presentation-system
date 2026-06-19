@extends('layouts.manager')

@section('left-content')
<div class="tab-panel" id="m-bible"
    style="display:flex; flex-direction:column; gap:12px;">

    <div style="display:flex; align-items:center; justify-content:space-between;
        flex-shrink:0;">
        <div style="display:flex; align-items:center; gap:10px;">
            <a href="{{ route('manager.index') }}"
                style="color:rgba(255,255,255,0.4); font-size:0.8rem; text-decoration:none;">
                <i class="bi bi-arrow-left me-1"></i>Back
            </a>
            <div style="font-size:0.85rem; font-weight:600; color:#fff;">
                Edit Hymn
            </div>
        </div>
        <form method="POST"
            action="{{ route('manager.hymns.destroy', $hymn->id) }}"
            onsubmit="return confirm('Delete this hymn?')">
            @csrf @method('DELETE')
            <button type="submit"
                style="background:rgba(233,69,96,0.1); border:1px solid rgba(233,69,96,0.2);
                color:#e94560; border-radius:6px; padding:4px 10px;
                font-size:0.75rem; cursor:pointer;">
                <i class="bi bi-trash me-1"></i> Delete
            </button>
        </form>
    </div>

    <form method="POST" action="{{ route('manager.hymns.update', $hymn->id) }}"
        style="display:flex; flex-direction:column; gap:10px; overflow-y:auto; flex:1;">
        @csrf
        @method('PUT')

        <div>
            <label class="form-label">Song Title *</label>
            <input type="text" name="title"
                class="form-control form-control-sm @error('title') is-invalid @enderror"
                value="{{ $hymn->title }}">
            @error('title')
                <div style="color:#e94560; font-size:0.72rem;">{{ $message }}</div>
            @enderror
        </div>

        <div class="row g-2">
            <div class="col-7">
                <label class="form-label">Author</label>
                <input type="text" name="author" class="form-control form-control-sm"
                    value="{{ $hymn->author }}">
            </div>
            <div class="col-5">
                <label class="form-label">Category *</label>
                <select name="category" class="form-select form-select-sm">
                    <option value="Worship"   {{ $hymn->category=='Worship'   ? 'selected':'' }}>Worship</option>
                    <option value="Praise"    {{ $hymn->category=='Praise'    ? 'selected':'' }}>Praise</option>
                    <option value="Hymn"      {{ $hymn->category=='Hymn'      ? 'selected':'' }}>Hymn</option>
                    <option value="Prayer"    {{ $hymn->category=='Prayer'    ? 'selected':'' }}>Prayer</option>
                    <option value="Offertory" {{ $hymn->category=='Offertory' ? 'selected':'' }}>Offertory</option>
                    <option value="Christmas" {{ $hymn->category=='Christmas' ? 'selected':'' }}>Christmas</option>
                    <option value="Easter"    {{ $hymn->category=='Easter'    ? 'selected':'' }}>Easter</option>
                    <option value="Other"     {{ $hymn->category=='Other'     ? 'selected':'' }}>Other</option>
                </select>
            </div>
        </div>

        <div>
            <label class="form-label">Verse 1</label>
            <textarea name="verse1" rows="3"
                class="form-control form-control-sm">{{ $hymn->verse1 }}</textarea>
        </div>

        <div>
            <label class="form-label">Chorus</label>
            <textarea name="chorus" rows="3"
                class="form-control form-control-sm">{{ $hymn->chorus }}</textarea>
        </div>

        <div>
            <label class="form-label">Verse 2</label>
            <textarea name="verse2" rows="3"
                class="form-control form-control-sm">{{ $hymn->verse2 }}</textarea>
        </div>

        <div>
            <label class="form-label">Verse 3</label>
            <textarea name="verse3" rows="3"
                class="form-control form-control-sm">{{ $hymn->verse3 }}</textarea>
        </div>

        <div>
            <label class="form-label">Verse 4</label>
            <textarea name="verse4" rows="3"
                class="form-control form-control-sm">{{ $hymn->verse4 }}</textarea>
        </div>

        <div>
            <label class="form-label">Bridge</label>
            <textarea name="bridge" rows="3"
                class="form-control form-control-sm">{{ $hymn->bridge }}</textarea>
        </div>

        <div style="display:flex; gap:8px; padding-bottom:16px; flex-shrink:0;">
            <button type="submit" class="nav-btn primary" style="flex:1;">
                <i class="bi bi-save me-1"></i> Update Hymn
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
    <i class="bi bi-pencil-square" style="font-size:3rem;"></i>
    <div style="font-size:0.82rem;">Edit hymn details on the left</div>
</div>
@endsection