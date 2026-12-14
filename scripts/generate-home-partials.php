<?php

$base = dirname(__DIR__) . '/resources/views/storefront/partials/home';

$catLoop = <<<'BLADE'
<section class="container"><div class="sf-section-head"><h2>Categories</h2></div><div class="CLASS">@foreach($homeCategories as $category)<a href="{{ route('products.index', ['category' => $category->slug]) }}">{{ $category->name }} <small>({{ $category->products_count }})</small></a>@endforeach</div></section>
BLADE;

$cats = [
    'icon-grid' => 'sf-cats-icon-grid', 'elegant-list' => 'sf-cats-elegant', 'horizontal-pills' => 'sf-cats-pills',
    'tile-mosaic' => 'sf-cats-mosaic', 'neon-chips' => 'sf-cats-neon', 'room-blocks' => 'sf-cats-rooms',
    'tab-row' => 'sf-cats-tabs', 'eco-circles' => 'sf-cats-eco', 'soft-pills' => 'sf-cats-soft',
    'street-tags' => 'sf-cats-street', 'vintage-links' => 'sf-cats-vintage', 'bubble-buttons' => 'sf-cats-bubbles',
    'aisle-list' => 'sf-cats-aisle', 'handmade-grid' => 'sf-cats-handmade', 'luxury-line' => 'sf-cats-luxury',
    'text-links' => 'sf-cats-text', 'menu-board' => 'sf-cats-menu',
];

$prodLoop = <<<'BLADE'
<section class="container"><div class="sf-section-head"><h2>Featured</h2><p>Handpicked for you</p></div><div class="CLASS">@foreach($homeProducts as $product)@include('storefront.partials.home.product-item', ['product' => $product, 'style' => 'STYLE'])@endforeach</div></section>
BLADE;

$prods = [
    'card-grid-4' => ['sf-prods-grid-4', 'grid'],
    'editorial-2' => ['sf-prods-editorial-2', 'editorial'],
    'lookbook-row' => ['sf-prods-lookbook', 'lookbook'],
    'dense-grid' => ['sf-prods-dense', 'dense'],
    'neon-cards-3' => ['sf-prods-neon-3', 'neon'],
    'spacious-2' => ['sf-prods-spacious-2', 'spacious'],
    'horizontal-spec' => ['sf-prods-horizontal', 'horizontal'],
    'eco-cards' => ['sf-prods-eco', 'eco'],
    'beauty-carousel' => ['sf-prods-beauty', 'beauty'],
    'masonry-grid' => ['sf-prods-masonry', 'masonry'],
    'boutique-2' => ['sf-prods-boutique-2', 'boutique'],
    'kids-round' => ['sf-prods-kids', 'kids'],
    'price-list' => ['sf-prods-list', 'list'],
    'craft-cards' => ['sf-prods-craft', 'craft'],
    'luxury-showcase' => ['sf-prods-luxury', 'luxury'],
    'minimal-list' => ['sf-prods-minimal', 'minimal'],
    'menu-items' => ['sf-prods-menu', 'menu'],
];

$heroes = [
    'shopify-split' => '<section class="sf-hero-split"><div class="container"><div class="sf-hero-split__visual"><i class="fa-solid fa-bag-shopping"></i></div><div><h1>{{ $pagePreset[\'hero_title\'] }}</h1><p>{{ $pagePreset[\'hero_subtitle\'] }}</p><a href="{{ route(\'products.index\') }}" class="btn btn-accent btn-lg mt-3">Shop now</a></div></div></section>',
    'editorial-center' => '<section class="sf-hero-editorial"><div class="container"><h1>{{ $pagePreset[\'hero_title\'] }}</h1><p class="lead">{{ $pagePreset[\'hero_subtitle\'] }}</p></div></section>',
    'fullscreen-image' => '<section class="sf-hero-fullscreen"><div class="container"><h1>{{ $pagePreset[\'hero_title\'] }}</h1><p>{{ $pagePreset[\'hero_subtitle\'] }}</p><a href="{{ route(\'products.index\') }}" class="btn btn-light btn-lg mt-3">Explore</a></div></section>',
    'promo-stack' => '<section class="sf-hero-promo"><div class="container"><div class="promo-box">{{ $theme[\'announcement\'] ?? \'Sale live now\' }}</div><h1>{{ $pagePreset[\'hero_title\'] }}</h1><p>{{ $pagePreset[\'hero_subtitle\'] }}</p></div></section>',
    'dark-neon' => '<section class="sf-hero-neon"><div class="container text-center"><h1>{{ $pagePreset[\'hero_title\'] }}</h1><p>{{ $pagePreset[\'hero_subtitle\'] }}</p></div></section>',
    'room-showcase' => '<section class="sf-hero-room"><div class="container"><h1>{{ $pagePreset[\'hero_title\'] }}</h1><p>{{ $pagePreset[\'hero_subtitle\'] }}</p><div class="room-visual"></div></div></section>',
    'tech-spec' => '<section class="sf-hero-tech"><div class="container"><div><h1>{{ $pagePreset[\'hero_title\'] }}</h1><p>{{ $pagePreset[\'hero_subtitle\'] }}</p></div><div class="spec-icons"><span><i class="fa-solid fa-microchip"></i> Fast</span><span><i class="fa-solid fa-shield"></i> Secure</span><span><i class="fa-solid fa-truck"></i> Ship</span></div></div></section>',
    'eco-wave' => '<section class="sf-hero-eco"><div class="container text-center"><h1>{{ $pagePreset[\'hero_title\'] }}</h1><p>{{ $pagePreset[\'hero_subtitle\'] }}</p></div></section>',
    'soft-gradient' => '<section class="sf-hero-beauty"><div class="container"><h1>{{ $pagePreset[\'hero_title\'] }}</h1><p>{{ $pagePreset[\'hero_subtitle\'] }}</p></div></section>',
    'street-bold' => '<section class="sf-hero-street"><div class="container"><h1>{{ $pagePreset[\'hero_title\'] }}</h1><p class="mt-3">{{ $pagePreset[\'hero_subtitle\'] }}</p></div></section>',
    'vintage-minimal' => '<section class="sf-hero-vintage"><div class="container"><h1>{{ $storeLabel }}</h1><p>{{ $pagePreset[\'hero_subtitle\'] }}</p></div></section>',
    'playful-rainbow' => '<section class="sf-hero-kids"><div class="container"><h1><i class="fa-solid fa-star me-2"></i>{{ $pagePreset[\'hero_title\'] }}</h1><p>{{ $pagePreset[\'hero_subtitle\'] }}</p></div></section>',
    'deals-banner' => '<section class="sf-hero-deals"><div class="container"><h1>{{ $pagePreset[\'hero_title\'] }}</h1><p class="mb-0">{{ $pagePreset[\'hero_subtitle\'] }}</p></div></section>',
    'artisan-story' => '<section class="sf-hero-artisan"><div class="container"><blockquote>{{ $pagePreset[\'hero_subtitle\'] }}</blockquote><div><h1>{{ $pagePreset[\'hero_title\'] }}</h1><a href="{{ route(\'products.index\') }}" class="btn btn-accent mt-2">Shop crafts</a></div></div></section>',
    'gold-cinematic' => '<section class="sf-hero-luxury"><div><h1>Exclusive</h1><p>{{ $pagePreset[\'hero_title\'] }}</p></div></section>',
    'ultra-minimal' => '<section class="sf-hero-minimal container"><h1>{{ $pagePreset[\'hero_title\'] }}</h1><p>{{ $pagePreset[\'hero_subtitle\'] }}</p></section>',
    'restaurant-menu' => '<section class="sf-hero-menu"><div class="container"><h1>{{ $storeLabel }}</h1><p>{{ $pagePreset[\'hero_subtitle\'] }}</p></div></section>',
];

foreach (['heroes', 'categories', 'products'] as $sub) {
    $d = "$base/$sub";
    if (! is_dir($d)) {
        mkdir($d, 0777, true);
    }
}

foreach ($heroes as $name => $html) {
    file_put_contents("$base/heroes/$name.blade.php", $html);
}

foreach ($cats as $name => $class) {
    if ($name === 'icon-grid') {
        $html = <<<'BLADE'
<section class="container"><div class="sf-section-head"><h2>Shop by category</h2></div><div class="sf-cats-icon-grid">@foreach($homeCategories as $category)<a href="{{ route('products.index', ['category' => $category->slug]) }}"><i class="fa-solid fa-tag"></i>{{ $category->name }}</a>@endforeach</div></section>
BLADE;
    } else {
        $html = str_replace('CLASS', $class, $catLoop);
    }
    file_put_contents("$base/categories/$name.blade.php", $html);
}

foreach ($prods as $name => [$class, $style]) {
    $html = str_replace(['CLASS', 'STYLE'], [$class, $style], $prodLoop);
    file_put_contents("$base/products/$name.blade.php", $html);
}

echo 'Generated '.count($heroes).' heroes, '.count($cats).' categories, '.count($prods)." products\n";
