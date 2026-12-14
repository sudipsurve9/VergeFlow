<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-portal="super">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Super Admin') — {{ config('app.name', 'VergeFlow') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/admin-portal.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="admin-portal">
<div class="ap-overlay" id="apOverlay"></div>
<div class="ap-shell">
    <aside class="ap-sidebar" id="apSidebar">
        <a class="ap-brand" href="{{ route('super_admin.dashboard') }}">
            <span class="ap-brand-mark"><i class="fas fa-crown"></i></span>
            <span class="ap-brand-text">{{ config('app.name', 'VergeFlow') }}<small>Super admin</small></span>
        </a>
        <nav class="ap-nav">
            <div class="ap-nav-label">Platform</div>
            <a class="{{ request()->routeIs('super_admin.dashboard') ? 'active' : '' }}" href="{{ route('super_admin.dashboard') }}"><i class="fas fa-gauge-high"></i> Dashboard</a>
            <a class="{{ request()->routeIs('super_admin.clients.*') ? 'active' : '' }}" href="{{ route('super_admin.clients.index') }}"><i class="fas fa-building"></i> Clients</a>
            <a class="{{ request()->routeIs('super_admin.users.*') ? 'active' : '' }}" href="{{ route('super_admin.users.index') }}"><i class="fas fa-users"></i> Users</a>
            <div class="ap-nav-label">Appearance</div>
            <a class="{{ request()->routeIs('super_admin.templates.*') ? 'active' : '' }}" href="{{ route('super_admin.templates.index') }}"><i class="fas fa-layer-group"></i> Templates</a>
            <div class="ap-nav-label">Operations</div>
            <a class="{{ request()->routeIs('super_admin.database.*') ? 'active' : '' }}" href="{{ route('super_admin.database.index') }}"><i class="fas fa-database"></i> Database</a>
            <a class="{{ request()->routeIs('super_admin.settings') ? 'active' : '' }}" href="{{ route('super_admin.settings') }}"><i class="fas fa-gear"></i> Settings</a>
            <a href="{{ route('home') }}"><i class="fas fa-arrow-up-right-from-square"></i> View site</a>
        </nav>
        <div class="ap-user">
            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'Super') }}&background=7c3aed&color=fff&size=64" alt="">
            <div class="meta">
                <strong>{{ Auth::user()->name ?? 'Super Admin' }}</strong>
                <span>Platform owner</span>
            </div>
        </div>
    </aside>

    <div class="ap-main">
        <header class="ap-topbar">
            <button class="ap-menu-btn" type="button" id="apMenuBtn" aria-label="Open menu"><i class="fas fa-bars"></i></button>
            <h1 class="ap-page-title">@yield('title', 'Super Admin')<span>Platform control for all tenants</span></h1>
            <div class="ap-top-actions">
                <a class="ap-chip" href="{{ route('home') }}"><i class="fas fa-globe"></i> View site</a>
                <div class="dropdown">
                    <a class="ap-chip dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <i class="fas fa-user"></i> {{ Str::limit(Auth::user()->name ?? 'Account', 14) }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('profile') }}">Profile</a></li>
                        <li><a class="dropdown-item" href="{{ route('super_admin.settings') }}">Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">@csrf
                                <button class="dropdown-item" type="submit">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="ap-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show ap-alert" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show ap-alert" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/admin-portal.js') }}"></script>
<script>
    const sidebar = document.getElementById('apSidebar');
    const overlay = document.getElementById('apOverlay');
    document.getElementById('apMenuBtn')?.addEventListener('click', () => {
        sidebar.classList.toggle('open');
        overlay.classList.toggle('show');
    });
    overlay?.addEventListener('click', () => {
        sidebar.classList.remove('open');
        overlay.classList.remove('show');
    });
</script>
@stack('scripts')
</body>
</html>
