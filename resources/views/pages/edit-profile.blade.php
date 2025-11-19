@extends('layouts.app')

@section('title_description')
<title>Edit Profile - {{ config('app.name') }}</title>
@endsection

@php

$type = ( request()->cookie('section') == 'seller') ? 'Seller' : 'Buyer';
$user = auth()->user();

@endphp

@section('content')

@if ($type == 'Buyer' || $user->account == 'Admin')
<edit-buyer-profile :type="'{{ $type }}'"></edit-buyer-profile>
@else
<edit-seller-profile :type="'{{ $type }}'"></edit-seller-profile>
@endif


@endsection
