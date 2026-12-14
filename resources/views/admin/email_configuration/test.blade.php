@extends('layouts.admin')

@section('title', 'Test Email Configuration - Admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="card-title">
                                <i class="fas fa-paper-plane me-2"></i>Test Email Configuration: {{ $emailConfig->name }}
                            </h3>
                            <p class="text-muted mb-0">Send a test email to verify your configuration</p>
                        </div>
                        <a href="{{ route('admin.email-configuration.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back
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

                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 class="card-title">Current Configuration</h5>
                                    <table class="table table-sm mb-0">
                                        <tr>
                                            <th width="150">Name:</th>
                                            <td>{{ $emailConfig->name }}</td>
                                        </tr>
                                        <tr>
                                            <th>From Name:</th>
                                            <td>{{ $emailConfig->from_name }}</td>
                                        </tr>
                                        <tr>
                                            <th>Email ID:</th>
                                            <td>{{ $emailConfig->email_id }}</td>
                                        </tr>
                                        <tr>
                                            <th>SMTP Host:</th>
                                            <td><code>{{ $emailConfig->email_host }}</code></td>
                                        </tr>
                                        <tr>
                                            <th>SMTP Port:</th>
                                            <td>{{ $emailConfig->email_port }}</td>
                                        </tr>
                                        <tr>
                                            <th>Protocol:</th>
                                            <td><span class="badge bg-info">{{ strtoupper($emailConfig->email_protocol) }}</span></td>
                                        </tr>
                                        <tr>
                                            <th>Status:</th>
                                            <td>
                                                @if($emailConfig->status == 1)
                                                    <span class="badge bg-success">Active</span>
                                                @else
                                                    <span class="badge bg-warning">Inactive</span>
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('admin.email-configuration.send-test', $emailConfig->id) }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="test_email" class="form-label">Test Email Address <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('test_email') is-invalid @enderror" 
                                           id="test_email" name="test_email" 
                                           value="{{ old('test_email', auth()->user()->email) }}" 
                                           placeholder="your@email.com" required>
                                    <small class="form-text text-muted">Enter the email address where you want to receive the test email</small>
                                    @error('test_email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Note:</strong> Make sure this email configuration is <strong>Active</strong> before sending a test email.
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary" {{ $emailConfig->status != 1 ? 'disabled' : '' }}>
                                    <i class="fas fa-paper-plane me-2"></i>Send Test Email
                                </button>
                                <a href="{{ route('admin.email-configuration.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times me-2"></i>Cancel
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

