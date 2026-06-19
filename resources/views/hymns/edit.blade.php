@extends('layouts.app')

@section('page-title', 'Edit Hymn')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <a href="{{ route('hymns.index') }}" class="text-muted text-decoration-none">
            <i class="bi bi-arrow-left"></i> Back to Hymns
        </a>
        <h4 class="fw-bold mb-0 mt-1">Edit Hymn</h4>
    </div>
</div>

<div class="stat-card">
    <form method="POST" action="{{ route('hymns.update', $hymn->id) }}">
        @csrf
        @method('PUT')

        <div class="row g-3 mb-4">
            <div class="col-md-5">
                <label class="form-label fw-semibold">Song Title <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                    value="{{ $hymn->title }}">
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Author / Artist</label>
                <input type="text" name="author" class="form-control" value="{{ $hymn->author }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                <select name="category" class="form-select">
                    <option value="Worship" {{ $hymn->category == 'Worship' ? 'selected' : '' }}>Worship</option>
                    <option value="Praise" {{ $hymn->category == 'Praise' ? 'selected' : '' }}>Praise</option>
                    <option value="Hymn" {{ $hymn->category == 'Hymn' ? 'selected' : '' }}>Hymn</option>
                    <option value="Prayer" {{ $hymn->category == 'Prayer' ? 'selected' : '' }}>Prayer</option>
                    <option value="Offertory" {{ $hymn->category == 'Offertory' ? 'selected' : '' }}>Offertory</option>
                    <option value="Christmas" {{ $hymn->category == 'Christmas' ? 'selected' : '' }}>Christmas</option>
                    <option value="Easter" {{ $hymn->category == 'Easter' ? 'selected' : '' }}>Easter</option>
                    <option value="Other" {{ $hymn->category == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Verse 1</label>
                <textarea name="verse1" rows="4" class="form-control">{{ $hymn->verse1 }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Chorus</label>
                <textarea name="chorus" rows="4" class="form-control">{{ $hymn->chorus }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Verse 2</label>
                <textarea name="verse2" rows="4" class="form-control">{{ $hymn->verse2 }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Verse 3</label>
                <textarea name="verse3" rows="4" class="form-control">{{ $hymn->verse3 }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Verse 4</label>
                <textarea name="verse4" rows="4" class="form-control">{{ $hymn->verse4 }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Bridge</label>
                <textarea name="bridge" rows="4" class="form-control">{{ $hymn->bridge }}</textarea>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-danger px-4">
                <i class="bi bi-save"></i> Update Hymn
            </button>
            <a href="{{ route('hymns.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
        </div>

    </form>
</div>

@endsection