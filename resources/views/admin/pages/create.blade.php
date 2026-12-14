@extends('layouts.admin')

@section('title', isset($page) ? 'Edit Page' : 'Add Page')

@section('content')
<div class="container-fluid">
    <h3>{{ isset($page) ? 'Edit Page' : 'Add Page' }}</h3>
    <div class="card">
        <div class="card-body">
            <form action="{{ isset($page) ? route('admin.pages.update', $page) : route('admin.pages.store') }}" method="POST">
                @csrf
                @if(isset($page)) @method('PUT') @endif
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $page->title ?? '') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" class="form-control" value="{{ old('slug', $page->slug ?? '') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Content</label>
                    <textarea name="content" class="form-control" rows="10" required>{{ old('content', $page->content ?? '') }}</textarea>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" @checked(old('is_active', $page->is_active ?? true))>
                    <label class="form-check-label">Active</label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="show_in_header" value="1" @checked(old('show_in_header', $page->show_in_header ?? false))>
                    <label class="form-check-label">Show in header</label>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="show_in_footer" value="1" @checked(old('show_in_footer', $page->show_in_footer ?? false))>
                    <label class="form-check-label">Show in footer</label>
                </div>
                <button class="btn btn-primary">Save</button>
                <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
