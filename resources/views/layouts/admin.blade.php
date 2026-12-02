<!DOCTYPE html>
<html lang="km" x-data="adminLayout()" :class="{ 'dark': isDarkMode() }" x-cloak>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ __('Electronic Administrative Document Management System – RPITSSVR') }}">
    <title>@yield('title', 'Dashboard') – EADMS | RPITSSVR</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Noto+Sans+Khmer:wght@300;400;500;600;700&family=Battambang:wght@400;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style id="global-font-scaling">
        :root { --ts: 1; }
        body, p, span, div, a, input, select, textarea, label, button, table, th, td, h1, h2, h3, h4, h5, h6 {
            font-size: calc(15px * var(--ts)) !important;
            transition: font-size 0.2s ease-out, line-height 0.2s ease-out;
        }
    </style>
    
    <script>
        window.updateTextScale = function(val) {
            document.documentElement.style.setProperty('--ts', val / 100);
        };
        (function() {
            const saved = localStorage.getItem('customTextSize');
            if (saved) {
                window.updateTextScale(saved);
            }
        })();
    </script>

    <style>
        :root {
            --sidebar-width: 290px; /* Increased from 260px for readability */
            --sidebar-collapsed-width: 80px;
            --header-height: 5rem;  /* Increased for bigger layout */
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
            font-family: 'Siemreap', 'Kantumruy Pro', 'Inter', sans-serif;
            overflow-x: hidden;
            font-size: 1rem; /* Base 16px */
        }
        
        .font-khmer-title {
            font-family: var(--font-heading);
            font-weight: 700;
        }

        /* ─── Layout Shell ─── */
        .admin-shell {
            display: flex;
            min-height: 100vh;
            background: #E3F2FD;
        }

        /* ─── Sidebar ─── */
        .sidebar {
            width: 16rem;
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
            transition: transform 0.3s cubic-bezier(0.4,0,0.2,1), width 0.3s ease;
            box-shadow: 4px 0 20px rgba(0,0,0,0.15);
        }
        html.dark .sidebar {
            background: linear-gradient(180deg, #013e2e 0%, #027658 45%, #014e3a 100%);
            border-right: 1px solid rgba(255,255,255,0.1);
            box-shadow: 4px 0 20px rgba(0,0,0,0.3);
        }
        .sidebar.collapsed {
            width: 4.5rem;
        }
        .sidebar.mobile-hidden {
            transform: translateX(-100%);
        }

        /* Sidebar brand */
        .sidebar-brand {
            padding: 1.25rem 1rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            min-height: 4.5rem;
        }
        .brand-logo {
            width: 2.25rem;
            height: 2.25rem;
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
            font-size: 1.125rem; /* Larger font size */
            font-weight: 800;
            color: #E2E8F0; /* Soft slate-200 to reduce eye strain */
            letter-spacing: 0.08em;
            font-family: 'Inter', sans-serif;
            white-space: nowrap;
        }
        html.dark .brand-title {
            font-size: 0.875rem; /* Original size in dark mode */
            color: #F0C94A; /* Original gold color */
        }
        .brand-sub {
            font-size: 0.75rem; /* Increased from 0.6rem */
            font-weight: 600; /* Added semibold */
            color: rgba(226, 232, 240, 0.75); /* Soft slate-200/75 */
            letter-spacing: 0.05em;
            white-space: nowrap;
            font-family: 'Inter', sans-serif;
        }
        html.dark .brand-sub {
            font-size: 0.6rem;
            font-weight: normal;
            color: rgba(226, 232, 240, 0.5);
        }

        /* Sidebar collapse button */
        .sidebar-collapse-btn {
            position: absolute;
            top: 1.125rem;
            right: -0.875rem;
            width: 1.75rem; height: 1.75rem;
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
            overflow-y: auto;
            overflow-x: hidden;
            padding: 0.75rem 0.625rem 1rem;
            scrollbar-width: thin;
            scrollbar-color: rgba(255,255,255,0.1) transparent;
        }

        .nav-group-label {
            font-weight: 700;
            font-size: 0.9375rem; /* Larger */
            color: rgba(203, 213, 225, 0.7); /* Soft slate-300 */
            margin: 1.5rem 0 0.75rem 1.25rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            font-family: 'Inter', sans-serif;
            transition: opacity 0.3s, max-height 0.3s;
            white-space: normal;
            word-break: break-word;
        }
        .sidebar.collapsed .nav-group-label { opacity: 0; }
        html.dark .nav-group-label { color: #94A3B8; }

        /* Nav Item */
        .nav-item {
            display: flex;
            align-items: center;
            gap: 1rem; /* More spacing */
            padding: 1rem 1.25rem;
            color: #CBD5E1;
            text-decoration: none;
            border-radius: 0.75rem;
            margin: 0.25rem 1rem;
            font-weight: 500;
            font-size: 1.125rem; /* Larger readable text */
            font-family: 'Siemreap', 'Kantumruy Pro', sans-serif;
            transition: all 0.2s;
            position: relative;
        }
        .nav-item svg {
            flex-shrink: 0;
            width: 1.5rem;
            height: 1.5rem;
            transition: color 0.2s;
        }

        /* Sidebar link override for collapsed */
        .sidebar.collapsed .sidebar-link {
            justify-content: center;
            padding: 0.625rem;
        }
        .sidebar.collapsed .sidebar-link span {
            display: none;
        }
        .sidebar.collapsed .sidebar-link::before { display: none; }

        /* Sidebar footer */
        .sidebar-footer {
            padding: 0.875rem 0.75rem;
            border-top: 1px solid rgba(255,255,255,0.06);
        }
        .sidebar-user-card {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.625rem 0.5rem;
            border-radius: 0.5rem;
            transition: background 0.15s;
            cursor: default;
        }
        .sidebar-user-card:hover { background: rgba(255,255,255,0.05); }
        .sidebar-avatar {
            width: 2rem; height: 2rem;
            border-radius: 50%;
            background: linear-gradient(135deg, #C9A227, #F0C94A);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
            color: #071525;
            flex-shrink: 0;
        }
        .sidebar-user-info { overflow: hidden; }
        .sidebar-user-info .name {
            font-size: 0.8rem;
            font-weight: 600;
            color: #E2E8F0; /* Soft slate-200 */
            white-space: normal;
            word-break: break-word;
            line-height: 1.25;
        }
        .sidebar-user-info .role {
            font-size: 0.65rem;
            color: rgba(203, 213, 225, 0.75); /* Soft slate-300 */
            white-space: normal;
            word-break: break-word;
        }
        html.dark .sidebar-user-info .role { color: #C9A227; }
        .sidebar.collapsed .sidebar-user-info { display: none; }

        /* ─── Main area ─── */
        .main-area {
            flex: 1;
            margin-left: 16rem;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s cubic-bezier(0.4,0,0.2,1);
        }
        .main-area.sidebar-collapsed { margin-left: 4.5rem; }

        /* ─── Top Header ─── */
        .top-header {
            position: sticky;
            top: 0;
            z-index: 30;
            min-height: 4rem;
            background: #FFFFFF;
            backdrop-filter: blur(12px);
            border-bottom: 1px solid #E2E8F0;
            display: flex;
            align-items: center;
            padding: 0.75rem 1.5rem;
            gap: 1rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        }
        html.dark .top-header {
            background: #1E293B;
            border-bottom-color: #334155;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.25);
        }

        .header-title {
            flex: 1;
            font-size: 1.125rem;
            font-weight: 700;
            color: #0F172A;
            font-family: var(--font-heading);
        }
        html.dark .header-title {
            color: #F8FAFC;
        }
        .header-title .breadcrumb {
            font-size: 0.875rem;
            font-weight: 500;
            color: #475569;
            font-family: 'Siemreap', 'Inter', sans-serif;
            display: block;
            margin-top: 0.125rem;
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

        .header-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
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

        /* Profile dropdown trigger */
        .profile-btn {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.375rem 0.625rem 0.375rem 0.375rem;
            border-radius: 0.625rem;
            border: 1.5px solid #E2E8F0;
            background: #fff;
            cursor: pointer;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .profile-btn:hover { border-color: #C9A227; box-shadow: 0 2px 8px rgba(201,162,39,0.15); }
        html.dark .profile-btn {
            background: #1E293B;
            border-color: #334155;
        }
        .profile-avatar {
            width: 1.875rem; height: 1.875rem;
            border-radius: 50%;
            background: linear-gradient(135deg, #0D2137, #1A3A5C);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.7rem;
            font-weight: 700;
            color: #F0C94A;
        }
        .profile-name {
            font-size: 0.8125rem;
            font-weight: 600;
            color: #0F172A;
            font-family: 'Inter', sans-serif;
        }
        html.dark .profile-name {
            color: #F8FAFC;
        }
        .profile-role-badge {
            font-size: 0.625rem;
            font-weight: 700;
            padding: 0.0625rem 0.375rem;
            border-radius: 9999px;
            background: rgba(13,33,55,0.08);
            color: #0D2137;
            letter-spacing: 0.03em;
        }
        html.dark .profile-role-badge {
            background: rgba(201,162,39,0.15);
            color: #F0C94A;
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
            padding: 1.75rem;
            background: #E3F2FD;
        }

        /* ─── Responsive ─── */
        @media (max-width: 1024px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.mobile-open { transform: translateX(0); width: 16rem !important; }
            .sidebar.mobile-open .brand-text { opacity: 1; width: auto; }
            .sidebar.mobile-open .nav-group-label { opacity: 1; }
            .sidebar.mobile-open .sidebar-link { justify-content: flex-start; padding: 0.625rem 0.875rem; }
            .sidebar.mobile-open .sidebar-link span { display: inline; }
            .sidebar.mobile-open .sidebar-link::before { display: block; }
            .sidebar.mobile-open .sidebar-user-info { display: block; }
            .main-area { margin-left: 0 !important; }
            .sidebar-collapse-btn { display: none; }
            .content-area { padding: 1.25rem 1rem; }
        }

        @media (max-width: 640px) {
            .profile-name, .profile-role-badge { display: none; }
        }
    </style>
</head>

<body class="admin-shell bg-[#E3F2FD]" style="font-family:'Kantumruy Pro','Inter',sans-serif;">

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
                     style="height: calc(2.5rem * var(--ts, 1)); width: auto; object-fit:contain; display:block; filter:drop-shadow(0 2px 6px rgba(0,0,0,0.5));">
            </div>
            <div class="brand-text">
                <div class="brand-title">RPITSSVR</div>
                <div class="brand-sub">EADMS &bull; v1.0</div>
            </div>
            {{-- Desktop collapse toggle --}}
            <button class="sidebar-collapse-btn" @click="sidebarCollapsed = !sidebarCollapsed" title="Toggle Sidebar">
                <div x-show="!sidebarCollapsed"><i data-lucide="chevron-left" class="w-4 h-4"></i></div>
                <div x-show="sidebarCollapsed" x-cloak><i data-lucide="chevron-right" class="w-4 h-4"></i></div>
            </button>
        </div>

        {{-- Navigation --}}
        <nav class="sidebar-nav">

            {{-- ── Overview: all authenticated roles ─────────────────── --}}
            <div class="nav-group-label">{{ __('General') }}</div>
            <a href="{{ route('dashboard') }}"
               class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
               title="{{ __('Dashboard') }}">
                <i data-lucide="layout-dashboard"></i>
                <span>{{ __('Dashboard') }}</span>
            </a>

            {{-- ── Documents: all authenticated roles can view ─────────── --}}
            <div class="nav-group-label" style="margin-top:0.25rem;">{{ __('Documents') }}</div>
            <a href="{{ route('documents.index') }}"
               class="sidebar-link {{ request()->routeIs('documents.index') ? 'active' : '' }}"
               title="{{ __('All Documents') }}">
                <i data-lucide="files"></i>
                <span>{{ __('All Documents') }}</span>
            </a>
            <a href="{{ route('documents.index', ['department_id' => auth()->user()?->department_id]) }}"
               class="sidebar-link {{ request()->routeIs('documents.index') && request()->filled('department_id') ? 'active' : '' }}"
               title="{{ __('My Department') }}">
                <i data-lucide="building-2"></i>
                <span>{{ __('My Department') }}</span>
            </a>
            {{-- Confidential docs: hide from staff role --}}
            @if(auth()->user()->hasRole(['admin', 'director', 'head_dept', 'admin_staff']))
            <a href="{{ route('documents.index', ['security_level' => 'confidential']) }}"
               class="sidebar-link"
               title="{{ __('Confidential Documents') }}">
                <i data-lucide="shield-alert"></i>
                <span>{{ __('Confidential Documents') }}</span>
            </a>
            @endif

            {{-- ── Management section ──────────────────────────────────── --}}
            <div class="nav-group-label" style="margin-top:0.25rem;">{{ __('Management') }}</div>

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
            @if(auth()->user()->hasRole(['admin', 'director', 'head_dept', 'admin_staff']))
            <div class="nav-group-label" style="margin-top:0.25rem;">{{ __('System') }}</div>
            @endif

            {{-- Audit Logs: admin + director only --}}
            @if(auth()->user()->hasRole(['admin', 'director']))
            <a href="{{ route('audit.index') }}"
               class="sidebar-link {{ request()->routeIs('audit.*') ? 'active' : '' }}"
               title="{{ __('Audit Logs') }}">
                <i data-lucide="clipboard-list"></i>
                <span>{{ __('Audit Logs') }}</span>
            </a>
            @endif

            {{-- Reports: admin, director, head_dept, admin_staff only --}}
            @if(auth()->user()->hasRole(['admin', 'director', 'head_dept', 'admin_staff']))
            <a href="{{ route('reports.index') }}"
               class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"
               title="{{ __('Reports') }}">
                <i data-lucide="bar-chart-3"></i>
                <span>{{ __('Reports') }}</span>
            </a>
            @endif

        </nav>

        {{-- Sidebar Footer – compact user card --}}
        <div class="sidebar-footer">
            <div class="sidebar-user-card">
                <div class="sidebar-avatar p-0 bg-transparent">
                    <img src="{{ Auth::user()?->avatar_url }}" class="w-full h-full rounded-full object-cover shrink-0 border border-slate-200 dark:border-slate-700 shadow-sm">
                </div>
                <div class="sidebar-user-info">
                    <div class="name">{{ auth()->user()?->name }}</div>
                    <div class="role">{{ auth()->user()?->role?->role_name }}</div>
                </div>
            </div>
        </div>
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
    <div class="main-area bg-[#E3F2FD]" :class="{ 'sidebar-collapsed': sidebarCollapsed && !isMobile() }">

        {{-- ─── TOP HEADER ─── --}}
        <header class="top-header">

            {{-- Mobile hamburger --}}
            <button id="mobile-menu-btn" class="icon-btn" @click="mobileSidebarOpen = !mobileSidebarOpen"
                    style="display:none;" x-show="isMobile()" title="Menu">
                <i data-lucide="menu" class="w-5 h-5"></i>
            </button>

            {{-- Page title & breadcrumb (with logo badge on desktop) --}}
            <div class="header-title" style="display:flex; align-items:center; gap:0.625rem;">
                <div style="display:flex; align-items:center; gap:0.5rem; flex:1;">
                    {{-- Small logo visible on desktop alongside title --}}
                    <img src="{{ asset('images/logo.png') }}"
                         alt="RPITSSVR"
                         class="hidden lg:block"
                         style="height: calc(2.5rem * var(--ts, 1)); width: auto; object-fit:contain; flex-shrink:0; filter:drop-shadow(0 1px 3px rgba(0,0,0,0.15));">
                    <div>
                        @yield('page-title', __('Dashboard'))
                        <span class="breadcrumb">@yield('breadcrumb', 'EADMS / Dashboard')</span>
                    </div>
                </div>
            </div>

            {{-- Right-side actions --}}
            <div class="header-actions">

                {{-- Language Switcher --}}
                <div style="position:relative;" x-data="{ open: false }">
                    <button class="profile-btn" @click="open = !open" style="padding: 0.375rem 0.75rem; gap: 0.375rem;" title="Change Language">
                        <span style="font-weight:700; font-family:'Inter',sans-serif; font-size:0.875rem; color:#0F172A;" class="dark:text-slate-100">
                            {{ app()->getLocale() === 'en' ? '🇬🇧 EN' : '🇰🇭 KH' }}
                        </span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-600 dark:text-slate-300 transition-transform duration-200" :style="open ? 'transform:rotate(180deg)' : ''"></i>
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
                            <a href="{{ route('lang.switch', 'km') }}" class="dropdown-item" :class="{{ app()->getLocale() === 'km' ? 'true' : 'false' }} ? 'bg-slate-50 text-teal-600 font-bold' : ''">
                                <span class="text-base">🇰🇭</span> Khmer
                            </a>
                            <a href="{{ route('lang.switch', 'en') }}" class="dropdown-item" :class="{{ app()->getLocale() === 'en' ? 'true' : 'false' }} ? 'bg-slate-50 text-teal-600 font-bold' : ''">
                                <span class="text-base">🇬🇧</span> English
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Notifications --}}
                <div style="position:relative;" class="shrink-0" x-data="{ open: false }">
                    <!-- Notification Bell -->
                    <button id="notif-btn" @click="open = !open" title="{{ __('Notifications') }}" type="button" class="relative p-2 text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-slate-100 transition-colors focus:outline-none shrink-0 flex items-center justify-center">
                        <!-- Clean SVG Bell -->
                        <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        <!-- Notification Badge (Red Dot) -->
                        <span class="absolute top-1.5 right-1.5 block w-2.5 h-2.5 rounded-full bg-red-500 ring-2 ring-white dark:ring-slate-800"></span>
                    </button>

                    {{-- Notification dropdown --}}
                    <div class="dropdown-menu" x-show="open" @click.away="open = false"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         style="display:none; width:20rem;">
                        <div class="dropdown-header">
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <span style="font-weight:700; font-size:0.875rem; color:#0D2137; font-family:'Inter',sans-serif;" class="dark:text-slate-100">{{ __('Notifications') }}</span>
                                <span style="font-size:0.7rem; color:#C9A227; font-weight:600; cursor:pointer;">{{ __('Mark All as Read') }}</span>
                            </div>
                        </div>
                        <div style="max-height:14rem; overflow-y:auto;">
                            <div class="dropdown-item" style="align-items:flex-start; gap:0.75rem; padding:0.75rem 1rem; border-bottom:1px solid #F1F5F9;">
                                <div style="width:0.5rem; height:0.5rem; border-radius:50%; background:#3B82F6; flex-shrink:0; margin-top:0.375rem;"></div>
                                <div>
                                    <p style="font-size:0.8rem; font-weight:600; color:#0F172A; margin:0 0 0.125rem;" class="dark:text-slate-100">{{ __('New Document #RPI-2025-001') }}</p>
                                    <p style="font-size:0.7rem; color:#64748B; margin:0;" class="dark:text-slate-400">{{ __('Pending Approval • 5 mins ago') }}</p>
                                </div>
                            </div>
                            <div class="dropdown-item" style="align-items:flex-start; gap:0.75rem; padding:0.75rem 1rem; border-bottom:1px solid #F1F5F9;">
                                <div style="width:0.5rem; height:0.5rem; border-radius:50%; background:#10B981; flex-shrink:0; margin-top:0.375rem;"></div>
                                <div>
                                    <p style="font-size:0.8rem; font-weight:600; color:#0F172A; margin:0 0 0.125rem;" class="dark:text-slate-100">{{ __('Document #RPI-2025-002 Approved') }}</p>
                                    <p style="font-size:0.7rem; color:#64748B; margin:0;" class="dark:text-slate-400">{{ __('Already exists • 1 hr ago') }}</p>
                                </div>
                            </div>
                            <div class="dropdown-item" style="align-items:flex-start; gap:0.75rem; padding:0.75rem 1rem;">
                                <div style="width:0.5rem; height:0.5rem; border-radius:50%; background:#F59E0B; flex-shrink:0; margin-top:0.375rem;"></div>
                                <div>
                                    <p style="font-size:0.8rem; font-weight:600; color:#0F172A; margin:0 0 0.125rem;" class="dark:text-slate-100">{{ __('Document #RPI-2025-003 Submitted') }}</p>
                                    <p style="font-size:0.7rem; color:#64748B; margin:0;" class="dark:text-slate-400">{{ __('Administration Dept • 2 hrs ago') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Profile dropdown --}}
                <div style="position:relative;" x-data="{ open: false }">
                    <button id="profile-btn" class="profile-btn" @click="open = !open">
                        <div class="profile-avatar p-0 bg-transparent">
                            <img src="{{ Auth::user()?->avatar_url }}" class="w-full h-full rounded-full object-cover shrink-0 border border-slate-200 dark:border-slate-700 shadow-sm">
                        </div>
                        <div style="display:flex; flex-direction:column; align-items:flex-start; gap:0.0625rem;">
                            <span class="profile-name truncate max-w-[150px] md:max-w-[200px]">{{ Auth::user()?->name }}</span>
                            <span class="profile-role-badge">{{ Auth::user()?->role?->role_name }}</span>
                        </div>
                        <i data-lucide="chevron-down" class="w-4 h-4 text-slate-600 dark:text-slate-300 transition-transform duration-200" :style="open ? 'transform:rotate(180deg)' : ''"></i>
                    </button>

                    {{-- Profile menu --}}
                    <div class="dropdown-menu" x-show="open" @click.away="open = false"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         style="display:none;">
                        {{-- User info header --}}
                        <div class="dropdown-header">
                            <div style="display:flex; align-items:center; gap:0.75rem;">
                                <div style="width:2.5rem; height:2.5rem; border-radius:50%; flex-shrink:0;">
                                    <img src="{{ Auth::user()?->avatar_url }}" class="w-full h-full rounded-full object-cover shrink-0 border border-slate-200 dark:border-slate-700 shadow-sm">
                                </div>
                                <div>
                                    <p style="font-size:1rem; font-weight:700; color:#0F172A; margin:0; font-family:'Siemreap',sans-serif;" class="dark:text-slate-100">{{ Auth::user()?->name }}</p>
                                    <p style="font-size:0.8rem; color:#475569; margin:0.0625rem 0 0;" class="dark:text-slate-400">{{ Auth::user()?->username }} &bull; {{ Auth::user()?->email }}</p>
                                    <span style="display:inline-block; margin-top:0.25rem; font-size:0.625rem; font-weight:700; padding:0.125rem 0.5rem; border-radius:9999px; background:rgba(13,33,55,0.08); color:#0D2137;" class="dark:bg-amber-500/10 dark:text-amber-400">
                                        {{ auth()->user()?->role?->role_name }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Menu items --}}
                        <div style="padding:0.375rem 0;">
                            <a href="{{ route('profiles.index') }}" class="dropdown-item">
                                <i data-lucide="user" class="w-4 h-4"></i>
                                {{ __('Profile') }}
                            </a>
                            <a href="{{ route('settings.index') }}" class="dropdown-item">
                                <i data-lucide="settings" class="w-4 h-4"></i>
                                {{ __('Settings') }}
                            </a>
                            <div class="dropdown-divider"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" id="logout-btn" class="dropdown-item danger">
                                    <i data-lucide="log-out" class="w-4 h-4"></i>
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
            <div class="fixed top-24 right-6 z-50 flex flex-col gap-3 pointer-events-none w-full max-w-sm">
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
        <footer style="padding:1rem 1.75rem; border-top:1px solid #E2E8F0; background:#fff; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:0.5rem;">
            <p style="font-size:0.7rem; color:#94A3B8; margin:0; font-family:'Inter',sans-serif;">
                © {{ date('Y') }} <strong style="color:#0D2137;">RPITSSVR</strong> – Electronic Administrative Document Management System
            </p>
            <p style="font-size:0.7rem; color:#CBD5E1; margin:0; font-family:'Inter',sans-serif;">
                v1.0.0 &bull; Laravel 12
            </p>
        </footer>
    </div>

    {{-- ─── Alpine.js Component ─── --}}
    <script>
        function adminLayout() {
            return {
                sidebarCollapsed: false,
                mobileSidebarOpen: false,
                theme: localStorage.getItem('theme') || 'system',

                isMobile() {
                    return window.innerWidth < 1024;
                },

                isDarkMode() {
                    if (this.theme === 'dark') return true;
                    if (this.theme === 'system') {
                        return window.matchMedia('(prefers-color-scheme: dark)').matches;
                    }
                    return false;
                },

                init() {
                    // Restore collapsed state from localStorage
                    const saved = localStorage.getItem('eadms_sidebar_collapsed');
                    if (saved !== null) {
                        this.sidebarCollapsed = saved === 'true';
                    }

                    // Watch for theme changes from settings page
                    window.addEventListener('theme-changed', (e) => {
                        this.theme = e.detail;
                        localStorage.setItem('theme', this.theme);
                    });

                    // Watch system theme changes
                    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
                        if (this.theme === 'system') {
                            // Trigger re-evaluation of :class
                            this.theme = 'system';
                        }
                    });

                    // Watch for resize to close mobile sidebar
                    window.addEventListener('resize', () => {
                        if (!this.isMobile()) {
                            this.mobileSidebarOpen = false;
                        }
                    });
                },

                // Save collapse state when toggled
                get collapsed() {
                    return this.sidebarCollapsed;
                },
                set collapsed(val) {
                    this.sidebarCollapsed = val;
                    localStorage.setItem('eadms_sidebar_collapsed', val);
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
