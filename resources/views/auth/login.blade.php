@extends('layouts.app')

@section('title_description')
<title>Login - {{ config('app.name') }}</title>
<meta name="description" content="Login to {{ config('app.name') }}">
<link rel="canonical" href="{{ config('app.url') }}/login"/>
@endsection

@section('content')
<ajax-login></ajax-login>
@endsection