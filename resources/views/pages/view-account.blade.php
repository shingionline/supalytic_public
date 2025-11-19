@extends('layouts.app')

@section('title_description')
<title>{{ $user->name }} - {{ config('app.name') }}</title>
@endsection

@section('content')

<view-account :user="{{ $user }}"></view-account>

@endsection
