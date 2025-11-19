@extends('layouts.app')

@php
$description = $article->content;
$description = strip_tags($description);
$description = str_replace('"', "'", $description);
$description = Str::limit($description, 500, ' ...');
$description = trim($description);
@endphp

@section('title_description')
<title>{{ $article->title }} - {{ config('app.name') }}</title>
<meta name="description" content="{{ $description }}">
<link rel="canonical" href="{{ config('app.url') }}/article/{{ $article->id }}/{{ Helper::makeSlug($article->title) }}"/>
<meta property="og:locale" content="en_US">
<meta property="og:type" content="article">
<meta property="og:title" content="{{ trim($article->title) }} - {{ config('app.name') }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ config('app.url') }}/article/{{ $article->id }}/{{ Helper::makeSlug($article->title) }}">
<meta property="og:site_name" content=" {{ config('app.name') }}">
<meta property="article:publisher" content="Supalytic Team">
<meta property="article:published_time" content="{{ $article->created_at }}">
<meta property="article:modified_time" content="{{ $article->updated_at }}">
<meta property="og:image" content="{{ $article->banner }}">
<meta name="twitter:card" content="summary_large_image" />
@endsection

@section('content')
@include('components.Article')
@endsection
