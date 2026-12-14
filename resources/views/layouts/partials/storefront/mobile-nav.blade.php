<div id="sfMobileNav" class="sf-mobile-nav d-lg-none">
    @include('layouts.partials.storefront.nav-links', ['class' => 'mobile-link'])
    @guest
        <a href="{{ route('login') }}" class="mobile-link">Login</a>
        <a href="{{ route('register') }}" class="mobile-link">Sign up</a>
    @else
        <a href="{{ route('profile') }}" class="mobile-link">Profile</a>
    @endguest
</div>
