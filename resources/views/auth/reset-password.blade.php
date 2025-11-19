@extends('layouts.app')

@section('title_description')
<title>Reset Password - {{ config('app.name') }}</title>
<meta name="description" content="Reset password for {{ config('app.name') }}">
<link rel="canonical" href="{{ config('app.url') }}/login"/>
@endsection

@section('content')
<reset-password-token token="{{ $token }}" email="{{ $email }}"></reset-password-token>
@endsection
