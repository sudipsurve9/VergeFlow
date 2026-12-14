@include('layouts.partials.storefront.theme-init')
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $theme['mode'] ?? 'light' }}">
<head>@include('layouts.partials.storefront.head')
<style>
.shell-supermart .sf-utility { background: var(--sf-nav-bg); color: rgba(255,255,255,.9); font-size: .78rem; padding: .4rem 0; }
.shell-supermart .sf-utility a { color: inherit; text-decoration: none; margin-right: 1.25rem; }
.shell-supermart .sf-header { background: var(--sf-header-bg); border-bottom: 4px solid var(--sf-accent); padding: .85rem 0; }
.shell-supermart .sf-brand { font-size: 1.6rem; font-weight: 900; color: var(--sf-accent); text-decoration: none; }
.shell-supermart .sf-search-square { width: 100%; }
.shell-supermart .sf-search-square input { border-radius: 4px; padding: .7rem 3rem .7rem 1rem; border: 2px solid var(--sf-accent); }
.shell-supermart .sf-search-square button { border-radius: 0 4px 4px 0; }
.shell-supermart .sf-layout { display: flex; gap: 0; min-height: calc(100vh - 200px); }
.shell-supermart .sf-sidebar { width: 240px; flex-shrink: 0; background: var(--sf-card-bg); border-right: 1px solid var(--sf-border); padding: 1rem 0; display: none; }
.shell-supermart .sf-sidebar h6 { padding: 0 1rem; font-weight: 800; text-transform: uppercase; font-size: .75rem; color: var(--sf-text-muted); margin-bottom: .75rem; }
.shell-supermart .sf-sidebar a { display: block; padding: .55rem 1rem; color: var(--sf-text); text-decoration: none; font-size: .9rem; border-left: 3px solid transparent; }
.shell-supermart .sf-sidebar a:hover, .shell-supermart .sf-sidebar a.active { background: color-mix(in srgb, var(--sf-accent) 10%, transparent); border-left-color: var(--sf-accent); font-weight: 600; }
.shell-supermart .sf-content { flex: 1; padding: 1.25rem; min-width: 0; }
.shell-supermart .sf-footer-dense { background: var(--sf-footer-bg); color: rgba(255,255,255,.8); padding: 2rem 0; font-size: .8rem; }
.shell-supermart .sf-footer-dense .row a { color: rgba(255,255,255,.85); text-decoration: none; display: block; margin-bottom: .35rem; }
@media (min-width: 992px) { .shell-supermart .sf-sidebar { display: block; } }
.shell-supermart .mobile-link { display: block; padding: .65rem 1rem; background: var(--sf-nav-bg); color: #fff; text-decoration: none; }
</style>
</head>
<body class="shell-supermart theme-{{ $themeKey }}">
<div class="sf-utility"><div class="container">
    <a href="#"><i class="fa-solid fa-location-dot me-1"></i>Store locator</a>
    <a href="#"><i class="fa-solid fa-clock me-1"></i>Open 8am–10pm</a>
    <span class="float-end d-none d-md-inline">{{ $theme['announcement'] }}</span>
</div></div>
<header class="sf-header"><div class="container"><div class="row align-items-center g-2">
    <div class="col-lg-2 col-md-3"><a class="sf-brand" href="{{ route('home.index') }}">{{ $storeName }}</a></div>
    <div class="col-lg-8 col-md-7">@include('layouts.partials.storefront.search-square', ['placeholder' => 'Search groceries, household, more...'])</div>
    <div class="col-lg-2 col-md-2 d-flex justify-content-end">@include('layouts.partials.storefront.auth-cart')</div>
</div></div></header>
@include('layouts.partials.storefront.mobile-nav')
<div class="sf-layout">
    <aside class="sf-sidebar" aria-label="Categories">
        <h6>Departments</h6>
        @include('layouts.partials.storefront.nav-links', ['class' => ''])
    </aside>
    <main id="main-content" class="sf-content">@yield('content')</main>
</div>
<footer class="sf-footer-dense"><div class="container"><div class="row g-3">
    <div class="col-md-3"><strong class="text-white d-block mb-2">Customer service</strong><a href="#">Help center</a><a href="#">Returns</a></div>
    <div class="col-md-3"><strong class="text-white d-block mb-2">Shop</strong><a href="{{ route('products.index') }}">All aisles</a><a href="{{ route('cart.index') }}">Cart</a></div>
    <div class="col-md-3"><strong class="text-white d-block mb-2">Contact</strong>@if(filled($contactPhone))<span class="d-block">{{ $contactPhone }}</span>@endif</div>
    <div class="col-md-3 text-md-end"><p class="mb-0">&copy; {{ date('Y') }} {{ $storeName }}</p></div>
</div></div></footer>
@include('layouts.partials.storefront.scripts')
</body></html>
