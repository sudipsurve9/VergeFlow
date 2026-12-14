@include('layouts.partials.storefront.theme-init')
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $theme['mode'] ?? 'light' }}">
<head>@include('layouts.partials.storefront.head')
<style>
.shell-boutique { --shell-max: 1080px; }
.shell-boutique .sf-thin-line { height: 3px; background: linear-gradient(90deg, transparent, var(--sf-accent), transparent); }
.shell-boutique .sf-header { padding: 2rem 0 1rem; text-align: center; background: var(--sf-header-bg); }
.shell-boutique .sf-brand { font-size: 1.85rem; font-weight: 400; letter-spacing: .35em; text-transform: uppercase; color: var(--sf-primary); text-decoration: none; }
.shell-boutique .sf-nav-vintage { display: flex; justify-content: center; flex-wrap: wrap; gap: 0; margin-top: 1.25rem; }
.shell-boutique .sf-nav-vintage a { color: var(--sf-text-muted); text-decoration: none; font-size: .72rem; letter-spacing: .2em; text-transform: uppercase; padding: 0 1.5rem; position: relative; }
.shell-boutique .sf-nav-vintage a:not(:last-child)::after { content: '|'; position: absolute; right: 0; color: var(--sf-border); }
.shell-boutique .sf-nav-vintage a.active { color: var(--sf-accent); }
.shell-boutique .sf-header-actions { position: absolute; top: 1.5rem; right: 1rem; }
.shell-boutique .sf-wrap { max-width: var(--shell-max); margin: 0 auto; padding: 0 1rem; position: relative; }
.shell-boutique main { max-width: var(--shell-max); margin: 0 auto; padding: 2rem 1rem 4rem; }
.shell-boutique .sf-footer-boutique { border-top: 1px solid var(--sf-border); padding: 2rem 1rem; text-align: center; max-width: var(--shell-max); margin: 0 auto; color: var(--sf-text-muted); font-size: .8rem; letter-spacing: .1em; }
.shell-boutique .mobile-link { display: block; padding: .75rem; text-align: center; color: var(--sf-text); text-decoration: none; border-bottom: 1px solid var(--sf-border); font-size: .75rem; letter-spacing: .15em; text-transform: uppercase; }
</style>
</head>
<body class="shell-boutique theme-{{ $themeKey }}">
<div class="sf-thin-line"></div>
<header class="sf-header"><div class="sf-wrap">
    <div class="sf-header-actions">@include('layouts.partials.storefront.auth-cart')</div>
    <a class="sf-brand d-block" href="{{ route('home.index') }}">{{ $storeName }}</a>
    <nav class="sf-nav-vintage d-none d-lg-flex">@include('layouts.partials.storefront.nav-links', ['class' => '']) </nav>
</div></header>
@include('layouts.partials.storefront.mobile-nav')
<main id="main-content">@yield('content')</main>
<footer class="sf-footer-boutique"><p>{{ $theme['announcement'] }}</p><p class="mt-2 mb-0">&copy; {{ date('Y') }} {{ $storeName }}</p></footer>
@include('layouts.partials.storefront.scripts')
</body></html>
