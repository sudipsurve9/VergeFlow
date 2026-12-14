@include('layouts.partials.storefront.theme-init')
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $theme['mode'] ?? 'light' }}">
<head>@include('layouts.partials.storefront.head')
<style>
.shell-crafted .sf-header { background: var(--sf-header-bg); padding: 1.5rem 0; border-bottom: 3px double var(--sf-border); }
.shell-crafted .sf-header-grid { display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; gap: 1rem; }
.shell-crafted .sf-brand { font-size: 2rem; font-weight: 700; color: var(--sf-primary); text-decoration: none; grid-column: 1; justify-self: start; transform: rotate(-2deg); }
.shell-crafted .sf-hand-nav { grid-column: 2; display: flex; gap: 1.5rem; border-top: 2px solid var(--sf-accent); border-bottom: 2px solid var(--sf-accent); padding: .5rem 1.5rem; }
.shell-crafted .sf-hand-nav a { color: var(--sf-text); text-decoration: none; font-weight: 600; font-size: .9rem; }
.shell-crafted .sf-hand-nav a.active { color: var(--sf-accent); text-decoration: underline wavy var(--sf-accent); }
.shell-crafted .sf-actions { grid-column: 3; justify-self: end; }
.shell-crafted main { background: repeating-linear-gradient(90deg, transparent, transparent 48px, color-mix(in srgb, var(--sf-border) 30%, transparent) 48px, color-mix(in srgb, var(--sf-border) 30%, transparent) 49px); }
.shell-crafted .sf-story-footer { background: var(--sf-footer-bg); color: rgba(255,255,255,.88); padding: 3rem 0; margin-top: 2rem; }
.shell-crafted .sf-story-footer blockquote { font-style: italic; font-size: 1.15rem; border-left: 4px solid var(--sf-accent); padding-left: 1.25rem; margin: 0; }
@media (max-width: 991px) { .shell-crafted .sf-header-grid { grid-template-columns: 1fr; } .shell-crafted .sf-brand { grid-column: 1; justify-self: center; transform: none; } .shell-crafted .sf-hand-nav { display: none; } .shell-crafted .sf-actions { grid-column: 1; justify-self: end; position: absolute; top: 1rem; right: 1rem; } }
.shell-crafted .mobile-link { display: block; padding: .75rem; color: var(--sf-text); text-decoration: none; border-bottom: 1px dashed var(--sf-border); }
</style>
</head>
<body class="shell-crafted theme-{{ $themeKey }}">
<header class="sf-header position-relative"><div class="container sf-header-grid">
    <a class="sf-brand" href="{{ route('home.index') }}">{{ $storeName }}</a>
    <nav class="sf-hand-nav d-none d-lg-flex">@include('layouts.partials.storefront.nav-links', ['class' => '']) </nav>
    <div class="sf-actions">@include('layouts.partials.storefront.auth-cart')</div>
</div><p class="text-center text-muted small mb-0 mt-2">{{ $theme['announcement'] }}</p></header>
@include('layouts.partials.storefront.mobile-nav')
<main id="main-content" class="container py-4">@yield('content')</main>
<footer class="sf-story-footer"><div class="container row align-items-center">
    <div class="col-lg-7"><blockquote>Handmade with care — every piece tells a story from our workshop to your home.</blockquote></div>
    <div class="col-lg-5 text-lg-end mt-3 mt-lg-0"><a href="{{ route('products.index') }}" class="btn btn-accent">Browse crafts</a></div>
</div></footer>
@include('layouts.partials.storefront.scripts')
</body></html>
