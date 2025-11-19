@extends('layouts.app')

@section('title_description')
<title>Product created - {{ config('app.name') }}</title>
@endsection

@section('content')
<product-confirmation :product="{{ $product }}"></product-confirmation>
@endsection