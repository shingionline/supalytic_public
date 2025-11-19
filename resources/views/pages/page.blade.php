@extends('layouts.app')

@php
$description = $page->content;
$description = strip_tags($description);
$description = str_replace('"', "'", $description);
$description = Str::limit($description, 500, ' ...');
$description = trim($description);
@endphp

@section('title_description')
<title>{{ $page->title }} - {{ config('app.name') }}</title>
<meta name="description" content="{{ $description }}">
@endsection

@section('content')
@include('components.Page')
@endsection
