@extends('layouts.app')

@section('title_description')
<title>Messages - {{ config('app.name') }}</title>
@endsection

@section('content')
<messages :user="{{ auth()->user() }}"></messages>
@endsection
