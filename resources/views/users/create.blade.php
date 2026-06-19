@extends('layouts.app')

@section('page-title', 'Add User')

@section('content')

<div class="page-header">
    <div>
        <a href="{{ route('users.index') }}" class="text-muted text-decoration-none"
            style="font-size:0.82rem;">
            <i class="bi bi-arrow-left me-1"></i> Back to Users
        </a>
        <h4 class="mt-1">Add New User</h4>
    </div>
</div>

<div class="stat-card" style="max-width:600px;">
    <form method="POST" action="{{ route('users.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                <input type="text" name="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name') }}" placeholder="John Doe">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}" placeholder="john@example.com">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Password <span class="text-danger">*</span></label>
                <input type="password" name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Min 8 characters">
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                <input type="password" name="password_confirmation"
                    class="form-control" placeholder="Repeat password">
            </div>
            <div class="col-12">
                <label class="form-label">Role <span class="text-danger">*</span></label>
                <select name="role" class="form-select">
                    <option value="media_manager">Media Manager</option>
                    <option value="admin">Admin</option>
                </select>
                <div class="form-text">
                    Admins can manage users. Media Managers can manage content only.
                </div>
            </div>
            <div class="col-12 pt-2">
                <button type="submit" class="btn btn-danger px-4">
                    <i class="bi bi-person-plus me-1"></i> Create User
                </button>
                <a href="{{ route('users.index') }}"
                    class="btn btn-outline-secondary ms-2">Cancel</a>
            </div>
        </div>
    </form>
</div>

@endsection