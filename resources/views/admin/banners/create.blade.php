@extends('layouts.admin')

@section('title', 'Add Banner')

@section('content')
<div class="container-fluid">
    <h3>Add Banner</h3>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('admin.banners._form')
                <button class="btn btn-primary">Save</button>
                <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
