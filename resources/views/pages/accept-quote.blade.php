@extends('layouts.app')

@section('title_description')
<title>{{ $project->title }} - {{ config('app.name') }}</title>
@endsection

@section('content')

@include('components.Accept-quote')

@endsection
