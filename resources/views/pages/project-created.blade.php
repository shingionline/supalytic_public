@extends('layouts.app')

@section('title_description')
<title>Project Created - {{ config('app.name') }}</title>
@endsection

@section('content')
<project-created :project_id="'{{ $project_id }}'"></project-created>
@endsection
