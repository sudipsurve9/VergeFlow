@extends('layouts.super_admin')

@section('title', 'Dashboard')

@section('content')
<div class="mb-4">
    <h2 class="h3 mb-1">Platform overview</h2>
    <p class="text-muted mb-0">Clients, users, and store activity across VergeFlow.</p>
</div>

<div class="ap-stats">
    <div class="ap-stat">
        <div>
            <div class="label">Total clients</div>
            <div class="value">{{ $stats['total_clients'] ?? 0 }}</div>
        </div>
        <div class="icon"><i class="fas fa-building"></i></div>
    </div>
    <div class="ap-stat green">
        <div>
            <div class="label">Active clients</div>
            <div class="value">{{ $stats['active_clients'] ?? 0 }}</div>
        </div>
        <div class="icon"><i class="fas fa-check"></i></div>
    </div>
    <div class="ap-stat sky">
        <div>
            <div class="label">Users</div>
            <div class="value">{{ $stats['total_users'] ?? 0 }}</div>
        </div>
        <div class="icon"><i class="fas fa-users"></i></div>
    </div>
    <div class="ap-stat amber">
        <div>
            <div class="label">Orders</div>
            <div class="value">{{ $stats['total_orders'] ?? 0 }}</div>
        </div>
        <div class="icon"><i class="fas fa-bag-shopping"></i></div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><h6 class="m-0">Quick actions</h6></div>
    <div class="card-body">
        <div class="ap-quick">
            <a href="{{ route('super_admin.clients.create') }}"><i class="fas fa-plus"></i> Add client</a>
            <a href="{{ route('super_admin.users.create') }}"><i class="fas fa-user-plus"></i> Create user</a>
            <a href="{{ route('super_admin.templates.index') }}"><i class="fas fa-layer-group"></i> Templates</a>
            <a href="{{ route('super_admin.settings') }}"><i class="fas fa-gear"></i> Settings</a>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="m-0">Recent clients</h6>
                <a href="{{ route('super_admin.clients.index') }}" class="btn btn-sm btn-primary">View all</a>
            </div>
            <div class="card-body">
                @if(($recent_clients ?? collect())->count() > 0)
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Company</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recent_clients as $client)
                                <tr>
                                    <td class="fw-semibold">{{ $client->name }}</td>
                                    <td>{{ $client->company_name }}</td>
                                    <td>
                                        <span class="badge badge-{{ $client->is_active ? 'success' : 'danger' }}">
                                            {{ $client->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>{{ $client->created_at->format('M d, Y') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted mb-0">No clients found.</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header"><h6 class="m-0">Recent orders</h6></div>
            <div class="card-body">
                @if(($recent_orders ?? collect())->count() > 0)
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recent_orders as $order)
                                <tr>
                                    <td class="fw-semibold">#{{ $order->id }}</td>
                                    <td>{{ $order->user->name ?? 'N/A' }}</td>
                                    <td>₹{{ number_format($order->total_amount, 2) }}</td>
                                    <td>
                                        <span class="badge badge-{{ $order->status === 'completed' ? 'success' : ($order->status === 'pending' ? 'warning' : 'info') }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted mb-0">No orders found.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
