@include('layouts.partials.storefront.theme-init')
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $storeName }} - @yield('title', 'Home')</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="{{ $theme['fonts_url'] }}" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" crossorigin="anonymous">
@include('layouts.partials.storefront-core')
<script src="{{ asset('js/app.js') }}" defer></script>
@include('layouts.partials.storefront.css-vars')
@stack('theme-styles')
