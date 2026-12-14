@extends('layouts.admin')

@section('title', 'Database Connection Info - Admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="card-title">
                                <i class="fas fa-database me-2"></i>Current Database Connection
                            </h3>
                            <p class="text-muted mb-0">View which client database is currently connected</p>
                        </div>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Current Connection -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <i class="fas fa-plug me-2"></i>Active Connection
                                    </h5>
                                    <h3 class="mb-0">{{ $info['default_connection'] ?? 'N/A' }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Connection Details -->
                    @if(isset($info['connection']))
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-info text-white">
                                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Connection Details</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <tr>
                                            <th width="150">Host:</th>
                                            <td><code>{{ $info['connection']['host'] }}</code></td>
                                        </tr>
                                        <tr>
                                            <th>Port:</th>
                                            <td><code>{{ $info['connection']['port'] }}</code></td>
                                        </tr>
                                        <tr>
                                            <th>Database:</th>
                                            <td>
                                                <code class="text-success">{{ $info['connection']['database'] }}</code>
                                                @if(isset($info['actual_database']) && $info['actual_database'] !== $info['connection']['database'])
                                                    <br><small class="text-muted">Actual: {{ $info['actual_database'] }}</small>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Username:</th>
                                            <td><code>{{ $info['connection']['username'] }}</code></td>
                                        </tr>
                                        <tr>
                                            <th>Status:</th>
                                            <td>
                                                @if(isset($info['connection_status']) && $info['connection_status'] === 'connected')
                                                    <span class="badge bg-success">✓ Connected</span>
                                                @else
                                                    <span class="badge bg-danger">✗ Failed</span>
                                                    @if(isset($info['error']))
                                                        <br><small class="text-danger">{{ $info['error'] }}</small>
                                                    @endif
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- User & Client Info -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-success text-white">
                                    <h5 class="mb-0"><i class="fas fa-user me-2"></i>User & Client Context</h5>
                                </div>
                                <div class="card-body">
                                    @if(isset($info['user']))
                                        <h6>Authenticated User:</h6>
                                        <table class="table table-sm mb-3">
                                            <tr>
                                                <th width="120">ID:</th>
                                                <td>{{ $info['user']['id'] }}</td>
                                            </tr>
                                            <tr>
                                                <th>Name:</th>
                                                <td>{{ $info['user']['name'] }}</td>
                                            </tr>
                                            <tr>
                                                <th>Email:</th>
                                                <td>{{ $info['user']['email'] }}</td>
                                            </tr>
                                            <tr>
                                                <th>Role:</th>
                                                <td><span class="badge bg-info">{{ $info['user']['role'] }}</span></td>
                                            </tr>
                                            <tr>
                                                <th>Client ID:</th>
                                                <td>
                                                    @if($info['user']['client_id'])
                                                        <span class="badge bg-primary">{{ $info['user']['client_id'] }}</span>
                                                    @else
                                                        <span class="badge bg-secondary">Not set</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        </table>
                                    @endif

                                    @if(isset($info['client']))
                                        <h6>Client Information:</h6>
                                        <table class="table table-sm">
                                            <tr>
                                                <th width="120">ID:</th>
                                                <td>{{ $info['client']['id'] }}</td>
                                            </tr>
                                            <tr>
                                                <th>Name:</th>
                                                <td><strong>{{ $info['client']['name'] }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th>Database:</th>
                                                <td><code class="text-success">{{ $info['client']['database_name'] }}</code></td>
                                            </tr>
                                        </table>
                                    @endif

                                    @if(isset($info['session']))
                                        <h6 class="mt-3">Session:</h6>
                                        <table class="table table-sm">
                                            <tr>
                                                <th width="120">Client ID:</th>
                                                <td>
                                                    @if($info['session']['current_client_id'] ?? $info['session']['client_id'])
                                                        <span class="badge bg-primary">{{ $info['session']['current_client_id'] ?? $info['session']['client_id'] }}</span>
                                                    @else
                                                        <span class="badge bg-secondary">Not set</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        </table>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- All Client Connections -->
                    @if(isset($info['client_connections']) && !empty($info['client_connections']))
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-list me-2"></i>All Configured Client Connections</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Connection Name</th>
                                                    <th>Database</th>
                                                    <th>Host</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($info['client_connections'] as $connName => $conn)
                                                    <tr class="{{ $conn['is_active'] ? 'table-success' : '' }}">
                                                        <td>
                                                            <code>{{ $connName }}</code>
                                                            @if($conn['is_active'])
                                                                <span class="badge bg-success ms-2">ACTIVE</span>
                                                            @endif
                                                        </td>
                                                        <td><code>{{ $conn['database'] }}</code></td>
                                                        <td><code>{{ $conn['host'] }}</code></td>
                                                        <td>
                                                            @if($conn['is_active'])
                                                                <span class="badge bg-success">✓ Active</span>
                                                            @else
                                                                <span class="badge bg-secondary">Inactive</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Quick Actions -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6><i class="fas fa-terminal me-2"></i>Command Line Check</h6>
                                    <p class="mb-2">You can also check database connection from command line:</p>
                                    <code>php artisan db:current</code>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

