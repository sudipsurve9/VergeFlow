@include('layouts.partials.storefront.theme-init')
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $theme['mode'] ?? 'light' }}">
<head>@include('layouts.partials.storefront.head')
<style>
.shell-beauty { background: linear-gradient(180deg, color-mix(in srgb, var(--sf-accent) 8%, var(--sf-body-bg)) 0%, var(--sf-body-bg) 320px); }
.shell-beauty .sf-float-header { max-width: 1100px; margin: 1.25rem auto 0; background: rgba(255,255,255,.92); backdrop-filter: blur(12px); border-radius: 999px; padding: .75rem 1.5rem; box-shadow: 0 8px 32px rgba(0,0,0,.06); display: flex; align-items: center; justify-content: space-between; gap: 1rem; position: sticky; top: 1rem; z-index: 1030; border: 1px solid rgba(255,255,255,.8); }
.shell-beauty .sf-brand { font-size: 1.25rem; font-weight: 600; color: var(--sf-primary); text-decoration: none; font-style: italic; }
.shell-beauty .sf-nav-soft { display: flex; gap: 1.25rem; }
.shell-beauty .sf-nav-soft a { color: var(--sf-text-muted); text-decoration: none; font-size: .85rem; font-weight: 500; }
.shell-beauty .sf-nav-soft a.active { color: var(--sf-accent); }
.shell-beauty .sf-float-cart { background: var(--sf-accent); color: #fff; width: 44px; height: 44px; border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none; position: relative; box-shadow: 0 4px 16px color-mix(in srgb, var(--sf-accent) 40%, transparent); }
.shell-beauty .sf-float-cart .sf-cart-badge { top: -4px; right: -4px; }
.shell-beauty main { max-width: 1100px; margin: 0 auto; padding: 2rem 1rem; }
.shell-beauty .sf-footer-beauty { text-align: center; padding: 4rem 1rem 3rem; background: color-mix(in srgb, var(--sf-accent) 6%, var(--sf-body-bg)); margin-top: 3rem; }
.shell-beauty .sf-footer-beauty h3 { font-weight: 300; font-size: 2rem; margin-bottom: 1rem; }
.shell-beauty .sf-footer-beauty .form-control { max-width: 360px; margin: 0 auto; border-radius: 999px; text-align: center; border: 1px solid var(--sf-border); }
.shell-beauty .mobile-link { display: block; padding: .75rem; text-align: center; color: var(--sf-text); text-decoration: none; }
</style>
</head>
<body class="shell-beauty theme-{{ $themeKey }}">
<header class="sf-float-header container-fluid px-3">
    <a class="sf-brand" href="{{ route('home.index') }}">{{ $storeName }}</a>
    <nav class="sf-nav-soft d-none d-lg-flex">@include('layouts.partials.storefront.nav-links', ['class' => '']) </nav>
    <div class="d-flex align-items-center gap-2">
        @guest<a href="{{ route('login') }}" class="d-none d-md-inline text-decoration-none small">Login</a>@endguest
        <a href="{{ route('cart.index') }}" class="sf-float-cart"><i class="fa-solid fa-bag-shopping"></i><span class="sf-cart-badge" id="cart-count">0</span></a>
        <button class="btn btn-link d-lg-none p-0" id="sfMenuToggle" type="button"><i class="fa-solid fa-bars"></i></button>
    </div>
</header>
@include('layouts.partials.storefront.mobile-nav')
<main id="main-content">@yield('content')</main>
<footer class="sf-footer-beauty"><h3>Join our beauty circle</h3><p class="text-muted mb-3">{{ $theme['announcement'] }}</p><input type="email" class="form-control mb-2" placeholder="Your email"><button class="btn btn-accent btn-sm">Subscribe</button></footer>
@include('layouts.partials.storefront.scripts')
</body></html>
