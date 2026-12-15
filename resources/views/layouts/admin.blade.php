<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="adminLayout()" :class="{ 'dark': isDarkMode(), 'sidebar-is-collapsed': sidebarCollapsed && !isMobile() }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ __('Electronic Administrative Document Management System – RPITSSVR') }}">
    <title>EADMS RPITSSVR — ប្រព័ន្ធគ្រប់គ្រងឯកសាររដ្ឋបាល</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">

    {{-- Synchronous pre-paint initialization: font scale, theme & collapsed sidebar before CSS/body --}}
    <script>
        (function () {
            var root = document.documentElement;
            window.applyEadmsTheme = function (nextTheme) {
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
                return isDark;
            };

            var theme = localStorage.getItem('eadms_theme') || 'light';
            window.applyEadmsTheme(theme);

            var savedSize = parseFloat(localStorage.getItem('customTextSize') || '100');
            var scale = Math.min(1.5, Math.max(0.8, (isNaN(savedSize) ? 100 : savedSize) / 100));
            root.style.setProperty('--app-font-scale', scale);
            root.style.setProperty('--ts', scale);
            root.style.fontSize = (16 * scale) + 'px';

            if (window.innerWidth >= 1024 && localStorage.getItem('eadms_sidebar_collapsed') === 'true') {
                root.classList.add('sidebar-is-collapsed');
            }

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
            window.addEventListener('pageshow', function () { window.applyWorkspaceBg(); });
            window.addEventListener('theme-changed', function () { window.applyWorkspaceBg(); });
        })();
        window.updateTextScale = function (val) {
            var scale = Math.min(1.5, Math.max(0.8, (parseFloat(val) || 100) / 100));
            var root = document.documentElement;
            root.style.setProperty('--app-font-scale', scale);
            root.style.setProperty('--ts', scale);
            root.style.fontSize = (16 * scale) + 'px';
        };
    </script>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Moul&family=Siemreap&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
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
    </style>

    <style id="global-font-scaling">
        @view-transition {
            navigation: auto;
        }
        :root {
            --app-font-scale: 1;
            --ts: 1;
        }
        html {
            font-size: calc(16px * var(--app-font-scale, 1));
        }
        @keyframes eadmsContentFadeIn {
            from { opacity: 0.92; }
            to { opacity: 1; }
        }
        html:not(.eadms-ready) .sidebar,
        html:not(.eadms-ready) .main-area {
            transition: none !important;
        }
    </style>

    <style>
        :root {
            --sidebar-width: 312px;
            --sidebar-collapsed-width: 72px;
            --header-height: 4rem;
            --primary: #027658;
            --primary-dark: #014e3a;
            --gold: #C9A227;
            --gold-light: #F0C94A;
            --bg-color: #E3F2FD;
        }

        [x-cloak] { display: none !important; }

        body {
            background-color: var(--bg-color);
            color: #334155;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Khmer OS Siemreap', 'Siemreap', sans-serif;
            overflow-x: hidden;
            font-size: 1rem; /* Base 16px */
        }
        
        .font-khmer-title {
            font-family: 'Khmer OS Muol Light', 'Moul', serif !important;
            font-weight: normal !important;
            font-synthesis-weight: none;
        }

        /* ─── Layout Shell ─── */
        .admin-shell {
            display: flex;
            min-height: 100vh;
            background: #E3F2FD;
        }

        /* ─── Sidebar ─── */
        .sidebar {
            width: var(--sidebar-width);
            min-width: var(--sidebar-width);
            height: 100vh;
            min-height: 100vh;
            background: #027658;
            background: linear-gradient(180deg, #014e3a 0%, #027658 55%, #015e46 100%);
            border-right: 1px solid rgba(255,255,255,0.12);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 40;
            transition: transform 0.3s cubic-bezier(0.4,0,0.2,1), width 0.25s ease, min-width 0.25s ease;
            box-shadow: 4px 0 20px rgba(0,0,0,0.15);
        }
        html.dark .sidebar {
            background: linear-gradient(180deg, #013e2e 0%, #027658 45%, #014e3a 100%);
            border-right: 1px solid rgba(255,255,255,0.1);
            box-shadow: 4px 0 20px rgba(0,0,0,0.3);
        }
        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
            min-width: var(--sidebar-collapsed-width);
        }
        .sidebar.collapsed .sidebar-brand {
            justify-content: center;
            padding: 0.875rem 0.5rem;
            gap: 0;
        }
        .sidebar.mobile-hidden {
            transform: translateX(-100%);
        }

        /* Sidebar brand */
        .sidebar-brand {
            padding: 14px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 60px;
        }
        .brand-logo {
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            background: rgba(201,162,39,0.18);
            border: 1.5px solid rgba(201,162,39,0.35);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
        }
        .brand-text {
            overflow: hidden;
            transition: opacity 0.2s, width 0.3s;
        }
        .sidebar.collapsed .brand-text { opacity: 0; width: 0; }
        .brand-title {
            font-size: 18px;
            font-weight: 800;
            color: #E2E8F0; /* Soft slate-200 to reduce eye strain */
            letter-spacing: 0.08em;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            white-space: nowrap;
        }
        html.dark .brand-title {
            font-size: 16px;
            color: #F0C94A; /* Original gold color */
        }
        .brand-sub {
            font-size: 12px;
            font-weight: 600;
            color: rgba(226, 232, 240, 0.75); /* Soft slate-200/75 */
            letter-spacing: 0.05em;
            white-space: nowrap;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
        html.dark .brand-sub {
            font-size: 11px;
            font-weight: normal;
            color: rgba(226, 232, 240, 0.5);
        }

        /* Sidebar collapse button */
        .sidebar-collapse-btn {
            position: absolute;
            top: 18px;
            right: -14px;
            width: 28px; height: 28px;
            background: #1A3A5C;
            border: 2px solid rgba(255,255,255,0.1);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            color: #94A3B8;
            transition: background 0.15s, color 0.15s;
            z-index: 10;
        }
        .sidebar-collapse-btn:hover { background: #C9A227; color: #F8FAFC; }

        /* Sidebar nav area */
        .sidebar-nav {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 16px 10px 24px;
            scrollbar-width: thin;
            scrollbar-color: rgba(255,255,255,0.25) transparent;
        }
        .sidebar-nav::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar-nav::-webkit-scrollbar-track {
            background: transparent;
        }
        .sidebar-nav::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.25);
            border-radius: 9999px;
        }
        .sidebar-nav::-webkit-scrollbar-thumb:hover {
            background: rgba(255,255,255,0.4);
        }

        .nav-group-label {
            font-weight: 700;
            font-size: 16.5px !important;
            line-height: 1.3 !important;
            color: rgba(255, 255, 255, 0.55);
            margin: 30px 0 15px 0 !important;
            padding: 0 23px;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Khmer OS Siemreap', 'Siemreap', sans-serif;
            transition: opacity 0.2s;
            white-space: nowrap;
        }
        .sidebar.collapsed .nav-group-label { opacity: 0; }
        html.dark .nav-group-label { color: rgba(255, 255, 255, 0.55); }

        /* Enterprise Sidebar Links */
        .sidebar-link {
            position: relative;
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 16px 18px !important;
            margin-bottom: 8px;
            border-radius: 10px;
            font-size: 21px !important;
            font-weight: 500;
            line-height: 1.45 !important;
            color: #ffffff;
            text-decoration: none;
            white-space: normal;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .sidebar-link span {
            font-size: 21px !important;
            font-weight: 500;
            line-height: 1.45 !important;
            color: inherit;
            white-space: normal;
            word-break: normal;
            overflow-wrap: break-word;
            overflow: visible;
            text-overflow: clip;
        }
        .sidebar-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: #ffffff;
        }
        .sidebar-link.active {
            background-color: rgba(255, 255, 255, 0.16);
            color: #ffffff;
            font-weight: 600;
            border-radius: 10px;
        }
        .sidebar-link.active span {
            font-weight: 600;
        }
        .sidebar-link svg, .sidebar-link i, .sidebar-link .lucide {
            flex-shrink: 0;
            width: 28px !important;
            height: 28px !important;
            min-width: 28px !important;
            font-size: 27px !important;
            stroke-width: 2;
        }

        /* Sidebar link override for collapsed */
        .sidebar.collapsed .sidebar-link {
            justify-content: center;
            padding: 16px !important;
        }
        .sidebar.collapsed .sidebar-link span {
            display: none;
        }

        /* ─── Main area ─── */
        .main-area {
            flex: 1;
            min-width: 0;
            max-width: 100%;
            overflow-x: hidden;
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.25s cubic-bezier(0.4,0,0.2,1);
        }
        .main-area.sidebar-collapsed { margin-left: var(--sidebar-collapsed-width); }

        @media (min-width: 1024px) {
            html.sidebar-is-collapsed .sidebar {
                width: var(--sidebar-collapsed-width);
                min-width: var(--sidebar-collapsed-width);
            }
            html.sidebar-is-collapsed .sidebar .sidebar-brand {
                justify-content: center;
                padding: 0.875rem 0.5rem;
                gap: 0;
            }
            html.sidebar-is-collapsed .sidebar .brand-text { opacity: 0; width: 0; }
            html.sidebar-is-collapsed .sidebar .nav-group-label { opacity: 0; }
            html.sidebar-is-collapsed .sidebar .sidebar-link {
                justify-content: center;
                padding: 16px !important;
            }
            html.sidebar-is-collapsed .sidebar .sidebar-link span {
                display: none;
            }
            html.sidebar-is-collapsed .main-area {
                margin-left: var(--sidebar-collapsed-width);
            }
        }

        .sidebar { view-transition-name: eadms-sidebar; }
        .top-header { view-transition-name: eadms-top-header; }
        .content-area { animation: eadmsContentFadeIn 150ms ease-out; }

        /* ─── Top Header ─── */
        .top-header {
            position: sticky;
            top: 0;
            z-index: 30;
            min-height: 64px;
            background: #FFFFFF;
            backdrop-filter: blur(12px);
            border-bottom: 1px solid #E2E8F0;
            display: flex;
            align-items: center;
            padding: 12px 24px;
            gap: 12px;
            max-width: 100%;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        }
        html.dark .top-header {
            background: #1E293B;
            border-bottom-color: #334155;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.25);
        }

        .header-title {
            flex: 1;
            min-width: 0;
            overflow: hidden;
            font-size: 18px;
            font-weight: 600;
            color: #0F172A;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Khmer OS Siemreap', 'Siemreap', sans-serif;
        }
        html.dark .header-title {
            color: #F8FAFC;
        }
        .header-title .breadcrumb {
            font-size: 13px;
            font-weight: 500;
            color: #475569;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Khmer OS Siemreap', 'Siemreap', sans-serif;
            display: block;
            margin-top: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        html.dark .header-title .breadcrumb {
            color: #94A3B8;
        }

        /* Page Header Title & Subtitle – Teal/Cyan Accent & Readability */
        .page-header-title,
        .page-header h1,
        h1.page-header-title {
            color: #0d9488 !important; /* text-teal-600 */
        }
        html.dark .page-header-title,
        html.dark .page-header h1,
        html.dark h1.page-header-title {
            color: #2dd4bf !important; /* text-teal-400 */
        }
        .page-header-subtitle {
            color: #475569 !important; /* text-slate-600 */
        }
        .page-header-subtitle span,
        .page-header-subtitle strong {
            color: #334155 !important; /* text-slate-700 */
            font-weight: 600;
        }
        html.dark .page-header-subtitle {
            color: #94a3b8 !important;
        }
        html.dark .page-header-subtitle span,
        html.dark .page-header-subtitle strong {
            color: #e2e8f0 !important;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: nowrap;
            flex-shrink: 0;
        }
        .topbar-divider {
            width: 1px;
            height: 24px;
            background: #e2e8f0;
            flex-shrink: 0;
        }
        html.dark .topbar-divider {
            background: #334155;
        }

        /* Icon button */
        .icon-btn {
            width: 2.25rem; height: 2.25rem;
            border-radius: 0.5rem;
            display: flex; align-items: center; justify-content: center;
            border: none;
            background: transparent;
            color: #475569;
            cursor: pointer;
            position: relative;
            transition: background 0.15s, color 0.15s;
        }
        .icon-btn:hover { background: #F1F5F9; color: #0D2137; }
        html.dark .icon-btn { color: #CBD5E1; }
        html.dark .icon-btn:hover { background: #334155; color: #FFFFFF; }
        .mobile-menu-btn {
            display: none !important;
            min-width: 40px;
            min-height: 40px;
            flex-shrink: 0;
        }

        /* Notification badge */
        .notif-badge {
            position: absolute;
            top: 0.25rem; right: 0.25rem;
            width: 0.875rem; height: 0.875rem;
            background: #EF4444;
            border-radius: 50%;
            font-size: 0.5625rem;
            font-weight: 700;
            color: #fff;
            display: flex; align-items: center; justify-content: center;
            border: 1.5px solid #fff;
        }

        /* Language switcher button */
        .profile-btn,
        .lang-switcher-btn {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.375rem 0.75rem;
            border-radius: 0.625rem;
            border: 1.5px solid #e2e8f0;
            background: #ffffff;
            color: #0f172a;
            cursor: pointer;
            transition: background 0.15s, border-color 0.15s, box-shadow 0.15s;
        }
        .profile-btn:hover,
        .lang-switcher-btn:hover {
            border-color: #c9a227;
            box-shadow: 0 2px 8px rgba(201,162,39,0.15);
        }
        .lang-switcher-code {
            font-weight: 700;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: 0.875rem;
            color: #0f172a;
        }
        html.dark .profile-btn,
        html.dark .lang-switcher-btn {
            background: #1e293b;
            border-color: #334155;
            color: #f8fafc;
        }
        html.dark .profile-btn:hover,
        html.dark .lang-switcher-btn:hover {
            background: #334155;
            border-color: #475569;
        }
        html.dark .lang-switcher-code {
            color: #f8fafc;
        }

        /* Enterprise User Profile Trigger */
        .user-profile-trigger {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 10px;
            border-radius: 12px;
            border: none;
            background: transparent;
            cursor: pointer;
            transition: background 0.15s ease;
        }
        .user-profile-trigger:hover {
            background: #f1f5f9;
        }
        html.dark .user-profile-trigger:hover {
            background: #334155;
        }
        .user-profile-avatar-wrap {
            position: relative;
            width: 40px;
            height: 40px;
            min-width: 40px;
            min-height: 40px;
            flex-shrink: 0;
        }
        .user-profile-avatar {
            width: 40px;
            height: 40px;
            min-width: 40px;
            min-height: 40px;
            border-radius: 50%;
            object-fit: cover;
            object-position: top center;
            border: 2px solid #e2e8f0;
            display: block;
        }
        html.dark .user-profile-avatar {
            border-color: #475569;
        }
        .user-profile-avatar-initials {
            background: #027658;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
            overflow: hidden;
            font-size: 12px;
            font-weight: 600;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Khmer OS Siemreap', 'Siemreap', sans-serif;
        }
        .user-profile-status-dot {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #22c55e;
            border: 2px solid #ffffff;
            box-sizing: content-box;
            z-index: 2;
        }
        html.dark .user-profile-status-dot {
            border-color: #1e293b;
        }
        .user-profile-meta {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 2px;
            min-width: 0;
        }
        .user-profile-name {
            font-size: 14px !important;
            font-weight: 600;
            color: #0f172a;
            line-height: 1.25 !important;
            white-space: nowrap;
            max-width: 180px;
            overflow: hidden;
            text-overflow: ellipsis;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Khmer OS Siemreap', 'Siemreap', sans-serif;
        }
        html.dark .user-profile-name {
            color: #f8fafc;
        }
        .user-profile-role {
            font-size: 12px !important;
            font-weight: 500;
            color: #0f766e;
            line-height: 1.2 !important;
            white-space: nowrap;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
        html.dark .user-profile-role {
            color: #2dd4bf;
        }
        .user-profile-chevron {
            width: 14px !important;
            height: 14px !important;
            color: #64748b;
            margin-left: 4px;
            flex-shrink: 0;
            transition: transform 0.2s ease;
        }
        html.dark .user-profile-chevron {
            color: #94a3b8;
        }

        /* Dropdown menu */
        .dropdown-menu {
            position: absolute;
            top: calc(100% + 0.5rem);
            right: 0;
            width: 15rem;
            background: #fff;
            border-radius: 0.75rem;
            border: 1px solid #E2E8F0;
            box-shadow: 0 8px 30px rgba(0,0,0,0.12), 0 2px 8px rgba(0,0,0,0.06);
            overflow: hidden;
            z-index: 50;
        }
        html.dark .dropdown-menu {
            background: #1E293B;
            border-color: #334155;
            box-shadow: 0 8px 30px rgba(0,0,0,0.4);
        }
        .dropdown-header {
            padding: 1rem;
            border-bottom: 1px solid #F1F5F9;
        }
        html.dark .dropdown-header {
            border-bottom-color: #334155;
        }
        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            padding: 0.625rem 1rem;
            font-size: 0.8125rem;
            color: #334155;
            text-decoration: none;
            transition: background 0.12s, color 0.12s;
            cursor: pointer;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
        }
        .dropdown-item:hover { background: #F8FAFC; color: #0D2137; }
        html.dark .dropdown-item {
            color: #CBD5E1;
        }
        html.dark .dropdown-item:hover { background: #334155; color: #FFFFFF; }
        .dropdown-item.danger { color: #DC2626; }
        .dropdown-item.danger:hover { background: #FEF2F2; }
        html.dark .dropdown-item.danger:hover { background: rgba(220,38,38,0.15); }
        .dropdown-divider { height: 1px; background: #F1F5F9; margin: 0.25rem 0; }
        html.dark .dropdown-divider { background: #334155; }

        /* Profile Dropdown Panel */
        .profile-dropdown-menu {
            position: absolute;
            top: calc(100% + 0.5rem);
            right: 0;
            width: 280px;
            min-width: 280px;
            max-width: calc(100vw - 2rem);
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 12px 28px -4px rgba(15, 23, 42, 0.12);
            overflow: hidden;
            z-index: 50;
        }
        html.dark .profile-dropdown-menu {
            background: #1e293b;
            border-color: #334155;
            box-shadow: 0 12px 28px -4px rgba(0, 0, 0, 0.45);
        }
        .profile-dropdown-header {
            background: #f8fafc;
            padding: 16px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        html.dark .profile-dropdown-header {
            background: rgba(15, 23, 42, 0.55);
            border-bottom-color: #334155;
        }
        .profile-dropdown-avatar {
            width: 44px;
            height: 44px;
            min-width: 44px;
            min-height: 44px;
            border-radius: 50%;
            flex-shrink: 0;
            object-fit: cover;
            object-position: top center;
            border: 2px solid #ffffff;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            display: block;
        }
        html.dark .profile-dropdown-avatar {
            border-color: #334155;
        }
        .profile-dropdown-user-meta {
            min-width: 0;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 3px;
        }
        .profile-dropdown-name-row {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
        }
        .profile-dropdown-name {
            font-size: 14.5px !important;
            line-height: 1.3 !important;
            font-weight: 600;
            color: #0f172a;
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            min-width: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Khmer OS Siemreap', 'Siemreap', sans-serif;
        }
        html.dark .profile-dropdown-name {
            color: #f8fafc;
        }
        .profile-dropdown-role-badge {
            font-size: 11px !important;
            line-height: 1.2 !important;
            padding: 2px 8px;
            border-radius: 999px;
            background: #ccfbf1;
            color: #0f766e;
            font-weight: 600;
            white-space: nowrap;
            flex-shrink: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
        html.dark .profile-dropdown-role-badge {
            background: rgba(20, 184, 166, 0.18);
            color: #2dd4bf;
        }
        .profile-dropdown-email {
            font-size: 12.5px !important;
            line-height: 1.3 !important;
            color: #64748b;
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
        html.dark .profile-dropdown-email {
            color: #94a3b8;
        }
        .profile-dropdown-body {
            padding: 8px;
        }
        .profile-dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 14px !important;
            line-height: 1.35 !important;
            font-weight: 500;
            color: #334155;
            text-decoration: none;
            width: 100%;
            border: none;
            background: transparent;
            cursor: pointer;
            text-align: left;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .profile-dropdown-item:hover {
            background: #f1f5f9;
            color: #0f172a;
        }
        html.dark .profile-dropdown-item {
            color: #cbd5e1;
        }
        html.dark .profile-dropdown-item:hover {
            background: #334155;
            color: #ffffff;
        }
        .profile-dropdown-item svg,
        .profile-dropdown-item i,
        .profile-dropdown-item .lucide {
            width: 18px !important;
            height: 18px !important;
            min-width: 18px !important;
            flex-shrink: 0;
        }
        .profile-dropdown-divider {
            border-top: 1px solid #f1f5f9;
            margin: 6px 0;
            height: 0;
        }
        html.dark .profile-dropdown-divider {
            border-top-color: #334155;
        }
        .profile-dropdown-item.danger {
            color: #dc2626;
        }
        .profile-dropdown-item.danger:hover {
            background: #fef2f2;
            color: #dc2626;
        }
        html.dark .profile-dropdown-item.danger {
            color: #f87171;
        }
        html.dark .profile-dropdown-item.danger:hover {
            background: rgba(220, 38, 38, 0.15);
            color: #fca5a5;
        }

        /* Overlay for mobile */
        .sidebar-overlay {
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 35;
            backdrop-filter: blur(2px);
        }

        /* ─── Content Area ─── */
        .content-area {
            flex: 1;
            min-width: 0;
            max-width: 100%;
            overflow-x: hidden;
            padding: 32px 28px 28px;
            background: #E3F2FD;
        }
        html:not(.dark) .admin-shell,
        html:not(.dark) .content-area {
            background-color: var(--ws-bg-color, #E3F2FD) !important;
            background-image: var(--ws-bg-image, none) !important;
            background-size: var(--ws-bg-size, auto) !important;
            background-repeat: var(--ws-bg-repeat, repeat) !important;
            background-position: center !important;
            background-attachment: var(--ws-bg-attachment, scroll) !important;
        }
        html.dark .admin-shell,
        html.dark .main-area,
        html.dark .content-area {
            background-color: var(--ws-bg-color, #0B1120) !important;
            background-image: var(--ws-bg-image, none) !important;
            background-size: var(--ws-bg-size, auto) !important;
            background-repeat: var(--ws-bg-repeat, repeat) !important;
            background-position: center !important;
            background-attachment: var(--ws-bg-attachment, scroll) !important;
            color: #f1f5f9;
        }
        html[data-has-wallpaper="true"] .content-area .bg-white:not(.a4-paper):not(.a4-sheet),
        html[data-has-wallpaper="true"] .content-area .stat-card,
        html[data-has-wallpaper="true"] .content-area .eadms-card,
        html[data-has-wallpaper="true"] .content-area .card,
        html[data-has-wallpaper="true"] .content-area .settings-nav-card,
        html[data-has-wallpaper="true"] .content-area .settings-content {
            background-color: rgba(255, 255, 255, 0.82) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-color: rgba(255, 255, 255, 0.6) !important;
            box-shadow: 0 8px 28px -4px rgba(15, 23, 42, 0.10);
        }
        html.dark[data-has-wallpaper="true"] .content-area .bg-white:not(.a4-paper):not(.a4-sheet),
        html.dark[data-has-wallpaper="true"] .content-area .stat-card,
        html.dark[data-has-wallpaper="true"] .content-area .eadms-card,
        html.dark[data-has-wallpaper="true"] .content-area .card,
        html.dark[data-has-wallpaper="true"] .content-area .settings-nav-card,
        html.dark[data-has-wallpaper="true"] .content-area .settings-content {
            background-color: rgba(15, 23, 42, 0.82) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-color: rgba(51, 65, 85, 0.6) !important;
            box-shadow: 0 8px 28px -4px rgba(0, 0, 0, 0.35);
        }
        html[data-has-wallpaper="true"] .content-area input:not([type="checkbox"]):not([type="radio"]):not([type="range"]),
        html[data-has-wallpaper="true"] .content-area select,
        html[data-has-wallpaper="true"] .content-area textarea,
        html[data-has-wallpaper="true"] .content-area .form-input,
        html[data-has-wallpaper="true"] .content-area .eadms-input {
            background-color: rgba(255, 255, 255, 0.90) !important;
        }
        html.dark[data-has-wallpaper="true"] .content-area input:not([type="checkbox"]):not([type="radio"]):not([type="range"]),
        html.dark[data-has-wallpaper="true"] .content-area select,
        html.dark[data-has-wallpaper="true"] .content-area textarea,
        html.dark[data-has-wallpaper="true"] .content-area .form-input,
        html.dark[data-has-wallpaper="true"] .content-area .eadms-input {
            background-color: rgba(30, 41, 59, 0.90) !important;
        }
        html.dark .content-area .form-label {
            color: #e2e8f0 !important;
        }

        /* ─── Footer ─── */
        .app-footer {
            padding: 16px 28px;
            border-top: 1px solid #E2E8F0;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }
        .app-footer-text {
            font-size: 12px;
            color: #64748B;
            margin: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Khmer OS Siemreap', 'Siemreap', sans-serif;
        }
        .app-footer-brand {
            color: #0D2137;
            font-weight: 700;
        }
        .app-footer-version {
            font-size: 12px;
            color: #94A3B8;
            margin: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
        html.dark .app-footer {
            background: #1E293B !important;
            border-top-color: #334155 !important;
        }
        html.dark .app-footer-text {
            color: #94A3B8;
        }
        html.dark .app-footer-brand {
            color: #f1f5f9;
        }
        html.dark .app-footer-version {
            color: #64748B;
        }

        /* ─── Responsive ─── */
        @media (max-width: 1023px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.mobile-open { transform: translateX(0); width: min(312px, 84vw) !important; min-width: 0 !important; }
            .sidebar.mobile-open .brand-text { opacity: 1; width: auto; }
            .sidebar.mobile-open .nav-group-label { opacity: 1; }
            .sidebar.mobile-open .sidebar-link { justify-content: flex-start; padding: 14px 16px !important; font-size: 18px !important; }
            .sidebar.mobile-open .sidebar-link span { display: inline; font-size: 18px !important; }
            .main-area { margin-left: 0 !important; }
            .sidebar-collapse-btn { display: none; }
            .mobile-menu-btn { display: inline-flex !important; }
            .top-header { padding: 10px 16px; gap: 10px; }
            .content-area { padding: 1.5rem 1rem 1.25rem; }
            .app-footer { padding: 14px 16px; }
        }

        @media (max-width: 640px) {
            .user-profile-meta { display: none; }
            .user-profile-chevron { display: none; }
            .topbar-divider { display: none; }
            .top-header { padding: 8px 12px; gap: 8px; min-height: 56px; }
            .header-title { font-size: 15px; }
            .header-title .breadcrumb { font-size: 11px; }
            .header-actions { gap: 6px; }
            .lang-switcher-btn { padding: 0.35rem 0.5rem; gap: 0.35rem; min-height: 36px; }
            .lang-switcher-code { font-size: 0.75rem; }
            .user-profile-trigger { padding: 4px; gap: 0; }
            .content-area { padding: 1.25rem 0.75rem 1rem; }
        }

        @media (max-width: 375px) {
            .top-header { padding: 8px 8px; gap: 6px; }
            .header-actions { gap: 4px; }
            .user-profile-avatar-wrap,
            .user-profile-avatar { width: 34px; height: 34px; min-width: 34px; min-height: 34px; }
            .lang-switcher-btn { padding: 0.3rem 0.45rem; }
            #notif-btn { padding: 0.375rem; }
            .content-area { padding: 1rem 0.625rem 1rem; }
        }
    </style>
</head>

<body class="admin-shell bg-[#E3F2FD]" style="font-family:'Inter',-apple-system,BlinkMacSystemFont,'Segoe UI','Khmer OS Siemreap','Siemreap',sans-serif;">

    {{-- ═══════════════════════════════════════════════
         SIDEBAR
    ═══════════════════════════════════════════════ --}}
    <aside class="sidebar bg-primary"
        :class="{
            'collapsed': sidebarCollapsed && !isMobile(),
            'mobile-open': mobileSidebarOpen
        }">

        {{-- Brand --}}
        <div class="sidebar-brand" style="position:relative;">
            <div class="brand-logo" style="background:transparent; border:none; overflow:visible;">
                <img src="{{ asset('images/logo.png') }}"
                     alt="RPITSSVR Logo"
                     style="height: 40px; width: auto; object-fit:contain; display:block; filter:drop-shadow(0 2px 6px rgba(0,0,0,0.5));">
            </div>
            <div class="brand-text">
                <div class="brand-title">RPITSSVR</div>
                <div class="brand-sub">EADMS &bull; v1.0</div>
            </div>
            {{-- Desktop collapse toggle --}}
            <button type="button" class="sidebar-collapse-btn" @click="collapsed = !collapsed" title="បង្រួម / ពង្រីកម៉ឺនុយ" aria-label="បង្រួម / ពង្រីកម៉ឺនុយ">
                <div x-show="!sidebarCollapsed"><i data-lucide="chevrons-left" class="w-4 h-4"></i></div>
                <div x-show="sidebarCollapsed" x-cloak><i data-lucide="chevrons-right" class="w-4 h-4"></i></div>
            </button>
        </div>

        {{-- Navigation --}}
        <nav class="sidebar-nav">

            {{-- ── Overview: all authenticated roles ─────────────────── --}}
            <a href="{{ route('dashboard') }}"
               class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
               title="{{ __('Dashboard') }}">
                <i data-lucide="layout-dashboard"></i>
                <span>{{ __('Dashboard') }}</span>
            </a>

            {{-- ── Documents: all authenticated roles can view ─────────── --}}
            <div class="nav-group-label">{{ __('Documents') }}</div>
            <a href="{{ route('documents.index') }}"
               class="sidebar-link {{ request()->routeIs('documents.index') && request('security_level') !== 'confidential' ? 'active' : '' }}"
               title="{{ __('All Documents') }}">
                <i data-lucide="files"></i>
                <span>{{ __('All Documents') }}</span>
            </a>
            <a href="{{ route('documents.my-department') }}"
               class="sidebar-link {{ request()->routeIs('documents.my-department') ? 'active' : '' }}"
               title="{{ __('My Department') }}">
                <i data-lucide="building-2"></i>
                <span>{{ __('My Department') }}</span>
            </a>
            {{-- Confidential docs: hide from staff role --}}
            @if(auth()->user()->hasRole(['admin', 'director', 'deputy_director', 'head_dept', 'admin_staff']))
            <a href="{{ route('documents.confidential') }}"
               class="sidebar-link {{ request()->routeIs('documents.confidential') || (request()->routeIs('documents.index') && request('security_level') === 'confidential') ? 'active' : '' }}"
               title="{{ __('Confidential Documents') }}">
                <i data-lucide="shield-alert"></i>
                <span>{{ __('Confidential Documents') }}</span>
            </a>
            @endif

            {{-- ── Management section ──────────────────────────────────── --}}
            <div class="nav-group-label">{{ __('Management') }}</div>

            {{-- Upload / Register document: all roles EXCEPT director --}}
            @if(auth()->user()->hasRole(['admin', 'head_dept', 'admin_staff', 'staff']))
            <a href="{{ route('documents.create') }}"
               class="sidebar-link {{ request()->routeIs('documents.create') ? 'active' : '' }}"
               title="{{ __('Register Document') }}">
                <i data-lucide="file-up"></i>
                <span>{{ __('Register Document') }}</span>
            </a>
            @endif

            {{-- Categories: admin only --}}
            @if(auth()->user()->hasRole('admin'))
            <a href="{{ route('categories.index') }}"
               class="sidebar-link {{ request()->routeIs('categories.*') ? 'active' : '' }}"
               title="{{ __('Document Categories') }}">
                <i data-lucide="tags"></i>
                <span>{{ __('Document Categories') }}</span>
            </a>
            
            <a href="{{ route('document-templates.index') }}"
               class="sidebar-link {{ request()->routeIs('document-templates.*') ? 'active' : '' }}"
               title="{{ __('Document Templates') }}">
                <i data-lucide="file-text"></i>
                <span>{{ __('Document Templates') }}</span>
            </a>
            @endif

            {{-- Departments: admin only --}}
            @if(auth()->user()->hasRole('admin'))
            <a href="{{ route('departments.index') }}"
               class="sidebar-link {{ request()->routeIs('departments.*') ? 'active' : '' }}"
               title="{{ __('Departments/Offices') }}">
                <i data-lucide="layers"></i>
                <span>{{ __('Departments/Offices') }}</span>
            </a>
            @endif

            {{-- User Management: admin only --}}
            @if(auth()->user()->hasRole('admin'))
            <a href="{{ route('users.index') }}"
               class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
               title="{{ __('User Management') }}">
                <i data-lucide="users"></i>
                <span>{{ __('User Management') }}</span>
            </a>
            @endif

            {{-- Staff Profiles: all authenticated roles --}}
            <a href="{{ route('profiles.index') }}"
               class="sidebar-link {{ request()->routeIs('profiles.*') ? 'active' : '' }}"
               title="{{ __('Staff Profiles') }}">
                <i data-lucide="contact"></i>
                <span>{{ __('Staff Profiles') }}</span>
            </a>

            {{-- ── System section ──────────────────────────────────────── --}}
            @if(auth()->user()->hasRole(['admin', 'director', 'deputy_director', 'head_dept', 'admin_staff']))
            <div class="nav-group-label">{{ __('System') }}</div>
            @endif

            {{-- Audit Logs: admin + director + deputy_director only --}}
            @if(auth()->user()->hasRole(['admin', 'director', 'deputy_director']))
            <a href="{{ route('audit.index') }}"
               class="sidebar-link {{ request()->routeIs('audit.*') ? 'active' : '' }}"
               title="{{ __('Audit Logs') }}">
                <i data-lucide="clipboard-list"></i>
                <span>{{ __('Audit Logs') }}</span>
            </a>
            @endif

            {{-- Reports: admin, director, deputy_director, head_dept, admin_staff only --}}
            @if(auth()->user()->hasRole(['admin', 'director', 'deputy_director', 'head_dept', 'admin_staff']))
            <a href="{{ route('reports.index') }}"
               class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"
               title="{{ __('Reports') }}">
                <i data-lucide="bar-chart-3"></i>
                <span>{{ __('Reports') }}</span>
            </a>
            @endif

        </nav>
    </aside>

    {{-- Mobile sidebar overlay --}}
    <div class="sidebar-overlay"
         x-show="mobileSidebarOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="mobileSidebarOpen = false"
         style="display:none;">
    </div>

    {{-- ═══════════════════════════════════════════════
         MAIN AREA
    ═══════════════════════════════════════════════ --}}
    <div class="main-area bg-[#E3F2FD]" :class="{ 'sidebar-collapsed': sidebarCollapsed && !mobileViewport }">

        {{-- ─── TOP HEADER ─── --}}
        <header class="top-header">

            {{-- Mobile / Tablet hamburger (< 1024px) --}}
            <button id="mobile-menu-btn"
                    type="button"
                    class="icon-btn mobile-menu-btn lg:hidden"
                    @click="mobileSidebarOpen = !mobileSidebarOpen"
                    aria-label="{{ __('Toggle Navigation') }}"
                    title="{{ __('Menu') }}">
                <i data-lucide="menu" class="w-5 h-5"></i>
            </button>

            {{-- Page title & breadcrumb (with logo badge on desktop) --}}
            <div class="header-title flex items-center gap-2.5 min-w-0">
                <div class="flex items-center gap-2 flex-1 min-w-0">
                    {{-- Small logo visible on desktop alongside title --}}
                    <img src="{{ asset('images/logo.png') }}"
                         alt="RPITSSVR"
                         class="hidden lg:block shrink-0"
                         style="height: 40px; width: auto; object-fit:contain; filter:drop-shadow(0 1px 3px rgba(0,0,0,0.15));">
                    <div class="min-w-0 flex-1">
                        <div class="truncate">@yield('page-title', __('Dashboard'))</div>
                        <span class="breadcrumb">@yield('breadcrumb', 'EADMS / Dashboard')</span>
                    </div>
                </div>
            </div>

            {{-- Right-side actions --}}
            <div class="header-actions">

                {{-- Language Switcher --}}
                <div style="position:relative;" x-data="{ open: false }">
                    <button class="lang-switcher-btn" @click="open = !open" type="button" title="{{ __('Change Language') }}">
                        @if(app()->getLocale() === 'en')
                            <svg width="20" height="14" viewBox="0 0 60 30" xmlns="http://www.w3.org/2000/svg" style="border-radius:2px; flex-shrink:0; display:block; box-shadow:0 0 0 1px rgba(15,23,42,0.12);" aria-hidden="true">
                                <rect width="60" height="30" fill="#012169"/>
                                <path d="M0,0 L60,30 M60,0 L0,30" stroke="#FFFFFF" stroke-width="6"/>
                                <path d="M0,0 L60,30 M60,0 L0,30" stroke="#C8102E" stroke-width="3"/>
                                <path d="M30,0 V30 M0,15 H60" stroke="#FFFFFF" stroke-width="10"/>
                                <path d="M30,0 V30 M0,15 H60" stroke="#C8102E" stroke-width="6"/>
                            </svg>
                            <span class="lang-switcher-code">EN</span>
                        @else
                            <svg width="20" height="14" viewBox="0 0 32 20" xmlns="http://www.w3.org/2000/svg" style="border-radius:2px; flex-shrink:0; display:block; box-shadow:0 0 0 1px rgba(15,23,42,0.12);" aria-hidden="true">
                                <rect width="32" height="20" fill="#032EA1"/>
                                <rect y="5" width="32" height="10" fill="#E00025"/>
                                <g fill="#FFFFFF">
                                    <rect x="11" y="12.5" width="10" height="1.5"/>
                                    <rect x="12" y="10.5" width="8" height="2"/>
                                    <polygon points="12.5,10.5 13.5,8 14.5,10.5"/>
                                    <polygon points="15,10.5 16,6.5 17,10.5"/>
                                    <polygon points="17.5,10.5 18.5,8 19.5,10.5"/>
                                </g>
                            </svg>
                            <span class="lang-switcher-code">KH</span>
                        @endif
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-600 dark:text-slate-200 transition-transform duration-200" :style="open ? 'transform:rotate(180deg)' : ''"></i>
                    </button>

                    <div class="dropdown-menu" x-show="open" @click.away="open = false"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         style="display:none; width: 11rem; right:0;">
                        <div style="padding:0.375rem 0;">
                            <a href="{{ route('lang.switch', 'km') }}" class="dropdown-item {{ app()->getLocale() === 'km' ? 'bg-slate-100 dark:bg-slate-700/70 text-teal-600 dark:text-teal-400 font-bold' : '' }}">
                                <svg width="20" height="14" viewBox="0 0 32 20" xmlns="http://www.w3.org/2000/svg" style="border-radius:2px; flex-shrink:0; display:block; box-shadow:0 0 0 1px rgba(15,23,42,0.12);" aria-hidden="true">
                                    <rect width="32" height="20" fill="#032EA1"/>
                                    <rect y="5" width="32" height="10" fill="#E00025"/>
                                    <g fill="#FFFFFF">
                                        <rect x="11" y="12.5" width="10" height="1.5"/>
                                        <rect x="12" y="10.5" width="8" height="2"/>
                                        <polygon points="12.5,10.5 13.5,8 14.5,10.5"/>
                                        <polygon points="15,10.5 16,6.5 17,10.5"/>
                                        <polygon points="17.5,10.5 18.5,8 19.5,10.5"/>
                                    </g>
                                </svg>
                                <span>Khmer</span>
                            </a>
                            <a href="{{ route('lang.switch', 'en') }}" class="dropdown-item {{ app()->getLocale() === 'en' ? 'bg-slate-100 dark:bg-slate-700/70 text-teal-600 dark:text-teal-400 font-bold' : '' }}">
                                <svg width="20" height="14" viewBox="0 0 60 30" xmlns="http://www.w3.org/2000/svg" style="border-radius:2px; flex-shrink:0; display:block; box-shadow:0 0 0 1px rgba(15,23,42,0.12);" aria-hidden="true">
                                    <rect width="60" height="30" fill="#012169"/>
                                    <path d="M0,0 L60,30 M60,0 L0,30" stroke="#FFFFFF" stroke-width="6"/>
                                    <path d="M0,0 L60,30 M60,0 L0,30" stroke="#C8102E" stroke-width="3"/>
                                    <path d="M30,0 V30 M0,15 H60" stroke="#FFFFFF" stroke-width="10"/>
                                    <path d="M30,0 V30 M0,15 H60" stroke="#C8102E" stroke-width="6"/>
                                </svg>
                                <span>English</span>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Notifications --}}
                @php
                    $notifUser = Auth::user();
                    $unreadCount = $notifUser ? $notifUser->unreadNotifications()->count() : 0;
                    $latestNotifications = $notifUser ? $notifUser->notifications()->latest()->take(10)->get() : collect();
                @endphp
                <div style="position:relative;" class="shrink-0"
                     x-data="{
                         open: false,
                         unreadCount: {{ $unreadCount }},
                         markingAll: false,
                         async markAllRead() {
                             if (this.markingAll || this.unreadCount === 0) return;
                             this.markingAll = true;
                             try {
                                 const res = await fetch('{{ route('notifications.markAllRead') }}', {
                                     method: 'POST',
                                     headers: {
                                         'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                                         'Accept': 'application/json',
                                         'X-Requested-With': 'XMLHttpRequest'
                                     }
                                 });
                                 if (res.ok) {
                                     this.unreadCount = 0;
                                 }
                             } catch (e) {
                                 console.error(e);
                             } finally {
                                 this.markingAll = false;
                             }
                         }
                     }">
                    <!-- Notification Bell -->
                    <button id="notif-btn" @click="open = !open" title="{{ __('Notifications') }}" type="button" class="relative p-2 text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-slate-100 transition-colors focus:outline-none shrink-0 flex items-center justify-center">
                        <!-- Clean SVG Bell -->
                        <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        <!-- Notification Badge (Red Dot) -->
                        <span x-show="unreadCount > 0"
                              @if($unreadCount === 0) style="display:none;" @endif
                              class="absolute top-1.5 right-1.5 block w-2.5 h-2.5 rounded-full bg-red-500 ring-2 ring-white dark:ring-slate-800"></span>
                    </button>

                    {{-- Notification dropdown --}}
                    <div class="dropdown-menu" x-show="open" @click.away="open = false"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         style="display:none; width:340px; max-width:calc(100vw - 2rem);">
                        <div class="dropdown-header" style="padding:0.875rem 1rem;">
                            <div style="display:flex; justify-content:space-between; align-items:center; gap:0.75rem;">
                                <span style="font-weight:700; font-size:0.875rem; color:#0D2137; font-family:'Inter',-apple-system,BlinkMacSystemFont,'Segoe UI','Khmer OS Siemreap','Siemreap',sans-serif; white-space:nowrap;" class="dark:text-slate-100">{{ __('Notifications') }}</span>
                                <button type="button"
                                        @click="markAllRead()"
                                        :disabled="markingAll || unreadCount === 0"
                                        :style="{ opacity: unreadCount === 0 ? '0.45' : '1', cursor: unreadCount === 0 ? 'default' : 'pointer' }"
                                        style="font-size:0.75rem; color:#027658; font-weight:600; background:none; border:none; padding:0; white-space:nowrap; flex-shrink:0;"
                                        class="hover:underline dark:text-teal-400">
                                    {{ __('Mark All as Read') }}
                                </button>
                            </div>
                        </div>
                        <div style="max-height:18rem; overflow-y:auto;">
                            @forelse($latestNotifications as $notification)
                                @php
                                    $data = $notification->data ?? [];
                                    $isUnread = is_null($notification->read_at);
                                    $action = $data['action'] ?? 'updated';
                                    $docNo = $data['document_no'] ?? '';
                                    $docTitle = $data['title'] ?? '';
                                    $rawMessage = $data['message'] ?? '';

                                    $kmMessages = [
                                        'created'   => "មានឯកសារថ្មី #{$docNo} ត្រូវបានចុះបញ្ជី",
                                        'updated'   => "ឯកសារ #{$docNo} ត្រូវបានកែប្រែ",
                                        'approved'  => "ឯកសារ #{$docNo} ត្រូវបានអនុម័ត",
                                        'rejected'  => "ឯកសារ #{$docNo} ត្រូវបានបដិសេធ",
                                        'forwarded' => "ឯកសារ #{$docNo} ត្រូវបានបញ្ជូនបន្ត",
                                        'returned'  => "ឯកសារ #{$docNo} ត្រូវបានត្រឡប់ដើម្បីកែសម្រួល",
                                        'archived'  => "ឯកសារ #{$docNo} ត្រូវបានដាក់ក្នុងបណ្ណាសារ",
                                    ];
                                    $displayMessage = (app()->getLocale() === 'km' && isset($kmMessages[$action]) && $docNo !== '')
                                        ? $kmMessages[$action]
                                        : ($rawMessage ?: __('Document activity update'));

                                    $dotColor = match ($action) {
                                        'approved'  => '#10B981',
                                        'rejected'  => '#EF4444',
                                        'created'   => '#3B82F6',
                                        'updated', 'returned' => '#F59E0B',
                                        'forwarded', 'archived' => '#8B5CF6',
                                        default     => '#027658',
                                    };
                                @endphp
                                <a href="{{ route('notifications.read', $notification->id) }}"
                                   class="dropdown-item"
                                   :class="{ 'bg-emerald-50/70 dark:bg-emerald-950/30': {{ $isUnread ? 'true' : 'false' }} && unreadCount > 0 }"
                                   style="align-items:flex-start; gap:0.75rem; padding:0.75rem 1rem; border-bottom:1px solid #F1F5F9;">
                                    <div style="width:0.5rem; height:0.5rem; border-radius:50%; flex-shrink:0; margin-top:0.375rem;"
                                         :style="{ background: ({{ $isUnread ? 'true' : 'false' }} && unreadCount > 0) ? '{{ $dotColor }}' : '#CBD5E1' }"></div>
                                    <div style="min-width:0; flex:1;">
                                        <p style="font-size:0.8125rem; color:#0F172A; margin:0 0 0.15rem; line-height:1.35;"
                                           :style="{ fontWeight: ({{ $isUnread ? 'true' : 'false' }} && unreadCount > 0) ? '600' : '500' }"
                                           class="dark:text-slate-100">
                                            {{ $displayMessage }}
                                        </p>
                                        @if($docTitle !== '')
                                            <p style="font-size:0.75rem; color:#475569; margin:0 0 0.15rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" class="dark:text-slate-300">
                                                {{ $docTitle }}
                                            </p>
                                        @endif
                                        <p style="font-size:0.7rem; color:#64748B; margin:0;" class="dark:text-slate-400">
                                            {{ $notification->created_at?->locale(app()->getLocale())->diffForHumans() }}
                                        </p>
                                    </div>
                                </a>
                            @empty
                                <div style="padding:2rem 1rem; text-align:center;">
                                    <i data-lucide="bell-off" class="w-8 h-8 text-slate-300 dark:text-slate-600 mx-auto mb-2"></i>
                                    <p style="font-size:0.8125rem; color:#64748B; margin:0;" class="dark:text-slate-400">{{ __('No notifications yet') }}</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="topbar-divider" aria-hidden="true"></div>

                {{-- Profile dropdown --}}
                @php
                    $navUser = Auth::user();
                    $navPhotoPath = $navUser?->avatar ?: $navUser?->profile?->avatar;
                    $hasNavPhoto = !empty($navPhotoPath) && \Illuminate\Support\Facades\Storage::disk('public')->exists($navPhotoPath);
                    $navName = trim((string) ($navUser?->name ?? 'U'));
                    $navInitial = mb_substr($navName !== '' ? $navName : 'U', 0, 1, 'UTF-8');
                    if (preg_match('/^[a-z]/u', $navInitial)) {
                        $navInitial = mb_strtoupper($navInitial, 'UTF-8');
                    }
                @endphp
                <div style="position:relative;" x-data="{ open: false }">
                    <button id="profile-btn" class="user-profile-trigger" @click="open = !open" type="button">
                        <div class="user-profile-avatar-wrap">
                            @if($hasNavPhoto)
                                <img src="{{ asset('storage/' . ltrim($navPhotoPath, '/')) }}"
                                     alt="{{ $navUser->name }}"
                                     class="user-profile-avatar"
                                     onerror="this.style.display='none'; if (this.nextElementSibling) this.nextElementSibling.style.display='flex';">
                                <span style="display:none;"
                                      class="user-profile-avatar user-profile-avatar-initials flex items-center justify-center rounded-full bg-[#027658] text-white font-semibold text-xs leading-none overflow-hidden select-none"
                                      aria-hidden="true">{{ $navInitial }}</span>
                            @else
                                <span style="display:flex;"
                                      class="user-profile-avatar user-profile-avatar-initials flex items-center justify-center rounded-full bg-[#027658] text-white font-semibold text-xs leading-none overflow-hidden select-none"
                                      aria-hidden="true">{{ $navInitial }}</span>
                            @endif
                            <span class="user-profile-status-dot" aria-hidden="true"></span>
                        </div>
                        <div class="user-profile-meta">
                            <span class="user-profile-name">{{ $navUser?->name }}</span>
                            <span class="user-profile-role">{{ $navUser?->role?->display_label ?? 'User' }}</span>
                        </div>
                        <i data-lucide="chevron-down" class="user-profile-chevron" :style="open ? 'transform:rotate(180deg)' : ''"></i>
                    </button>

                    {{-- Profile menu --}}
                    <div class="profile-dropdown-menu" x-show="open" @click.away="open = false"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         style="display:none;">
                        {{-- User info header --}}
                        <div class="profile-dropdown-header">
                            @if($hasNavPhoto)
                                <img src="{{ asset('storage/' . ltrim($navPhotoPath, '/')) }}"
                                     alt="{{ $navUser->name }}"
                                     class="profile-dropdown-avatar"
                                     onerror="this.style.display='none'; if (this.nextElementSibling) this.nextElementSibling.style.display='flex';">
                                <span style="display:none;"
                                      class="profile-dropdown-avatar user-profile-avatar-initials flex items-center justify-center rounded-full bg-[#027658] text-white font-semibold text-sm leading-none overflow-hidden select-none"
                                      aria-hidden="true">{{ $navInitial }}</span>
                            @else
                                <span style="display:flex;"
                                      class="profile-dropdown-avatar user-profile-avatar-initials flex items-center justify-center rounded-full bg-[#027658] text-white font-semibold text-sm leading-none overflow-hidden select-none"
                                      aria-hidden="true">{{ $navInitial }}</span>
                            @endif
                            <div class="profile-dropdown-user-meta">
                                <div class="profile-dropdown-name-row">
                                    <p class="profile-dropdown-name" title="{{ Auth::user()?->name }}">{{ Auth::user()?->name }}</p>
                                    @php
                                        $navRoleName = Auth::user()?->role?->role_name;
                                        $navBadgeStyle = match($navRoleName) {
                                            'deputy_director' => 'background:#EEF2FF; color:#4338CA; border:1px solid #C7D2FE;',
                                            'director'        => 'background:#FAF5FF; color:#7E22CE; border:1px solid #E9D5FF;',
                                            'admin'           => 'background:#FFF1F2; color:#BE123C; border:1px solid #FECDD3;',
                                            default           => '',
                                        };
                                    @endphp
                                    <span class="profile-dropdown-role-badge" style="{{ $navBadgeStyle }}">{{ Auth::user()?->role?->display_label ?? 'User' }}</span>
                                </div>
                                <p class="profile-dropdown-email" title="{{ Auth::user()?->email }}">{{ Auth::user()?->email }}</p>
                            </div>
                        </div>

                        {{-- Menu items --}}
                        <div class="profile-dropdown-body">
                            @php
                                $myStaffProfile = Auth::user()?->staffProfile;
                            @endphp
                            <a href="{{ $myStaffProfile ? route('profiles.show', Auth::user()->user_id) : route('profiles.index') }}" class="profile-dropdown-item">
                                <i data-lucide="user-check"></i>
                                {{ __('My Profile') }}
                            </a>
                            <a href="{{ route('settings.index') }}" class="profile-dropdown-item">
                                <i data-lucide="settings"></i>
                                {{ __('Settings') }}
                            </a>
                            <div class="profile-dropdown-divider"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" id="logout-btn" class="profile-dropdown-item danger">
                                    <i data-lucide="log-out"></i>
                                    {{ __('Logout') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        {{-- ─── Flash Toast Notifications ─── --}}
        @if(session('success') || session('error') || session('warning') || session('info'))
            <div class="fixed top-20 left-3 right-3 sm:left-auto sm:right-6 z-50 flex flex-col gap-3 pointer-events-none sm:w-full max-w-sm">
                @if(session('success'))
                    <div class="alert alert-success pointer-events-auto shadow-xl border border-emerald-200/60 rounded-xl" x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-10" x-transition:enter-end="opacity-100 translate-x-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-x-0" x-transition:leave-end="opacity-0 translate-x-10">
                        <i data-lucide="check-circle-2" class="w-5 h-5 flex-shrink-0"></i>
                        <span class="font-khmer font-semibold">{{ session('success') }}</span>
                        <button @click="show = false" style="margin-left:auto; color:inherit; opacity:0.6; background:none; border:none; cursor:pointer; padding:0;">✕</button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-error pointer-events-auto shadow-xl border border-red-200/60 rounded-xl" x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-10" x-transition:enter-end="opacity-100 translate-x-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-x-0" x-transition:leave-end="opacity-0 translate-x-10">
                        <i data-lucide="x-circle" class="w-5 h-5 flex-shrink-0"></i>
                        <span class="font-khmer font-semibold">{{ session('error') }}</span>
                        <button @click="show = false" style="margin-left:auto; color:inherit; opacity:0.6; background:none; border:none; cursor:pointer; padding:0;">✕</button>
                    </div>
                @endif
                @if(session('warning'))
                    <div class="alert alert-warning pointer-events-auto shadow-xl border border-amber-200/60 rounded-xl" x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-10" x-transition:enter-end="opacity-100 translate-x-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-x-0" x-transition:leave-end="opacity-0 translate-x-10">
                        <i data-lucide="alert-triangle" class="w-5 h-5 flex-shrink-0"></i>
                        <span class="font-khmer font-semibold">{{ session('warning') }}</span>
                        <button @click="show = false" style="margin-left:auto; color:inherit; opacity:0.6; background:none; border:none; cursor:pointer; padding:0;">✕</button>
                    </div>
                @endif
            </div>
        @endif

        {{-- ─── Page Content ─── --}}
        <main class="content-area bg-[#E3F2FD]">
            @yield('content')
        </main>

        {{-- ─── Footer ─── --}}
        <footer class="app-footer">
            <p class="app-footer-text">
                © {{ date('Y') }} <strong class="app-footer-brand">RPITSSVR</strong> – Electronic Administrative Document Management System
            </p>
            <p class="app-footer-version">
                v1.0.0 &bull; Laravel 12
            </p>
        </footer>
    </div>

    {{-- ─── Alpine.js Component ─── --}}
    <script>
        function adminLayout() {
            return {
                sidebarCollapsed: localStorage.getItem('eadms_sidebar_collapsed') === 'true',
                mobileSidebarOpen: false,
                mobileViewport: window.innerWidth < 1024,
                theme: localStorage.getItem('eadms_theme') || 'light',

                isMobile() {
                    return this.mobileViewport;
                },

                isDarkMode() {
                    if (this.theme === 'dark') return true;
                    if (this.theme === 'system') {
                        return window.matchMedia('(prefers-color-scheme: dark)').matches;
                    }
                    return false;
                },

                syncThemeFromStorage() {
                    this.theme = localStorage.getItem('eadms_theme') || 'light';
                    if (typeof window.applyEadmsTheme === 'function') {
                        window.applyEadmsTheme(this.theme);
                    }
                },

                init() {
                    // Enable smooth sidebar transitions only after first paint
                    requestAnimationFrame(() => {
                        document.documentElement.classList.add('eadms-ready');
                    });

                    // Sync theme, font scale & collapsed sidebar when browser restores page from bfcache (history.back)
                    window.addEventListener('pageshow', () => {
                        this.syncThemeFromStorage();
                        this.sidebarCollapsed = localStorage.getItem('eadms_sidebar_collapsed') === 'true';
                        document.documentElement.classList.toggle('sidebar-is-collapsed', this.sidebarCollapsed && !this.mobileViewport);
                        var savedSize = localStorage.getItem('customTextSize') || '100';
                        if (typeof window.updateTextScale === 'function') {
                            window.updateTextScale(savedSize);
                        }
                    });

                    // Watch for theme changes from settings page
                    window.addEventListener('theme-changed', (e) => {
                        this.theme = e.detail || 'light';
                        localStorage.setItem('eadms_theme', this.theme);
                        if (typeof window.applyEadmsTheme === 'function') {
                            window.applyEadmsTheme(this.theme);
                        }
                    });

                    // Watch cross-tab storage updates
                    window.addEventListener('storage', (e) => {
                        if (e.key === 'eadms_theme') {
                            this.syncThemeFromStorage();
                        } else if (e.key === 'eadms_workspace_bg' && typeof window.applyWorkspaceBg === 'function') {
                            window.applyWorkspaceBg();
                        }
                    });

                    // Watch system theme changes
                    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
                        if (this.theme === 'system') {
                            if (typeof window.applyEadmsTheme === 'function') {
                                window.applyEadmsTheme('system');
                            }
                        }
                    });

                    // Watch for resize to close mobile sidebar
                    window.addEventListener('resize', () => {
                        this.mobileViewport = window.innerWidth < 1024;
                        if (!this.mobileViewport) {
                            this.mobileSidebarOpen = false;
                        }
                        document.documentElement.classList.toggle('sidebar-is-collapsed', this.sidebarCollapsed && !this.mobileViewport);
                    });

                    // Hover prefetch for internal sidebar links
                    var prefetchedUrls = new Set();
                    document.querySelectorAll('aside.sidebar a[href]').forEach((link) => {
                        link.addEventListener('pointerenter', () => {
                            var url = link.href;
                            if (!url || prefetchedUrls.has(url)) return;
                            try {
                                var parsed = new URL(url, window.location.origin);
                                if (parsed.origin !== window.location.origin) return;
                                if (parsed.pathname === window.location.pathname && parsed.search === window.location.search) return;
                                if (/logout|export|download|delete/i.test(parsed.pathname)) return;
                                prefetchedUrls.add(url);
                                var tag = document.createElement('link');
                                tag.rel = 'prefetch';
                                tag.href = url;
                                tag.as = 'document';
                                document.head.appendChild(tag);
                            } catch (e) {}
                        }, { passive: true });
                    });
                },

                // Save collapse state when toggled
                get collapsed() {
                    return this.sidebarCollapsed;
                },
                set collapsed(val) {
                    this.sidebarCollapsed = val;
                    localStorage.setItem('eadms_sidebar_collapsed', val);
                    document.documentElement.classList.toggle('sidebar-is-collapsed', val && !this.mobileViewport);
                },
            };
        }
    </script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            lucide.createIcons();
        });
        // Re-initialize icons if Livewire or Alpine mutates the DOM
        document.addEventListener('alpine:initialized', () => {
            lucide.createIcons();
        });
        document.addEventListener('livewire:navigated', () => {
            lucide.createIcons();
        });
    </script>

</body>
</html>
