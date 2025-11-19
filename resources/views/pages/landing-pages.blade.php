@extends('layouts.app')

@section('title_description')
<title>Landing Pages - {{ config('app.name') }}</title>
@endsection

@section('content')

<landing-pages :user="{{ $user }}" :valid_api_key="{{ $valid_api_key }}"></landing-pages>

@endsection
