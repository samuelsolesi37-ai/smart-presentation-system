@extends('layouts.app')

@section('page-title', 'Edit User')

@section('content')

<div class="page-header">
    <div>
        <a href="{{ route('users.index') }}"
            class="text-muted text-decoration-none"
            style="font-size:0.82rem;">
            <i class="bi bi-arrow-left me-1"></i> Back to Users
        </a>
        <h4 class="mt-1">Edit User</h4>
    </div>
</div>

<div class="stat-card" style="max-width:600px;">
    <form method="POST" action="{{ route('users.update', $user->id) }}">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">
                    Full Name <span class="text-danger">*</span>
                </label>
                <input type="text" name="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ $user->name }}">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">
                    Email <span class="text-danger">*</span>
                </label>
                <input type="email" name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ $user->email }}">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-12">
                <label class="form-label">Role <span class="text-danger">*</span></label>
                <select name="role" class="form-select">
                    <option value="media_manager"
                        {{ $user->role === 'media_manager' ? 'selected' : '' }}>
                        Media Manager
                    </option>
                    <option value="admin"
                        {{ $user->role === 'admin' ? 'selected' : '' }}>
                        Admin
                    </option>
                </select>
                <div class="form-text text-muted" style="font-size:0.78rem;">
                    Users can change their own password from their profile page.
                </div>
            </div>
            <div class="col-12 pt-2">
                <button type="submit" class="btn btn-danger px-4">
                    <i class="bi bi-save me-1"></i> Update User
                </button>
                <a href="{{ route('users.index') }}"
                    class="btn btn-outline-secondary ms-2">Cancel</a>
            </div>
        </div>
    </form>
</div>

@endsection