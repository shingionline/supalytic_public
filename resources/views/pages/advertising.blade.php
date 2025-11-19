@extends('layouts.app')

@php
$title = "Advertising - " . config('app.name');
$description = "Google and Facebook Ads alternative.";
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
<link href="{{ asset('/css/mdb.min.css') }}" rel="stylesheet"/>
<script type="text/javascript" src="{{ asset('/js/mdb.min.js') }}"></script>

<style>
.accordion-button:not(.collapsed) { color: #000; font-weight: 500; }
.accordion-button { color: #212529; font-weight: 500; }
.btn {text-transform:none;}
.accordion-button:not(.collapsed) {box-shadow: none;}
.accordion-body {padding-top: 0;}
</style>

@endsection

@section('content')     

<div class="container pb-4">
@include('components.advertising')
</div>

@endsection