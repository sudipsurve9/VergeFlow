@include('layouts.partials.storefront.theme-init')
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $theme['mode'] ?? 'light' }}">
<head>@include('layouts.partials.storefront.head')
<style>
.shell-classic { --shell-max: 960px; }
.shell-classic .sf-announce { background: var(--sf-announce-bg); color: var(--sf-announce-text); text-align: center; padding: .5rem; font-size: .8rem; letter-spacing: .12em; text-transform: uppercase; }
.shell-classic .sf-header { background: var(--sf-header-bg); border-bottom: 2px solid var(--sf-accent); padding: 2rem 0 1rem; text-align: center; }
.shell-classic .sf-brand { font-size: 2.25rem; font-weight: 700; color: var(--sf-primary); text-decoration: none; letter-spacing: .04em; display: block; }
.shell-classic .sf-tagline { color: var(--sf-text-muted); font-style: italic; margin-top: .35rem; }
.shell-classic .sf-nav-inline { border-top: 1px solid var(--sf-border); border-bottom: 1px solid var(--sf-border); padding: .75rem 0; }
.shell-classic .sf-nav-inline a { color: var(--sf-text); text-decoration: none; padding: 0 1.25rem; font-weight: 600; letter-spacing: .06em; text-transform: uppercase; font-size: .78rem; border-right: 1px solid var(--sf-border); }
.shell-classic .sf-nav-inline a:last-child { border-right: none; }
.shell-classic .sf-nav-inline a.active { color: var(--sf-accent); }
.shell-classic .sf-search-row { max-width: var(--shell-max); margin: 1rem auto; }
.shell-classic .sf-search-round input { border-radius: 0; border: none; border-bottom: 2px solid var(--sf-border); background: transparent; }
.shell-classic .sf-search-round button { background: transparent; color: var(--sf-accent); position: static; transform: none; }
.shell-classic .sf-search-round { display: flex; align-items: center; gap: .5rem; max-width: 400px; margin: 0 auto; }
.shell-classic .sf-footer-min { background: var(--sf-footer-bg); color: rgba(255,255,255,.8); padding: 2.5rem 0; margin-top: 4rem; text-align: center; }
.shell-classic .sf-footer-min a { color: rgba(255,255,255,.85); margin: 0 .75rem; text-decoration: none; }
.shell-classic .sf-mobile-nav { background: var(--sf-header-bg); border-bottom: 1px solid var(--sf-border); }
.shell-classic .mobile-link { display: block; padding: .75rem 1rem; color: var(--sf-text); text-decoration: none; border-bottom: 1px solid var(--sf-border); text-align: center; }
</style>
</head>
<body class="shell-classic theme-{{ $themeKey }}">
<div class="sf-announce">{{ $theme['announcement'] }}</div>
<header class="sf-header"><div class="container">
    <a class="sf-brand" href="{{ route('home.index') }}">{{ $storeName }}</a>
    <p class="sf-tagline">Est. {{ date('Y') }} — Curated classics</p>
    <div class="d-flex justify-content-center mt-3">@include('layouts.partials.storefront.auth-cart', ['showMenuToggle' => true])</div>
</div></header>
<nav class="sf-nav-inline d-none d-lg-block"><div class="container text-center">@include('layouts.partials.storefront.nav-links', ['class' => '']) </div></nav>
<div class="container sf-search-row d-none d-md-block">@include('layouts.partials.storefront.search-round', ['placeholder' => 'Search the collection...'])</div>
@include('layouts.partials.storefront.mobile-nav')
<main id="main-content"><div class="container" style="max-width:var(--shell-max)">@yield('content')</div></main>
<footer class="sf-footer-min"><div class="container">
    <p><a href="{{ route('home.index') }}">Home</a><a href="{{ route('products.index') }}">Shop</a><a href="{{ route('cart.index') }}">Cart</a></p>
    <p class="mt-3 mb-0 small">&copy; {{ date('Y') }} {{ $storeName }}</p>
</div></footer>
@include('layouts.partials.storefront.scripts')
</body></html>
