@extends('layouts.app')

@section('title_description')
<title>View order - {{ config('app.name') }}</title>
@endsection

@section('content')

<view-order order_id="{{ $id }}"></view-order>

@endsection
