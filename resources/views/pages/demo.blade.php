@extends('layouts.app')

@section('title_description')
<title>{{ config('app.name') }} Live Demo</title>
@endsection

@section('content')

<view-site :site="{{ $site }}" demo="1"></view-site>
@endsection
