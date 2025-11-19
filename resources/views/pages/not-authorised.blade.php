@extends('layouts.app')

@section('title_description')
<title>Not Authorized - {{ config('app.name') }}</title>
@endsection

@section('content')

<div class="container">
<div class="alert alert-danger text-center">You are not allowed to view this page</div>
</div>

@endsection
