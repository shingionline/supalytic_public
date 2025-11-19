@extends('layouts.app')

@php
$title = 'Advertise your business in South Africa';
$description = "Discover the quickest and easiest business you can run in South Africa. South Africa's online shopping industry is growing very quickly. In 2023 online sales grew by 30% to over R50 billion. Regular retail sales grew by only 1.7%. With Supalytic you can take advantage of this opportunity.";
@endphp

@section('title_description')
<title>{{ $title }}</title>
<meta name='ir-site-verification-token' value='1788444875' />
<meta name="description" content="{{ $description }}">
<link rel="canonical" href="{{ config('app.url') }}/sell"/>
<meta property="og:locale" content="en_US">
<meta property="og:type" content="home page">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ config('app.url') }}/sell">
<meta property="og:site_name" content=" {{ config('app.name') }}">
<meta property="og:image" content="{{ config('app.url') }}/images/supalytic_icon_4.0.png">
<meta property="og:image:width" content="640">
<meta property="og:image:height" content="640">
<meta property="og:image:type" content="image/png">
<meta name="twitter:card" content="summary_large_image" />

<link href="{{ asset('/css/mdb.min.css') }}" rel="stylesheet"/>
<script type="text/javascript" src="{{ asset('/js/mdb.min.js') }}"></script>

@endsection

@section('content')     
<div class="container pb-4">
@include('components.Advertise-welcome')
@include('components.Advertise-intro')
@include('components.Advertise-benefits')
@include('components.Advertise-steps')
@include('components.Advertise-faq')
@include('components.Advertise-bonus')
@include('components.Advertise-signup')
</div>
@endsection