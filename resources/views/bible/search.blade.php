@extends('layouts.app')

@section('page-title', 'Bible Search')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <a href="{{ route('bible.index') }}" class="text-muted text-decoration-none">
            <i class="bi bi-arrow-left"></i> Back to Bible
        </a>
        <h4 class="fw-bold mb-0 mt-1">Search Results</h4>
    </div>
</div>

<!-- Search Bar -->
<div class="stat-card mb-4">
    <form method="GET" action="{{ route('bible.search') }}">
        <div class="row g-3">
            <div class="col-md-2">
                <select name="version" class="form-select">
                    <option value="KJV" {{ $version == 'KJV' ? 'selected' : '' }}>KJV</option>
                    <option value="NIV" {{ $version == 'NIV' ? 'selected' : '' }}>NIV</option>
                </select>
            </div>
            <div class="col-md-8">
                <input type="text" name="keyword" class="form-control"
                    value="{{ $keyword }}"
                    placeholder="Search for a word or phrase...">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-danger w-100">
                    <i class="bi bi-search"></i> Search
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Results -->
@if($verses->count() > 0)
<div class="stat-card">
    <p class="text-muted mb-3">Found <strong>{{ $verses->total() }}</strong> verses matching "<strong>{{ $keyword }}</strong>"</p>
    @foreach($verses as $verse)
    <div class="d-flex gap-3 py-2 border-bottom verse-row">
        <div style="min-width: 160px;">
            <span class="fw-bold text-danger" style="font-size:0.85rem;">
                {{ $verse->book->name }} {{ $verse->chapter }}:{{ $verse->verse }}
            </span>
            <br>
            <span class="badge bg-secondary" style="font-size:0.7rem;">{{ $verse->version }}</span>
        </div>
        <div style="font-size:0.95rem; line-height:1.7; color:#333;">
            {{ $verse->content }}
        </div>
        <div class="ms-auto">
            <button class="btn btn-sm btn-outline-danger display-btn"
                data-reference="{{ $verse->book->name }} {{ $verse->chapter }}:{{ $verse->verse }}"
                data-content="{{ $verse->content }}"
                title="Send to display">
                <i class="bi bi-display"></i>
            </button>
        </div>
    </div>
    @endforeach
    <div class="mt-3">{{ $verses->links() }}</div>
</div>

@elseif($keyword)
<div class="stat-card text-center text-muted py-5">
    <i class="bi bi-search fs-1 d-block mb-2"></i>
    No verses found for "<strong>{{ $keyword }}</strong>". Try a different keyword.
</div>

@else
<div class="stat-card text-center text-muted py-5">
    <i class="bi bi-book fs-1 d-block mb-2"></i>
    Enter a keyword above to search the Bible.
</div>
@endif

@endsection

@push('scripts')
<style>
    .verse-row:hover { background: #fff8f8; }
    .verse-row:last-child { border-bottom: none !important; }
</style>
<script>
    document.querySelectorAll('.display-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const reference = this.dataset.reference;
            const content = this.dataset.content;
            alert(`Sending to display:\n${reference}\n\n${content}`);
        });
    });
</script>
@endpush