@extends('layouts.app')

@section('title_description')
<title>Sales - {{ config('app.name') }}</title>
@endsection

@section('content')

<admin-sales sales="{{ $sales }}"></admin-sales>

@endsection
