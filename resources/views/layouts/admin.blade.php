<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Project Showcase') }} - Admin - @yield('title', 'Dashboard')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Custom Styles -->
    <style>
        :root {
            --color-background: #f7f5f3;
            --color-primary: #731211;
            --color-secondary: #997a80;
            --color-accent: #a4b5c3;
            --color-surface: #fff;
            --color-border: #ece7e3;
            --color-text-primary: #2d1b1b;
            --color-text-secondary: #7a6a6a;
            --radius: 12px;
        }

        html, body {
            height: 100%;
            background: var(--color-background);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            color: var(--color-text-primary);
        }

        .admin-layout {
            display: flex;
            min-height: 100vh;
            background: var(--color-background);
        }

        .admin-sidebar {
            width: 80px;
            background: var(--color-surface);
            border-right: 1px solid var(--color-border);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 1.5rem 0.5rem 1rem 0.5rem;
            transition: width 0.2s;
            z-index: 1000;
            box-shadow: 2px 0 8px 0 rgba(164,181,195,0.04);
        }

        .admin-sidebar.expanded {
            width: 220px;
            align-items: flex-start;
        }

        .sidebar-logo {
            width: 44px;
            height: 44px;
            background: var(--color-primary);
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1.3rem;
            margin-bottom: 2.5rem;
            margin-left: 2px;
        }

        .sidebar-nav {
            flex: 1;
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .sidebar-section {
            width: 100%;
        }

        .sidebar-section-label {
            display: none;
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--color-secondary);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
            margin-left: 1.2rem;
        }

        .admin-sidebar.expanded .sidebar-section-label {
            display: block;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.7rem 0.7rem;
            border-radius: var(--radius);
            color: var(--color-text-secondary);
            text-decoration: none;
            font-weight: 500;
            font-size: 1rem;
            transition: background 0.15s, color 0.15s;
            width: 100%;
            margin-bottom: 2px;
            position: relative;
        }

        .nav-link .nav-icon-container {
            width: 38px;
            height: 38px;
            background: #f3f2f1;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.15s;
        }

        .nav-link.active .nav-icon-container,
        .nav-link:hover .nav-icon-container {
            background: var(--color-accent);
        }

        .nav-link svg {
            width: 22px;
            height: 22px;
            flex-shrink: 0;
        }

        .nav-label {
            display: none;
            white-space: nowrap;
        }

        .admin-sidebar.expanded .nav-label {
            display: inline;
        }

        .admin-sidebar.expanded .nav-link {
            padding-left: 1.2rem;
        }

        .nav-link.active, .nav-link:hover {
            background: #f2f2f2;
            color: var(--color-primary);
        }

        .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0.5rem;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 60%;
            background: var(--color-primary);
            border-radius: 2px;
            display: block;
        }

        .admin-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin-left: 80px;
            transition: margin-left 0.2s;
        }

        .admin-sidebar.expanded ~ .admin-main {
            margin-left: 220px;
        }

        .admin-content {
            flex: 1;
            padding: 2.5rem 2rem 2rem 2rem;
            background: var(--color-background);
        }

        .content-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .alert {
            padding: 0.75rem 1.25rem;
            border-radius: var(--radius);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 500;
            border: 1px solid var(--color-border);
            background: #fff;
        }

        .alert-success { color: #166534; }
        .alert-error { color: #dc2626; }
        .alert-warning { color: #d97706; }
        .alert-info { color: #2563eb; }

        @media (max-width: 900px) {
            .admin-content { padding: 1.2rem 0.5rem; }
        }

        @media (max-width: 600px) {
            .admin-sidebar, .admin-sidebar.expanded { width: 56px; }
            .admin-main, .admin-sidebar.expanded ~ .admin-main { margin-left: 56px; }
        }
    </style>
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="sidebar-logo">A</div>
            <nav class="sidebar-nav">
                <div class="sidebar-section">
                    <div class="sidebar-section-label">Main</div>
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <span class="nav-icon-container">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6H8V5z"/></svg>
                        </span>
                        <span class="nav-label">Dashboard</span>
                    </a>
                </div>
                <div class="sidebar-section">
                    <div class="sidebar-section-label">Content</div>
                    <a href="{{ route('admin.projects.index') }}" class="nav-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
                        <span class="nav-icon-container">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        </span>
                        <span class="nav-label">Projects</span>
                    </a>
                    
                </div>
                <div class="sidebar-section">
                    <div class="sidebar-section-label">System</div>
                    <a href="{{ route('home') }}" class="nav-link">
                        <span class="nav-icon-container">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        </span>
                        <span class="nav-label">View Site</span>
                    </a>
                </div>
            </nav>
        </aside>
        <!-- Main Content -->
        <main class="admin-main" id="adminMain">
            <div class="admin-content">
                <div class="content-container">
                    @if(session('success'))
                        <div class="alert alert-success">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-error">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ session('error') }}
                        </div>
                    @endif
                    @if(session('warning'))
                        <div class="alert alert-warning">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                            {{ session('warning') }}
                        </div>
                    @endif
                    @if(session('info'))
                        <div class="alert alert-info">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ session('info') }}
                        </div>
                    @endif
                    @yield('content')
                </div>
            </div>
        </main>
    </div>
    <script>
        // Sidebar toggle
        const sidebar = document.getElementById('adminSidebar');
        // Remove header toggle button logic since header is gone
        // Auto-hide alerts after 5 seconds
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                setTimeout(() => { alert.remove(); }, 300);
            }, 5000);
        });
    </script>
</body>
</html>
