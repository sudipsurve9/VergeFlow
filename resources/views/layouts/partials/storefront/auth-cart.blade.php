<div class="sf-header-actions d-flex align-items-center gap-2">
    @auth
        <div class="dropdown d-none d-md-block">
            <a class="btn btn-sm btn-outline-secondary dropdown-toggle" href="#" data-bs-toggle="dropdown">
                <i class="fa-solid fa-user"></i> {{ Str::limit(Auth::user()->name, 12) }}
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('profile') }}">Profile</a></li>
                <li><a class="dropdown-item" href="{{ route('orders.index') }}">My Orders</a></li>
                @if(auth()->user()->role === 'admin')
                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Admin</a></li>
                @endif
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a></li>
            </ul>
        </div>
    @else
        <a href="{{ route('login') }}" class="d-none d-md-inline text-decoration-none">Login</a>
        <a href="{{ route('register') }}" class="btn btn-sm btn-accent d-none d-md-inline-flex">Sign up</a>
    @endauth
    <a href="{{ route('cart.index') }}" class="sf-cart-link" aria-label="Cart">
        <i class="fa-solid fa-shopping-bag"></i>
        <span class="sf-cart-badge" id="cart-count">0</span>
    </a>
    @if($showMenuToggle ?? true)
        <button class="btn btn-link d-lg-none text-decoration-none p-0" type="button" id="sfMenuToggle" aria-label="Menu">
            <i class="fa-solid fa-bars fa-lg"></i>
        </button>
    @endif
</div>
