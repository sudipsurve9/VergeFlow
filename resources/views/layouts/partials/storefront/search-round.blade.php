<form class="sf-search sf-search-round" action="{{ route('products.index') }}" method="GET" role="search">
    <input type="text" name="search" placeholder="{{ $placeholder ?? 'Search products...' }}" value="{{ request('search') }}" aria-label="Search products">
    <button type="submit" aria-label="Search"><i class="fa-solid fa-search"></i></button>
</form>
