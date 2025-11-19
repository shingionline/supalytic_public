@extends('layouts.app')

@section('title_description')
<title>Edit Product - {{ config('app.name') }}</title>
@endsection

@section('content')

<edit-product :product_id="{{ $product_id }}"></edit-product>

@endsection
