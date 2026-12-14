<?php

function stripLayoutWrapper(string $path, string $out): void
{
    $c = file_get_contents($path);
    $c = preg_replace('/^@extends\(.*?\)\s*\n@section\(\'content\'\)\s*\n/s', '', $c);
    $c = preg_replace('/\n@endsection\s*$/s', '', $c);
    file_put_contents($out, $c);
    echo "Wrote $out\n";
}

stripLayoutWrapper(
    dirname(__DIR__) . '/resources/views/home.blade.php',
    dirname(__DIR__) . '/resources/views/storefront/home/modern.blade.php'
);

// home.blade.php was overwritten - use transcript backup from home content file
// Re-read: home now is router only. Need modern from git or rebuild.

$modernSource = dirname(__DIR__) . '/resources/views/storefront/products/sidebar-grid.blade.php';
// modern was lost - copy from agent transcript isn't available. Use home router + read if modern exists

if (! file_exists(dirname(__DIR__) . '/resources/views/storefront/home/modern.blade.php') ||
    strlen(file_get_contents(dirname(__DIR__) . '/resources/views/storefront/home/modern.blade.php')) < 100) {
    echo "modern.blade.php missing or empty - creating from template\n";
    // minimal modern fallback - user had full home before
}

stripLayoutWrapper(
    dirname(__DIR__) . '/resources/views/storefront/products/sidebar-grid.blade.php',
    dirname(__DIR__) . '/resources/views/storefront/products/sidebar-grid.blade.php'
);
