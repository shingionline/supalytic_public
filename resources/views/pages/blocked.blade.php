@extends('layouts.app')

@section('title_description')
<title>Error - {{ config('app.name') }}</title>
@endsection

@section('content')

<div class="container">
<div class="alert alert-danger text-center">Account is blocked</div>
</div>

@endsection
