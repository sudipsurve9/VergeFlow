<?php

$base = dirname(__DIR__) . '/resources/views/storefront/products';
$sidebar = file_get_contents("$base/sidebar-grid.blade.php");

$variants = [
    'full-width-grid' => [
        'find' => '<div class="col-lg-3 mb-4">',
        'replace' => '<div class="col-lg-3 mb-4 d-none">',
        'header' => '<div class="sf-prod-page sf-prod-page--full">',
    ],
    'dark-grid' => [
        'wrap' => '<div class="sf-prod-page sf-prod-page--dark" style="background:#0a0a12;color:#fff;padding:2rem 0;border-radius:12px;">',
        'wrap_end' => '</div>',
    ],
    'minimal-list-page' => [
        'find' => '<div class="col-lg-3 mb-4">',
        'replace' => '<div class="col-lg-3 mb-4 d-none">',
        'extra_class' => 'sf-prod-page--minimal',
    ],
    'aisle-list-page' => [
        'find' => 'col-lg-3 col-md-4 col-sm-6 mb-4',
        'replace' => 'col-12 mb-2',
        'find2' => '<div class="col-lg-3 mb-4">',
        'replace2' => '<div class="col-lg-3 mb-4 d-none">',
    ],
    'luxury-gallery' => [
        'find' => 'col-lg-3 col-md-4 col-sm-6 mb-4',
        'replace' => 'col-lg-6 mb-5',
        'find2' => '<div class="col-lg-3 mb-4">',
        'replace2' => '<div class="col-lg-3 mb-4 d-none">',
    ],
    'menu-page' => [
        'find' => '<div class="col-lg-3 mb-4">',
        'replace' => '<div class="col-lg-3 mb-4 d-none">',
        'prepend' => '<div class="sf-prod-page sf-prod-page--menu"><h2 class="text-center mb-4" style="font-family:var(--font-heading)">Our Menu</h2>',
        'append' => '</div>',
    ],
];

foreach ($variants as $name => $ops) {
    $content = $sidebar;
    if (isset($ops['find'], $ops['replace'])) {
        $content = str_replace($ops['find'], $ops['replace'], $content);
    }
    if (isset($ops['find2'], $ops['replace2'])) {
        $content = str_replace($ops['find2'], $ops['replace2'], $content);
    }
    if (isset($ops['wrap'])) {
        $content = $ops['wrap'] . $content . ($ops['wrap_end'] ?? '');
    }
    if (isset($ops['prepend'])) {
        $content = $ops['prepend'] . $content;
    }
    if (isset($ops['append'])) {
        $content .= $ops['append'];
    }
    file_put_contents("$base/$name.blade.php", $content);
    echo "Created $name.blade.php\n";
}

// Map config products_page aliases to existing files
$map = [
    'narrow-grid' => 'sidebar-grid',
    'filter-top-grid' => 'full-width-grid',
    'sidebar-wide' => 'sidebar-grid',
    'compact-grid' => 'full-width-grid',
    'green-grid' => 'full-width-grid',
    'minimal-grid' => 'minimal-list-page',
    'street-grid' => 'dark-grid',
    'narrow-editorial' => 'luxury-gallery',
    'kids-grid' => 'full-width-grid',
    'story-grid' => 'sidebar-grid',
];

$configPath = dirname(__DIR__) . '/config/storefront-pages.php';
$config = file_get_contents($configPath);
foreach ($map as $from => $to) {
    // keep config keys as-is; variants are separate blade files copied from aliases
    $src = "$base/$to.blade.php";
    if (file_exists($src)) {
        copy($src, "$base/$from.blade.php");
        echo "Aliased $from from $to\n";
    }
}

echo "Done\n";
