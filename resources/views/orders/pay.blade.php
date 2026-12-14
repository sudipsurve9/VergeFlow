@extends($layout ?? 'layouts.app')

@section('title', 'Pay for order #' . $order->id)

@section('content')
<div class="container py-5">
    <h2>Pay for order #{{ $order->id }}</h2>
    <p>Amount: ₹{{ number_format($order->total_amount, 2) }}</p>
    <div id="card-element" class="form-control mb-3"></div>
    <div id="card-errors" class="text-danger mb-3"></div>
    <button id="pay-button" class="btn btn-primary">Pay now</button>
</div>
@endsection

@push('scripts')
<script src="https://js.stripe.com/v3/"></script>
<script>
const stripe = Stripe(@json($stripePublishableKey ?? config('services.stripe.key')));
const clientSecret = @json(data_get($order->payment?->payment_data, 'client_secret') ?? session('stripe_client_secret'));
if (!clientSecret) {
    document.getElementById('card-errors').textContent = 'Payment session missing. Place the order again.';
} else {
    const elements = stripe.elements();
    const card = elements.create('card');
    card.mount('#card-element');
    document.getElementById('pay-button').addEventListener('click', async function () {
        const {error, paymentIntent} = await stripe.confirmCardPayment(clientSecret, {
            payment_method: {card: card}
        });
        if (error) {
            document.getElementById('card-errors').textContent = error.message;
        } else if (paymentIntent && paymentIntent.status === 'succeeded') {
            window.location = @json(route('orders.show', $order));
        }
    });
}
</script>
@endpush
