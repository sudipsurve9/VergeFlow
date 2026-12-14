@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="mb-4">
    <h2 class="h3 mb-1">Welcome back, {{ Auth::user()->name }}</h2>
    <p class="text-muted mb-0">Store performance and shortcuts for today.</p>
</div>

<div class="ap-stats">
    <div class="ap-stat">
        <div>
            <div class="label">Total orders</div>
            <div class="value">{{ $stats['total_orders'] ?? 0 }}</div>
        </div>
        <div class="icon"><i class="fas fa-bag-shopping"></i></div>
    </div>
    <div class="ap-stat green">
        <div>
            <div class="label">Revenue</div>
            <div class="value">₹{{ number_format($stats['total_revenue'] ?? 0, 0) }}</div>
        </div>
        <div class="icon"><i class="fas fa-indian-rupee-sign"></i></div>
    </div>
    <div class="ap-stat sky">
        <div>
            <div class="label">Products</div>
            <div class="value">{{ $stats['total_products'] ?? 0 }}</div>
        </div>
        <div class="icon"><i class="fas fa-box"></i></div>
    </div>
    <div class="ap-stat amber">
        <div>
            <div class="label">Customers</div>
            <div class="value">{{ $stats['total_users'] ?? 0 }}</div>
        </div>
        <div class="icon"><i class="fas fa-users"></i></div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><h6 class="m-0">Quick actions</h6></div>
    <div class="card-body">
        <div class="ap-quick">
            <a href="{{ route('admin.products.create') }}"><i class="fas fa-plus"></i> Add product</a>
            <a href="{{ route('admin.categories.create') }}"><i class="fas fa-tags"></i> Add category</a>
            <a href="{{ route('admin.coupons.create') }}"><i class="fas fa-ticket"></i> Add coupon</a>
            <a href="{{ route('admin.banners.create') }}"><i class="fas fa-image"></i> Add banner</a>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="m-0">Recent orders</h6>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-primary">View all</a>
            </div>
            <div class="card-body">
                @if(isset($recent_orders) && $recent_orders->count() > 0)
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recent_orders as $order)
                                    <tr>
                                        <td class="fw-semibold">#{{ $order->id }}</td>
                                        <td>{{ $order->user_name ?? 'Guest' }}</td>
                                        <td>₹{{ number_format($order->total_amount, 2) }}</td>
                                        <td>
                                            <span class="badge badge-{{ $order->status == 'pending' ? 'warning' : ($order->status == 'processing' ? 'info' : ($order->status == 'delivered' ? 'success' : 'danger')) }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($order->created_at)->format('M d, Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center mb-0">No recent orders yet.</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><h6 class="m-0">System status</h6></div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3"><span>Database</span><span class="badge badge-success">Online</span></div>
                <div class="d-flex justify-content-between align-items-center mb-3"><span>Storage</span><span class="badge badge-success">Available</span></div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span>API integrations</span>
                    <span class="badge {{ isset($stats['active_api_integrations']) && $stats['active_api_integrations'] > 0 ? 'badge-success' : 'badge-warning' }}">
                        {{ $stats['active_api_integrations'] ?? 0 }} active
                    </span>
                </div>
                <div class="d-flex justify-content-between"><span>Last check</span><span class="text-muted">{{ now()->format('M d, H:i') }}</span></div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h6 class="m-0">Catalog snapshot</h6></div>
    <div class="card-body">
        <div class="row text-center g-3">
            @foreach([
                ['icon' => 'fa-box', 'count' => $stats['total_products'] ?? 0, 'label' => 'Products'],
                ['icon' => 'fa-tags', 'count' => $stats['total_categories'] ?? 0, 'label' => 'Categories'],
                ['icon' => 'fa-users', 'count' => $stats['total_users'] ?? 0, 'label' => 'Customers'],
                ['icon' => 'fa-bag-shopping', 'count' => $stats['total_orders'] ?? 0, 'label' => 'Orders'],
                ['icon' => 'fa-star', 'count' => $stats['total_reviews'] ?? 0, 'label' => 'Reviews'],
                ['icon' => 'fa-ticket', 'count' => $stats['total_coupons'] ?? 0, 'label' => 'Coupons'],
            ] as $item)
            <div class="col-6 col-md-2">
                <i class="fas {{ $item['icon'] }} fa-lg mb-2" style="color:var(--ap-accent)"></i>
                <div class="fw-bold fs-5">{{ $item['count'] }}</div>
                <small class="text-muted">{{ $item['label'] }}</small>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
