@extends('layouts.app')

@section('title_description')
<title>Payment successful - {{ config('app.name') }}</title>
@endsection

@section('content')

@include('components.Payment-success')

@endsection
