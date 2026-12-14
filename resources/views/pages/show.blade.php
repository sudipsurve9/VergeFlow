@extends($layout ?? 'layouts.app')

@section('title', $page->title)

@section('content')
<div class="container py-5">
    <h1>{{ $page->title }}</h1>
    <div>{!! nl2br(e($page->content)) !!}</div>
</div>
@endsection
