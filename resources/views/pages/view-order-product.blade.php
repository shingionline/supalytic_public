@extends('layouts.app')

@section('title_description')
<title>Shipping updates - {{ config('app.name') }}</title>
@endsection

@section('content')

<view-order-product 
    order_id="{{ $order_id }}" 
    order_product_id="{{ $order_product_id }}"
    product_id="{{ $product_id }}"
    ></view-order-product>

@endsection
