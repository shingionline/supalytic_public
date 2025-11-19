@extends('layouts.lp')

@php
$title = "Welcome - " . config('app.name');
$description = "Supalytic connects business owners with website & graphic designers, video creators, mobile app developers and other digital service professionals.";
@endphp

@section('title_description')
<title>{{ $title }}</title>
<meta name='ir-site-verification-token' value='1788444875' />
<meta name="description" content="{{ $description }}">
<link rel="canonical" href="{{ config('app.url') }}"/>
<meta property="og:locale" content="en_US">
<meta property="og:type" content="home page">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ config('app.url') }}">
<meta property="og:site_name" content=" {{ config('app.name') }}">
<meta property="article:publisher" content="">
<meta property="article:published_time" content="">
<meta property="article:modified_time" content="">
<meta property="og:image" content="{{ config('app.url') }}/images/supalytic_icon_4.0.png">
<meta property="og:image:width" content="640">
<meta property="og:image:height" content="640">
<meta property="og:image:type" content="image/png">
<meta name="twitter:card" content="summary_large_image" />
@endsection

@section('content')     

<div class="lp-top">
@include('components.welcome-top')
</div>
<div class="lp-wave mb-4 mb-4">
<img src="{{ asset('images/lp-bottom-wave6.svg') }}" width="100%">
</div>

@endsection