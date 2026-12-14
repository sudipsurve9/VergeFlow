<section class="sf-cta sf-cta--{{ $pageThemeKey }}">
    <div class="container">
        <h2>Ready to shop?</h2>
        <p>Browse the full catalog at {{ $storeLabel }}</p>
        <div class="d-flex gap-2 justify-content-center flex-wrap">
            <a href="{{ route('products.index') }}" class="btn btn-accent btn-lg">Shop all</a>
            @guest<a href="{{ route('register') }}" class="btn btn-outline-accent btn-lg">Create account</a>@endguest
        </div>
    </div>
</section>
