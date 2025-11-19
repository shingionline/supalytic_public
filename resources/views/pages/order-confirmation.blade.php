@extends('layouts.app')

@php
$title = config('app.name');
$description = "South Africa's favourite online shop.";
@endphp

@section('title_description')
<title>Order confirmation - {{ config('app.name') }}</title>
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
<div class="container pb-4">
    <div class="row">
        <div class="col text-center pb-2"><h5>Order confirmation</h5></div>
    </div>
    <div class="card">
    <div class="card-body text-center">
        <div>Your order has been placed successfully</div>
        <div class="mt-3">Please check your email for confirmation</div>
        <div class="mt-3"><a href="/websites" class="btn btn-danger px-3">See orders</a></div>
    </div>
    </div>
</div>
@endsection