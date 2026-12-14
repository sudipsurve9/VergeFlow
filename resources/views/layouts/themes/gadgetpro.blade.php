@include('layouts.partials.storefront.theme-init')
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $theme['mode'] ?? 'light' }}">
<head>@include('layouts.partials.storefront.head')
<style>
.shell-gadgetpro .sf-bar { background: var(--sf-nav-bg); color: #fff; font-size: .7rem; padding: .3rem 0; text-align: center; letter-spacing: .08em; text-transform: uppercase; }
.shell-gadgetpro .sf-header { background: var(--sf-header-bg); border-bottom: 2px solid var(--sf-accent); }
.shell-gadgetpro .sf-header-inner { display: flex; align-items: center; gap: 1.5rem; padding: .75rem 0; flex-wrap: wrap; }
.shell-gadgetpro .sf-brand { font-size: 1.1rem; font-weight: 800; color: var(--sf-primary); text-decoration: none; white-space: nowrap; }
.shell-gadgetpro .sf-brand i { color: var(--sf-accent); }
.shell-gadgetpro .sf-search-square { flex: 1; min-width: 200px; max-width: 600px; position: relative; }
.shell-gadgetpro .sf-search-square input { border-radius: 0; padding: .55rem 2.75rem .55rem .85rem; border: 2px solid var(--sf-border); font-size: .9rem; }
.shell-gadgetpro .sf-search-square button { position: absolute; right: 0; top: 0; bottom: 0; width: 40px; border-radius: 0; }
.shell-gadgetpro .sf-tabs { display: flex; gap: 0; background: var(--sf-body-bg); border-bottom: 2px solid var(--sf-border); overflow-x: auto; }
.shell-gadgetpro .sf-tabs a { padding: .65rem 1.25rem; text-decoration: none; color: var(--sf-text-muted); font-weight: 600; font-size: .85rem; border-bottom: 3px solid transparent; white-space: nowrap; }
.shell-gadgetpro .sf-tabs a.active, .shell-gadgetpro .sf-tabs a:hover { color: var(--sf-accent); border-bottom-color: var(--sf-accent); }
.shell-gadgetpro .sf-footer-mini { background: var(--sf-footer-bg); color: rgba(255,255,255,.7); padding: 1.25rem 0; font-size: .8rem; }
.shell-gadgetpro .sf-footer-mini a { color: rgba(255,255,255,.85); margin: 0 .5rem; text-decoration: none; }
.shell-gadgetpro .mobile-link { display: block; padding: .65rem 1rem; background: var(--sf-nav-bg); color: #fff; text-decoration: none; font-size: .85rem; }
</style>
</head>
<body class="shell-gadgetpro theme-{{ $themeKey }}">
<div class="sf-bar">{{ $theme['announcement'] }}</div>
<header class="sf-header"><div class="container sf-header-inner">
    <a class="sf-brand" href="{{ route('home.index') }}"><i class="fa-solid fa-microchip me-1"></i>{{ $storeName }}</a>
    @include('layouts.partials.storefront.search-square', ['placeholder' => 'Search gadgets, specs, brands...'])
    @include('layouts.partials.storefront.auth-cart')
</div></header>
<nav class="sf-tabs d-none d-lg-flex container">@include('layouts.partials.storefront.nav-links', ['class' => '']) </nav>
@include('layouts.partials.storefront.mobile-nav')
<main id="main-content" class="container py-3">@yield('content')</main>
<footer class="sf-footer-mini"><div class="container text-center">
    <a href="{{ route('home.index') }}">Home</a><a href="{{ route('products.index') }}">Products</a><a href="{{ route('cart.index') }}">Cart</a>
    <span class="mx-2">|</span>&copy; {{ date('Y') }} {{ $storeName }}
</div></footer>
@include('layouts.partials.storefront.scripts')
</body></html>
