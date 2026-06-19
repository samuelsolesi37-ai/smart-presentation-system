@extends('layouts.app')

@section('page-title', 'Add Bible Verse')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Add Bible Verse</h4>
    <a href="{{ route('bible.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="stat-card" style="max-width: 700px;">
    <form method="POST" action="{{ route('bible.store') }}">
        @csrf

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Bible Version</label>
                <select name="version" class="form-select @error('version') is-invalid @enderror">
                    <option value="KJV" {{ old('version') == 'KJV' ? 'selected' : '' }}>KJV</option>
                    <option value="NIV" {{ old('version') == 'NIV' ? 'selected' : '' }}>NIV</option>
                </select>
                @error('version')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Book</label>
                <select name="bible_book_id" class="form-select @error('bible_book_id') is-invalid @enderror">
                    <option value="">-- Select Book --</option>
                    @foreach($books as $book)
                        <option value="{{ $book->id }}" {{ old('bible_book_id') == $book->id ? 'selected' : '' }}>
                            {{ $book->name }}
                        </option>
                    @endforeach
                </select>
                @error('bible_book_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Chapter</label>
                <input type="number" name="chapter" class="form-control @error('chapter') is-invalid @enderror"
                    value="{{ old('chapter') }}" min="1" placeholder="e.g. 3">
                @error('chapter')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Verse</label>
                <input type="number" name="verse" class="form-control @error('verse') is-invalid @enderror"
                    value="{{ old('verse') }}" min="1" placeholder="e.g. 16">
                @error('verse')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Verse Content</label>
                <textarea name="content" rows="5"
                    class="form-control @error('content') is-invalid @enderror"
                    placeholder="Type the verse text here...">{{ old('content') }}</textarea>
                @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-danger px-4">
                    <i class="bi bi-save"></i> Save Verse
                </button>
            </div>
        </div>
    </form>
</div>

@endsection