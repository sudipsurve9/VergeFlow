@extends('layouts.admin')

@section('title', 'Create Email Configuration - Admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="card-title">
                                <i class="fas fa-plus me-2"></i>Create Email Configuration
                            </h3>
                            <p class="text-muted mb-0">Add a new email configuration for your company</p>
                        </div>
                        <a href="{{ route('admin.email-configuration.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.email-configuration.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Configuration Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name') }}" 
                                           placeholder="e.g., billing, operations, accounts" required>
                                    <small class="form-text text-muted">A descriptive name for this email configuration</small>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="from_name" class="form-label">From Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('from_name') is-invalid @enderror" 
                                           id="from_name" name="from_name" value="{{ old('from_name') }}" 
                                           placeholder="Company Name" required>
                                    @error('from_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email_id" class="form-label">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email_id') is-invalid @enderror" 
                                           id="email_id" name="email_id" value="{{ old('email_id') }}" 
                                           placeholder="noreply@company.com" required>
                                    <small class="form-text text-muted">SMTP username/email address</small>
                                    @error('email_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password/API Key <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                           id="password" name="password" value="{{ old('password') }}" required>
                                    <small class="form-text text-muted">SMTP password or API key</small>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email_host" class="form-label">SMTP Host <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('email_host') is-invalid @enderror" 
                                           id="email_host" name="email_host" value="{{ old('email_host', 'smtp.gmail.com') }}" 
                                           placeholder="smtp.gmail.com" required>
                                    <small class="form-text text-muted">Use <code>smtp.gmail.com</code> for Gmail</small>
                                    @error('email_host')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email_port" class="form-label">SMTP Port <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('email_port') is-invalid @enderror" 
                                           id="email_port" name="email_port" value="{{ old('email_port', '587') }}" 
                                           placeholder="587" required>
                                    <small class="form-text text-muted">Use <code>587</code> for Gmail (TLS) or <code>465</code> (SSL)</small>
                                    @error('email_port')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email_protocol" class="form-label">Encryption Protocol <span class="text-danger">*</span></label>
                                    <select class="form-select @error('email_protocol') is-invalid @enderror" 
                                            id="email_protocol" name="email_protocol" required>
                                        <option value="">Select Protocol</option>
                                        <option value="tls" {{ old('email_protocol', 'tls') == 'tls' ? 'selected' : '' }}>TLS (Port 587)</option>
                                        <option value="ssl" {{ old('email_protocol') == 'ssl' ? 'selected' : '' }}>SSL (Port 465)</option>
                                    </select>
                                    <small class="form-text text-muted">Use <code>TLS</code> for port 587, <code>SSL</code> for port 465</small>
                                    @error('email_protocol')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status" id="status_active" value="1" checked>
                                        <label class="form-check-label" for="status_active">Active</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status" id="status_inactive" value="2">
                                        <label class="form-check-label" for="status_inactive">Inactive</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Note:</strong> For Gmail, you need to enable "Less secure app access" or use an App Password.
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Create Email Configuration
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

