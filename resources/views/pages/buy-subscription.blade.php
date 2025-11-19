@extends('layouts.app')

@section('title_description')
<title>New Subscription - {{ config('app.name') }}</title>
@endsection

@section('content')

@include('components.Buy-subscription')

@endsection
