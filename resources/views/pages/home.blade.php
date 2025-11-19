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
<div class="container pb-4">
<home-welcome auth="{{ $auth }}"></home-welcome>
<home-logos></home-logos>
<home-intro></home-intro>
<home-benefits></home-benefits>
<pricing-table></pricing-table>
<home-faq></home-faq>
<div class="mt-4 pt-2 pb-4 mb-4">
<start-project auth="{{ $auth }}"></start-project>
</div>
</div>
@endsection