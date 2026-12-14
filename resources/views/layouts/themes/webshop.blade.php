@include('layouts.partials.storefront.theme-init')
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $theme['mode'] ?? 'light' }}">
<head>@include('layouts.partials.storefront.head')
<style>
.shell-webshop .sf-promo-a { background: var(--sf-accent); color: #fff; text-align: center; padding: .45rem; font-size: .8rem; font-weight: 600; }
.shell-webshop .sf-promo-b { background: var(--sf-nav-bg); color: rgba(255,255,255,.9); text-align: center; padding: .35rem; font-size: .75rem; }
.shell-webshop .sf-header { background: var(--sf-header-bg); border-bottom: 3px solid var(--sf-accent); padding: 1rem 0; }
.shell-webshop .sf-brand { font-size: 1.4rem; font-weight: 800; color: var(--sf-primary); text-decoration: none; }
.shell-webshop .sf-search-square input { border-radius: 4px; padding: .65rem 3rem .65rem 1rem; flex: 1; }
.shell-webshop .sf-search-square { display: flex; position: relative; max-width: 100%; }
.shell-webshop .sf-search-square button { position: absolute; right: 0; top: 0; bottom: 0; width: 44px; border-radius: 0 4px 4px 0; }
.shell-webshop .sf-cat-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: .75rem; padding: 1rem 0; background: var(--sf-body-bg); border-bottom: 1px solid var(--sf-border); }
.shell-webshop .sf-cat-grid a { text-align: center; text-decoration: none; color: var(--sf-text); padding: .75rem .5rem; background: var(--sf-card-bg); border: 1px solid var(--sf-border); border-radius: 8px; font-size: .75rem; font-weight: 600; }
.shell-webshop .sf-cat-grid a i { display: block; font-size: 1.25rem; margin-bottom: .35rem; color: var(--sf-accent); }
.shell-webshop .sf-cat-grid a.active { border-color: var(--sf-accent); background: color-mix(in srgb, var(--sf-accent) 10%, var(--sf-card-bg)); }
.shell-webshop .sf-footer-4col { background: var(--sf-footer-bg); color: rgba(255,255,255,.85); padding: 2.5rem 0 1rem; margin-top: 2rem; }
.shell-webshop .sf-footer-4col h5 { color: #fff; }
.shell-webshop .sf-footer-bottom { border-top: 1px solid rgba(255,255,255,.12); margin-top: 1.5rem; padding-top: 1rem; text-align: center; font-size: .85rem; opacity: .7; }
.shell-webshop .mobile-link { display: block; padding: .75rem 1rem; background: var(--sf-nav-bg); color: #fff; text-decoration: none; }
</style>
</head>
<body class="shell-webshop theme-{{ $themeKey }}">
<div class="sf-promo-a">{{ $theme['announcement'] }}</div>
<div class="sf-promo-b d-none d-md-block">Marketplace deals · Compare prices · Trusted sellers</div>
<header class="sf-header"><div class="container"><div class="row align-items-center g-2">
    <div class="col-md-3"><a class="sf-brand" href="{{ route('home.index') }}"><i class="fa-solid fa-store me-2"></i>{{ $storeName }}</a></div>
    <div class="col-md-7">@include('layouts.partials.storefront.search-square', ['placeholder' => 'Search marketplace...'])</div>
    <div class="col-md-2 d-flex justify-content-end">@include('layouts.partials.storefront.auth-cart')</div>
</div></div></header>
<nav class="sf-cat-grid container d-none d-lg-grid">@include('layouts.partials.storefront.nav-links', ['class' => '']) </nav>
@include('layouts.partials.storefront.mobile-nav')
<main id="main-content" class="container py-4">@yield('content')</main>
@include('layouts.partials.storefront.footer-4col', ['tagline' => 'Your one-stop web shop marketplace.'])
@include('layouts.partials.storefront.scripts')
</body></html>
