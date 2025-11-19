@extends('layouts.app')

@section('title_description')
<title>Page Not Found - {{ config('app.name') }}</title>
@endsection

@section('content')

<div class="container">
<div class="alert alert-danger text-center">Page not found</div>
</div>

@endsection
