@include('layouts.partials.storefront.theme-init')
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $theme['mode'] ?? 'light' }}">
<head>@include('layouts.partials.storefront.head')
<style>
.shell-kids .sf-header { background: linear-gradient(135deg, var(--sf-accent), var(--sf-secondary)); border-radius: 0 0 32px 32px; padding: 1.25rem 0 1.75rem; color: #fff; }
.shell-kids .sf-brand { font-size: 1.75rem; font-weight: 800; color: #fff; text-decoration: none; }
.shell-kids .sf-brand i { animation: wiggle 2s ease infinite; }
@keyframes wiggle { 0%,100%{transform:rotate(-3deg)} 50%{transform:rotate(3deg)} }
.shell-kids .sf-bubbles { display: flex; flex-wrap: wrap; gap: .75rem; justify-content: center; padding: 1.25rem 0; }
.shell-kids .sf-bubbles a { background: var(--sf-card-bg); color: var(--sf-text); text-decoration: none; padding: .65rem 1.25rem; border-radius: 999px; font-weight: 700; font-size: .9rem; border: 3px solid var(--sf-accent); box-shadow: 0 4px 0 var(--sf-accent); transition: transform .15s; }
.shell-kids .sf-bubbles a:hover { transform: translateY(2px); box-shadow: 0 2px 0 var(--sf-accent); }
.shell-kids .sf-bubbles a.active { background: var(--sf-accent); color: #fff; }
.shell-kids .sf-header .sf-cart-link { color: #fff; font-size: 1.5rem; }
.shell-kids main { background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40"><circle cx="20" cy="20" r="2" fill="%23eee"/></svg>'); }
.shell-kids .sf-footer-kids { background: var(--sf-footer-bg); color: #fff; padding: 2rem 0; margin-top: 2rem; border-radius: 32px 32px 0 0; text-align: center; }
.shell-kids .sf-footer-kids i { font-size: 2rem; margin: 0 .5rem; color: var(--sf-accent-glow); }
.shell-kids .mobile-link { display: block; padding: .85rem; background: var(--sf-secondary); color: #fff; text-decoration: none; font-weight: 700; border-radius: 12px; margin: .35rem 1rem; }
.shell-kids #sfMobileNav { background: transparent; padding: .5rem 0; }
</style>
</head>
<body class="shell-kids theme-{{ $themeKey }}">
<header class="sf-header"><div class="container d-flex justify-content-between align-items-center">
    <a class="sf-brand" href="{{ route('home.index') }}"><i class="fa-solid fa-star me-2"></i>{{ $storeName }}</a>
    <div class="d-flex align-items-center gap-3">
        @guest<a href="{{ route('login') }}" class="text-white text-decoration-none fw-bold">Login</a>@endguest
        @include('layouts.partials.storefront.auth-cart', ['showMenuToggle' => true])
    </div>
</div><p class="text-center mb-0 mt-2 small fw-bold">{{ $theme['announcement'] }}</p></header>
<nav class="sf-bubbles container d-none d-lg-flex">@include('layouts.partials.storefront.nav-links', ['class' => '']) </nav>
@include('layouts.partials.storefront.mobile-nav')
<main id="main-content" class="container py-4">@yield('content')</main>
<footer class="sf-footer-kids"><div class="container">
    <i class="fa-solid fa-gamepad"></i><i class="fa-solid fa-puzzle-piece"></i><i class="fa-solid fa-rocket"></i>
    <p class="mt-3 mb-0">Fun shopping for little ones! &copy; {{ date('Y') }}</p>
</div></footer>
@include('layouts.partials.storefront.scripts')
</body></html>
