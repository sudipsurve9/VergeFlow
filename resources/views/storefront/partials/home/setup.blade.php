@php
    $homeCategories = $categories ?? collect();
    $homeProducts = $featuredProducts ?? collect();
    if ($homeCategories->isEmpty()) {
        try {
            $homeCategories = \App\Models\Category::withCount('products')->take(8)->get();
        } catch (\Throwable $e) {
            $homeCategories = collect();
        }
    }
    if ($homeProducts->isEmpty()) {
        try {
            $homeProducts = \App\Models\Product::with('category')->where('is_featured', 1)->take(8)->get();
        } catch (\Throwable $e) {
            $homeProducts = collect();
        }
    }
    $pageThemeKey = $themeKey ?? \App\Services\ThemeLayoutResolver::layoutToThemeKey($layout ?? null);
    $pagePreset = config("storefront-pages.{$pageThemeKey}", config('storefront-pages.default'));
    $storeLabel = config('app.name', 'VergeFlow');
@endphp
