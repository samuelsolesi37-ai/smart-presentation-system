<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Presentation — Display</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Georgia&family=Playfair+Display:wght@400;700&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            width: 100vw;
            height: 100vh;
            overflow: hidden;
            background: #000;
        }

        body.theme-dark     { background: #000; }
        body.theme-light    { background: #f5f5f0; }
        body.theme-minimal  { background: #1a1a1a; }
        body.theme-gradient { background: linear-gradient(135deg,#1a1a2e,#16213e,#0f3460); }
        body.theme-warm     { background: linear-gradient(135deg,#2c1810,#4a2c1a,#6b3d2a); }

        #bgLayer {
            position: fixed;
            inset: 0;
            background-size: cover;
            background-position: center;
        }

        #bgOverlay {
            position: fixed;
            inset: 0;
            transition: background 0.5s ease;
        }

        body.theme-dark     #bgOverlay { background: rgba(0,0,0,0.52); }
        body.theme-light    #bgOverlay { background: rgba(255,255,255,0.3); }
        body.theme-minimal  #bgOverlay { background: rgba(0,0,0,0.7); }
        body.theme-gradient #bgOverlay { background: rgba(0,0,0,0.4); }
        body.theme-warm     #bgOverlay { background: rgba(0,0,0,0.45); }

        #contentLayer {
            position: fixed;
            left: 0; right: 0;
            top: 0; bottom: 60px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 100px;
            text-align: center;
            transition: opacity 0.4s ease;
        }

        #displayLabel {
            font-size: 1.1vw;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 4px;
            margin-bottom: 24px;
            transition: all 0.6s ease;
        }

        body.theme-dark     #displayLabel,
        body.theme-minimal  #displayLabel,
        body.theme-gradient #displayLabel,
        body.theme-warm     #displayLabel { color: rgba(255,255,255,0.6); }
        body.theme-light    #displayLabel { color: rgba(0,0,0,0.5); }

        #displayText {
            line-height: 1.5;
            font-weight: 400;
            text-shadow: 0 2px 20px rgba(0,0,0,0.5);
            white-space: pre-line;
            transition: all 0.6s ease;
        }

        body.theme-dark     #displayText,
        body.theme-minimal  #displayText,
        body.theme-gradient #displayText,
        body.theme-warm     #displayText { color: #fff; }
        body.theme-light    #displayText { color: #1a1a1a; text-shadow: none; }

        #displayReference {
            margin-top: 32px;
            font-weight: 400;
            font-style: italic;
            letter-spacing: 1px;
            transition: all 0.6s ease;
        }

        body.theme-dark     #displayReference,
        body.theme-minimal  #displayReference,
        body.theme-gradient #displayReference,
        body.theme-warm     #displayReference { color: rgba(255,255,255,0.7); }
        body.theme-light    #displayReference { color: rgba(0,0,0,0.55); }

        /* ── Headline Bar ── */
        #headlineBar {
            position: fixed;
            bottom: 0; left: 0; right: 0;
            height: 60px;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 0 40px;
            z-index: 100;
            overflow: hidden;
        }

        #headlineBar.visible { display: flex; }

        #headlineText {
            font-size: 1.6vw;
            font-weight: 500;
            letter-spacing: 1px;
            text-align: center;
            white-space: nowrap;
            display: inline-block;
            animation: tickerScroll 25s linear infinite;
        }

        @keyframes tickerScroll {
            0%   { transform: translateX(100vw); }
            100% { transform: translateX(-100%); }
        }

        /* ── Clock ── */
        #clockBar {
            position: fixed;
            bottom: 70px; right: 32px;
            font-size: 1vw;
            font-family: 'Courier New', monospace;
            letter-spacing: 2px;
            z-index: 99;
            pointer-events: none;
        }

        body.theme-dark     #clockBar,
        body.theme-minimal  #clockBar,
        body.theme-gradient #clockBar,
        body.theme-warm     #clockBar { color: rgba(255,255,255,0.2); }
        body.theme-light    #clockBar { color: rgba(0,0,0,0.2); }

        /* ── Connection Dot ── */
        #connDot {
            position: fixed;
            top: 20px; right: 24px;
            width: 8px; height: 8px;
            border-radius: 50%;
            z-index: 999;
            animation: connPulse 2s ease-in-out infinite;
        }

        @keyframes connPulse {
            0%, 100% { opacity: 1; }
            50%       { opacity: 0.3; }
        }
    </style>
</head>
<body class="theme-dark">

<div id="bgLayer"></div>
<div id="bgOverlay"></div>

<div id="contentLayer">
    <div id="displayLabel"></div>
    <div id="displayText"></div>
    <div id="displayReference"></div>
</div>

<div id="headlineBar">
    <div id="headlineText"></div>
</div>

<div id="clockBar"></div>
<div id="connDot" style="background:#2ecc71;"></div>

<script>
    // ── State tracking ──
    let lastContentMain = '';
    let lastBgUrl       = '';
    let lastBgId        = null;
    let isBlank         = true;

    let currentSize  = parseFloat(localStorage.getItem('dp_size')  || '3.8');
    let currentFont  = localStorage.getItem('dp_font')  || 'Inter';
    let currentTheme = localStorage.getItem('dp_theme') || 'dark';
    let currentAlign = localStorage.getItem('dp_align') || 'center';
    let currentPos   = localStorage.getItem('dp_pos')   || 'center';

    function applySettings() {
        document.body.className = 'theme-' + currentTheme;
        const text  = document.getElementById('displayText');
        const layer = document.getElementById('contentLayer');
        text.style.fontSize   = currentSize + 'vw';
        text.style.fontFamily = currentFont + ', sans-serif';
        text.style.textAlign  = currentAlign;
        layer.style.textAlign = currentAlign;
        layer.style.justifyContent =
            currentPos === 'top'    ? 'flex-start' :
            currentPos === 'bottom' ? 'flex-end'   : 'center';
        layer.style.paddingTop    = currentPos === 'top'    ? '80px' : '60px';
        layer.style.paddingBottom = currentPos === 'bottom' ? '80px' : '60px';
    }

    applySettings();

    // ── Clock ──
    function updateClock() {
        document.getElementById('clockBar').textContent =
            new Date().toLocaleTimeString('en-US', {
                hour: '2-digit', minute: '2-digit', second: '2-digit'
            });
    }
    setInterval(updateClock, 1000);
    updateClock();

    // ── Update Background ──
    function updateBackground(display) {
        const bgLayer = document.getElementById('bgLayer');

        // If media type with a URL reference
        if (display.content_type === 'media' && display.content_reference) {
            if (display.content_reference !== lastBgUrl) {
                lastBgUrl = display.content_reference;
                bgLayer.style.backgroundImage = `url(${lastBgUrl})`;
            }
            return;
        }

        // If there is a media background ID
        if (display.media_background_id) {
            if (display.media_background_id !== lastBgId) {
                lastBgId = display.media_background_id;
                fetch(`/api/media-url/${display.media_background_id}`)
                    .then(r => r.json())
                    .then(data => {
                        if (data.url && data.url !== lastBgUrl) {
                            lastBgUrl = data.url;
                            bgLayer.style.backgroundImage = `url(${lastBgUrl})`;
                        }
                    });
            }
            return;
        }

        // No background — only clear if we never had one
        // DO NOT clear background when going blank
    }

    // ── Update Headline ──
    function updateHeadline(display) {
        const bar  = document.getElementById('headlineBar');
        const text = document.getElementById('headlineText');

        if (display.headline_visible && display.headline) {
            bar.style.display    = 'flex';
            bar.classList.add('visible');
            bar.style.background = display.headline_bg || 'rgba(0,0,0,0.6)';
            text.style.color     = display.headline_color || '#ffffff';

            // Only update text if changed to avoid animation reset
            if (text.textContent !== display.headline) {
                text.textContent = display.headline;
            }
        } else {
            bar.classList.remove('visible');
            bar.style.display = 'none';
        }
    }

    // ── Show Content ──
    function showContent(display) {
        const label     = document.getElementById('displayLabel');
        const text      = document.getElementById('displayText');
        const reference = document.getElementById('displayReference');
        const bgLayer   = document.getElementById('bgLayer');
        const overlay   = document.getElementById('bgOverlay');

        // Always reload display settings
        currentSize  = parseFloat(localStorage.getItem('dp_size')  || '3.8');
        currentFont  = localStorage.getItem('dp_font')  || 'Inter';
        currentTheme = localStorage.getItem('dp_theme') || 'dark';
        currentAlign = localStorage.getItem('dp_align') || 'center';
        currentPos   = localStorage.getItem('dp_pos')   || 'center';
        applySettings();

        // Always update headline regardless of content state
        updateHeadline(display);

        // Always update background regardless of content state
        if (display.content_type !== 'announcement') {
            updateBackground(display);
        }

        // Handle announcement
        if (display.content_type === 'announcement' && display.content_main) {
            bgLayer.style.backgroundImage = '';
            bgLayer.style.background      = display.bg_color || '#1a1a2e';
            overlay.style.background      = 'transparent';
            text.style.color      = display.text_color || '#ffffff';
            label.style.color     = display.text_color || '#ffffff';
            reference.style.color = display.text_color || '#ffffff';
        } else {
            // Reset any announcement colors
            text.style.color      = '';
            label.style.color     = '';
            reference.style.color = '';
            overlay.style.background = '';
        }

        // If blank — hide content but KEEP background
        if (display.content_type === 'blank' || !display.content_main) {
            if (!isBlank) {
                // Fade out content only
                label.style.opacity     = '0';
                text.style.opacity      = '0';
                reference.style.opacity = '0';
                isBlank = true;
                lastContentMain = '';
            }
            return;
        }

        // Content is the same — no need to update
        if (display.content_main === lastContentMain) {
            // Just make sure it's visible
            label.style.opacity     = '1';
            text.style.opacity      = '1';
            reference.style.opacity = '1';
            return;
        }

        // New content — update and show
        lastContentMain = display.content_main;
        isBlank         = false;

        // Fade out
        label.style.opacity     = '0';
        text.style.opacity      = '0';
        reference.style.opacity = '0';

        // Update and fade in
        setTimeout(() => {
            label.textContent     = display.content_label     ?? '';
            text.textContent      = display.content_main      ?? '';
            reference.textContent = display.content_reference ?? '';
            text.style.fontSize   = currentSize + 'vw';
            text.style.fontFamily = currentFont + ', sans-serif';

            label.style.opacity     = '1';
            text.style.opacity      = '1';
            reference.style.opacity = '1';
        }, 300);
    }

    // ── Poll every 1.5 seconds ──
    function poll() {
        fetch('/presentation/state')
            .then(r => r.json())
            .then(display => {
                document.getElementById('connDot').style.background = '#2ecc71';
                showContent(display);
            })
            .catch(() => {
                document.getElementById('connDot').style.background = '#e74c3c';
                // Do NOT clear display on connection error
            });
    }

    poll();
    setInterval(poll, 1500);
</script>
</body>
</html>