@extends('layouts.super_admin')

@section('title', 'Database explorer')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Database explorer</h1>
            <p class="text-muted mb-0">Browse VergeFlow databases inside the app. Super admin only. Local MySQL for other projects is not used.</p>
        </div>
    </div>

    <div class="alert alert-warning">
        This talks to the <strong>same MySQL this VergeFlow instance uses</strong>.
        On Railway the platform database is named <code>railway</code> (not <code>vergeflow_main</code>),
        and the store is <code>vergeflow_client_1</code> (locally <code>vergeflow_vault64_1</code>).
        Railway’s MySQL panel only shows the default database name; both still exist on the same server.
    </div>

    <div class="row">
        @foreach($databases as $database)
            <div class="col-md-6 col-xl-4 mb-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">{{ $database['label'] }}</h5>
                        <p class="text-muted mb-2"><code>{{ $database['database'] }}</code></p>
                        @if(!empty($database['note']))
                            <p class="small mb-3">{{ $database['note'] }}</p>
                        @elseif($database['client'])
                            <p class="small mb-3">Client #{{ $database['client']->id }}</p>
                        @else
                            <p class="small mb-3">Super admins, company admins, clients</p>
                        @endif
                        <a class="btn btn-primary btn-sm" href="{{ route('super_admin.database.tables', ['db' => $database['key']]) }}">
                            <i class="fas fa-table"></i> Open tables
                        </a>
                        <a class="btn btn-outline-secondary btn-sm" href="{{ route('super_admin.database.query', ['db' => $database['key']]) }}">
                            SQL
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
