@extends('layouts.app')

@section('title_description')
<title>Visitors - {{ config('app.name') }}</title>
@endsection

@section('content')

<admin-visitors></admin-visitors>

@endsection
