@extends('layouts.app')

@section('title_description')
<title>Websites - {{ config('app.name') }}</title>
@endsection

@section('content')

<websites 
    :enabled="{{ $enabled }}" 
    :days_left="{{ $days_left }}" 
    :subscriptions="{{ $subscriptions }}"
    :user_id="{{ $user_id }}"></websites>

@endsection
