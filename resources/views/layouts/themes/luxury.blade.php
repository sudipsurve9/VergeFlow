@include('layouts.partials.storefront.theme-init')
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark">
<head>@include('layouts.partials.storefront.head')
<style>
.shell-luxury { background: #0d0d0d; color: #f5f5f5; }
.shell-luxury .sf-gold-line { height: 2px; background: linear-gradient(90deg, transparent, var(--sf-accent), transparent); }
.shell-luxury .sf-header { background: #000; padding: 1.25rem 0; border-bottom: 1px solid rgba(212,175,55,.25); }
.shell-luxury .sf-brand { font-size: 1.35rem; font-weight: 400; letter-spacing: .4em; text-transform: uppercase; color: #fff; text-decoration: none; }
.shell-luxury .sf-nav-lux { display: flex; justify-content: center; gap: 2rem; padding: .85rem 0; background: #000; border-bottom: 1px solid rgba(255,255,255,.06); }
.shell-luxury .sf-nav-lux a { color: rgba(255,255,255,.65); text-decoration: none; font-size: .72rem; letter-spacing: .25em; text-transform: uppercase; }
.shell-luxury .sf-nav-lux a.active, .shell-luxury .sf-nav-lux a:hover { color: var(--sf-accent); }
.shell-luxury .sf-icon-actions a { color: rgba(255,255,255,.8); font-size: 1.1rem; margin-left: 1.25rem; text-decoration: none; }
.shell-luxury .sf-search-lux { display: none; }
.shell-luxury main { padding: 0; }
.shell-luxury .sf-footer-lux { background: #000; border-top: 1px solid rgba(212,175,55,.2); padding: 3rem 0 2rem; text-align: center; }
.shell-luxury .sf-footer-lux .sf-gold { color: var(--sf-accent); letter-spacing: .3em; font-size: .75rem; text-transform: uppercase; }
.shell-luxury .mobile-link { display: block; padding: .85rem; color: #fff; text-decoration: none; text-align: center; letter-spacing: .15em; text-transform: uppercase; font-size: .75rem; border-bottom: 1px solid rgba(255,255,255,.08); }
</style>
</head>
<body class="shell-luxury theme-{{ $themeKey }}">
<div class="sf-gold-line"></div>
<header class="sf-header"><div class="container d-flex justify-content-between align-items-center">
    <a class="sf-brand" href="{{ route('home.index') }}">{{ $storeName }}</a>
    <div class="sf-icon-actions">
        <a href="{{ route('products.index') }}" aria-label="Search"><i class="fa-solid fa-search"></i></a>
        @auth<a href="{{ route('profile') }}" aria-label="Account"><i class="fa-solid fa-user"></i></a>@else<a href="{{ route('login') }}" aria-label="Login"><i class="fa-solid fa-user"></i></a>@endauth
        <a href="{{ route('cart.index') }}" class="sf-cart-link" aria-label="Cart"><i class="fa-solid fa-bag-shopping"></i><span class="sf-cart-badge" id="cart-count">0</span></a>
        <button class="btn btn-link text-white d-lg-none p-0 ms-2" id="sfMenuToggle" type="button"><i class="fa-solid fa-bars"></i></button>
    </div>
</div></header>
<nav class="sf-nav-lux d-none d-lg-flex">@include('layouts.partials.storefront.nav-links', ['class' => '']) </nav>
@include('layouts.partials.storefront.mobile-nav')
<main id="main-content">@yield('content')</main>
<footer class="sf-footer-lux"><p class="sf-gold mb-2">{{ $theme['announcement'] }}</p><p class="small opacity-50 mb-0">&copy; {{ date('Y') }} {{ $storeName }}</p></footer>
@include('layouts.partials.storefront.scripts')
</body></html>
