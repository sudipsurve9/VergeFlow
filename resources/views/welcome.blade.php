@extends($layout)

@section('content')
@if(($layout ?? '') === 'layouts.app_modern')
    @include('welcome.legacy')
@else
    @include('storefront.home.page')
@endif
@endsection
