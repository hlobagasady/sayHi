<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Mono:wght@300;400;500&display=swap" rel="stylesheet">
    @push('styles')
        @vite(['resources/css/admin-dashboard.css'])
    @endpush

    @stack('styles')
</head>
<body>

<div class="bg-grid"></div>

{{-- ── SIDEBAR ── --}}
<aside class="sidebar">
    <a href="{{ route('home') }}" class="sidebar-logo" target="_blank">
        <div class="sidebar-logo-icon">⚡</div>
        <div class="sidebar-logo-text">
            <span class="sidebar-logo-name">Say Hi!</span>
            <span class="sidebar-logo-sub">Admin Panel</span>
        </div>
    </a>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Main</div>

        <a href="{{ route('admin.dashboard') }}"
           class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="nav-icon">⊞</span>
            Dashboard
        </a>

        <div class="nav-section-label">Content</div>

        <a href="{{ route('admin.posts.index') }}"
           class="nav-item {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">
            <span class="nav-icon">✍</span>
            Blog & Artikel
            <span class="nav-badge">{{ \App\Models\Post::count() }}</span>
        </a>

        {{-- Nanti ditambah Portfolio --}}
        <a href="{{ route('admin.portfolios.index') }}"
           class="nav-item {{ request()->routeIs('admin.portfolios.*') ? 'active' : '' }}">
            <span class="nav-icon">◈</span>
            Portfolio
        </a>

        <div class="nav-section-label">Site</div>

        <a href="{{ route('home') }}" target="_blank" class="nav-item">
            <span class="nav-icon">↗</span>
            Lihat Website
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="user-card">
            <div class="user-avatar">👤</div>
            <div class="user-info">
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">Administrator</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                <span>⏻</span> Logout
            </button>
        </form>
    </div>
</aside>

{{-- ── MAIN ── --}}
<div class="main-wrap">

    {{-- Topbar --}}
    <div class="topbar">
        <div class="topbar-left">
            <div class="topbar-title">@yield('title', 'Dashboard')</div>
            <div class="topbar-breadcrumb">
                <a href="{{ route('admin.dashboard') }}">Admin</a>
                @hasSection('breadcrumb')
                    &nbsp;/&nbsp; <span>@yield('breadcrumb')</span>
                @endif
            </div>
        </div>
        <div class="topbar-right">
            @yield('topbar-actions')
        </div>
    </div>

    {{-- Flash Messages --}}
    <div style="padding: 0 32px; margin-top: 24px;">
        @if(session('success'))
        <div class="flash flash-success">
            <span class="flash-icon">✓</span>
            {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div class="flash flash-error">
            <span class="flash-icon">✕</span>
            {{ session('error') }}
        </div>
        @endif
    </div>

    {{-- Page Content --}}
    <div class="page-content">
        @yield('content')
    </div>

</div>

@stack('scripts')
</body>
</html>