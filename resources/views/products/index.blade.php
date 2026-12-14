@extends($layout)

@section('content')
@php
    $pageThemeKey = $themeKey ?? \App\Services\ThemeLayoutResolver::layoutToThemeKey($layout ?? null);
    $productsPage = config("storefront-pages.{$pageThemeKey}.products_page", 'sidebar-grid');
@endphp
@includeFirst(["storefront.products.{$productsPage}", 'storefront.products.sidebar-grid'])
@endsection
