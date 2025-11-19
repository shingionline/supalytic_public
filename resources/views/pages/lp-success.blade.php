@extends('layouts.lp')

@php
$title = $lp->title . ' - ' . config('app.name');
$description = $lp->sub_title;
@endphp

@section('title_description')
<title>{{ $title }}</title>
<meta name='ir-site-verification-token' value='1788444875' />
<meta name="description" content="{{ $description }}">
<meta property="og:locale" content="en_US">
<meta property="og:type" content="home page">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:site_name" content=" {{ config('app.name') }}">
<meta property="og:image" content="{{ config('app.url') }}/images/supalytic_icon_4.0.png">
<meta property="og:image:width" content="640">
<meta property="og:image:height" content="640">
<meta property="og:image:type" content="image/png">
<meta name="twitter:card" content="summary_large_image" />
@endsection

@section('content')     

<lp-success :lp="{{ $lp }}" testing="0"></lp-success>

@endsection