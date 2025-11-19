@extends('layouts.app')

@section('title_description')
<title>Projects - {{ config('app.name') }}</title>
@endsection

@section('content')

<!-- if account is Admin -->
@if(Auth::user()->account == 'Admin')
    <admin-projects :user="{{ auth()->user() }}"></admin-projects>
@elseif(request()->cookie('section') == 'seller')
    <seller-projects :user="{{ auth()->user() }}"></seller-projects>
@else
    <buyer-projects :user="{{ auth()->user() }}" :user_projects="{{ $user_projects }}"></buyer-projects>
@endif

@endsection
