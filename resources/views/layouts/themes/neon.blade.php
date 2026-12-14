@include('layouts.partials.storefront.theme-init')
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark">
<head>@include('layouts.partials.storefront.head')
<style>
.shell-neon { display: flex; min-height: 100vh; }
.shell-neon .sf-sidebar { width: 260px; flex-shrink: 0; background: #0a0a12; border-right: 2px solid var(--sf-accent); padding: 2rem 1.25rem; position: fixed; top: 0; bottom: 0; left: 0; z-index: 1040; overflow-y: auto; }
.shell-neon .sf-sidebar .sf-brand { font-size: 1.35rem; font-weight: 800; color: var(--sf-accent-glow); text-decoration: none; text-shadow: 0 0 20px var(--sf-accent-glow); display: block; margin-bottom: 2rem; }
.shell-neon .sf-sidebar nav a { display: block; padding: .75rem 1rem; color: rgba(255,255,255,.75); text-decoration: none; border-left: 3px solid transparent; margin-bottom: .25rem; font-weight: 600; }
.shell-neon .sf-sidebar nav a:hover, .shell-neon .sf-sidebar nav a.active { color: var(--sf-accent-glow); border-left-color: var(--sf-accent); background: rgba(255,255,255,.04); box-shadow: inset 0 0 20px rgba(0,255,255,.05); }
.shell-neon .sf-main-wrap { margin-left: 260px; flex: 1; display: flex; flex-direction: column; min-height: 100vh; }
.shell-neon .sf-top-strip { background: linear-gradient(90deg, var(--sf-accent), var(--sf-secondary)); color: #000; text-align: center; padding: .4rem; font-size: .75rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; }
.shell-neon .sf-compact-header { background: rgba(10,10,18,.95); padding: 1rem 2rem; display: flex; justify-content: flex-end; align-items: center; gap: 1rem; border-bottom: 1px solid rgba(255,255,255,.06); }
.shell-neon .sf-compact-header .sf-cart-link { color: var(--sf-accent-glow); font-size: 1.35rem; }
.shell-neon main { flex: 1; padding: 0; }
.shell-neon .sf-footer-neon { background: #050508; color: rgba(255,255,255,.5); padding: 1.5rem 2rem; font-size: .8rem; border-top: 1px solid var(--sf-accent); }
.shell-neon .sf-mobile-toggle { display: none; }
@media (max-width: 991px) {
    .shell-neon .sf-sidebar { transform: translateX(-100%); transition: transform .3s; }
    .shell-neon .sf-sidebar.open { transform: translateX(0); }
    .shell-neon .sf-main-wrap { margin-left: 0; }
    .shell-neon .sf-mobile-toggle { display: inline-block; background: none; border: 1px solid var(--sf-accent); color: var(--sf-accent); padding: .35rem .75rem; margin-right: auto; }
}
</style>
</head>
<body class="shell-neon theme-{{ $themeKey }}">
<aside class="sf-sidebar" id="neonSidebar">
    <a class="sf-brand" href="{{ route('home.index') }}"><i class="fa-solid fa-bolt me-1"></i>{{ $storeName }}</a>
    <nav>@include('layouts.partials.storefront.nav-links', ['class' => '']) </nav>
    <div class="mt-4 pt-4 border-top border-secondary">@include('layouts.partials.storefront.search-square')</div>
</aside>
<div class="sf-main-wrap">
    <div class="sf-top-strip">{{ $theme['announcement'] }}</div>
    <header class="sf-compact-header">
        <button class="sf-mobile-toggle d-lg-none" type="button" onclick="document.getElementById('neonSidebar').classList.toggle('open')"><i class="fa-solid fa-bars"></i> Menu</button>
        @include('layouts.partials.storefront.auth-cart', ['showMenuToggle' => false])
    </header>
    <main id="main-content">@yield('content')</main>
    <footer class="sf-footer-neon">&copy; {{ date('Y') }} {{ $storeName }} · Neon Night theme</footer>
</div>
@include('layouts.partials.storefront.scripts')
</body></html>
