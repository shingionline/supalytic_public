@extends('layouts.app')

@php
$description = "Supalytic helps you see your website visitors in real-time.";
$auth = Auth::check() ? 1 : 0;
@endphp

@section('title_description')
<title>{{ config('app.name') }} | Real-time Web Analytics | Google Analytics Alternative</title>
<meta name="description" content="{{ $description }}">
<link href="/css/mdb.min.css" rel="stylesheet"/>
<script type="text/javascript" src="/js/mdb.min.js"></script>
@endsection

@section('content')
@include('components.Page-new')
@endsection
