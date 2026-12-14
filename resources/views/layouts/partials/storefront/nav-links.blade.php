<a href="{{ route('home.index') }}" class="{{ $class ?? 'nav-link' }} {{ request()->routeIs('home.index') ? 'active' : '' }}">Home</a>
<a href="{{ route('products.index') }}" class="{{ $class ?? 'nav-link' }} {{ request()->routeIs('products.*') ? 'active' : '' }}">Shop All</a>
@foreach($storefrontCategories ?? [] as $category)
    <a href="{{ route('products.index', ['category' => $category->slug]) }}"
       class="{{ $class ?? 'nav-link' }} {{ request('category') == $category->slug ? 'active' : '' }}">{{ $category->name }}</a>
@endforeach
@auth
    <a href="{{ route('orders.index') }}" class="{{ $class ?? 'nav-link' }}">Orders</a>
@endauth
