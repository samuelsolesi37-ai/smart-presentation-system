<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Smart Presentation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            background: #f0f2f5;
        }

        .auth-left {
            width: 45%;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 60%, #0f3460 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 40px;
            position: relative;
            overflow: hidden;
        }

        .auth-left::before {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: rgba(233,69,96,0.08);
            top: -100px; right: -100px;
        }

        .auth-left::after {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            border-radius: 50%;
            background: rgba(233,69,96,0.05);
            bottom: -80px; left: -80px;
        }

        .brand-logo {
            width: 70px; height: 70px;
            background: linear-gradient(135deg, #e94560, #c23152);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem; color: #fff;
            margin-bottom: 24px;
            box-shadow: 0 8px 32px rgba(233,69,96,0.3);
        }

        .auth-left h1 {
            font-size: 1.8rem; font-weight: 700;
            color: #fff; text-align: center;
            margin-bottom: 12px;
        }

        .auth-left p {
            font-size: 0.9rem; color: rgba(255,255,255,0.5);
            text-align: center; line-height: 1.7;
            max-width: 280px;
        }

        .feature-list {
            margin-top: 40px; width: 100%;
            max-width: 300px;
        }

        .feature-item {
            display: flex; align-items: center; gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            color: rgba(255,255,255,0.65);
            font-size: 0.85rem;
        }

        .feature-item i {
            color: #e94560; font-size: 1rem; width: 20px;
        }

        .auth-right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }

        .auth-card {
            width: 100%;
            max-width: 420px;
        }

        .auth-card h2 {
            font-size: 1.5rem; font-weight: 700;
            color: #1a1a2e; margin-bottom: 6px;
        }

        .auth-card .subtitle {
            font-size: 0.875rem; color: #888;
            margin-bottom: 32px;
        }

        .form-control {
            border-radius: 10px;
            border: 1px solid #dde1e7;
            padding: 11px 16px;
            font-size: 0.875rem;
            transition: all 0.2s;
        }

        .form-control:focus {
            border-color: #e94560;
            box-shadow: 0 0 0 3px rgba(233,69,96,0.12);
        }

        .form-label {
            font-size: 0.82rem; font-weight: 600;
            color: #444; margin-bottom: 6px;
        }

        .btn-auth {
            background: linear-gradient(135deg, #e94560, #c23152);
            border: none; color: #fff;
            border-radius: 10px; padding: 12px;
            font-size: 0.9rem; font-weight: 600;
            width: 100%; transition: all 0.2s;
        }

        .btn-auth:hover {
            background: linear-gradient(135deg, #c23152, #a01f3f);
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(233,69,96,0.35);
        }

        .input-group-text {
            background: #f8f9fb; border-color: #dde1e7;
            border-radius: 10px 0 0 10px;
            color: #aaa; font-size: 1rem;
        }

        .input-group .form-control {
            border-radius: 0 10px 10px 0;
        }

        @media (max-width: 768px) {
            .auth-left { display: none; }
            .auth-right { padding: 24px; }
        }
    </style>
</head>
<body>

<div class="auth-left">
    <div class="brand-logo"><i class="bi bi-display"></i></div>
    <h1>Smart Presentation</h1>
    <p>A modern system for managing and displaying worship content in real time.</p>

    <div class="feature-list">
        <div class="feature-item">
            <i class="bi bi-book-half"></i> Full Bible — KJV & NIV
        </div>
        <div class="feature-item">
            <i class="bi bi-music-note-beamed"></i> Hymns & Worship Songs
        </div>
        <div class="feature-item">
            <i class="bi bi-images"></i> Media Library
        </div>
        <div class="feature-item">
            <i class="bi bi-play-circle"></i> Live Presentation Control
        </div>
        <div class="feature-item">
            <i class="bi bi-collection-play"></i> Playlist & Service Flow
        </div>
    </div>
</div>

<div class="auth-right">
    <div class="auth-card">
        <h2>Welcome back</h2>
        <p class="subtitle">Sign in to your account to continue</p>

        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4"
            style="border-radius:10px; font-size:0.85rem; border:none;">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control"
                        value="{{ old('email') }}"
                        placeholder="your@email.com" required autofocus>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" id="passwordInput"
                        class="form-control" placeholder="••••••••" required>
                    <button type="button" class="input-group-text"
                        style="border-radius:0 10px 10px 0; cursor:pointer; border-left:0;"
                        onclick="togglePass()">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="form-check">
                    <input type="checkbox" name="remember" id="remember"
                        class="form-check-input">
                    <label for="remember" class="form-check-label"
                        style="font-size:0.82rem; color:#666;">
                        Remember me
                    </label>
                </div>
                @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                    style="font-size:0.82rem; color:#e94560; text-decoration:none;">
                    Forgot password?
                </a>
                @endif
            </div>

            <button type="submit" class="btn-auth">
                <i class="bi bi-box-arrow-in-right me-2"></i> Sign In
            </button>

            <p class="text-center mt-4" style="font-size:0.82rem; color:#888;">
                Don't have an account?
                <a href="{{ route('register') }}"
                    style="color:#e94560; text-decoration:none; font-weight:500;">
                    Create one
                </a>
            </p>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function togglePass() {
        const input = document.getElementById('passwordInput');
        const icon  = document.getElementById('eyeIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'bi bi-eye';
        }
    }
</script>
</body>
</html>