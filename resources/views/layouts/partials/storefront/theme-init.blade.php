@php
    $themeKey = $themeKey ?? 'default';
    $theme = config("storefront-themes.{$themeKey}", config('storefront-themes.default'));
    $c = $theme['colors'];
    $storeName = config('app.name', 'VergeFlow');
    $themeLabel = $theme['label'] ?? ucfirst($themeKey);
@endphp
