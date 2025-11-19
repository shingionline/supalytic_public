@extends('layouts.app')

@section('title_description')
<title>{{ $message }} - {{ config('app.name') }}</title>
@endsection

@section('content')

<div class="container">
<div class="alert alert-danger text-center">{{ $message }}</div>
</div>

@endsection
