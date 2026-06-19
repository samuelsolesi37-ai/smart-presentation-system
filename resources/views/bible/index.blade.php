@extends('layouts.app')

@section('page-title', 'Bible')

@section('content')

<!-- Search Bar -->
<div class="stat-card mb-4">
    <form method="GET" action="{{ route('bible.search') }}">
        <div class="row g-3">
            <div class="col-md-2">
                <select name="version" class="form-select">
                    <option value="KJV">KJV</option>
                    <option value="NIV">NIV</option>
                </select>
            </div>
            <div class="col-md-8">
                <input type="text" name="keyword" class="form-control"
                    placeholder="Search for a word or phrase e.g. love, faith, grace...">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-danger w-100">
                    <i class="bi bi-search"></i> Search
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Old Testament -->
<div class="stat-card mb-4">
    <h5 class="fw-bold mb-3 text-danger">
        <i class="bi bi-book"></i> Old Testament
    </h5>
    <div class="row g-2">
        @foreach($oldTestament as $book)
        <div class="col-6 col-md-3 col-lg-2">
            <a href="{{ route('bible.chapters', $book->id) }}"
                class="d-block text-center p-2 rounded border text-decoration-none bible-book-card">
                <div class="fw-semibold" style="font-size:0.85rem; color:#1a1a2e;">{{ $book->name }}</div>
            </a>
        </div>
        @endforeach
    </div>
</div>

<!-- New Testament -->
<div class="stat-card">
    <h5 class="fw-bold mb-3 text-danger">
        <i class="bi bi-book"></i> New Testament
    </h5>
    <div class="row g-2">
        @foreach($newTestament as $book)
        <div class="col-6 col-md-3 col-lg-2">
            <a href="{{ route('bible.chapters', $book->id) }}"
                class="d-block text-center p-2 rounded border text-decoration-none bible-book-card">
                <div class="fw-semibold" style="font-size:0.85rem; color:#1a1a2e;">{{ $book->name }}</div>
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
@endpush