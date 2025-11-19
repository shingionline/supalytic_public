@extends('layouts.app')

@section('title_description')
<title>{{ $category->name }} - {{ config('app.name') }}</title>
<meta name="description" content="{{ $category->name }}">
<link rel="canonical" href="{{ config('app.url') }}/category/{{ $category->id }}/{{ Helper::makeSlug($category->name) }}"/>
<meta property="og:locale" content="en_US">
<meta property="og:type" content="product category">
<meta property="og:title" content="{{ $category->name }} - {{ config('app.name') }}">
<meta property="og:description" content="{{ $category->name }}">
<meta property="og:url" content="{{ config('app.url') }}/category/{{ $category->id }}/{{ Helper::makeSlug($category->name) }}">
<meta property="og:site_name" content=" {{ config('app.name') }}">
<meta property="article:publisher" content="">
<meta property="article:published_time" content="">
<meta property="article:modified_time" content="">
<meta property="og:image" content="{{ config('app.url') }}/images/huffwork_icon_3.0.png">
<meta property="og:image:width" content="640">
<meta property="og:image:height" content="640">
<meta property="og:image:type" content="image/png">
<meta name="twitter:card" content="summary_large_image" />
@endsection

@section('content')
@include('components.Category')
@endsection
