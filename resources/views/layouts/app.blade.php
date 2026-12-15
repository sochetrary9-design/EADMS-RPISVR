<!DOCTYPE html>
<html lang="km" class="overflow-x-hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EADMS RPITSSVR — ប្រព័ន្ធគ្រប់គ្រងឯកសាររដ្ឋបាល</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <script>
        (function () {
            var root = document.documentElement;
            var applyTheme = function (nextTheme) {
                var resolved = (nextTheme === 'dark' || nextTheme === 'system' || nextTheme === 'light') ? nextTheme : 'light';
                var isDark = resolved === 'dark' || (resolved === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
                if (isDark) {
                    root.classList.add('dark');
                    root.setAttribute('data-theme', 'dark');
                } else {
                    root.classList.remove('dark');
                    root.setAttribute('data-theme', 'light');
                }
                if (typeof window.applyWorkspaceBg === 'function') {
                    window.applyWorkspaceBg();
                }
            };
            applyTheme(localStorage.getItem('eadms_theme') || 'light');
            window.addEventListener('pageshow', function () {
                applyTheme(localStorage.getItem('eadms_theme') || 'light');
            });

            var savedSize = parseFloat(localStorage.getItem('customTextSize') || '100');
            var scale = Math.min(1.5, Math.max(0.8, (isNaN(savedSize) ? 100 : savedSize) / 100));
            root.style.setProperty('--app-font-scale', scale);
            root.style.setProperty('--ts', scale);
            root.style.fontSize = (16 * scale) + 'px';

            window.applyWorkspaceBg = function (inputCfg) {
                var cfg = inputCfg;
                if (!cfg) {
                    try { cfg = JSON.parse(localStorage.getItem('eadms_workspace_bg') || 'null'); } catch (e) { cfg = null; }
                }
                cfg = cfg && typeof cfg === 'object' ? cfg : {};
                var preset = (cfg.preset === 'mint' || cfg.preset === 'custom') ? cfg.preset : 'sky';
                if (preset === 'custom' && !cfg.dataUrl) {
                    preset = 'sky';
                }
                var overlay = Math.min(95, Math.max(20, parseInt(cfg.overlay ?? 82, 10) || 82));
                var alpha = (overlay / 100).toFixed(2);
                var isDark = root.classList.contains('dark');

                root.setAttribute('data-workspace-bg', preset);
                if (preset === 'custom') {
                    root.setAttribute('data-has-wallpaper', 'true');
                } else {
                    root.removeAttribute('data-has-wallpaper');
                }
                if (preset === 'mint') {
                    root.style.setProperty('--ws-bg-color', isDark ? '#0B1120' : '#ECFDF5');
                    root.style.setProperty('--ws-bg-image', 'none');
                    root.style.setProperty('--ws-bg-size', 'auto');
                    root.style.setProperty('--ws-bg-repeat', 'repeat');
                    root.style.setProperty('--ws-bg-attachment', 'scroll');
                } else if (preset === 'custom') {
                    var darkAlpha = Math.max(0.86, parseFloat(alpha)).toFixed(2);
                    var scrim = isDark ? ('rgba(15, 23, 42, ' + darkAlpha + ')') : ('rgba(255, 255, 255, ' + alpha + ')');
                    var safeUrl = String(cfg.dataUrl).replace(/"/g, '%22');
                    root.style.setProperty('--ws-bg-color', isDark ? '#0F172A' : '#E3F2FD');
                    root.style.setProperty('--ws-bg-image', 'linear-gradient(' + scrim + ', ' + scrim + '), url("' + safeUrl + '")');
                    root.style.setProperty('--ws-bg-size', 'cover');
                    root.style.setProperty('--ws-bg-repeat', 'no-repeat');
                    root.style.setProperty('--ws-bg-attachment', 'fixed');
                } else {
                    root.style.setProperty('--ws-bg-color', isDark ? '#0B1120' : '#E3F2FD');
                    root.style.setProperty('--ws-bg-image', 'none');
                    root.style.setProperty('--ws-bg-size', 'auto');
                    root.style.setProperty('--ws-bg-repeat', 'repeat');
                    root.style.setProperty('--ws-bg-attachment', 'scroll');
                }
            };
            window.applyWorkspaceBg();
            window.addEventListener('theme-changed', function () {
                applyTheme(localStorage.getItem('eadms_theme') || 'light');
            });
            window.addEventListener('storage', function (e) {
                if (e.key === 'eadms_theme') {
                    applyTheme(e.newValue || 'light');
                } else if (e.key === 'eadms_workspace_bg') {
                    window.applyWorkspaceBg();
                }
            });
        })();
        window.updateTextScale = function (val) {
            var scale = Math.min(1.5, Math.max(0.8, (parseFloat(val) || 100) / 100));
            var root = document.documentElement;
            root.style.setProperty('--app-font-scale', scale);
            root.style.setProperty('--ts', scale);
            root.style.fontSize = (16 * scale) + 'px';
        };
    </script>
    <!-- ប្រើ Tailwind CSS តាមរយៈ CDN សម្រាប់ភាពរហ័សក្នុងថ្ងៃនេះ -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Moul&family=Siemreap&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        @view-transition {
            navigation: auto;
        }
        @font-face {
            font-family: 'Khmer OS Muol Light';
            src: url('{{ asset('fonts/KhmerOSmuollight.ttf') }}') format('truetype');
            font-weight: 400;
            font-style: normal;
            font-display: swap;
        }
        @font-face {
            font-family: 'Khmer OS Siemreap';
            src: url('{{ asset('fonts/KhmerOSsiemreap.ttf') }}') format('truetype');
            font-weight: 400;
            font-style: normal;
            font-display: swap;
        }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Khmer OS Siemreap', 'Siemreap', sans-serif;
        }
        h1, h2, h3, h4, h5, h6, .font-khmer-title {
            font-family: 'Khmer OS Muol Light', 'Moul', serif !important;
            font-weight: normal !important;
            font-synthesis-weight: none;
        }
        @keyframes eadmsContentFadeIn {
            from { opacity: 0.92; }
            to { opacity: 1; }
        }
        main {
            animation: eadmsContentFadeIn 150ms ease-out;
            background: transparent !important;
        }
        body.workspace-bg-target {
            background-color: var(--ws-bg-color, #E3F2FD) !important;
            background-image: var(--ws-bg-image, none) !important;
            background-size: var(--ws-bg-size, auto) !important;
            background-repeat: var(--ws-bg-repeat, repeat) !important;
            background-position: center !important;
            background-attachment: var(--ws-bg-attachment, scroll) !important;
        }
        html.dark body.workspace-bg-target {
            background-color: var(--ws-bg-color, #0B1120) !important;
            background-image: var(--ws-bg-image, none) !important;
            color: #f1f5f9;
        }
        html[data-has-wallpaper="true"] main .bg-white:not(.a4-paper):not(.a4-sheet),
        html[data-has-wallpaper="true"] main .stat-card,
        html[data-has-wallpaper="true"] main .eadms-card,
        html[data-has-wallpaper="true"] main .card {
            background-color: rgba(255, 255, 255, 0.82) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-color: rgba(255, 255, 255, 0.6) !important;
            box-shadow: 0 8px 28px -4px rgba(15, 23, 42, 0.10);
        }
        html.dark[data-has-wallpaper="true"] main .bg-white:not(.a4-paper):not(.a4-sheet),
        html.dark[data-has-wallpaper="true"] main .stat-card,
        html.dark[data-has-wallpaper="true"] main .eadms-card,
        html.dark[data-has-wallpaper="true"] main .card {
            background-color: rgba(15, 23, 42, 0.82) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-color: rgba(51, 65, 85, 0.6) !important;
            box-shadow: 0 8px 28px -4px rgba(0, 0, 0, 0.35);
        }
        html[data-has-wallpaper="true"] main input:not([type="checkbox"]):not([type="radio"]):not([type="range"]),
        html[data-has-wallpaper="true"] main select,
        html[data-has-wallpaper="true"] main textarea,
        html[data-has-wallpaper="true"] main .form-input,
        html[data-has-wallpaper="true"] main .eadms-input {
            background-color: rgba(255, 255, 255, 0.90) !important;
        }
        html.dark[data-has-wallpaper="true"] main input:not([type="checkbox"]):not([type="radio"]):not([type="range"]),
        html.dark[data-has-wallpaper="true"] main select,
        html.dark[data-has-wallpaper="true"] main textarea,
        html.dark[data-has-wallpaper="true"] main .form-input,
        html.dark[data-has-wallpaper="true"] main .eadms-input {
            background-color: rgba(30, 41, 59, 0.90) !important;
        }
    </style>
    <style id="global-font-scaling">
        :root { --ts: 1; }
        body, p, span, div, a, input, select, textarea, label, button, table, th, td, h1, h2, h3, h4, h5, h6 {
            font-size: calc(15px * var(--ts)) !important;
        }
    </style>
</head>
<body class="workspace-bg-target bg-[#E3F2FD] min-h-screen overflow-x-hidden">
    <!-- Navbar -->
    <nav class="bg-primary text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-3 sm:px-4 py-3 flex flex-wrap justify-between items-center gap-2">
            <div class="flex flex-wrap items-center gap-2 sm:gap-3 min-w-0">
                <span class="text-lg sm:text-2xl font-bold tracking-wider">🏛️ RPITSSVR - EDMS</span>
                <span class="text-xs bg-[#015e46] px-2 py-1 rounded hidden sm:inline-block">{{ __('Electronic Administrative Document Management System') }}</span>
            </div>
            <div class="shrink-0">
                <span class="text-xs sm:text-sm">{{ __('Hello, Administrative Officer!') }}</span>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-3 sm:px-4 py-4 sm:py-6 bg-[#E3F2FD] overflow-x-hidden">
        <!-- បង្ហាញសារជោគជ័យ ឬបរាជ័យ (Alert Messages) -->
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>