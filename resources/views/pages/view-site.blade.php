@extends('layouts.app')

@section('title_description')
<title>View Site - {{ config('app.name') }}</title>
@endsection

@section('content')

<view-site :site="{{ $site }}" demo="0"></view-site>

@endsection
