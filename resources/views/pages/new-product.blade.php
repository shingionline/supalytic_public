@extends('layouts.app')

@section('title_description')
<title>New Product - {{ config('app.name') }}</title>
@endsection

@section('content')

<new-product></new-product>

@endsection
