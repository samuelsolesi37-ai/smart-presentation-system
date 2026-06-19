@extends('layouts.app')

@section('page-title', 'Add Hymn')

@section('content')

<div class="page-header">
    <div>
        <a href="{{ route('hymns.index') }}"
            class="text-muted text-decoration-none"
            style="font-size:0.82rem;">
            <i class="bi bi-arrow-left me-1"></i> Back to Hymns
        </a>
        <h4 class="mt-1">Add Hymn / Song</h4>
    </div>
</div>

<div class="stat-card">
    <form method="POST" action="{{ route('hymns.store') }}">
        @csrf

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label">
                    Song Title <span class="text-danger">*</span>
                </label>
                <input type="text" name="title"
                    class="form-control @error('title') is-invalid @enderror"
                    value="{{ old('title') }}"
                    placeholder="e.g. Amazing Grace">
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-2">
                <label class="form-label">Hymn Number</label>
                <input type="text" name="hymn_number"
                    class="form-control"
                    value="{{ old('hymn_number') }}"
                    placeholder="e.g. 123">
            </div>
            <div class="col-md-3">
                <label class="form-label">Author / Artist</label>
                <input type="text" name="author"
                    class="form-control"
                    value="{{ old('author') }}"
                    placeholder="e.g. John Newton">
            </div>
            <div class="col-md-3">
                <label class="form-label">
                    Category <span class="text-danger">*</span>
                </label>
                <select name="category" class="form-select">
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

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Verse 1</label>
                <textarea name="verse1" rows="4" class="form-control"
                    placeholder="Verse 1 lyrics...">{{ old('verse1') }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Chorus</label>
                <textarea name="chorus" rows="4" class="form-control"
                    placeholder="Chorus lyrics...">{{ old('chorus') }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Pre-Chorus</label>
                <textarea name="pre_chorus" rows="3" class="form-control"
                    placeholder="Pre-chorus lyrics...">{{ old('pre_chorus') }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Chorus 2</label>
                <textarea name="chorus2" rows="3" class="form-control"
                    placeholder="Second chorus (if different)...">{{ old('chorus2') }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Verse 2</label>
                <textarea name="verse2" rows="4" class="form-control"
                    placeholder="Verse 2 lyrics...">{{ old('verse2') }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Verse 3</label>
                <textarea name="verse3" rows="4" class="form-control"
                    placeholder="Verse 3 lyrics...">{{ old('verse3') }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Verse 4</label>
                <textarea name="verse4" rows="4" class="form-control"
                    placeholder="Verse 4 lyrics...">{{ old('verse4') }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Verse 5</label>
                <textarea name="verse5" rows="4" class="form-control"
                    placeholder="Verse 5 lyrics...">{{ old('verse5') }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Verse 6</label>
                <textarea name="verse6" rows="4" class="form-control"
                    placeholder="Verse 6 lyrics...">{{ old('verse6') }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Verse 7</label>
                <textarea name="verse7" rows="4" class="form-control"
                    placeholder="Verse 7 lyrics...">{{ old('verse7') }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Verse 8</label>
                <textarea name="verse8" rows="4" class="form-control"
                    placeholder="Verse 8 lyrics...">{{ old('verse8') }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Bridge</label>
                <textarea name="bridge" rows="4" class="form-control"
                    placeholder="Bridge lyrics...">{{ old('bridge') }}</textarea>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-danger px-4">
                <i class="bi bi-save me-1"></i> Save Hymn
            </button>
            <a href="{{ route('hymns.index') }}"
                class="btn btn-outline-secondary ms-2">Cancel</a>
        </div>

    </form>
</div>

@endsection