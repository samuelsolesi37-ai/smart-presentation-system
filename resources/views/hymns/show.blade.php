@extends('layouts.app')

@section('page-title', $hymn->title)

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <a href="{{ route('hymns.index') }}" class="text-muted text-decoration-none">
            <i class="bi bi-arrow-left"></i> Back to Hymns
        </a>
        <h4 class="fw-bold mb-0 mt-1">{{ $hymn->title }}</h4>
        @if($hymn->author)
            <small class="text-muted">by {{ $hymn->author }}</small>
        @endif
    </div>
    <div class="d-flex gap-2">
        <span class="badge bg-danger fs-6">{{ $hymn->category }}</span>
        <a href="{{ route('hymns.edit', $hymn->id) }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-pencil"></i> Edit
        </a>
    </div>
</div>

<div class="row g-3">
    @foreach($hymn->sections as $label => $content)
    <div class="col-md-6">
        <div class="stat-card h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-danger mb-0">
                    <i class="bi bi-music-note"></i> {{ $label }}
                </h6>
                <button class="btn btn-sm btn-outline-danger display-btn"
                    data-label="{{ $label }}"
                    data-content="{{ $content }}"
                    data-title="{{ $hymn->title }}">
                    <i class="bi bi-display"></i> Display
                </button>
            </div>
            <p style="white-space: pre-line; line-height: 1.8; color: #333; font-size:0.95rem;">{{ $content }}</p>
        </div>
    </div>
    @endforeach
</div>

@endsection

@push('scripts')
<script>
    document.querySelectorAll('.display-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const title = this.dataset.title;
            const label = this.dataset.label;
            const content = this.dataset.content;
            alert(`Sending to display:\n${title} — ${label}\n\n${content}`);
        });
    });
</script>
@endpush