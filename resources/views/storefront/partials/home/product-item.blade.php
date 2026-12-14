@props(['product', 'style' => 'grid'])
<article class="sf-prod sf-prod--{{ $style }}">
    <a href="{{ $product->slug ? route('products.show', $product->slug) : '#' }}" class="sf-prod__media">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
    </a>
    <div class="sf-prod__body">
        <p class="sf-prod__cat">{{ $product->category->name ?? 'General' }}</p>
        <h3 class="sf-prod__name"><a href="{{ $product->slug ? route('products.show', $product->slug) : '#' }}">{{ $product->name }}</a></h3>
        <div class="sf-prod__price">
            @if($product->sale_price)
                <s>₹{{ number_format($product->price, 0) }}</s>
                <strong>₹{{ number_format($product->sale_price, 0) }}</strong>
            @else
                <strong>₹{{ number_format($product->price, 0) }}</strong>
            @endif
        </div>
        @if($product->stock_quantity > 0)
            <form action="{{ route('cart.add') }}" method="POST" class="sf-prod__form">@csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="btn btn-accent btn-sm">Add to cart</button>
            </form>
        @endif
    </div>
</article>
