@extends('layouts.super_admin')

@section('title', 'Structure ' . $table)

@section('content')
<div class="container-fluid">
    <nav class="mb-3">
        <a href="{{ route('super_admin.database.index') }}">Databases</a>
        <span class="text-muted">/</span>
        <a href="{{ route('super_admin.database.tables', ['db' => $key]) }}">{{ $meta['label'] }}</a>
        <span class="text-muted">/</span>
        <strong>{{ $table }}</strong>
    </nav>
    <div class="d-flex justify-content-between mb-3">
        <h1 class="h4">Structure <code>{{ $table }}</code></h1>
        <a class="btn btn-primary btn-sm" href="{{ route('super_admin.database.browse', ['table' => $table, 'db' => $key]) }}">Browse</a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header">Columns</div>
        <div class="card-body table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Field</th>
                        <th>Type</th>
                        <th>Null</th>
                        <th>Key</th>
                        <th>Default</th>
                        <th>Extra</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($columns as $column)
                        <tr>
                            <td><code>{{ $column->Field }}</code></td>
                            <td>{{ $column->Type }}</td>
                            <td>{{ $column->Null }}</td>
                            <td>{{ $column->Key }}</td>
                            <td>{{ $column->Default }}</td>
                            <td>{{ $column->Extra }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header">Indexes</div>
        <div class="card-body table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Key</th>
                        <th>Column</th>
                        <th>Unique</th>
                        <th>Type</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($indexes as $index)
                        <tr>
                            <td>{{ $index->Key_name }}</td>
                            <td>{{ $index->Column_name }}</td>
                            <td>{{ $index->Non_unique ? 'No' : 'Yes' }}</td>
                            <td>{{ $index->Index_type }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4">No indexes.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
