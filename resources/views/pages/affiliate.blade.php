@extends('layouts.app')

@section('title_description')
<title>Affiliate - {{ config('app.name') }}</title>
@endsection

@section('content')

<affiliate :user="{{ $user }}" :url="'{{ $url }}'"></affiliate>

@endsection
