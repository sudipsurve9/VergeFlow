<div class="welcome-container" role="main" aria-label="Homepage">

    <section class="hero-section banner-theme" aria-label="Hero section">
        <div class="container">
            <div class="hero-content hero-content-centered">
                <div class="hero-visual" aria-hidden="true">
                    <div class="hero-image"><i class="fas fa-trophy"></i></div>
                </div>
                <h1 class="hero-title neon-glow">
                    <span class="hero-title-inner">
                        <i class="fas fa-warehouse" aria-hidden="true"></i>
                        <span>Welcome to {{ config('app.name', 'VergeFlow') }}</span>
                    </span>
                </h1>
                <p class="hero-subtitle">Your premier destination for authentic racing collectibles and premium motorsport merchandise</p>
                <div class="hero-features">
                    <div class="feature-item"><i class="fas fa-check-circle"></i><span>Authentic Products</span></div>
                    <div class="feature-item"><i class="fas fa-check-circle"></i><span>Premium Quality</span></div>
                    <div class="feature-item"><i class="fas fa-check-circle"></i><span>Fast Shipping</span></div>
                </div>
                <div class="hero-buttons">
                    <a href="{{ route('products.index') }}" class="btn btn-accent btn-lg hero-btn"><i class="fas fa-shopping-bag me-2"></i>Shop Now</a>
                    <a href="#categories-section" class="btn btn-outline-accent btn-lg hero-btn"><i class="fas fa-info-circle me-2"></i>Learn More</a>
                </div>
            </div>
        </div>
    </section>

    @if($categories->isNotEmpty())
    <section class="categories-section" id="categories-section" aria-label="Shop by category">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title neon-glow"><i class="fas fa-th-large me-2"></i>Shop by Category</h2>
                <p class="subtitle-glow">Explore our curated collections</p>
            </div>
            <div class="welcome-card-grid">
                @foreach($categories as $category)
                <div class="welcome-card-grid__item">
                    <div class="category-card theme-card">
                        <div class="category-image">
                            @if($category->image_url)
                                <img src="{{ $category->image_url }}" alt="{{ $category->name }}">
                            @else
                                <div class="card-placeholder"><i class="fas fa-tags"></i></div>
                            @endif
                        </div>
                        <div class="card-body-content">
                            <h5 class="product-title-glow">{{ $category->name }}</h5>
                            <p class="text-muted mb-3">{{ $category->products_count ?? 0 }} products</p>
                            <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="btn btn-accent btn-sm checkout-glow">View Products</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    @if($featuredProducts->isNotEmpty())
    <section class="products-section" aria-label="Featured products">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title neon-glow"><i class="fas fa-star me-2"></i>Featured Products</h2>
                <p class="subtitle-glow">Handpicked racing collectibles</p>
            </div>
            <div class="welcome-card-grid">
                @foreach($featuredProducts as $product)
                <div class="welcome-card-grid__item">
                    <div class="product-card theme-card">
                        <div class="product-image">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                        </div>
                        <div class="card-body-content">
                            <div class="category-glow">{{ $product->category->name ?? 'General' }}</div>
                            <h5 class="product-title product-title-glow">{{ $product->name }}</h5>
                            @if($product->description)
                                <p class="product-desc">{{ Str::limit($product->description, 80) }}</p>
                            @endif
                            <div class="product-price price-glow mb-3">
                                @if($product->sale_price)
                                    <span class="original-price">₹{{ number_format($product->price, 2) }}</span>
                                    ₹{{ number_format($product->sale_price, 2) }}
                                @else
                                    ₹{{ number_format($product->price, 2) }}
                                @endif
                            </div>
                            <div class="product-actions">
                                @if(!empty($product->slug))
                                    <a href="{{ route('products.show', ['product' => $product->slug]) }}" class="btn btn-accent btn-sm view-btn checkout-glow w-100">View</a>
                                @endif
                                @if($product->stock_quantity > 0)
                                    <button type="button" onclick="addToCart({{ $product->id }})" class="btn btn-outline-accent btn-sm add-btn w-100">
                                        <i class="fa-solid fa-cart-plus me-1"></i>Add to Cart
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <section class="why-choose-section" aria-label="Why choose us">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title neon-glow"><i class="fas fa-gem me-2"></i>Why Choose Us</h2>
                <p class="subtitle-glow">The {{ config('app.name', 'VergeFlow') }} difference</p>
            </div>
            <div class="row g-4 justify-content-center">
                @foreach([
                    ['icon' => 'fa-shield-alt', 'title' => 'Secure Shopping', 'text' => 'Encrypted checkout and protected payments'],
                    ['icon' => 'fa-shipping-fast', 'title' => 'Fast Delivery', 'text' => 'Quick dispatch on every order'],
                    ['icon' => 'fa-medal', 'title' => 'Authentic Products', 'text' => 'Genuine collectibles you can trust'],
                    ['icon' => 'fa-headset', 'title' => 'Expert Support', 'text' => 'Friendly help whenever you need it'],
                ] as $benefit)
                <div class="col-6 col-md-3">
                    <div class="benefit-card">
                        <div class="benefit-icon"><i class="fas {{ $benefit['icon'] }}"></i></div>
                        <h5 class="product-title-glow">{{ $benefit['title'] }}</h5>
                        <p class="text-muted mb-0">{{ $benefit['text'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="cta-section" aria-label="Call to action">
        <div class="container">
            <div class="cta-card theme-card">
                <h3 class="neon-glow">Ready to Start Your Collection?</h3>
                <p class="cta-subtitle">Shop premium products from {{ config('app.name', 'VergeFlow') }}</p>
                <div class="cta-buttons">
                    <a href="{{ route('products.index') }}" class="btn btn-accent btn-lg hero-btn"><i class="fas fa-shopping-cart me-2"></i>Browse All Products</a>
                    @guest
                    <a href="{{ route('register') }}" class="btn btn-outline-accent btn-lg hero-btn"><i class="fas fa-user-plus me-2"></i>Create Account</a>
                    @endguest
                </div>
            </div>
        </div>
    </section>

    <section class="newsletter-section-wrap" aria-label="Newsletter signup">
        <div class="container">
            <div class="newsletter-section">
                <div class="row align-items-center g-4">
                    <div class="col-lg-6 text-center text-lg-start">
                        <h3 class="neon-glow"><i class="fas fa-envelope me-2"></i>Stay in the Loop</h3>
                        <p class="text-muted mb-0">Subscribe for the latest racing collectibles and exclusive offers.</p>
                    </div>
                    <div class="col-lg-6">
                        <form class="newsletter-form" action="#" method="POST" aria-label="Newsletter subscription">
                            @csrf
                            <div class="input-group">
                                <input type="email" class="form-control" name="email" placeholder="Enter your email" required aria-label="Email address">
                                <button type="submit" class="btn btn-accent checkout-glow">Subscribe</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

<style>
.welcome-container { min-height: 100vh; }
.welcome-container .container, .welcome-container .hero-section { text-align: center; }
.welcome-container .hero-section .container { display: flex; justify-content: center; }
#main-content:has(.welcome-container) { padding-top: 0 !important; padding-bottom: 0 !important; }

.neon-glow { text-shadow: 0 0 4px var(--accent-color,#FFB300), 0 0 8px var(--accent-glow,#FF6A00); animation: neonPulse 3s infinite alternate; }
.subtitle-glow { color: var(--text-secondary,#bbb); font-size: 1.05rem; }
.product-title-glow { color: var(--accent-color,#FFB300); text-shadow: 0 0 8px var(--accent-glow,#FF6A00), 0 0 16px var(--accent-color,#FFB300); font-family: 'Orbitron',sans-serif; font-weight: 700; }
.price-glow { color: var(--text-primary,#fff); text-shadow: 0 0 8px var(--accent-color,#FFB300), 0 0 16px var(--accent-glow,#FF6A00); font-size: 1.15rem; font-weight: 900; }
.category-glow { color: var(--accent-color,#FFB300); font-weight: 600; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.35rem; }
.checkout-glow { box-shadow: 0 0 16px rgba(255,179,0,0.4); transition: box-shadow .2s, transform .2s; }
.checkout-glow:hover { box-shadow: 0 0 32px var(--accent-color,#FFB300), 0 0 64px var(--accent-glow,#FF6A00); }

@keyframes neonPulse { from { text-shadow: 0 0 4px var(--accent-color,#FFB300), 0 0 8px var(--accent-glow,#FF6A00); } to { text-shadow: 0 0 8px var(--accent-color,#FFB300), 0 0 16px var(--accent-glow,#FF6A00); } }
@keyframes float { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-12px); } }

.hero-section.banner-theme { background: linear-gradient(135deg,var(--accent-color,#FFB300),var(--accent-glow,#FF6A00)); color: #fff; padding: 4rem 0; overflow: hidden; }
.hero-content-centered { max-width: 820px; margin: 0 auto; display: flex; flex-direction: column; align-items: center; }
.hero-title { font-family: 'Orbitron',sans-serif; font-size: clamp(1.75rem,4vw,3rem); font-weight: bold; letter-spacing: 2px; width: 100%; }
.hero-title-inner { display: inline-flex; align-items: center; justify-content: center; gap: 0.75rem; flex-wrap: wrap; }
.hero-subtitle { font-size: 1.2rem; margin-bottom: 2rem; opacity: 0.9; max-width: 640px; line-height: 1.6; }
.hero-features { margin-bottom: 2rem; display: flex; flex-wrap: wrap; justify-content: center; gap: 0.75rem 1.5rem; width: 100%; }
.feature-item { display: inline-flex; align-items: center; gap: 0.5rem; font-weight: 500; color: rgba(255,255,255,0.92); }
.hero-buttons, .cta-buttons { display: flex; gap: 1rem; flex-wrap: wrap; align-items: center; justify-content: center; width: 100%; }
.hero-btn { min-height: 52px; padding: 0.875rem 1.75rem; display: inline-flex; align-items: center; justify-content: center; white-space: nowrap; }
.hero-section .btn-accent, .cta-section .btn-accent { background: #111 !important; border: 2px solid #111 !important; color: #fff !important; box-shadow: 0 6px 24px rgba(0,0,0,0.25); }
.hero-section .btn-accent:hover, .cta-section .btn-accent:hover { background: #222 !important; border-color: #222 !important; transform: translateY(-2px); }
.hero-section .btn-outline-accent, .cta-section .btn-outline-accent { border: 2px solid #fff; color: #fff; background: transparent; }
.hero-section .btn-outline-accent:hover, .cta-section .btn-outline-accent:hover { background: #fff; color: #111; border-color: #fff; }
.hero-visual { margin-bottom: 1.25rem; }
.hero-image { font-size: clamp(3rem,8vw,5rem); color: var(--accent-glow,#FF6A00); text-shadow: 0 0 30px var(--accent-color,#FFB300); animation: float 3s ease-in-out infinite; }

.section-header { margin-bottom: 2.5rem; }
.section-title { font-family: 'Orbitron',sans-serif; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 0.5rem; }
.categories-section, .products-section, .why-choose-section, .cta-section, .newsletter-section-wrap { padding: 3.5rem 0; background: var(--primary-bg,#181818); }
.newsletter-section-wrap { padding-bottom: 3.5rem; }

.welcome-card-grid { display: flex; flex-wrap: wrap; justify-content: center; gap: 1.5rem; max-width: 1200px; margin: 0 auto; }
.welcome-card-grid__item { flex: 0 1 260px; width: min(100%,280px); max-width: 280px; }

.category-card, .product-card, .benefit-card, .cta-card, .newsletter-section {
    background: var(--card-bg,#232323); border: 1px solid var(--border-color,#333); border-radius: 16px; transition: transform .3s, box-shadow .3s, border-color .3s;
}
.category-card, .product-card { overflow: hidden; height: 100%; display: flex; flex-direction: column; }
.category-card:hover, .product-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(255,179,0,0.2); border-color: var(--accent-color,#FFB300); }

.category-image, .product-image { height: 180px; overflow: hidden; display: flex; align-items: center; justify-content: center; background: var(--secondary-bg,#1a1a1a); }
.category-image img, .product-image img { width: 100%; height: 100%; object-fit: cover; }
.card-placeholder { font-size: 2.5rem; color: var(--accent-color,#FFB300); opacity: 0.6; }
.card-body-content { padding: 1.5rem; text-align: center; flex: 1; display: flex; flex-direction: column; }
.product-desc { color: var(--text-secondary,#bbb); font-size: 0.9rem; margin-bottom: 0.75rem; }
.original-price { text-decoration: line-through; color: var(--text-secondary,#bbb); font-size: 0.9rem; margin-right: 0.35rem; }
.product-actions { display: flex; flex-direction: column; gap: 0.5rem; margin-top: auto; }
.view-btn.btn-accent { background: linear-gradient(45deg,var(--accent-color,#FFB300),var(--accent-glow,#FF6A00)); color: #fff !important; border: none; border-radius: 30px; font-weight: 700; }
.add-btn.btn-outline-accent { border: 2px solid var(--accent-color,#FFB300); color: var(--accent-color,#FFB300) !important; border-radius: 30px; font-weight: 700; background: transparent; }
.add-btn.btn-outline-accent:hover { background: var(--accent-color,#FFB300); color: #181818 !important; box-shadow: 0 0 24px var(--accent-color,#FFB300); }
.icon-btn-glow:hover i { color: var(--accent-color,#FFB300) !important; text-shadow: 0 0 8px var(--accent-color,#FFB300), 0 0 16px var(--accent-glow,#FF6A00); }
.product-title { font-size: 1rem; margin-bottom: 0.5rem; }
.product-card { min-height: 420px; box-shadow: 0 4px 24px rgba(0,0,0,0.12); }
.category-card { box-shadow: 0 4px 24px rgba(0,0,0,0.12); }

.benefit-card { padding: 1.5rem 1rem; text-align: center; height: 100%; }
.benefit-card:hover { transform: translateY(-4px); border-color: var(--accent-color,#FFB300); }
.benefit-icon { width: 64px; height: 64px; margin: 0 auto 1rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg,var(--accent-color,#FFB300),var(--accent-glow,#FF6A00)); color: #fff; font-size: 1.5rem; box-shadow: 0 0 20px rgba(255,179,0,0.35); }

.cta-card { padding: 2.5rem 2rem; text-align: center; max-width: 720px; margin: 0 auto; }
.cta-subtitle { color: var(--text-secondary,#bbb); margin-bottom: 1.5rem; }
.newsletter-section { padding: 2rem; max-width: 960px; margin: 0 auto; }
.newsletter-form .form-control { background: var(--secondary-bg,#1a1a1a); border: 1px solid var(--border-color,#333); color: var(--text-primary,#fff); }

[data-theme="light"] .neon-glow, [data-theme="light"] .product-title-glow, [data-theme="light"] .price-glow, [data-theme="light"] .section-title { color: #FF6A00 !important; text-shadow: 0 1px 4px rgba(255,179,0,0.2); }
[data-theme="light"] .categories-section, [data-theme="light"] .products-section, [data-theme="light"] .why-choose-section, [data-theme="light"] .cta-section, [data-theme="light"] .newsletter-section-wrap { background: #fff; }
[data-theme="light"] .category-card, [data-theme="light"] .product-card, [data-theme="light"] .benefit-card, [data-theme="light"] .cta-card, [data-theme="light"] .newsletter-section { background: #f8f9fa; border-color: #eee; }
[data-theme="light"] .hero-section.banner-theme { background: linear-gradient(135deg,#ffb347,#ff6a00); }

@media (min-width: 768px) {
    .welcome-card-grid__item { flex: 0 1 240px; width: min(100%,260px); max-width: 260px; }
}
@media (min-width: 1200px) {
    .welcome-card-grid__item { flex: 0 1 260px; width: min(100%,280px); max-width: 280px; }
}
@media (max-width: 767.98px) {
    .hero-section.banner-theme { padding: 3rem 0; }
    .hero-buttons, .cta-buttons { flex-direction: column; align-items: center; }
    .hero-btn { width: min(100%,320px); }
    .welcome-card-grid__item { flex: 0 1 100%; max-width: 340px; }
    .category-image, .product-image { height: 160px; }
    .benefit-icon { width: 56px; height: 56px; font-size: 1.25rem; }
}
</style>

<script>
function addToCart(productId) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("cart.add") }}';
    ['_token','product_id','quantity'].forEach(function(name, i) {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = name;
        input.value = i === 0 ? '{{ csrf_token() }}' : (i === 1 ? productId : 1);
        form.appendChild(input);
    });
    document.body.appendChild(form);
    form.submit();
}
</script>
