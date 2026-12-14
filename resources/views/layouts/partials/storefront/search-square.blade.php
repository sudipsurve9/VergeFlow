<form class="sf-search sf-search-square" action="{{ route('products.index') }}" method="GET" role="search">
    <input type="text" name="search" placeholder="{{ $placeholder ?? 'Search store...' }}" value="{{ request('search') }}" aria-label="Search products">
    <button type="submit" aria-label="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
</form>
