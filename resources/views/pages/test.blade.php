@extends('layouts.blank')

@section('title_description')
<title>Test - {{ config('app.name') }}</title>
@endsection

@section('content')
<div class="ip">{{ $ip }}</div>
<div class="country">{{ $country }}</div>
<div class="city">{{ $city }}</div>
<div class="agent">{{ $agent }}</div>
<div class="headers">{{ print_r($headers) }}</div>
@endsection