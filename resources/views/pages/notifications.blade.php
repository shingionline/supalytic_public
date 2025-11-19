@extends('layouts.app')

@section('title_description')
<title>Notification - {{ config('app.name') }}</title>
@endsection

@section('content')
<notifications :user="{{ auth()->user() }}"></notifications>
@endsection
