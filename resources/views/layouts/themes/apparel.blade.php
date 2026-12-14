@include('layouts.partials.storefront.theme-init')
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $theme['mode'] ?? 'light' }}">
<head>@include('layouts.partials.storefront.head')
<style>
.shell-apparel .sf-header-overlay { position: absolute; top: 0; left: 0; right: 0; z-index: 100; background: linear-gradient(to bottom, rgba(0,0,0,.45), transparent); padding: 1.25rem 0; }
.shell-apparel .sf-brand { color: #fff; font-size: 1.75rem; font-weight: 600; text-decoration: none; letter-spacing: .15em; text-transform: uppercase; }
.shell-apparel .sf-header-overlay .sf-cart-link, .shell-apparel .sf-header-overlay a { color: #fff; }
.shell-apparel .sf-pills { display: flex; gap: .75rem; overflow-x: auto; padding: 1rem 0; scrollbar-width: none; }
.shell-apparel .sf-pills a { white-space: nowrap; padding: .5rem 1.25rem; border: 1px solid var(--sf-border); border-radius: 0; text-decoration: none; color: var(--sf-text); font-size: .8rem; letter-spacing: .1em; text-transform: uppercase; }
.shell-apparel .sf-pills a.active, .shell-apparel .sf-pills a:hover { background: var(--sf-primary); color: #fff; border-color: var(--sf-primary); }
.shell-apparel .sf-hero-spacer { height: 0; }
.shell-apparel main { margin-top: 0; }
.shell-apparel .sf-footer-editorial { background: var(--sf-footer-bg); color: #fff; padding: 4rem 0 2rem; margin-top: 0; }
.shell-apparel .sf-footer-editorial h2 { font-size: 2.5rem; font-weight: 300; }
.shell-apparel .sf-mobile-nav { background: #fff; border-bottom: 1px solid var(--sf-border); }
.shell-apparel .mobile-link { display: block; padding: 1rem; text-decoration: none; color: var(--sf-text); border-bottom: 1px solid var(--sf-border); text-transform: uppercase; font-size: .85rem; letter-spacing: .08em; }
</style>
</head>
<body class="shell-apparel theme-{{ $themeKey }}">
<div class="position-relative">
<header class="sf-header-overlay"><div class="container d-flex justify-content-between align-items-center">
    <button class="btn btn-link text-white d-lg-none p-0" id="sfMenuToggle" type="button"><i class="fa-solid fa-bars fa-lg"></i></button>
    <a class="sf-brand mx-auto mx-lg-0" href="{{ route('home.index') }}">{{ $storeName }}</a>
    @include('layouts.partials.storefront.auth-cart', ['showMenuToggle' => false])
</div></header>
<main id="main-content">@yield('content')</main>
</div>
<div class="container border-bottom"><nav class="sf-pills d-none d-lg-flex">@include('layouts.partials.storefront.nav-links', ['class' => '']) </nav></div>
@include('layouts.partials.storefront.mobile-nav')
<footer class="sf-footer-editorial"><div class="container row align-items-end">
    <div class="col-lg-6"><h2>New season<br>lookbook</h2></div>
    <div class="col-lg-6 text-lg-end"><p class="mb-2">{{ $theme['announcement'] }}</p><a href="{{ route('products.index') }}" class="btn btn-outline-light">Shop collection</a></div>
</div></footer>
@include('layouts.partials.storefront.scripts')
</body></html>
