<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-portal="admin">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — {{ config('app.name', 'VergeFlow') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="{{ asset('css/admin-portal.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="admin-portal">
<div class="ap-overlay" id="apOverlay"></div>
<div class="ap-shell">
    <aside class="ap-sidebar" id="apSidebar">
        <a class="ap-brand" href="{{ route('admin.dashboard') }}">
            <span class="ap-brand-mark">VF</span>
            <span class="ap-brand-text">{{ config('app.name', 'VergeFlow') }}<small>Store admin</small></span>
        </a>
        <nav class="ap-nav">
            <div class="ap-nav-label">Overview</div>
            <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="fas fa-gauge-high"></i> Dashboard</a>

            <div class="ap-nav-label">Catalog</div>
            <a class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}"><i class="fas fa-box"></i> Products</a>
            <a class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}"><i class="fas fa-tags"></i> Categories</a>
            <a class="{{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}" href="{{ route('admin.reviews.index') }}"><i class="fas fa-star"></i> Reviews</a>

            <div class="ap-nav-label">Sales</div>
            <a class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}"><i class="fas fa-bag-shopping"></i> Orders</a>
            <a class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}" href="{{ route('admin.customers.index') }}"><i class="fas fa-users"></i> Customers</a>
            <a class="{{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}" href="{{ route('admin.coupons.index') }}"><i class="fas fa-ticket"></i> Coupons</a>
            <a class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}" href="{{ route('admin.payments.index') }}"><i class="fas fa-credit-card"></i> Payments</a>

            <div class="ap-nav-label">Content</div>
            <a class="{{ request()->routeIs('admin.pages.*') ? 'active' : '' }}" href="{{ route('admin.pages.index') }}"><i class="fas fa-file-lines"></i> Pages</a>
            <a class="{{ request()->routeIs('admin.banners.*') ? 'active' : '' }}" href="{{ route('admin.banners.index') }}"><i class="fas fa-image"></i> Banners</a>

            <div class="ap-nav-label">People</div>
            <a class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}"><i class="fas fa-user-gear"></i> Users</a>
            <a class="{{ request()->routeIs('admin.wishlists.*') ? 'active' : '' }}" href="{{ route('admin.wishlists.index') }}"><i class="fas fa-heart"></i> Wishlists</a>
            <a class="{{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}" href="{{ route('admin.notifications.index') }}"><i class="fas fa-bell"></i> Notifications</a>

            <div class="ap-nav-label">System</div>
            <a class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.index') }}"><i class="fas fa-gear"></i> Settings</a>
            <a class="{{ request()->routeIs('admin.email-configuration.*') ? 'active' : '' }}" href="{{ route('admin.email-configuration.index') }}"><i class="fas fa-envelope"></i> Email</a>
            <a class="{{ request()->routeIs('admin.database-info') ? 'active' : '' }}" href="{{ route('admin.database-info') }}"><i class="fas fa-database"></i> Database</a>
            <a class="{{ request()->routeIs('admin.api-integrations.*') || request()->routeIs('admin.api-types.*') || request()->routeIs('admin.api-logs.*') ? 'active' : '' }}" href="{{ route('admin.api-integrations.index') }}"><i class="fas fa-plug"></i> API</a>
            <a href="{{ route('home') }}"><i class="fas fa-arrow-up-right-from-square"></i> View store</a>
        </nav>
        <div class="ap-user">
            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'Admin') }}&background=4f46e5&color=fff&size=64" alt="">
            <div class="meta">
                <strong>{{ Auth::user()->name ?? 'Admin' }}</strong>
                <span>Store admin</span>
            </div>
        </div>
    </aside>

    <div class="ap-main">
        <header class="ap-topbar">
            <button class="ap-menu-btn" type="button" id="apMenuBtn" aria-label="Open menu"><i class="fas fa-bars"></i></button>
            <h1 class="ap-page-title">@yield('title', 'Dashboard')<span>{{ config('app.name') }} store operations</span></h1>
            <div class="ap-top-actions">
                <a class="ap-chip" href="{{ route('home') }}"><i class="fas fa-store"></i> View store</a>
                <div class="dropdown">
                    <a class="ap-chip dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <i class="fas fa-user"></i> {{ Str::limit(Auth::user()->name ?? 'Account', 14) }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.settings.index') }}">Settings</a></li>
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
            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show ap-alert" role="alert">
                    {{ session('info') }}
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
