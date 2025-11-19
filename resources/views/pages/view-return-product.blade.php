@extends('layouts.app')

@section('title_description')
<title>View return - {{ config('app.name') }}</title>
@endsection

@section('content')

<view-return-product 
    id="{{ $id }}">
</view-return-product>

@endsection
