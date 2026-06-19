@extends('layouts.app')

@section('page-title', 'My Profile')

@section('content')

<div class="page-header">
    <div>
        <h4>My Profile</h4>
        <div class="breadcrumb-text">Manage your personal information and settings</div>
    </div>
</div>

<div class="row g-3">

    <!-- Left: Photo Card -->
    <div class="col-md-4">
        <div class="stat-card text-center mb-3">

            <!-- Photo -->
            <div style="position:relative; width:110px; height:110px; margin:0 auto 16px;">
                @if(!empty($user->profile_photo))
                    <img src="{{ asset('storage/' . $user->profile_photo) }}"
                        id="photoPreview"
                        style="width:110px; height:110px; border-radius:50%;
                        object-fit:cover; border:3px solid #fff;
                        box-shadow:0 4px 16px rgba(0,0,0,0.12);">
                @else
                    <div id="photoPlaceholder"
                        style="width:110px; height:110px; border-radius:50%;
                        background:linear-gradient(135deg,#e94560,#c23152);
                        display:flex; align-items:center; justify-content:center;
                        font-size:2.5rem; font-weight:700; color:#fff;
                        border:3px solid #fff; box-shadow:0 4px 16px rgba(0,0,0,0.12);">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <img src="" id="photoPreview"
                        style="width:110px; height:110px; border-radius:50%;
                        object-fit:cover; border:3px solid #fff;
                        box-shadow:0 4px 16px rgba(0,0,0,0.12); display:none;">
                @endif

                <label for="photoInput"
                    style="position:absolute; bottom:2px; right:2px;
                    width:30px; height:30px; background:#e94560; color:#fff;
                    border-radius:50%; display:flex; align-items:center;
                    justify-content:center; font-size:0.78rem; cursor:pointer;
                    box-shadow:0 2px 8px rgba(233,69,96,0.4); transition:all 0.2s;">
                    <i class="bi bi-camera-fill"></i>
                </label>
            </div>

            <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
            <div class="mb-2">
                @if($user->isAdmin())
                    <span class="badge bg-danger bg-opacity-10 text-danger"
                        style="font-size:0.75rem; border-radius:6px; padding:4px 12px;">
                        Admin
                    </span>
                @else
                    <span class="badge bg-secondary bg-opacity-10 text-secondary"
                        style="font-size:0.75rem; border-radius:6px; padding:4px 12px;">
                        Media Manager
                    </span>
                @endif
            </div>
            <div class="text-muted" style="font-size:0.82rem;">{{ $user->email }}</div>

            @if(!empty($user->phone))
                <div class="text-muted mt-1" style="font-size:0.82rem;">
                    <i class="bi bi-phone me-1"></i>{{ $user->phone }}
                </div>
            @endif

            @if(!empty($user->bio))
                <p class="text-muted mt-3 mb-0"
                    style="font-size:0.82rem; line-height:1.6;">{{ $user->bio }}</p>
            @endif

            <hr class="my-3">

            <div class="d-flex justify-content-around text-center">
                <div>
                    <div class="fw-bold" style="font-size:1.1rem; color:#1a1a2e;">
                        {{ $user->created_at->format('M Y') }}
                    </div>
                    <div class="text-muted" style="font-size:0.72rem;">Member Since</div>
                </div>
                <div>
                    <div class="fw-bold" style="font-size:1.1rem; color:#1a1a2e;">
                        {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                    </div>
                    <div class="text-muted" style="font-size:0.72rem;">Role</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: Forms -->
    <div class="col-md-8">

        <!-- Edit Profile Form -->
        <div class="stat-card mb-3">
            <h6 class="fw-bold mb-4"
                style="font-size:0.82rem; text-transform:uppercase;
                letter-spacing:0.5px; color:#999;">
                Personal Information
            </h6>

            <form method="POST" action="{{ route('profile.update') }}"
                enctype="multipart/form-data" id="profileForm">
                @csrf
                @method('PATCH')
                <input type="file" name="profile_photo" id="photoInput"
                    accept="image/*" hidden>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $user->name) }}">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $user->email) }}">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control"
                            value="{{ old('phone', $user->phone ?? '') }}"
                            placeholder="e.g. +234 801 234 5678">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Role</label>
                        <input type="text" class="form-control"
                            value="{{ ucfirst(str_replace('_', ' ', $user->role)) }}"
                            disabled style="background:#f8f9fb; color:#888;">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Bio</label>
                        <textarea name="bio" rows="3" class="form-control"
                            placeholder="Tell us a little about yourself..."
                            maxlength="500" id="bioField">{{ old('bio', $user->bio ?? '') }}</textarea>
                        <div class="form-text text-end" id="bioCount"
                            style="font-size:0.72rem;">
                            {{ strlen($user->bio ?? '') }}/500
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="bi bi-save me-1"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>

        <!-- Change Password Form -->
        <div class="stat-card">
            <h6 class="fw-bold mb-4"
                style="font-size:0.82rem; text-transform:uppercase;
                letter-spacing:0.5px; color:#999;">
                Change Password
            </h6>

            <form method="POST" action="{{ route('profile.password') }}">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Current Password</label>
                        <div class="input-group">
                            <input type="password" name="current_password"
                                class="form-control" placeholder="Enter current password"
                                id="currentPass">
                            <button type="button" class="btn btn-outline-secondary"
                                style="border-radius:0 8px 8px 0;"
                                onclick="togglePass('currentPass','eye1')">
                                <i class="bi bi-eye" id="eye1"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">New Password</label>
                        <div class="input-group">
                            <input type="password" name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Min 8 characters" id="newPass">
                            <button type="button" class="btn btn-outline-secondary"
                                style="border-radius:0 8px 8px 0;"
                                onclick="togglePass('newPass','eye2')">
                                <i class="bi bi-eye" id="eye2"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="text-danger mt-1" style="font-size:0.8rem;">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="password_confirmation"
                            class="form-control" placeholder="Repeat new password">
                    </div>
                </div>

                <!-- Password Strength -->
                <div class="mt-3" id="strengthWrap" style="display:none;">
                    <div class="d-flex gap-1 mb-1">
                        <div class="strength-bar" id="sb1"></div>
                        <div class="strength-bar" id="sb2"></div>
                        <div class="strength-bar" id="sb3"></div>
                        <div class="strength-bar" id="sb4"></div>
                    </div>
                    <div style="font-size:0.72rem;" id="strengthLabel"></div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-outline-danger px-4">
                        <i class="bi bi-shield-lock me-1"></i> Update Password
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<style>
    .strength-bar {
        height: 4px; flex: 1; border-radius: 10px;
        background: #eee; transition: background 0.3s;
    }
</style>
<script>
    // Photo preview & auto submit
    document.getElementById('photoInput').addEventListener('change', function() {
        if (!this.files[0]) return;
        const reader = new FileReader();
        reader.onload = e => {
            const preview     = document.getElementById('photoPreview');
            const placeholder = document.getElementById('photoPlaceholder');
            preview.src           = e.target.result;
            preview.style.display = 'block';
            if (placeholder) placeholder.style.display = 'none';
            document.getElementById('profileForm').submit();
        };
        reader.readAsDataURL(this.files[0]);
    });

    // Bio counter
    const bioField = document.getElementById('bioField');
    const bioCount = document.getElementById('bioCount');
    if (bioField) {
        bioField.addEventListener('input', function() {
            bioCount.textContent = this.value.length + '/500';
        });
    }

    // Password toggle
    function togglePass(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon  = document.getElementById(iconId);
        input.type  = input.type === 'password' ? 'text' : 'password';
        icon.className = input.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
    }

    // Password strength
    document.getElementById('newPass').addEventListener('input', function() {
        const val  = this.value;
        const wrap = document.getElementById('strengthWrap');
        if (!val) { wrap.style.display = 'none'; return; }
        wrap.style.display = 'block';

        let strength = 0;
        if (val.length >= 8)          strength++;
        if (/[A-Z]/.test(val))        strength++;
        if (/[0-9]/.test(val))        strength++;
        if (/[^A-Za-z0-9]/.test(val)) strength++;

        const colors = ['#e74c3c','#e67e22','#f1c40f','#2ecc71'];
        const labels = ['Weak','Fair','Good','Strong'];

        for (let i = 1; i <= 4; i++) {
            document.getElementById('sb'+i).style.background =
                i <= strength ? colors[strength-1] : '#eee';
        }

        document.getElementById('strengthLabel').textContent = labels[strength-1] ?? '';
        document.getElementById('strengthLabel').style.color = colors[strength-1] ?? '#888';
    });
</script>
@endpush