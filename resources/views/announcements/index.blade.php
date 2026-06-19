@extends('layouts.app')

@section('page-title', 'Announcements')

@section('content')

<div class="page-header">
    <div>
        <h4>Announcements</h4>
        <div class="breadcrumb-text">Create and manage announcement slides</div>
    </div>
    <a href="{{ route('announcements.create') }}" class="btn btn-danger btn-sm px-3">
        <i class="bi bi-plus-circle me-1"></i> New Announcement
    </a>
</div>

@if($announcements->count() > 0)
<div class="row g-3">
    @foreach($announcements as $i => $announcement)
    <div class="col-md-4 fade-in" style="animation-delay:{{ $i * 0.05 }}s">
        <div class="stat-card h-100">

            {{-- Preview --}}
            <div style="border-radius:10px; padding:20px; margin-bottom:14px;
                background:{{ $announcement->bg_color }};
                min-height:100px; display:flex; flex-direction:column;
                align-items:center; justify-content:center; text-align:center;
                position:relative; overflow:hidden;">
                <div style="font-size:0.6rem; font-weight:700; letter-spacing:2px;
                    text-transform:uppercase; margin-bottom:6px;
                    color:{{ $announcement->text_color }}; opacity:0.6;">
                    {{ $announcement->category }}
                </div>
                <div style="font-size:0.9rem; font-weight:600; line-height:1.5;
                    color:{{ $announcement->text_color }};">
                    {{ $announcement->title }}
                </div>
                <div style="font-size:0.75rem; margin-top:6px; line-height:1.5;
                    color:{{ $announcement->text_color }}; opacity:0.8;">
                    {{ Str::limit($announcement->content, 80) }}
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <span class="badge bg-secondary bg-opacity-10 text-secondary"
                        style="font-size:0.68rem;">
                        {{ $announcement->category }}
                    </span>
                    <span class="badge bg-light text-muted ms-1"
                        style="font-size:0.68rem;">
                        {{ ucfirst($announcement->text_size) }}
                    </span>
                </div>
                <span style="font-size:0.72rem; color:#999;">
                    {{ $announcement->created_at->format('M d') }}
                </span>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-danger btn-sm flex-fill display-ann-btn"
                    data-id="{{ $announcement->id }}"
                    style="font-size:0.78rem;">
                    <i class="bi bi-display me-1"></i> Display
                </button>
                <a href="{{ route('announcements.edit', $announcement->id) }}"
                    class="btn btn-outline-secondary btn-sm"
                    style="font-size:0.78rem;">
                    <i class="bi bi-pencil"></i>
                </a>
                <form method="POST"
                    action="{{ route('announcements.destroy', $announcement->id) }}"
                    onsubmit="return confirm('Delete this announcement?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm"
                        style="font-size:0.78rem;">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="mt-4">{{ $announcements->links() }}</div>

@else
<div class="stat-card text-center py-5">
    <i class="bi bi-megaphone text-muted" style="font-size:3rem;"></i>
    <p class="text-muted mt-3 mb-3">No announcements yet.</p>
    <a href="{{ route('announcements.create') }}"
        class="btn btn-danger btn-sm px-4">
        <i class="bi bi-plus me-1"></i> Create your first announcement
    </a>
</div>
@endif

@endsection

@push('scripts')
<script>
const csrf = document.querySelector('meta[name="csrf-token"]').content;

document.querySelectorAll('.display-ann-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        fetch(`/announcements/${id}/display`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf },
        })
        .then(r => r.json())
        .then(() => showToast('Announcement sent to display!', 'success'));
    });
});
</script>
@endpush