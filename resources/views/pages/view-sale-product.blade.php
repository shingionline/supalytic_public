@extends('layouts.app')

@section('title_description')
<title>View sale - {{ config('app.name') }}</title>
@endsection

@section('content')

<view-sale-product 
    id="{{ $id }}">
</view-sale-product>

@endsection
