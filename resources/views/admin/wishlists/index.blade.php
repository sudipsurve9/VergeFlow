@extends('layouts.admin')

@section('title', 'Wishlists')

@section('content')
<div class="container-fluid">
    <h3>Customer wishlists</h3>
    <div class="card">
        <div class="card-body table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Product</th>
                        <th>Added</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($wishlists as $item)
                        <tr>
                            <td>{{ $item->user->name ?? 'Unknown' }}</td>
                            <td>{{ $item->product->name ?? 'Removed product' }}</td>
                            <td>{{ $item->created_at }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3">No wishlist items.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $wishlists->links() }}
        </div>
    </div>
</div>
@endsection
