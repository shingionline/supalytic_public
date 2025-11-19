@extends('layouts.app')

@section('title_description')
<title>Error - {{ config('app.name') }}</title>
@endsection

@section('content')

<div class="container">
<h4 class="text-center mt-3"><strong>Link has expired</strong></h4>
<div class="text-center mt-4"><a href="/login" class="btn btn-danger">Try again</a></div>
</div>

@endsection
