@extends('layouts.app')

@section('title_description')
<title>Property Not Active - {{ config('app.name') }}</title>
@endsection

@section('content')

<div class="container">
<div class="alert alert-danger text-center"><p class="mt-2"><b>Property is not active.</b></p><p>If this is your property please login in to view it.</p></div>
</div>

@endsection
