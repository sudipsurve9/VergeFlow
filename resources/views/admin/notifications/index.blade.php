@extends('layouts.admin')

@section('title', 'Notifications')

@section('content')
<div class="container-fluid">
    <h3>Recent order activity</h3>
    <p class="text-muted">Status changes are emailed to customers when mail is configured. This list is the latest store orders.</p>
    <div class="card">
        <div class="card-body table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th>Updated</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><a href="{{ route('admin.orders.show', $order->id) }}">#{{ $order->id }}</a></td>
                            <td>{{ $order->user->name ?? 'Guest' }}</td>
                            <td>{{ $order->status }}</td>
                            <td>{{ $order->payment_status }}</td>
                            <td>{{ $order->updated_at }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5">No orders yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
