@extends('layouts.app')

@section('title_description')
<title>Payment failed - {{ config('app.name') }}</title>
@endsection

@section('content')

@include('components.Payment-failed')

@endsection
