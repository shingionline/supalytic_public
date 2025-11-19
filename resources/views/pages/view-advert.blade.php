@extends('layouts.app')

@section('title_description')
<title>View Advert - {{ config('app.name') }}</title>
@endsection

@section('content')

<view-advert 
    :advert="{{ $advert }}"></view-advert>

@endsection
