@php
    $themeKey = $themeKey ?? 'default';
    $theme = config("storefront-themes.{$themeKey}", config('storefront-themes.default'));
    $c = $theme['colors'];
    $storeName = config('app.name', 'VergeFlow');
    $themeLabel = $theme['label'] ?? ucfirst($themeKey);
@endphp
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $theme['mode'] ?? 'light' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $storeName }} - @yield('title', 'Home')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="{{ $theme['fonts_url'] }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" crossorigin="anonymous">
    @include('layouts.partials.storefront-core')
    <script src="{{ asset('js/app.js') }}" defer></script>
    <style>
        :root {
            --sf-primary: {{ $c['primary'] }};
            --sf-secondary: {{ $c['secondary'] }};
            --sf-accent: {{ $c['accent'] }};
            --sf-accent-glow: {{ $c['accent_glow'] }};
            --sf-header-bg: {{ $c['header_bg'] }};
            --sf-nav-bg: {{ $c['nav_bg'] }};
            --sf-footer-bg: {{ $c['footer_bg'] }};
            --sf-body-bg: {{ $c['body_bg'] }};
            --sf-card-bg: {{ $c['card_bg'] }};
            --sf-text: {{ $c['text'] }};
            --sf-text-muted: {{ $c['text_muted'] }};
            --sf-border: {{ $c['border'] }};
            --sf-announce-bg: {{ $c['announcement_bg'] }};
            --sf-announce-text: {{ $c['announcement_text'] }};
            --primary-bg: {{ $c['body_bg'] }};
            --secondary-bg: {{ $c['card_bg'] }};
            --card-bg: {{ $c['card_bg'] }};
            --text-primary: {{ $c['text'] }};
            --text-secondary: {{ $c['text_muted'] }};
            --text-muted: {{ $c['text_muted'] }};
            --accent-color: {{ $c['accent'] }};
            --accent-secondary: {{ $c['secondary'] }};
            --accent-glow: {{ $c['accent_glow'] }};
            --border-color: {{ $c['border'] }};
            --font-heading: '{{ $theme['font_heading'] }}', Georgia, serif;
            --font-body: '{{ $theme['font_body'] }}', system-ui, sans-serif;
        }

        body {
            font-family: var(--font-body);
            background: var(--sf-body-bg);
            color: var(--sf-text);
            min-height: 100vh;
        }

        h1, h2, h3, h4, h5, .sf-brand, .sf-section-title {
            font-family: var(--font-heading);
        }

        .sf-announcement {
            background: var(--sf-announce-bg);
            color: var(--sf-announce-text);
            text-align: center;
            padding: 0.65rem 1rem;
            font-size: 0.875rem;
            font-weight: 600;
            letter-spacing: 0.02em;
        }

        .sf-topbar {
            background: var(--sf-nav-bg);
            color: rgba(255,255,255,0.85);
            font-size: 0.8rem;
            padding: 0.4rem 0;
        }
        .sf-topbar a { color: inherit; text-decoration: none; }
        .sf-topbar a:hover { color: #fff; }

        .sf-header {
            background: var(--sf-header-bg);
            border-bottom: 1px solid var(--sf-border);
            position: sticky;
            top: 0;
            z-index: 1030;
            box-shadow: 0 1px 0 rgba(0,0,0,0.04);
        }

        .sf-brand {
            font-size: 1.65rem;
            font-weight: 700;
            color: var(--sf-primary);
            text-decoration: none;
            letter-spacing: -0.02em;
        }
        .sf-brand span { color: var(--sf-accent); }

        .sf-search {
            position: relative;
            max-width: 520px;
            margin: 0 auto;
        }
        .sf-search input {
            width: 100%;
            border: 1px solid var(--sf-border);
            border-radius: 999px;
            padding: 0.75rem 3rem 0.75rem 1.25rem;
            background: var(--sf-card-bg);
            color: var(--sf-text);
        }
        .sf-search input:focus {
            outline: none;
            border-color: var(--sf-accent);
            box-shadow: 0 0 0 3px color-mix(in srgb, var(--sf-accent) 20%, transparent);
        }
        .sf-search button {
            position: absolute;
            right: 6px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: var(--sf-accent);
            color: #fff;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            cursor: pointer;
        }

        .sf-header-actions .btn-sf {
            border-radius: 999px;
            padding: 0.5rem 1.1rem;
            font-weight: 600;
            font-size: 0.875rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }
        .btn-sf-outline {
            border: 1.5px solid var(--sf-accent);
            color: var(--sf-accent);
            background: transparent;
        }
        .btn-sf-solid {
            background: var(--sf-accent);
            color: #fff;
            border: 1.5px solid var(--sf-accent);
        }
        .btn-sf-solid:hover, .btn-sf-outline:hover {
            opacity: 0.92;
            color: inherit;
        }

        .sf-cart-link {
            position: relative;
            color: var(--sf-text);
            font-size: 1.25rem;
            text-decoration: none;
        }
        .sf-cart-badge {
            position: absolute;
            top: -8px;
            right: -10px;
            background: var(--sf-accent);
            color: #fff;
            font-size: 0.65rem;
            font-weight: 700;
            min-width: 18px;
            height: 18px;
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sf-nav {
            background: var(--sf-nav-bg);
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .sf-nav .nav-link {
            color: rgba(255,255,255,0.88) !important;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 0.85rem 1rem !important;
            text-decoration: none;
            letter-spacing: 0.02em;
            transition: color 0.2s;
        }
        .sf-nav .nav-link:hover,
        .sf-nav .nav-link.active {
            color: var(--sf-accent-glow) !important;
        }

        .sf-main {
            min-height: 50vh;
        }

        .sf-footer {
            background: var(--sf-footer-bg);
            color: rgba(255,255,255,0.88);
            padding: 3.5rem 0 1.5rem;
            margin-top: 3rem;
        }
        .sf-footer h5 {
            color: #fff;
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        .sf-footer p, .sf-footer li { color: rgba(255,255,255,0.72); font-size: 0.9rem; }
        .sf-footer a {
            color: rgba(255,255,255,0.85);
            text-decoration: none;
        }
        .sf-footer a:hover { color: var(--sf-accent-glow); }
        .sf-footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.12);
            margin-top: 2rem;
            padding-top: 1.25rem;
            text-align: center;
            font-size: 0.85rem;
            color: rgba(255,255,255,0.55);
        }

        .sf-social a {
            display: inline-flex;
            width: 36px;
            height: 36px;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: rgba(255,255,255,0.08);
            color: #fff;
            margin-right: 0.5rem;
            text-decoration: none;
        }
        .sf-social a:hover { background: var(--sf-accent); }

        .sf-newsletter .form-control {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            color: #fff;
            border-radius: 999px 0 0 999px;
        }
        .sf-newsletter .btn {
            border-radius: 0 999px 999px 0;
            background: var(--sf-accent);
            border: none;
            color: #fff;
            padding: 0 1.25rem;
        }

        .btn-accent {
            background: linear-gradient(135deg, var(--sf-accent), var(--sf-secondary)) !important;
            border: none !important;
            color: #fff !important;
        }
        .btn-outline-accent {
            border: 2px solid var(--sf-accent) !important;
            color: var(--sf-accent) !important;
            background: transparent !important;
        }

        .card, .product-card, .category-card {
            background: var(--sf-card-bg);
            border-color: var(--sf-border);
        }

        #sfMobileNav {
            display: none;
            background: var(--sf-nav-bg);
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        #sfMobileNav.show { display: block; }
        #sfMobileNav a {
            display: block;
            padding: 0.85rem 1rem;
            color: rgba(255,255,255,0.9);
            text-decoration: none;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }

        @media (max-width: 991.98px) {
            .sf-search { margin-top: 1rem; max-width: 100%; }
        }

        /* Shopify-style page content (homepage, products, etc.) */
        .neon-glow, .subtitle-glow {
            text-shadow: none !important;
            color: var(--sf-text) !important;
        }
        .hero-section {
            background: linear-gradient(135deg, var(--sf-accent), var(--sf-secondary));
            color: #fff;
            padding: 4rem 0;
        }
        .hero-section .hero-subtitle,
        .hero-section .feature-item { color: rgba(255,255,255,0.92); }
        .hero-title { font-family: var(--font-heading); letter-spacing: -0.02em; }
        .section-title { font-family: var(--font-heading); font-weight: 700; }
        .categories-section, .products-section {
            padding: 3.5rem 0;
            background: var(--sf-body-bg);
        }
        .category-card, .product-card {
            border: 1px solid var(--sf-border);
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
            height: 100%;
        }
        .category-card:hover, .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(0,0,0,0.08);
        }
        .product-image img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }
        .cta-section { padding: 3rem 0; }
        .cta-card {
            background: var(--sf-card-bg);
            border: 1px solid var(--sf-border);
            border-radius: 16px;
            padding: 2.5rem;
            text-align: center;
        }
        .products-page .theme-card {
            border: 1px solid var(--sf-border);
            border-radius: 12px;
            overflow: hidden;
        }
        .products-page .page-header h1 { font-family: var(--font-heading); }
    </style>
</head>
<body>
    <a href="#main-content" class="visually-hidden-focusable skip-link">Skip to main content</a>

    <div class="sf-announcement">{{ $theme['announcement'] ?? 'Welcome to our store' }}</div>

    <div class="sf-topbar d-none d-md-block">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    @if(filled($contactPhone))
                        <a href="tel:{{ $telHref }}"><i class="fa-solid fa-phone me-1"></i>{{ $contactPhone }}</a>
                    @endif
                    @if(filled($contactEmail))
                        <a class="ms-3" href="mailto:{{ $contactEmail }}"><i class="fa-solid fa-envelope me-1"></i>{{ $contactEmail }}</a>
                    @endif
                </div>
                <div>
                    <a href="#" class="me-3"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="me-3"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </div>

    <header class="sf-header">
        <div class="container py-3">
            <div class="row align-items-center g-3">
                <div class="col-lg-3 col-8">
                    <a class="sf-brand d-flex align-items-center gap-2" href="{{ route('home.index') }}">
                        <img src="{{ asset('logo.png') }}" alt="{{ $storeName }}" style="height:42px;width:auto;max-width:120px;object-fit:contain;">
                        <span>{{ $storeName }}</span>
                    </a>
                </div>
                <div class="col-lg-6 order-lg-2 order-3 col-12">
                    <form class="sf-search" action="{{ route('products.index') }}" method="GET" role="search">
                        <input type="text" name="search" placeholder="Search products, brands, categories..." value="{{ request('search') }}" aria-label="Search products">
                        <button type="submit" aria-label="Search"><i class="fa-solid fa-search"></i></button>
                    </form>
                </div>
                <div class="col-lg-3 col-4 order-lg-3 order-2">
                    <div class="sf-header-actions d-flex align-items-center justify-content-end gap-2">
                        @auth
                            <div class="dropdown d-none d-md-block">
                                <a class="btn-sf btn-sf-outline dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                    <i class="fa-solid fa-user"></i> {{ Str::limit(Auth::user()->name, 12) }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="{{ route('profile') }}">Profile</a></li>
                                    <li><a class="dropdown-item" href="{{ route('orders.index') }}">My Orders</a></li>
                                    @if(auth()->user()->role === 'admin')
                                        <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Admin</a></li>
                                    @endif
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a></li>
                                </ul>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="btn-sf btn-sf-outline d-none d-md-inline-flex">Login</a>
                            <a href="{{ route('register') }}" class="btn-sf btn-sf-solid d-none d-md-inline-flex">Sign up</a>
                        @endauth
                        <a href="{{ route('cart.index') }}" class="sf-cart-link" aria-label="Cart">
                            <i class="fa-solid fa-shopping-bag"></i>
                            <span class="sf-cart-badge" id="cart-count">0</span>
                        </a>
                        <button class="btn btn-link d-lg-none text-decoration-none p-0 ms-1" type="button" id="sfMenuToggle" aria-label="Menu">
                            <i class="fa-solid fa-bars fa-lg" style="color:var(--sf-text)"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <nav class="sf-nav d-none d-lg-block" aria-label="Main">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-center">
                <a href="{{ route('home.index') }}" class="nav-link {{ request()->routeIs('home.index') ? 'active' : '' }}">Home</a>
                <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">Shop All</a>
                @foreach($storefrontCategories ?? [] as $category)
                    <a href="{{ route('products.index', ['category' => $category->slug]) }}"
                       class="nav-link {{ request('category') == $category->slug ? 'active' : '' }}">{{ $category->name }}</a>
                @endforeach
                @auth
                    <a href="{{ route('orders.index') }}" class="nav-link">Orders</a>
                @endauth
            </div>
        </div>
    </nav>

    <div id="sfMobileNav" class="d-lg-none">
        <a href="{{ route('home.index') }}">Home</a>
        <a href="{{ route('products.index') }}">Shop All</a>
        @foreach($storefrontCategories ?? [] as $category)
            <a href="{{ route('products.index', ['category' => $category->slug]) }}">{{ $category->name }}</a>
        @endforeach
        @auth
            <a href="{{ route('profile') }}">Profile</a>
            <a href="{{ route('orders.index') }}">My Orders</a>
        @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Sign up</a>
        @endauth
    </div>

    <main class="sf-main" id="main-content" tabindex="-1">
        @yield('content')
    </main>

    <footer class="sf-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <h5>{{ $storeName }} — {{ $themeLabel }}</h5>
                    <p>Shop premium products with a Shopify-grade experience. Secure checkout, fast delivery, and curated collections for every style.</p>
                    <div class="sf-social mt-3">
                        <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h5>Shop</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('home.index') }}">Home</a></li>
                        <li class="mb-2"><a href="{{ route('products.index') }}">All Products</a></li>
                        <li class="mb-2"><a href="{{ route('cart.index') }}">Cart</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5>Support</h5>
                    <ul class="list-unstyled">
                        @if(filled($contactPhone))<li class="mb-2"><i class="fa-solid fa-phone me-2"></i>{{ $contactPhone }}</li>@endif
                        @if(filled($contactEmail))<li class="mb-2"><i class="fa-solid fa-envelope me-2"></i>{{ $contactEmail }}</li>@endif
                        <li class="mb-2"><i class="fa-solid fa-truck me-2"></i>Free shipping ₹999+</li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5>Newsletter</h5>
                    <p>Get new arrivals and exclusive offers.</p>
                    <div class="input-group sf-newsletter">
                        <input type="email" class="form-control" placeholder="Your email">
                        <button class="btn" type="button"><i class="fa-solid fa-paper-plane"></i></button>
                    </div>
                </div>
            </div>
            <div class="sf-footer-bottom">
                &copy; {{ date('Y') }} {{ $storeName }}. Powered by VergeFlow.
            </div>
        </div>
    </footer>

    @include('layouts.partials.storefront-core-scripts')
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
    <script>
        document.getElementById('sfMenuToggle')?.addEventListener('click', function() {
            document.getElementById('sfMobileNav')?.classList.toggle('show');
        });
        function updateCartCount() {
            fetch('{{ route("cart.count") }}')
                .then(r => r.json())
                .then(d => { const el = document.getElementById('cart-count'); if (el) el.textContent = d.count; })
                .catch(() => {});
        }
        updateCartCount();
        setInterval(updateCartCount, 8000);
    </script>
</body>
</html>
