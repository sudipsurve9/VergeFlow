@extends('layouts.super_admin')

@section('title', 'Tables — ' . $meta['database'])

@section('content')
<div class="container-fluid">
    <nav class="mb-3">
        <a href="{{ route('super_admin.database.index') }}">Databases</a>
        <span class="text-muted">/</span>
        <strong>{{ $meta['label'] }}</strong>
    </nav>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-0">{{ $meta['label'] }}</h1>
            <code>{{ $meta['database'] }}</code>
        </div>
        <a class="btn btn-outline-primary" href="{{ route('super_admin.database.query', ['db' => $key]) }}">SQL</a>
    </div>

    <div class="card shadow">
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Table</th>
                        <th>Rows (est.)</th>
                        <th>Engine</th>
                        <th>Size</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tables as $table)
                        <tr>
                            <td><code>{{ $table['name'] }}</code></td>
                            <td>{{ number_format($table['rows'] ?? 0) }}</td>
                            <td>{{ $table['engine'] }}</td>
                            <td>{{ number_format(($table['data_length'] ?? 0) / 1024, 1) }} KB</td>
                            <td class="text-nowrap">
                                <a href="{{ route('super_admin.database.browse', ['table' => $table['name'], 'db' => $key]) }}" class="btn btn-sm btn-primary">Browse</a>
                                <a href="{{ route('super_admin.database.structure', ['table' => $table['name'], 'db' => $key]) }}" class="btn btn-sm btn-secondary">Structure</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5">No tables in this database.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
