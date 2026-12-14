@extends($layout)

@section('content')
@if(($layout ?? '') === 'layouts.app_modern')
    @include('storefront.home.modern')
@else
    @include('storefront.home.page')
@endif
@endsection
