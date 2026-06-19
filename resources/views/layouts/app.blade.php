<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Smart Presentation System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f0f2f5;
            color: #1a1a2e;
        }

        #sidebar {
            width: 260px;
            height: 100vh;
            background: linear-gradient(180deg, #1a1a2e 0%, #16213e 60%, #0f3460 100%);
            position: fixed;
            top: 0; left: 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 15px rgba(0,0,0,0.15);
            overflow-y: auto;
        }

        .sidebar-brand {
            padding: 22px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            text-decoration: none;
            flex-shrink: 0;
        }

        .sidebar-brand .brand-icon {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, #e94560, #c23152);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem; color: #fff;
            flex-shrink: 0;
        }

        .sidebar-brand .brand-name {
            font-size: 0.95rem;
            font-weight: 700;
            color: #fff;
            line-height: 1.2;
        }

        .sidebar-brand .brand-sub {
            font-size: 0.7rem;
            color: rgba(255,255,255,0.4);
        }

        .nav-section-label {
            padding: 16px 20px 6px;
            font-size: 0.65rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: rgba(255,255,255,0.3);
        }

        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 20px;
            color: rgba(255,255,255,0.65);
            font-size: 0.875rem;
            font-weight: 400;
            text-decoration: none;
            border-left: 3px solid transparent;
            transition: all 0.2s ease;
        }

        .sidebar-nav .nav-link i {
            font-size: 1rem;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }

        .sidebar-nav .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,0.07);
            border-left-color: rgba(233,69,96,0.5);
        }

        .sidebar-nav .nav-link.active {
            color: #fff;
            background: rgba(233,69,96,0.15);
            border-left-color: #e94560;
            font-weight: 500;
        }

        .sidebar-nav .nav-link.active i { color: #e94560; }

        .sidebar-footer {
            margin-top: auto;
            padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,0.08);
            flex-shrink: 0;
        }

        .user-avatar {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, #e94560, #c23152);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.85rem;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
        }

        #main-content {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        #main-content.visible { opacity: 1; }

        #topnav {
            background: #fff;
            border-bottom: 1px solid #e8ecf0;
            padding: 0 28px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 999;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .page-title {
            font-size: 1.05rem;
            font-weight: 600;
            color: #1a1a2e;
            margin: 0;
        }

        .topnav-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .page-body {
            padding: 28px;
            flex: 1;
        }

        .stat-card {
            background: #fff;
            border-radius: 14px;
            border: 1px solid #eaecf0;
            box-shadow: 0 1px 4px rgba(0,0,0,0.04);
            padding: 24px;
            transition: box-shadow 0.2s ease;
        }

        .stat-card:hover { box-shadow: 0 4px 16px rgba(0,0,0,0.08); }

        .kpi-card {
            background: #fff;
            border-radius: 14px;
            border: 1px solid #eaecf0;
            padding: 20px 24px;
            display: flex;
            align-items: center;
            gap: 16px;
            transition: all 0.25s ease;
            text-decoration: none;
            color: inherit;
        }

        .kpi-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
            color: inherit;
        }

        .kpi-icon {
            width: 54px; height: 54px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }

        .kpi-number {
            font-size: 1.75rem;
            font-weight: 700;
            line-height: 1;
            color: #1a1a2e;
        }

        .kpi-label {
            font-size: 0.8rem;
            color: #888;
            margin-top: 3px;
        }

        .table-custom thead th {
            background: #f8f9fb;
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #666;
            border-bottom: 1px solid #eaecf0;
            padding: 12px 16px;
        }

        .table-custom tbody td {
            padding: 14px 16px;
            font-size: 0.875rem;
            border-bottom: 1px solid #f3f4f6;
            vertical-align: middle;
        }

        .table-custom tbody tr:hover { background: #fafbff; }
        .table-custom tbody tr:last-child td { border-bottom: none; }

        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #dde1e7;
            font-size: 0.875rem;
            padding: 9px 14px;
            transition: all 0.2s;
        }

        .form-control:focus, .form-select:focus {
            border-color: #e94560;
            box-shadow: 0 0 0 3px rgba(233,69,96,0.12);
        }

        .form-label {
            font-size: 0.82rem;
            font-weight: 600;
            color: #444;
            margin-bottom: 6px;
        }

        .alert {
            border-radius: 10px;
            border: none;
            font-size: 0.875rem;
            padding: 12px 18px;
        }

        .badge { border-radius: 6px; font-weight: 500; }

        .bible-book-card {
            background: #fff;
            border: 1px solid #eaecf0 !important;
            border-radius: 10px !important;
            transition: all 0.2s ease;
            padding: 10px 6px !important;
        }

        .bible-book-card:hover {
            background: #e94560 !important;
            border-color: #e94560 !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(233,69,96,0.25);
        }

        .bible-book-card:hover div { color: #fff !important; }

        .hymn-card {
            background: #fff;
            border-radius: 14px;
            border: 1px solid #eaecf0;
            padding: 20px;
            height: 100%;
            transition: all 0.25s ease;
        }

        .hymn-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
        }

        .verse-row {
            padding: 12px 0;
            border-bottom: 1px solid #f3f4f6;
            transition: background 0.15s;
        }

        .verse-row:hover {
            background: #fff8f9;
            border-radius: 8px;
            padding-left: 8px;
        }

        .verse-row:last-child { border-bottom: none; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .fade-in { animation: fadeInUp 0.35s ease both; }
        .fade-in-delay-1 { animation-delay: 0.05s; }
        .fade-in-delay-2 { animation-delay: 0.10s; }
        .fade-in-delay-3 { animation-delay: 0.15s; }
        .fade-in-delay-4 { animation-delay: 0.20s; }

        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #ccc; border-radius: 10px; }

        .toast-container {
            position: fixed;
            top: 80px;
            right: 24px;
            z-index: 9999;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .page-header h4 {
            font-size: 1.25rem;
            font-weight: 700;
            color: #1a1a2e;
            margin: 0;
        }

        .page-header .breadcrumb-text {
            font-size: 0.8rem;
            color: #999;
            margin-top: 2px;
        }

        #loadingScreen {
            position: fixed;
            inset: 0;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 60%, #0f3460 100%);
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        #loadingScreen.hide { opacity: 0; visibility: hidden; }

        .loader-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }

        .loader-icon {
            width: 72px; height: 72px;
            background: linear-gradient(135deg, #e94560, #c23152);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem; color: #fff;
            animation: iconPulse 1.2s ease-in-out infinite;
        }

        .loader-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: #fff;
            letter-spacing: 1px;
        }

        .loader-sub {
            font-size: 0.82rem;
            color: rgba(255,255,255,0.45);
        }

        .loader-bar-track {
            width: 180px;
            height: 3px;
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        .loader-bar {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #e94560, #ff6b8a);
            border-radius: 10px;
            transition: width 0.3s ease;
        }

        @keyframes iconPulse {
            0%   { transform: scale(1);    box-shadow: 0 0 0 0 rgba(233,69,96,0.5); }
            50%  { transform: scale(1.06); box-shadow: 0 0 0 14px rgba(233,69,96,0); }
            100% { transform: scale(1);    box-shadow: 0 0 0 0 rgba(233,69,96,0); }
        }

        /* Footer */
        .main-footer {
            background: #fff;
            border-top: 1px solid #eaecf0;
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
        }

        .main-footer .footer-left {
            font-size: 0.75rem;
            color: #999;
        }

        .main-footer .footer-right {
            font-size: 0.75rem;
            color: #bbb;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .main-footer .footer-right a {
            color: #e94560;
            text-decoration: none;
        }

        .main-footer .footer-divider {
            color: #eaecf0;
        }
    </style>
</head>
<body>

<!-- Loading Screen -->
<div id="loadingScreen">
    <div class="loader-content">
        <div class="loader-icon"><i class="bi bi-display"></i></div>
        <div class="loader-title">SmartPresent</div>
        <div class="loader-sub">Loading your workspace...</div>
        <div class="loader-bar-track">
            <div class="loader-bar" id="loaderBar"></div>
        </div>
    </div>
</div>

<!-- Toast Container -->
<div class="toast-container" id="toastContainer"></div>

<!-- Sidebar -->
<div id="sidebar">
    <a href="{{ route('dashboard') }}" class="sidebar-brand">
        <div class="brand-icon"><i class="bi bi-display"></i></div>
        <div>
            <div class="brand-name">SmartPresent</div>
            <div class="brand-sub">Presentation System</div>
        </div>
    </a>

    <nav class="sidebar-nav mt-1">
        <div class="nav-section-label">Main</div>
        <a href="{{ route('dashboard') }}"
            class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i> Dashboard
        </a>

        <div class="nav-section-label">Content</div>
        <a href="{{ route('bible.index') }}"
            class="nav-link {{ request()->routeIs('bible.*') ? 'active' : '' }}">
            <i class="bi bi-book-half"></i> Bible Verses
        </a>
        <a href="{{ route('hymns.index') }}"
            class="nav-link {{ request()->routeIs('hymns.*') ? 'active' : '' }}">
            <i class="bi bi-music-note-beamed"></i> Hymns & Songs
        </a>
        <a href="{{ route('media.index') }}"
            class="nav-link {{ request()->routeIs('media.*') ? 'active' : '' }}">
            <i class="bi bi-images"></i> Media Library
        </a>
        <a href="{{ route('announcements.index') }}"
            class="nav-link {{ request()->routeIs('announcements.*') ? 'active' : '' }}">
            <i class="bi bi-megaphone"></i> Announcements
        </a>

        <div class="nav-section-label">Presentation</div>
        <a href="{{ route('presentation.index') }}"
            class="nav-link {{ request()->routeIs('presentation.*') ? 'active' : '' }}">
            <i class="bi bi-play-circle"></i> Live Presentation
        </a>
        <a href="{{ route('playlist.index') }}"
            class="nav-link {{ request()->routeIs('playlist.*') ? 'active' : '' }}">
            <i class="bi bi-collection-play"></i> Playlist
        </a>
        <a href="{{ route('presentation.display') }}" target="_blank"
            class="nav-link">
            <i class="bi bi-fullscreen"></i> Display Screen
        </a>

        @if(auth()->user()->isAdmin())
        <div class="nav-section-label">Admin</div>
        <a href="{{ route('users.index') }}"
            class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Manage Users
        </a>
        @endif

        <div class="nav-section-label">Account</div>
        <a href="{{ route('profile.edit') }}"
            class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i> My Profile
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="d-flex align-items-center gap-3 mb-3">
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div style="flex:1; min-width:0;">
                <div style="font-size:0.82rem; font-weight:600; color:#fff;
                    white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                    {{ auth()->user()->name }}
                </div>
                <div style="font-size:0.7rem; color:rgba(255,255,255,0.4);">
                    {{ ucfirst(str_replace('_', ' ', auth()->user()->role)) }}
                </div>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('profile.edit') }}"
                class="btn btn-sm flex-fill"
                style="background:rgba(255,255,255,0.08); color:rgba(255,255,255,0.65);
                border:1px solid rgba(255,255,255,0.1); border-radius:8px;
                font-size:0.78rem;">
                <i class="bi bi-person-circle me-1"></i> Profile
            </a>
            <form method="POST" action="{{ route('logout') }}" class="flex-fill">
                @csrf
                <button type="submit" class="btn btn-sm w-100"
                    style="background:rgba(233,69,96,0.15); color:#e94560;
                    border:1px solid rgba(233,69,96,0.2); border-radius:8px;
                    font-size:0.78rem;">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Main Content -->
<div id="main-content">

    <!-- Top Navbar -->
    <div id="topnav">
        <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
        <div class="topnav-right">
            @if(auth()->user()->isAdmin())
                <span class="badge bg-danger"
                    style="font-size:0.72rem; padding:4px 10px;">Admin</span>
            @else
                <span class="badge bg-secondary"
                    style="font-size:0.72rem; padding:4px 10px;">Media Manager</span>
            @endif
            <span style="font-size:0.875rem; font-weight:500; color:#444;">
                {{ auth()->user()->name }}
            </span>
        </div>
    </div>

    <!-- Page Content -->
    <div class="page-body">

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4"
            role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4"
            role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
        @endif

        @yield('content')

    </div>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="footer-left">
            &copy; {{ date('Y') }} Smart Presentation System.
            All rights reserved.
        </div>
        <div class="footer-right">
            <span>Version 1.0.0</span>
            <span class="footer-divider">|</span>
            <span>Powered by Laravel</span>
            <span class="footer-divider">|</span>
            <a href="{{ route('presentation.display') }}" target="_blank">
                <i class="bi bi-fullscreen me-1"></i>Display Screen
            </a>
        </div>
    </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const loadingScreen = document.getElementById('loadingScreen');
    const loaderBar     = document.getElementById('loaderBar');
    const mainContent   = document.getElementById('main-content');

    let progress = 0;
    const interval = setInterval(() => {
        progress += Math.random() * 18 + 8;
        if (progress >= 95) { progress = 95; clearInterval(interval); }
        loaderBar.style.width = progress + '%';
    }, 120);

    window.addEventListener('load', () => {
        loaderBar.style.width = '100%';
        setTimeout(() => {
            loadingScreen.classList.add('hide');
            mainContent.classList.add('visible');
        }, 400);
    });

    setTimeout(() => {
        loadingScreen.classList.add('hide');
        mainContent.classList.add('visible');
    }, 3000);

    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(a => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(a);
            bsAlert.close();
        });
    }, 4000);

    function showToast(message, type = 'success') {
        const id     = 'toast_' + Date.now();
        const icons  = {
            success: 'check-circle-fill',
            danger:  'x-circle-fill',
            info:    'info-circle-fill'
        };
        const colors = {
            success: '#198754',
            danger:  '#dc3545',
            info:    '#0d6efd'
        };
        const html = `
            <div id="${id}" class="toast align-items-center text-white border-0 show mb-2"
                style="background:${colors[type]}; border-radius:10px; min-width:260px;">
                <div class="d-flex">
                    <div class="toast-body d-flex align-items-center gap-2">
                        <i class="bi bi-${icons[type]}"></i> ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto"
                        data-bs-dismiss="toast"></button>
                </div>
            </div>`;
        document.getElementById('toastContainer').insertAdjacentHTML('beforeend', html);
        setTimeout(() => {
            const el = document.getElementById(id);
            if (el) el.remove();
        }, 3500);
    }
</script>

@stack('scripts')
</body>
</html>