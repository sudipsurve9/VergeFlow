@include('layouts.partials.storefront.theme-init')
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $theme['mode'] ?? 'light' }}">
<head>@include('layouts.partials.storefront.head')
<style>
.shell-ecomarket .sf-wave-header { background: var(--sf-nav-bg); color: #fff; padding: 1.5rem 0 2.5rem; position: relative; clip-path: ellipse(120% 100% at 50% 0%); margin-bottom: -1rem; }
.shell-ecomarket .sf-wave-header .sf-brand { font-size: 1.5rem; font-weight: 700; color: #fff; text-decoration: none; }
.shell-ecomarket .sf-wave-header .sf-leaf { color: var(--sf-accent-glow); }
.shell-ecomarket .sf-scroll-cats { display: flex; gap: 1rem; overflow-x: auto; padding: 1.5rem 0; scrollbar-width: thin; }
.shell-ecomarket .sf-scroll-cats a { flex: 0 0 140px; background: var(--sf-card-bg); border: 2px solid var(--sf-border); border-radius: 16px; padding: 1.25rem 1rem; text-align: center; text-decoration: none; color: var(--sf-text); font-weight: 600; font-size: .85rem; }
.shell-ecomarket .sf-scroll-cats a i { display: block; font-size: 1.5rem; color: var(--sf-accent); margin-bottom: .5rem; }
.shell-ecomarket .sf-scroll-cats a.active { border-color: var(--sf-accent); background: color-mix(in srgb, var(--sf-accent) 12%, var(--sf-card-bg)); }
.shell-ecomarket .sf-eco-badges { display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center; margin: 1rem 0; }
.shell-ecomarket .sf-eco-badges span { background: var(--sf-card-bg); border: 1px solid var(--sf-border); padding: .35rem .85rem; border-radius: 999px; font-size: .75rem; color: var(--sf-accent); font-weight: 600; }
.shell-ecomarket .sf-footer-eco { background: var(--sf-footer-bg); color: rgba(255,255,255,.85); padding: 3rem 0; margin-top: 2rem; }
.shell-ecomarket .mobile-link { display: block; padding: .75rem; color: var(--sf-text); text-decoration: none; border-bottom: 1px solid var(--sf-border); }
</style>
</head>
<body class="shell-ecomarket theme-{{ $themeKey }}">
<header class="sf-wave-header"><div class="container d-flex justify-content-between align-items-center">
    <a class="sf-brand" href="{{ route('home.index') }}"><i class="fa-solid fa-leaf sf-leaf me-2"></i>{{ $storeName }}</a>
    @include('layouts.partials.storefront.auth-cart')
</div><p class="text-center mt-2 mb-0 small opacity-75">{{ $theme['announcement'] }}</p></header>
<div class="container"><nav class="sf-scroll-cats d-none d-lg-flex">@include('layouts.partials.storefront.nav-links', ['class' => '']) </nav>
<div class="sf-eco-badges d-none d-md-flex"><span><i class="fa-solid fa-recycle me-1"></i>Eco-friendly</span><span><i class="fa-solid fa-seedling me-1"></i>Organic</span><span><i class="fa-solid fa-truck me-1"></i>Carbon neutral shipping</span></div>
@include('layouts.partials.storefront.search-round', ['placeholder' => 'Search sustainable products...'])</div>
@include('layouts.partials.storefront.mobile-nav')
<main id="main-content" class="container py-4">@yield('content')</main>
<footer class="sf-footer-eco"><div class="container text-center"><h5 class="text-white">Shop sustainably</h5><p class="mb-0">&copy; {{ date('Y') }} {{ $storeName }}</p></div></footer>
@include('layouts.partials.storefront.scripts')
</body></html>
