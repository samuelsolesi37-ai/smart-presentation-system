@extends('layouts.app')

@section('page-title', 'Manage Users')

@section('content')

<div class="page-header">
    <div>
        <h4>Manage Users</h4>
        <div class="breadcrumb-text">Control who has access to the system</div>
    </div>
    <a href="{{ route('users.create') }}" class="btn btn-danger btn-sm px-3">
        <i class="bi bi-person-plus me-1"></i> Add User
    </a>
</div>

<div class="stat-card">
    <table class="table table-custom mb-0">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Joined</th>
                <th width="120">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:36px; height:36px; border-radius:50%;
                            background:linear-gradient(135deg,#e94560,#c23152);
                            display:flex; align-items:center; justify-content:center;
                            color:#fff; font-weight:700; font-size:0.85rem; flex-shrink:0;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="fw-semibold" style="font-size:0.875rem;">
                                {{ $user->name }}
                                @if($user->id === auth()->id())
                                    <span class="badge bg-secondary ms-1"
                                        style="font-size:0.65rem;">You</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </td>
                <td style="font-size:0.875rem; color:#555;">{{ $user->email }}</td>
                <td>
                    @if($user->role === 'admin')
                        <span class="badge bg-danger bg-opacity-10 text-danger"
                            style="font-size:0.72rem; border-radius:6px; padding:4px 10px;">
                            Admin
                        </span>
                    @else
                        <span class="badge bg-secondary bg-opacity-10 text-secondary"
                            style="font-size:0.72rem; border-radius:6px; padding:4px 10px;">
                            Media Manager
                        </span>
                    @endif
                </td>
                <td style="font-size:0.82rem; color:#888;">
                    {{ $user->created_at->format('M d, Y') }}
                </td>
                <td>
                    <div class="d-flex gap-1">
                        <a href="{{ route('users.edit', $user->id) }}"
                            class="btn btn-sm btn-outline-primary"
                            style="border-radius:6px; padding:4px 10px; font-size:0.78rem;">
                            <i class="bi bi-pencil"></i>
                        </a>
                        @if($user->id !== auth()->id())
                        <form method="POST" action="{{ route('users.destroy', $user->id) }}"
                            onsubmit="return confirm('Delete {{ addslashes($user->name) }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"
                                style="border-radius:6px; padding:4px 10px; font-size:0.78rem;">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-3">{{ $users->links() }}</div>
</div>

@endsection