@extends('layouts.admin')

@section('title', 'Settings')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Store settings</h2>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if(!$client)
        <div class="alert alert-warning">No store is selected.</div>
    @else
        <div class="card">
            <div class="card-body">
                <p class="text-muted">{{ $client->company_name }} — tax and shipping used at checkout.</p>
                <form action="{{ route('admin.settings.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">GST percent</label>
                        <input type="number" step="0.01" min="0" max="100" name="gst_percent" class="form-control" value="{{ old('gst_percent', $settings['gst_percent']) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Flat shipping amount</label>
                        <input type="number" step="0.01" min="0" name="shipping_amount" class="form-control" value="{{ old('shipping_amount', $settings['shipping_amount']) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Currency</label>
                        <input type="text" name="currency" class="form-control" value="{{ old('currency', $settings['currency']) }}" required>
                    </div>
                    <button class="btn btn-primary">Save settings</button>
                </form>
            </div>
        </div>
    @endif
    <div class="alert alert-info mt-4">
        Template management lives in the Super Admin panel.
    </div>
</div>
@endsection
