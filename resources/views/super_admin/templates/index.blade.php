@extends('layouts.super_admin')

@section('title', 'Site Templates - Super Admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="card-title">
                                <i class="fas fa-paint-brush me-2"></i>
                                Site Template Management
                            </h3>
                            <p class="text-muted mb-0">Manage the global site template for all clients</p>
                        </div>
                        <div>
                            <span class="badge bg-info me-2">
                                <i class="fas fa-info-circle me-1"></i>System-wide Setting
                            </span>
                            <a href="{{ route('super_admin.settings') }}" class="btn btn-secondary">
                                <i class="fas fa-cogs me-2"></i>System Settings
                            </a>
                        </div>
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

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Note:</strong> This template setting affects the global site appearance. 
                        Individual clients can override this with their own theme settings.
                    </div>

                    <!-- Current Template Status -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <i class="fas fa-star me-2"></i>Current Active Template
                                    </h5>
                                    @php
                                        $currentTheme = collect($themes)->firstWhere('slug', $current);
                                    @endphp
                                    @if($currentTheme)
                                        <div class="d-flex align-items-center">
                                            <div class="me-3" style="width: 60px; height: 60px; background: linear-gradient(45deg, #{{ substr(md5($currentTheme['name']), 0, 6) }}, #{{ substr(md5($currentTheme['name']), 6, 6) }}); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                                                {{ substr($currentTheme['name'], 0, 2) }}
                                            </div>
                                            <div>
                                                <h6 class="mb-1">{{ $currentTheme['name'] }}</h6>
                                                <p class="text-muted mb-0">{{ $currentTheme['description'] }}</p>
                                                <small class="text-muted">Template ID: {{ $current }}</small>
                                            </div>
                                        </div>
                                    @else
                                        <p class="text-muted mb-0">No template currently selected</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Available Templates -->
                    <div class="row">
                        @foreach($themes as $theme)
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="card h-100 {{ $current === $theme['slug'] ? 'border-success shadow' : 'border-light' }}">
                                    <div class="card-img-top" style="height:180px;background:linear-gradient(45deg, #{{ substr(md5($theme['name']), 0, 6) }}, #{{ substr(md5($theme['name']), 6, 6) }});display:flex;align-items:center;justify-content:center;color:white;font-weight:bold;font-size:1.2rem;cursor:pointer;" 
                                         data-bs-toggle="modal" data-bs-target="#previewModal" 
                                         data-theme-name="{{ $theme['name'] }}" data-theme-img="{{ $theme['preview'] }}">
                                        {{ $theme['name'] }} Theme
                                    </div>
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title">{{ $theme['name'] }}</h5>
                                        <p class="card-text flex-grow-1">{{ $theme['description'] }}</p>
                                        @if($theme['production_ready'] ?? false)
                                            <span class="badge bg-success mb-2"><i class="fas fa-check-circle me-1"></i>Production ready</span>
                                        @else
                                            <span class="badge bg-warning text-dark mb-2"><i class="fas fa-exclamation-triangle me-1"></i>Needs review</span>
                                        @endif
                                        <div class="d-flex justify-content-between align-items-center mt-auto">
                                            <button type="button" class="btn btn-outline-secondary btn-sm preview-btn" 
                                                    data-bs-toggle="modal" data-bs-target="#previewModal" 
                                                    data-theme-name="{{ $theme['name'] }}" data-theme-img="{{ $theme['preview'] }}">
                                                <i class="fas fa-eye me-1"></i>Preview
                                            </button>
                                            @if($current === $theme['slug'])
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check me-1"></i>Active
                                                </span>
                                            @else
                                                <form method="POST" action="{{ route('super_admin.templates.update') }}" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="layout" value="{{ $theme['slug'] }}">
                                                    <button class="btn btn-primary btn-sm" type="submit">
                                                        <i class="fas fa-check me-1"></i>Activate
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal for theme preview -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="previewModalLabel">Theme Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div id="themePreviewContent" style="min-height:400px;display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:bold;color:white;border-radius:8px;">
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var previewModal = document.getElementById('previewModal');
        previewModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var themeName = button.getAttribute('data-theme-name');
            var themeImg = button.getAttribute('data-theme-img');
            document.getElementById('previewModalLabel').textContent = themeName + ' Preview';
            
            var previewContent = document.getElementById('themePreviewContent');
            var color1 = '#' + themeName.split('').reduce((a, b) => {a = ((a << 5) - a) + b.charCodeAt(0); return a & a}, 0).toString(16).substr(0, 6);
            var color2 = '#' + themeName.split('').reverse().reduce((a, b) => {a = ((a << 5) - a) + b.charCodeAt(0); return a & a}, 0).toString(16).substr(0, 6);
            
            previewContent.style.background = 'linear-gradient(45deg, ' + color1 + ', ' + color2 + ')';
            previewContent.innerHTML = '<div><h3>' + themeName + '</h3><p>Theme Preview</p></div>';
        });
    });
</script>
@endpush
@endsection 