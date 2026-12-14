@include('layouts.partials.storefront-core-scripts')
<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
<script>
    document.getElementById('sfMenuToggle')?.addEventListener('click', function() {
        document.getElementById('sfMobileNav')?.classList.toggle('show');
    });
    function updateCartCount() {
        fetch('{{ route("cart.count") }}')
            .then(r => r.json())
            .then(d => { document.querySelectorAll('#cart-count').forEach(el => el.textContent = d.count); })
            .catch(() => {});
    }
    updateCartCount();
    setInterval(updateCartCount, 8000);
</script>
@stack('theme-scripts')
