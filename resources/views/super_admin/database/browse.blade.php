@extends('layouts.super_admin')

@section('title', 'Browse ' . $table)

@section('content')
<div class="container-fluid">
    <nav class="mb-3">
        <a href="{{ route('super_admin.database.index') }}">Databases</a>
        <span class="text-muted">/</span>
        <a href="{{ route('super_admin.database.tables', ['db' => $key]) }}">{{ $meta['label'] }}</a>
        <span class="text-muted">/</span>
        <strong>{{ $table }}</strong>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Browse <code>{{ $table }}</code></h1>
        <div>
            <a class="btn btn-secondary btn-sm" href="{{ route('super_admin.database.structure', ['table' => $table, 'db' => $key]) }}">Structure</a>
            <a class="btn btn-outline-primary btn-sm" href="{{ route('super_admin.database.query', ['db' => $key]) }}">SQL</a>
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-warning">{{ session('error') }}</div>
    @endif
    <form class="mb-3" method="GET">
        <input type="hidden" name="db" value="{{ $key }}">
        <div class="input-group" style="max-width: 420px;">
            <input type="text" name="q" class="form-control" value="{{ $search }}" placeholder="Search any column">
            <button class="btn btn-primary">Search</button>
        </div>
    </form>

    <div class="card shadow">
        <div class="card-body table-responsive">
            <table class="table table-sm table-bordered table-striped">
                <thead>
                    <tr>
                        @foreach($columns as $column)
                            <th>{{ $column }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            @foreach($columns as $column)
                                @php $value = data_get($row, $column); @endphp
                                <td>
                                    @if(is_string($column) && str_contains(strtolower($column), 'password') && filled($value))
                                        <span class="text-muted">••••••••</span>
                                    @else
                                        {{ is_array($value) || is_object($value) ? json_encode($value) : $value }}
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @empty
                        <tr><td colspan="{{ max(count($columns), 1) }}">No rows.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $rows->links() }}
        </div>
    </div>
</div>
@endsection
