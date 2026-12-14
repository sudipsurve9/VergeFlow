@include('layouts.partials.storefront.theme-init')
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $theme['mode'] ?? 'light' }}">
<head>@include('layouts.partials.storefront.head')
<style>
.shell-furniture { --shell-pad: 2.5rem; }
.shell-furniture .sf-mega-header { background: var(--sf-header-bg); padding: var(--shell-pad) 0 1.5rem; border-bottom: 1px solid var(--sf-border); }
.shell-furniture .sf-brand { font-size: 2rem; font-weight: 600; color: var(--sf-primary); text-decoration: none; }
.shell-furniture .sf-sub { color: var(--sf-text-muted); font-size: 1rem; margin-top: .25rem; }
.shell-furniture .sf-mega-nav { display: flex; flex-wrap: wrap; gap: 1.5rem; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--sf-border); }
.shell-furniture .sf-mega-nav a { text-decoration: none; color: var(--sf-text); font-weight: 600; font-size: 1rem; padding-bottom: .25rem; border-bottom: 2px solid transparent; }
.shell-furniture .sf-mega-nav a:hover, .shell-furniture .sf-mega-nav a.active { border-bottom-color: var(--sf-accent); color: var(--sf-accent); }
.shell-furniture .sf-actions { display: flex; align-items: center; gap: 1.5rem; }
.shell-furniture .sf-search-round { max-width: 280px; }
.shell-furniture .sf-search-round input { border-radius: 8px; padding: .65rem 2.5rem .65rem 1rem; }
.shell-furniture main .container { max-width: 1280px; padding-top: 2rem; padding-bottom: 3rem; }
.shell-furniture .sf-footer-wide { background: var(--sf-footer-bg); color: rgba(255,255,255,.85); padding: 4rem 0 2rem; margin-top: 3rem; }
.shell-furniture .sf-footer-banner { background: color-mix(in srgb, var(--sf-accent) 20%, var(--sf-footer-bg)); padding: 2rem; border-radius: 12px; margin-bottom: 2rem; text-align: center; }
.shell-furniture .mobile-link { display: block; padding: .85rem 0; color: var(--sf-text); text-decoration: none; border-bottom: 1px solid var(--sf-border); }
</style>
</head>
<body class="shell-furniture theme-{{ $themeKey }}">
<header class="sf-mega-header"><div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
        <div><a class="sf-brand" href="{{ route('home.index') }}">{{ $storeName }}</a><p class="sf-sub">Furniture & home — room by room</p></div>
        <div class="sf-actions">@include('layouts.partials.storefront.search-round') @include('layouts.partials.storefront.auth-cart')</div>
    </div>
    <nav class="sf-mega-nav d-none d-lg-flex">@include('layouts.partials.storefront.nav-links', ['class' => '']) </nav>
</div></header>
@include('layouts.partials.storefront.mobile-nav')
<main id="main-content"><div class="container">@yield('content')</div></main>
<footer class="sf-footer-wide"><div class="container">
    <div class="sf-footer-banner"><h4 class="mb-1">Free delivery on orders over ₹999</h4><p class="mb-0 opacity-75">{{ $theme['announcement'] }}</p></div>
    <div class="row g-4"><div class="col-md-4"><h5 class="text-white">Visit our showroom</h5><p>@if(filled($contactPhone)){{ $contactPhone }}@endif</p></div>
    <div class="col-md-4"><h5 class="text-white">Shop rooms</h5><a href="{{ route('products.index') }}" class="text-white-50 d-block mb-1">All furniture</a></div>
    <div class="col-md-4 text-md-end"><p class="mb-0 small">&copy; {{ date('Y') }} {{ $storeName }}</p></div></div>
</div></footer>
@include('layouts.partials.storefront.scripts')
</body></html>
