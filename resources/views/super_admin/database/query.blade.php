@extends('layouts.super_admin')

@section('title', 'SQL — ' . $meta['database'])

@section('content')
<div class="container-fluid">
    <nav class="mb-3">
        <a href="{{ route('super_admin.database.index') }}">Databases</a>
        <span class="text-muted">/</span>
        <a href="{{ route('super_admin.database.tables', ['db' => $key]) }}">{{ $meta['label'] }}</a>
        <span class="text-muted">/</span>
        <strong>SQL</strong>
    </nav>

    <h1 class="h4 mb-3">SQL on <code>{{ $meta['database'] }}</code></h1>

    @if($error)
        <div class="alert alert-danger">{{ $error }}</div>
    @endif
    @if($message)
        <div class="alert alert-success">{{ $message }}</div>
    @endif

    <form method="POST" action="{{ route('super_admin.database.query.run') }}" class="card shadow mb-4">
        @csrf
        <input type="hidden" name="db" value="{{ $key }}">
        <div class="card-body">
            <textarea name="sql" class="form-control font-monospace" rows="8" required placeholder="SELECT * FROM users LIMIT 20">{{ $sql }}</textarea>
            @if(!app()->environment('production'))
            <div class="form-check mt-2">
                <input class="form-check-input" type="checkbox" name="allow_writes" value="1" id="allow_writes">
                <label class="form-check-label" for="allow_writes">Allow write queries (INSERT / UPDATE / DELETE). Disabled in production.</label>
            </div>
            @else
            <p class="small text-muted mt-2 mb-0">Production mode: read-only SQL only. All queries are logged.</p>
            @endif
        </div>
        <div class="card-footer">
            <button class="btn btn-primary">Run</button>
        </div>
    </form>

    @if($columns)
        <div class="card shadow">
            <div class="card-body table-responsive">
                <table class="table table-sm table-striped">
                    <thead>
                        <tr>
                            @foreach($columns as $column)
                                <th>{{ $column }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rows as $row)
                            <tr>
                                @foreach($columns as $column)
                                    @php $value = $row[$column] ?? null; @endphp
                                    <td>
                                        @if(is_string($column) && str_contains(strtolower($column), 'password') && filled($value))
                                            <span class="text-muted">••••••••</span>
                                        @else
                                            {{ is_array($value) || is_object($value) ? json_encode($value) : $value }}
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
