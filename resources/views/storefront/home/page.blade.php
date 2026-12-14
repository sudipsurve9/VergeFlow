@include('storefront.partials.home.styles')
<div class="sf-home sf-home--{{ $pageThemeKey ?? 'default' }}">
    @include('storefront.partials.home.heroes.'.($pagePreset['hero'] ?? 'shopify-split'))
    @if(($homeCategories ?? collect())->isNotEmpty())
        @include('storefront.partials.home.categories.'.($pagePreset['categories'] ?? 'icon-grid'))
    @endif
    @if(($homeProducts ?? collect())->isNotEmpty())
        @include('storefront.partials.home.products.'.($pagePreset['products'] ?? 'card-grid-4'))
    @endif
    @include('storefront.partials.home.cta')
</div>
