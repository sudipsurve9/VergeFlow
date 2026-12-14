@extends('layouts.admin')

@section('title', 'Email Configuration - Admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="card-title">
                                <i class="fas fa-envelope me-2"></i>Email Configuration
                            </h3>
                            <p class="text-muted mb-0">Manage email settings for your company (TrackMate-style)</p>
                        </div>
                        <a href="{{ route('admin.email-configuration.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Add Email Configuration
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($emailConfigs->isEmpty())
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>No email configurations found. 
                            <a href="{{ route('admin.email-configuration.create') }}" class="alert-link">Create your first email configuration</a>.
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>From Name</th>
                                        <th>Email ID</th>
                                        <th>Host</th>
                                        <th>Port</th>
                                        <th>Protocol</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($emailConfigs as $config)
                                        <tr>
                                            <td>
                                                <strong>{{ $config->name }}</strong>
                                            </td>
                                            <td>{{ $config->from_name }}</td>
                                            <td>{{ $config->email_id }}</td>
                                            <td><code>{{ $config->email_host }}</code></td>
                                            <td>{{ $config->email_port }}</td>
                                            <td><span class="badge bg-info">{{ strtoupper($config->email_protocol) }}</span></td>
                                            <td>
                                                @if($config->status == 1)
                                                    <span class="badge bg-success">Active</span>
                                                @elseif($config->status == 2)
                                                    <span class="badge bg-warning">Inactive</span>
                                                @else
                                                    <span class="badge bg-secondary">Deleted</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.email-configuration.test', $config->id) }}" 
                                                       class="btn btn-sm btn-info" title="Test Email">
                                                        <i class="fas fa-paper-plane"></i>
                                                    </a>
                                                    <a href="{{ route('admin.email-configuration.edit', $config->id) }}" 
                                                       class="btn btn-sm btn-primary" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('admin.email-configuration.destroy', $config->id) }}" 
                                                          method="POST" class="d-inline" 
                                                          onsubmit="return confirm('Are you sure you want to delete this email configuration?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

