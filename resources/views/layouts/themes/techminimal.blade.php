@include('layouts.partials.storefront.theme-init')
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $theme['mode'] ?? 'light' }}">
<head>@include('layouts.partials.storefront.head')
<style>
.shell-techminimal { --shell-max: 900px; }
.shell-techminimal body, .shell-techminimal { background: var(--sf-body-bg); }
.shell-techminimal .sf-oneline { max-width: var(--shell-max); margin: 0 auto; padding: 1.5rem 1.25rem; display: flex; align-items: center; justify-content: space-between; gap: 2rem; border-bottom: 1px solid var(--sf-border); position: sticky; top: 0; background: var(--sf-body-bg); z-index: 1030; }
.shell-techminimal .sf-brand { font-size: 1rem; font-weight: 600; color: var(--sf-text); text-decoration: none; letter-spacing: -.01em; }
.shell-techminimal .sf-nav-min { display: flex; gap: 1.75rem; }
.shell-techminimal .sf-nav-min a { color: var(--sf-text-muted); text-decoration: none; font-size: .875rem; font-weight: 500; }
.shell-techminimal .sf-nav-min a.active { color: var(--sf-text); }
.shell-techminimal main { max-width: var(--shell-max); margin: 0 auto; padding: 3rem 1.25rem 5rem; }
.shell-techminimal .sf-footer-oneline { max-width: var(--shell-max); margin: 0 auto; padding: 1.5rem 1.25rem 3rem; border-top: 1px solid var(--sf-border); font-size: .8rem; color: var(--sf-text-muted); display: flex; justify-content: space-between; }
.shell-techminimal .sf-cart-link { font-size: 1rem; color: var(--sf-text); }
@media (max-width: 991px) { .shell-techminimal .sf-nav-min { display: none; } }
.shell-techminimal .mobile-link { display: block; padding: .65rem 1.25rem; color: var(--sf-text); text-decoration: none; border-bottom: 1px solid var(--sf-border); font-size: .875rem; }
</style>
</head>
<body class="shell-techminimal theme-{{ $themeKey }}">
<header class="sf-oneline">
    <a class="sf-brand" href="{{ route('home.index') }}">{{ $storeName }}</a>
    <nav class="sf-nav-min d-none d-lg-flex">@include('layouts.partials.storefront.nav-links', ['class' => '']) </nav>
    <div class="d-flex align-items-center gap-3">
        @guest<a href="{{ route('login') }}" class="text-decoration-none small text-muted">Login</a>@endguest
        @include('layouts.partials.storefront.auth-cart', ['showMenuToggle' => true])
    </div>
</header>
@include('layouts.partials.storefront.mobile-nav')
<main id="main-content">@yield('content')</main>
<footer class="sf-footer-oneline"><span>&copy; {{ date('Y') }} {{ $storeName }}</span><span>{{ $theme['announcement'] }}</span></footer>
@include('layouts.partials.storefront.scripts')
</body></html>
