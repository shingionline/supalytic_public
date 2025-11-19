@extends('layouts.app')

@section('title_description')
<title>Products - {{ config('app.name') }}</title>
@endsection

@section('content')

<admin-products :user="{{ $user }}" :products="{{ $products }}" tab="{{ $tab }}"></admin-products>

@endsection
