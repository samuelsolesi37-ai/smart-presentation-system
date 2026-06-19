<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Smart Presentation — Control Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: #0f0f1a;
            color: #fff;
            height: 100vh;
            overflow: hidden;
        }

        /* ── Top Bar ── */
        #topbar {
            height: 52px;
            background: #1a1a2e;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1000;
            flex-shrink: 0;
        }

        .topbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.9rem;
            font-weight: 700;
            color: #fff;
        }

        .topbar-brand .brand-dot {
            width: 28px; height: 28px;
            background: linear-gradient(135deg, #e94560, #c23152);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.8rem;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.82rem;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 8px;
            color: rgba(255,255,255,0.7);
        }

        .topbar-avatar {
            width: 28px; height: 28px;
            background: linear-gradient(135deg, #e94560, #c23152);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.72rem;
            font-weight: 700;
        }

        /* ── Main Split Layout ── */
        #splitLayout {
            display: flex;
            height: calc(100vh - 52px);
            margin-top: 52px;
            overflow: hidden;
        }

        /* ── Left Panel ── */
        #leftPanel {
            width: 55%;
            background: #13131f;
            border-right: 1px solid rgba(255,255,255,0.06);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            height: 100%;
        }

        /* ── Tab Bar — FIXED at top of left panel ── */
        #tabBar {
            display: flex;
            background: #1a1a2e;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            padding: 0 16px;
            gap: 4px;
            flex-shrink: 0;
            overflow-x: auto;
            min-height: 46px;
            align-items: center;
        }

        #tabBar::-webkit-scrollbar { height: 0; }

        .tab-btn {
            background: transparent;
            border: none;
            padding: 12px 14px;
            font-size: 0.78rem;
            font-weight: 500;
            color: rgba(255,255,255,0.45);
            cursor: pointer;
            border-bottom: 2px solid transparent;
            transition: all 0.2s;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .tab-btn:hover { color: rgba(255,255,255,0.75); }

        .tab-btn.active {
            color: #e94560;
            border-bottom-color: #e94560;
        }

      /* ── Left Panel Scrollable Content ── */
        #leftContent {
            flex: 1;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            min-height: 0;
        }

        /* ── Tab Panels ── */
        .tab-panel {
            display: none;
            flex-direction: column;
            gap: 10px;
            flex: 1;
            min-height: 0;
            overflow: hidden;
            padding: 16px;
        }

        .tab-panel.active-panel {
            display: flex;
        }

        /* ── Right Panel ── */
        #rightPanel {
            flex: 1;
            background: #0f0f1a;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            height: 100%;
        }

        /* ── Scrollbar ── */
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
        }

        /* ── Form Controls ── */
        .form-control, .form-select {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            color: #fff;
            border-radius: 8px;
            font-size: 0.82rem;
            padding: 8px 12px;
            transition: all 0.2s;
        }

        .form-control:focus, .form-select:focus {
            background: rgba(255,255,255,0.08);
            border-color: #e94560;
            box-shadow: 0 0 0 3px rgba(233,69,96,0.15);
            color: #fff;
        }

        .form-control::placeholder { color: rgba(255,255,255,0.3); }
        .form-select option { background: #1a1a2e; color: #fff; }

        .form-label {
            font-size: 0.72rem;
            font-weight: 600;
            color: rgba(255,255,255,0.5);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
            display: block;
        }

        /* ── Section Title ── */
        .section-title {
            font-size: 0.68rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255,255,255,0.3);
            margin-bottom: 8px;
            margin-top: 14px;
        }

        .section-title:first-child { margin-top: 0; }

        /* ── Verse Items ── */
        .verse-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.15s;
            border: 1px solid transparent;
            margin-bottom: 4px;
        }

        .verse-item:hover {
            background: rgba(233,69,96,0.08);
            border-color: rgba(233,69,96,0.2);
        }

        .verse-item.active {
            background: rgba(233,69,96,0.15);
            border-color: #e94560;
        }

        .verse-num {
            font-size: 0.7rem;
            font-weight: 700;
            color: #e94560;
            min-width: 20px;
            padding-top: 2px;
            flex-shrink: 0;
        }

        .verse-text {
            font-size: 0.82rem;
            line-height: 1.6;
            color: rgba(255,255,255,0.75);
            flex: 1;
        }

        .verse-send-btn {
            background: #e94560;
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 3px 8px;
            font-size: 0.7rem;
            cursor: pointer;
            opacity: 0;
            transition: opacity 0.15s;
            flex-shrink: 0;
            white-space: nowrap;
        }

        .verse-item:hover .verse-send-btn,
        .verse-item.active .verse-send-btn { opacity: 1; }

        /* ── Hymn Items ── */
        .hymn-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 12px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.15s;
            border: 1px solid transparent;
            margin-bottom: 4px;
            gap: 8px;
        }

        .hymn-item:hover {
            background: rgba(255,255,255,0.05);
            border-color: rgba(255,255,255,0.1);
        }

        .hymn-item.active {
            background: rgba(233,69,96,0.15);
            border-color: #e94560;
        }

        .hymn-title {
            font-size: 0.85rem;
            font-weight: 600;
            color: #fff;
        }

        .hymn-author {
            font-size: 0.72rem;
            color: rgba(255,255,255,0.4);
        }

        /* ── Section Items ── */
        .section-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 14px;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.08);
            margin-bottom: 6px;
            cursor: pointer;
            transition: all 0.15s;
        }

        .section-item:hover {
            border-color: #e94560;
            background: rgba(233,69,96,0.08);
        }

        .section-item.active {
            border-color: #e94560;
            background: rgba(233,69,96,0.15);
        }

        .section-label {
            font-size: 0.78rem;
            font-weight: 600;
            color: #e94560;
        }

        .section-preview {
            font-size: 0.72rem;
            color: rgba(255,255,255,0.4);
            margin-top: 2px;
        }

        /* ── Media Grid ── */
        .media-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
            gap: 8px;
        }

        .media-thumb-item {
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.2s;
            aspect-ratio: 16/9;
        }

        .media-thumb-item img {
            width: 100%; height: 100%;
            object-fit: cover;
        }

        .media-thumb-item:hover,
        .media-thumb-item.active {
            border-color: #e94560;
            transform: scale(1.02);
        }

        .media-thumb-overlay {
            position: absolute;
            inset: 0;
            background: rgba(233,69,96,0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.2rem;
            opacity: 0;
            transition: opacity 0.2s;
        }

        .media-thumb-item:hover .media-thumb-overlay,
        .media-thumb-item.active .media-thumb-overlay { opacity: 1; }

        .media-thumb-title {
            position: absolute;
            bottom: 0; left: 0; right: 0;
            background: rgba(0,0,0,0.7);
            color: #fff;
            font-size: 0.6rem;
            padding: 3px 5px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* ── Playlist Items ── */
        .playlist-run-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid transparent;
            margin-bottom: 4px;
            cursor: pointer;
            transition: all 0.15s;
        }

        .playlist-run-item:hover {
            background: rgba(255,255,255,0.05);
            border-color: rgba(255,255,255,0.1);
        }

        .playlist-run-item.active {
            background: rgba(233,69,96,0.15);
            border-color: #e94560;
        }

        .run-item-icon {
            width: 30px; height: 30px;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.85rem;
            flex-shrink: 0;
        }

        .run-item-title {
            font-size: 0.82rem;
            font-weight: 600;
            color: #fff;
            flex: 1;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .run-item-label {
            font-size: 0.7rem;
            color: rgba(255,255,255,0.4);
        }

        /* ── Right Panel Sections ── */
        .right-section {
            padding: 16px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            flex-shrink: 0;
        }

        .right-title {
            font-size: 0.68rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255,255,255,0.3);
            margin-bottom: 10px;
        }

        /* ── Live Preview ── */
        .live-preview-wrap {
            position: relative;
            width: 100%;
            padding-top: 56.25%;
            background: #000;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.08);
        }

        .preview-bg-layer {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            transition: background-image 0.5s ease;
        }

        .preview-content-layer {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 12px;
            background: rgba(0,0,0,0.45);
            text-align: center;
        }

        .preview-ref {
            font-size: 0.55rem;
            color: rgba(255,255,255,0.6);
            margin-bottom: 4px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .preview-txt {
            font-size: 0.72rem;
            color: #fff;
            line-height: 1.5;
        }

        .preview-empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            color: rgba(255,255,255,0.2);
            font-size: 0.7rem;
        }

        .preview-empty-state i { font-size: 1.5rem; }

        /* ── Live Dot ── */
        .live-badge {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.62rem;
            font-weight: 700;
            color: #e94560;
            letter-spacing: 1px;
        }

        .live-dot {
            width: 6px; height: 6px;
            background: #e94560;
            border-radius: 50%;
            animation: livePulse 1.5s ease-in-out infinite;
        }

        @keyframes livePulse {
            0%, 100% { opacity: 1; }
            50%       { opacity: 0.3; }
        }

        /* ── Now Showing ── */
        .now-showing {
            background: rgba(255,255,255,0.04);
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 0.78rem;
            color: rgba(255,255,255,0.6);
            min-height: 60px;
        }

        .now-showing .ns-ref {
            font-weight: 600;
            color: #e94560;
            font-size: 0.8rem;
            margin-bottom: 3px;
        }

        .now-showing .ns-label {
            font-size: 0.7rem;
            color: rgba(255,255,255,0.35);
            margin-bottom: 4px;
        }

        .now-showing .ns-content {
            font-size: 0.76rem;
            color: rgba(255,255,255,0.55);
            line-height: 1.5;
        }

        /* ── Nav Buttons ── */
        .nav-btn {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            color: rgba(255,255,255,0.7);
            border-radius: 8px;
            padding: 8px 14px;
            font-size: 0.78rem;
            cursor: pointer;
            transition: all 0.2s;
            flex: 1;
            text-align: center;
        }

        .nav-btn:hover {
            background: rgba(255,255,255,0.1);
            color: #fff;
        }

        .nav-btn.primary {
            background: #e94560;
            border-color: #e94560;
            color: #fff;
        }

        .nav-btn.primary:hover {
            background: #c23152;
        }

        .clear-btn {
            background: rgba(233,69,96,0.1);
            border: 1px solid rgba(233,69,96,0.2);
            color: #e94560;
            border-radius: 8px;
            padding: 8px 14px;
            font-size: 0.78rem;
            cursor: pointer;
            transition: all 0.2s;
            width: 100%;
            margin-top: 8px;
        }

        .clear-btn:hover { background: rgba(233,69,96,0.2); }

        /* ── Loading Screen ── */
        #loadingScreen {
            position: fixed;
            inset: 0;
            background: linear-gradient(135deg,#1a1a2e 0%,#16213e 60%,#0f3460 100%);
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        #loadingScreen.hide { opacity: 0; visibility: hidden; }

        .loader-content {
            display: flex; flex-direction: column;
            align-items: center; gap: 12px;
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
            font-size: 1.4rem; font-weight: 700;
            color: #fff; letter-spacing: 1px;
        }

        .loader-sub {
            font-size: 0.82rem;
            color: rgba(255,255,255,0.45);
        }

        .loader-bar-track {
            width: 180px; height: 3px;
            background: rgba(255,255,255,0.1);
            border-radius: 10px; overflow: hidden;
        }

        .loader-bar {
            height: 100%; width: 0%;
            background: linear-gradient(90deg, #e94560, #ff6b8a);
            border-radius: 10px;
            transition: width 0.3s ease;
        }

        @keyframes iconPulse {
            0%   { transform: scale(1);    box-shadow: 0 0 0 0 rgba(233,69,96,0.5); }
            50%  { transform: scale(1.06); box-shadow: 0 0 0 14px rgba(233,69,96,0); }
            100% { transform: scale(1);    box-shadow: 0 0 0 0 rgba(233,69,96,0); }
        }

        /* ── Toast ── */
        .toast-container {
            position: fixed;
            top: 60px; right: 16px;
            z-index: 9999;
        }
    </style>
</head>
<body>

<!-- Loading Screen -->
<div id="loadingScreen">
    <div class="loader-content">
        <div class="loader-icon"><i class="bi bi-display"></i></div>
        <div class="loader-title">SmartPresent</div>
        <div class="loader-sub">Loading control panel...</div>
        <div class="loader-bar-track">
            <div class="loader-bar" id="loaderBar"></div>
        </div>
    </div>
</div>

<!-- Toast Container -->
<div class="toast-container" id="toastContainer"></div>

<!-- Top Bar -->
<div id="topbar">
    <div class="topbar-brand">
        <div class="brand-dot"><i class="bi bi-display"></i></div>
        SmartPresent — Control Panel
    </div>

    <div class="topbar-right">

        
        <div class="topbar-right">
        <div class="topbar-user">
            <div class="topbar-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            {{ auth()->user()->name }}
        </div>
        <a href="{{ route('manager.index') }}"
            style="background:rgba(255,255,255,0.08); color:rgba(255,255,255,0.6);
            border:1px solid rgba(255,255,255,0.1); border-radius:6px;
            padding:4px 12px; font-size:0.75rem; cursor:pointer;
            display:flex; align-items:center; gap:5px;
            text-decoration:none; transition:all 0.2s;"
            onmouseover="this.style.background='rgba(255,255,255,0.15)';
                this.style.color='#fff'"
            onmouseout="this.style.background='rgba(255,255,255,0.08)';
                this.style.color='rgba(255,255,255,0.6)'">
            <i class="bi bi-arrow-clockwise"></i> Refresh
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                style="background:rgba(233,69,96,0.15); color:#e94560;
                border:1px solid rgba(233,69,96,0.2); border-radius:6px;
                padding:4px 12px; font-size:0.75rem; cursor:pointer;">
                <i class="bi bi-box-arrow-right me-1"></i> Logout
            </button>
        </form>
    </div>
        </form>

    </div>
</div>

<!-- Split Layout -->
<div id="splitLayout">

    <!-- Left Panel -->
    <div id="leftPanel">

        <!-- Tab Bar — FIXED stays at top always -->
        <div id="tabBar">
            <button class="tab-btn active" data-tab="m-bible">
                <i class="bi bi-book-half me-1"></i> Bible
            </button>
            <button class="tab-btn" data-tab="m-hymn">
                <i class="bi bi-music-note-beamed me-1"></i> Hymns
            </button>
            <button class="tab-btn" data-tab="m-media">
                <i class="bi bi-images me-1"></i> Media
            </button>
            <button class="tab-btn" data-tab="m-playlist">
                <i class="bi bi-collection-play me-1"></i> Playlist
            </button>
            <button class="tab-btn" data-tab="m-announce">
                <i class="bi bi-megaphone me-1"></i> Announce
            </button>
            <button class="tab-btn" data-tab="m-display">
                <i class="bi bi-sliders me-1"></i> Display
            </button>
        </div>

        <!-- Scrollable Content Area -->
        <div id="leftContent">
            @yield('left-content')
        </div>

    </div>

    <!-- Right Panel -->
    <div id="rightPanel">
        @yield('right-content')
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Loading screen
    const loadingScreen = document.getElementById('loadingScreen');
    const loaderBar     = document.getElementById('loaderBar');
    let progress = 0;
    const interval = setInterval(() => {
        progress += Math.random() * 18 + 8;
        if (progress >= 95) { progress = 95; clearInterval(interval); }
        loaderBar.style.width = progress + '%';
    }, 120);

    window.addEventListener('load', () => {
        loaderBar.style.width = '100%';
        setTimeout(() => loadingScreen.classList.add('hide'), 400);
    });

    setTimeout(() => loadingScreen.classList.add('hide'), 3000);

    // Toast helper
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
            <div id="${id}"
                class="toast align-items-center text-white border-0 show mb-2"
                style="background:${colors[type]}; border-radius:10px;
                min-width:240px;">
                <div class="d-flex">
                    <div class="toast-body d-flex align-items-center gap-2"
                        style="font-size:0.82rem;">
                        <i class="bi bi-${icons[type]}"></i> ${message}
                    </div>
                    <button type="button"
                        class="btn-close btn-close-white me-2 m-auto"
                        data-bs-dismiss="toast"></button>
                </div>
            </div>`;
        document.getElementById('toastContainer')
            .insertAdjacentHTML('beforeend', html);
        setTimeout(() => {
            const el = document.getElementById(id);
            if (el) el.remove();
        }, 3500);
    }

    // Tab switching
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.tab-btn')
                .forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-panel')
                .forEach(p => p.classList.remove('active-panel'));
            this.classList.add('active');
            const panel = document.getElementById(this.dataset.tab);
            if (panel) panel.classList.add('active-panel');
        });
    });

    // Activate first tab on load
    const firstPanel = document.getElementById('m-bible');
    if (firstPanel) firstPanel.classList.add('active-panel');
</script>

@stack('scripts')
</body>
</html>