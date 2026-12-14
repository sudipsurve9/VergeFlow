@include('layouts.partials.storefront.theme-init')
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $theme['mode'] ?? 'light' }}">
<head>@include('layouts.partials.storefront.head')
@push('theme-styles')@endpush
<style>
.shell-default .sf-announce { background: var(--sf-announce-bg); color: var(--sf-announce-text); text-align: center; padding: .65rem; font-weight: 600; font-size: .875rem; }
.shell-default .sf-topbar { background: var(--sf-nav-bg); color: rgba(255,255,255,.85); font-size: .8rem; padding: .4rem 0; }
.shell-default .sf-topbar a { color: inherit; text-decoration: none; }
.shell-default .sf-header { background: var(--sf-header-bg); border-bottom: 1px solid var(--sf-border); position: sticky; top: 0; z-index: 1030; }
.shell-default .sf-brand { font-size: 1.5rem; font-weight: 700; color: var(--sf-primary); text-decoration: none; }
.shell-default .sf-search-round { position: relative; max-width: 520px; margin: 0 auto; }
.shell-default .sf-search-round input { border-radius: 999px; padding: .75rem 3rem .75rem 1.25rem; }
.shell-default .sf-search-round button { position: absolute; right: 6px; top: 50%; transform: translateY(-50%); width: 36px; height: 36px; border-radius: 50%; }
.shell-default .sf-nav-bar { background: var(--sf-nav-bg); }
.shell-default .sf-nav-bar a { color: rgba(255,255,255,.9); padding: .85rem 1rem; text-decoration: none; font-weight: 600; display: inline-block; }
.shell-default .sf-nav-bar a:hover, .shell-default .sf-nav-bar a.active { color: var(--sf-accent-glow); }
.shell-default .sf-footer-4col { background: var(--sf-footer-bg); color: rgba(255,255,255,.85); padding: 3rem 0 1rem; margin-top: 3rem; }
.shell-default .sf-footer-4col h5 { color: #fff; }
.shell-default .sf-footer-4col a { color: rgba(255,255,255,.85); text-decoration: none; }
.shell-default .sf-footer-bottom { border-top: 1px solid rgba(255,255,255,.12); margin-top: 2rem; padding-top: 1rem; text-align: center; font-size: .85rem; opacity: .7; }
.shell-default .sf-mobile-nav { background: var(--sf-nav-bg); }
.shell-default .mobile-link { display: block; padding: .85rem 1rem; color: #fff; text-decoration: none; border-bottom: 1px solid rgba(255,255,255,.08); }
</style>
</head>
<body class="shell-default theme-{{ $themeKey }}">
<a href="#main-content" class="visually-hidden-focusable">Skip to content</a>
<div class="sf-announce">{{ $theme['announcement'] }}</div>
<div class="sf-topbar d-none d-md-block"><div class="container d-flex justify-content-between">
    <div>@if(filled($contactPhone))<a href="tel:{{ $telHref }}"><i class="fa-solid fa-phone me-1"></i>{{ $contactPhone }}</a>@endif</div>
    <div><a href="#" class="me-2"><i class="fa-brands fa-instagram"></i></a><a href="#"><i class="fa-brands fa-facebook-f"></i></a></div>
</div></div>
<header class="sf-header"><div class="container py-3"><div class="row align-items-center g-3">
    <div class="col-lg-3 col-8"><a class="sf-brand d-flex align-items-center gap-2" href="{{ route('home.index') }}"><img src="{{ asset('logo.png') }}" alt="" style="height:40px"> {{ $storeName }}</a></div>
    <div class="col-lg-6 order-lg-2 order-3 col-12">@include('layouts.partials.storefront.search-round')</div>
    <div class="col-lg-3 col-4 order-lg-3 order-2 d-flex justify-content-end">@include('layouts.partials.storefront.auth-cart')</div>
</div></div></header>
<nav class="sf-nav-bar d-none d-lg-block"><div class="container text-center">@include('layouts.partials.storefront.nav-links', ['class' => '']) </div></nav>
@include('layouts.partials.storefront.mobile-nav')
<main id="main-content" class="py-0">@yield('content')</main>
@include('layouts.partials.storefront.footer-4col', ['tagline' => 'Standard Shopify-style storefront with search header and category navigation.'])
@include('layouts.partials.storefront.scripts')
</body></html>
