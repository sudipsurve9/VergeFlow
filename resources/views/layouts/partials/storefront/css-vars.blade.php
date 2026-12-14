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
    body { font-family: var(--font-body); background: var(--sf-body-bg); color: var(--sf-text); min-height: 100vh; }
    h1,h2,h3,h4,h5,.sf-brand { font-family: var(--font-heading); }
    .btn-accent { background: linear-gradient(135deg, var(--sf-accent), var(--sf-secondary)) !important; border: none !important; color: #fff !important; }
    .btn-outline-accent { border: 2px solid var(--sf-accent) !important; color: var(--sf-accent) !important; background: transparent !important; }
    .card, .product-card, .category-card { background: var(--sf-card-bg); border-color: var(--sf-border); }
    .neon-glow, .subtitle-glow { text-shadow: none !important; color: var(--sf-text) !important; }
    .hero-title, .section-title { font-family: var(--font-heading); }
    .category-card, .product-card { transition: transform .2s, box-shadow .2s; }
    .category-card:hover, .product-card:hover { transform: translateY(-3px); box-shadow: 0 10px 28px rgba(0,0,0,.08); }
    .product-image img { width: 100%; height: 220px; object-fit: cover; }
    .sf-search input { width: 100%; background: var(--sf-card-bg); color: var(--sf-text); border: 1px solid var(--sf-border); }
    .sf-search input:focus { outline: none; border-color: var(--sf-accent); }
    .sf-search button { border: none; background: var(--sf-accent); color: #fff; cursor: pointer; }
    .sf-cart-link { position: relative; color: var(--sf-text); text-decoration: none; }
    .sf-cart-badge { position: absolute; top: -8px; right: -10px; background: var(--sf-accent); color: #fff; font-size: .65rem; font-weight: 700; min-width: 18px; height: 18px; border-radius: 999px; display: flex; align-items: center; justify-content: center; }
    #sfMobileNav { display: none; }
    #sfMobileNav.show { display: block; }
</style>
