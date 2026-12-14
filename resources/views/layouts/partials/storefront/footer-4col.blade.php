<footer class="sf-footer sf-footer-4col">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <h5>{{ $storeName }}</h5>
                <p>{{ $tagline ?? 'Premium products, secure checkout, fast delivery.' }}</p>
            </div>
            <div class="col-lg-2 col-md-6">
                <h5>Shop</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ route('home.index') }}">Home</a></li>
                    <li><a href="{{ route('products.index') }}">All Products</a></li>
                    <li><a href="{{ route('cart.index') }}">Cart</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5>Support</h5>
                <ul class="list-unstyled">
                    @if(filled($contactPhone))<li><i class="fa-solid fa-phone me-2"></i>{{ $contactPhone }}</li>@endif
                    @if(filled($contactEmail))<li><i class="fa-solid fa-envelope me-2"></i>{{ $contactEmail }}</li>@endif
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5>Newsletter</h5>
                <div class="input-group">
                    <input type="email" class="form-control" placeholder="Email">
                    <button class="btn btn-accent" type="button"><i class="fa-solid fa-paper-plane"></i></button>
                </div>
            </div>
        </div>
        <div class="sf-footer-bottom">&copy; {{ date('Y') }} {{ $storeName }}. Powered by VergeFlow.</div>
    </div>
</footer>
