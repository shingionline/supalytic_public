@php
use App\Helpers\Helpers;

$page = Request::path();
if ($page == '/' || 
preg_match('/^article-category\/\d+\/.*/', $page) || 
preg_match('/^article\/\d+\/.*/', $page) || 
$page == 'news' || 
$page == 'contact' || 
$page == 'demo' ||      
$page == 'blog' ||      
$page == 'about-us' || 
$page == 'affiliate-program' || 
$page == 'privacy' || 
$page == 'privacy-policy' || 
$page == 'terms-of-service') 
$footer = true; else $footer = false;

$is_app = Helpers::isApp();
@endphp

<!doctype html>
<html lang="en">
<head>
@if (config('app.env') == 'production')
    @include('layouts.head')
@endif
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
@yield('title_description')
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="{{ mix('js/app.js') }}" defer></script>
<link href="{{ mix('css/app.css') }}" rel="stylesheet">
<link rel="icon" href="/favicon.ico" type="image/x-icon"/>
<link rel="shortcut icon" href="/favicon.ico" type="image/x-icon"/>
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png"/>
<link rel="icon" type="image/png" href="/favicon-32x32.png" sizes="32x32"/>
<link rel="icon" type="image/png" href="/favicon-16x16.png" sizes="16x16"/>
<link href="/fontawesome/css/fontawesome.css" rel="stylesheet">
<link href="/fontawesome/css/brands.css" rel="stylesheet">
<link href="/fontawesome/css/solid.css" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800&display=swap');
</style>

</head>
<body class="d-flex flex-column min-vh-100">
@include('layouts.body')
<script>0</script>

        <div id="app">
        @if ($page != 'security')
            @include('layouts.top-menu')
        @endif
        @if ($page == 'security')
            <div>@yield('content')</div>
        @else
            <div class="pt-3">@yield('content')</div>
        @endif
        </div>

@if ((!Auth::check() || $footer) && $page != 'security' && !$is_app)
    @include('components.Site-footer')
@endif

@if (config('app.env') == 'production')
    @include('layouts.analytics')
@endif
</body>
</html>
