@extends('layouts.app')

@section('page-title', $book->name)

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <a href="{{ route('bible.index') }}" class="text-muted text-decoration-none">
            <i class="bi bi-arrow-left"></i> Back to Books
        </a>
        <h4 class="fw-bold mb-0 mt-1">{{ $book->name }}</h4>
    </div>
    <div>
        <select class="form-select" id="versionSelect" style="width:100px;">
            <option value="KJV" {{ $version == 'KJV' ? 'selected' : '' }}>KJV</option>
            <option value="NIV" {{ $version == 'NIV' ? 'selected' : '' }}>NIV</option>
        </select>
    </div>
</div>

<div class="stat-card">
    <h5 class="fw-bold mb-3 text-danger">Select a Chapter</h5>
    <div class="row g-2">
        @foreach($chapters as $chapter)
        <div class="col-3 col-md-2 col-lg-1">
            <a href="{{ route('bible.verses', [$book->id, $chapter]) }}?version={{ $version }}"
                class="d-block text-center p-2 rounded border text-decoration-none bible-book-card">
                <div class="fw-semibold" style="font-size:0.9rem; color:#1a1a2e;">{{ $chapter }}</div>
            </a>
        </div>
        @endforeach
    </div>
</div>

@endsection

@push('scripts')
<style>
    .bible-book-card {
        background: #fff;
        border-color: #e0e0e0 !important;
        transition: all 0.2s;
    }
    .bible-book-card:hover {
        background: #e94560;
        border-color: #e94560 !important;
    }
    .bible-book-card:hover div {
        color: #fff !important;
    }
</style>
<script>
    document.getElementById('versionSelect').addEventListener('change', function() {
        window.location.href = `{{ route('bible.chapters', $book->id) }}?version=${this.value}`;
    });
</script>
@endpush