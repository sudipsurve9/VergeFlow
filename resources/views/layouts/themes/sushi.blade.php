@include('layouts.partials.storefront.theme-init')
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $theme['mode'] ?? 'light' }}">
<head>@include('layouts.partials.storefront.head')
<style>
.shell-sushi { background: var(--sf-body-bg); }
.shell-sushi .sf-restaurant-bar { background: var(--sf-nav-bg); color: rgba(255,255,255,.9); padding: .5rem 0; font-size: .8rem; text-align: center; }
.shell-sushi .sf-header { background: var(--sf-header-bg); border-bottom: 3px solid var(--sf-accent); padding: 1rem 0; }
.shell-sushi .sf-brand { font-size: 1.75rem; font-weight: 700; color: var(--sf-primary); text-decoration: none; }
.shell-sushi .sf-brand sub { font-size: .45em; color: var(--sf-accent); font-weight: 400; }
.shell-sushi .sf-menu-nav { display: flex; justify-content: center; flex-wrap: wrap; gap: 0; background: var(--sf-card-bg); border-bottom: 1px dashed var(--sf-border); }
.shell-sushi .sf-menu-nav a { padding: 1rem 1.5rem; text-decoration: none; color: var(--sf-text); font-weight: 600; border-right: 1px dashed var(--sf-border); position: relative; }
.shell-sushi .sf-menu-nav a:last-child { border-right: none; }
.shell-sushi .sf-menu-nav a.active::after { content: ''; position: absolute; bottom: 0; left: 50%; transform: translateX(-50%); width: 40px; height: 3px; background: var(--sf-accent); border-radius: 3px 3px 0 0; }
.shell-sushi .sf-hours { background: color-mix(in srgb, var(--sf-accent) 12%, var(--sf-body-bg)); padding: .65rem; text-align: center; font-size: .85rem; color: var(--sf-text-muted); }
.shell-sushi main { max-width: 1100px; margin: 0 auto; padding: 2rem 1rem; }
.shell-sushi .sf-footer-sushi { background: var(--sf-footer-bg); color: rgba(255,255,255,.88); padding: 2.5rem 0; margin-top: 2rem; text-align: center; }
.shell-sushi .sf-reserve { display: inline-block; margin-top: 1rem; padding: .75rem 2rem; background: var(--sf-accent); color: #fff; text-decoration: none; border-radius: 4px; font-weight: 700; }
.shell-sushi .mobile-link { display: block; padding: .85rem; text-align: center; color: var(--sf-text); text-decoration: none; border-bottom: 1px dashed var(--sf-border); font-weight: 600; }
</style>
</head>
<body class="shell-sushi theme-{{ $themeKey }}">
<div class="sf-restaurant-bar"><i class="fa-solid fa-clock me-2"></i>Open daily 11:30am – 10:30pm · @if(filled($contactPhone)){{ $contactPhone }}@endif</div>
<header class="sf-header"><div class="container d-flex justify-content-between align-items-center">
    <a class="sf-brand" href="{{ route('home.index') }}">{{ $storeName }}<sub> fresh · daily</sub></a>
    @include('layouts.partials.storefront.auth-cart')
</div></header>
<nav class="sf-menu-nav d-none d-lg-flex">@include('layouts.partials.storefront.nav-links', ['class' => '']) </nav>
<div class="sf-hours">{{ $theme['announcement'] }}</div>
@include('layouts.partials.storefront.mobile-nav')
<main id="main-content">@yield('content')</main>
<footer class="sf-footer-sushi"><div class="container">
    <p class="mb-1">Order online · Pickup & delivery available</p>
    <a href="{{ route('products.index') }}" class="sf-reserve">View menu & order</a>
    <p class="small mt-3 mb-0 opacity-75">&copy; {{ date('Y') }} {{ $storeName }}</p>
</div></footer>
@include('layouts.partials.storefront.scripts')
</body></html>
