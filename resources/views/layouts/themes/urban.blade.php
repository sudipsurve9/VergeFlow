@include('layouts.partials.storefront.theme-init')
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $theme['mode'] ?? 'light' }}">
<head>@include('layouts.partials.storefront.head')
<style>
.shell-urban .sf-split-top { background: var(--sf-primary); color: #fff; padding: 1.5rem 0; }
.shell-urban .sf-split-top .sf-brand { font-size: clamp(2rem, 6vw, 3.5rem); font-weight: 900; text-transform: uppercase; letter-spacing: -.02em; color: #fff; text-decoration: none; line-height: 1; }
.shell-urban .sf-split-bottom { background: var(--sf-header-bg); border-bottom: 4px solid var(--sf-accent); padding: .85rem 0; }
.shell-urban .sf-split-bottom nav { display: flex; flex-wrap: wrap; gap: .5rem 1.5rem; align-items: center; }
.shell-urban .sf-split-bottom a { color: var(--sf-text); text-decoration: none; font-weight: 800; font-size: .8rem; text-transform: uppercase; letter-spacing: .06em; }
.shell-urban .sf-split-bottom a.active { color: var(--sf-accent); }
.shell-urban .sf-urban-actions { margin-left: auto; display: flex; gap: 1rem; align-items: center; }
.shell-urban main { padding: 0; }
.shell-urban .sf-footer-urban { background: var(--sf-primary); color: #fff; padding: 0; }
.shell-urban .sf-footer-urban .sf-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 0; }
.shell-urban .sf-footer-urban .sf-grid > div { padding: 2rem; border-right: 1px solid rgba(255,255,255,.1); }
.shell-urban .sf-footer-urban .sf-grid > div:last-child { border-right: none; background: var(--sf-accent); }
.shell-urban .sf-footer-urban a { color: rgba(255,255,255,.85); text-decoration: none; }
.shell-urban .mobile-link { display: block; padding: .85rem 1rem; background: var(--sf-primary); color: #fff; text-decoration: none; font-weight: 700; text-transform: uppercase; font-size: .8rem; }
</style>
</head>
<body class="shell-urban theme-{{ $themeKey }}">
<header>
    <div class="sf-split-top"><div class="container d-flex justify-content-between align-items-end">
        <a class="sf-brand" href="{{ route('home.index') }}">{{ $storeName }}</a>
        @include('layouts.partials.storefront.auth-cart')
    </div></div>
    <div class="sf-split-bottom"><div class="container d-flex flex-wrap align-items-center">
        <nav class="d-none d-lg-flex">@include('layouts.partials.storefront.nav-links', ['class' => '']) </nav>
        <div class="sf-urban-actions d-none d-md-flex">@include('layouts.partials.storefront.search-square', ['placeholder' => 'Search streetwear...'])</div>
    </div></div>
</header>
@include('layouts.partials.storefront.mobile-nav')
<main id="main-content">@yield('content')</main>
<footer class="sf-footer-urban"><div class="sf-grid">
    <div><h6 class="text-uppercase fw-bold mb-3">Drop alerts</h6><p class="small opacity-75">{{ $theme['announcement'] }}</p></div>
    <div><h6 class="text-uppercase fw-bold mb-3">Links</h6><a href="{{ route('products.index') }}" class="d-block mb-1">Shop</a><a href="{{ route('cart.index') }}">Cart</a></div>
    <div class="text-center"><h6 class="text-uppercase fw-bold mb-2">New drop</h6><a href="{{ route('products.index') }}" class="btn btn-dark btn-sm">Shop now</a></div>
</div></footer>
@include('layouts.partials.storefront.scripts')
</body></html>
